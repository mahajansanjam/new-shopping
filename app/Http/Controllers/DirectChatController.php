<?php

namespace App\Http\Controllers;

use App\Models\DirectMessage;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DirectChatController extends Controller
{
    public function index(Request $request)
    {
        $me = Auth::user();
        $this->touchPresence($me->id);

        $selectedUserId = (int) $request->query('user', 0);
        if ($selectedUserId === (int) $me->id) {
            $selectedUserId = 0;
        }

        return view('messages.index', [
            'me' => $me,
            'contacts' => $this->buildContactsData($me->id),
            'selectedUserId' => $selectedUserId,
        ]);
    }

    public function contacts(Request $request)
    {
        $meId = (int) Auth::id();
        $this->touchPresence($meId);

        $search = trim((string) $request->query('q', ''));
        $contacts = $this->buildContactsData($meId, $search);

        return response()->json([
            'status' => 'success',
            'contacts' => $contacts,
            'total_unread' => collect($contacts)->sum('unread_count'),
        ]);
    }

    public function thread(Request $request, User $user)
    {
        $meId = (int) Auth::id();
        if ((int) $user->id === $meId) {
            return response()->json(['status' => 'error', 'message' => 'Cannot open a 1-to-1 chat with yourself.'], 422);
        }

        $this->touchPresence($meId);

        if ($request->boolean('mark_read', true)) {
            $now = now();
            DirectMessage::where('sender_id', $user->id)
                ->where('receiver_id', $meId)
                ->whereNull('read_at')
                ->update([
                    'delivered_at' => $now,
                    'read_at' => $now,
                ]);
        }

        $messages = DirectMessage::with('replyTo.sender')
            ->conversationVisibleTo($meId, (int) $user->id)
            ->orderByDesc('id')
            ->limit(120)
            ->get()
            ->reverse()
            ->values()
            ->map(fn (DirectMessage $msg) => $this->formatMessage($msg, $meId));

        $peer = $user->fresh();

        return response()->json([
            'status' => 'success',
            'peer' => $this->formatPeerHeader($peer, $meId),
            'messages' => $messages,
        ]);
    }

    public function send(Request $request, User $user)
    {
        $meId = (int) Auth::id();
        if ((int) $user->id === $meId) {
            return response()->json(['status' => 'error', 'message' => 'Cannot message yourself.'], 422);
        }

        $validated = $request->validate([
            'body' => 'nullable|string|max:4000',
            'reply_to_id' => 'nullable|integer',
            'attachment' => 'nullable|file|max:5120|mimes:jpg,jpeg,png,gif,webp,pdf,txt,doc,docx,csv,xlsx',
        ]);

        $body = trim((string) ($validated['body'] ?? ''));
        $hasFile = $request->hasFile('attachment');

        if ($body === '' && !$hasFile) {
            return response()->json(['status' => 'error', 'message' => 'Please type a message or attach a file.'], 422);
        }

        $replyToId = null;
        if (!empty($validated['reply_to_id'])) {
            $replyTarget = DirectMessage::conversationVisibleTo($meId, (int) $user->id)
                ->where('id', (int) $validated['reply_to_id'])
                ->first();
            if ($replyTarget) {
                $replyToId = $replyTarget->id;
            }
        }

        $attachmentData = [
            'attachment_path' => null,
            'attachment_name' => null,
            'attachment_mime' => null,
            'attachment_size' => null,
        ];

        if ($hasFile) {
            $file = $request->file('attachment');
            $attachmentData = [
                'attachment_path' => $file->store('chat_attachments'),
                'attachment_name' => $file->getClientOriginalName(),
                'attachment_mime' => $file->getClientMimeType() ?: $file->getMimeType(),
                'attachment_size' => (int) $file->getSize(),
            ];
        }

        $message = DirectMessage::create(array_merge([
            'sender_id' => $meId,
            'receiver_id' => $user->id,
            'reply_to_id' => $replyToId,
            'body' => $body !== '' ? $body : null,
            'delivered_at' => $user->isOnline() ? now() : null,
        ], $attachmentData));

        User::where('id', $meId)->update([
            'last_seen_at' => now(),
            'typing_to_user_id' => null,
            'typing_at' => null,
        ]);

        $message->load('replyTo.sender');

        return response()->json([
            'status' => 'success',
            'message' => $this->formatMessage($message, $meId),
        ]);
    }

    public function typing(Request $request, User $user)
    {
        $meId = (int) Auth::id();
        $isTyping = $request->boolean('is_typing', false);

        User::where('id', $meId)->update([
            'last_seen_at' => now(),
            'typing_to_user_id' => $isTyping ? $user->id : null,
            'typing_at' => $isTyping ? now() : null,
        ]);

        return response()->json(['status' => 'success']);
    }

    public function deleteMessage(Request $request, DirectMessage $message)
    {
        $meId = (int) Auth::id();
        if ((int) $message->sender_id !== $meId && (int) $message->receiver_id !== $meId) {
            return response()->json(['status' => 'error', 'message' => 'Unauthorized.'], 403);
        }

        $mode = $request->input('mode', 'me');

        if ($mode === 'everyone') {
            if ((int) $message->sender_id !== $meId) {
                return response()->json(['status' => 'error', 'message' => 'Only the sender can delete for everyone.'], 403);
            }

            if ($message->attachment_path && Storage::disk('local')->exists($message->attachment_path)) {
                Storage::disk('local')->delete($message->attachment_path);
            }

            $message->update([
                'deleted_for_everyone' => true,
                'body' => null,
                'attachment_path' => null,
                'attachment_name' => null,
                'attachment_mime' => null,
                'attachment_size' => null,
            ]);
        } else {
            if ((int) $message->sender_id === $meId) {
                $message->update(['deleted_by_sender' => true]);
            }
            if ((int) $message->receiver_id === $meId) {
                $message->update(['deleted_by_receiver' => true]);
            }
        }

        return response()->json(['status' => 'success']);
    }

    public function clearConversation(User $user)
    {
        $meId = (int) Auth::id();

        DirectMessage::where('sender_id', $meId)
            ->where('receiver_id', $user->id)
            ->update(['deleted_by_sender' => true]);

        DirectMessage::where('sender_id', $user->id)
            ->where('receiver_id', $meId)
            ->update(['deleted_by_receiver' => true]);

        return response()->json([
            'status' => 'success',
            'message' => 'Chat cleared for your account.',
        ]);
    }

    public function attachment(DirectMessage $message)
    {
        $meId = (int) Auth::id();
        $isParticipant = ((int) $message->sender_id === $meId && !$message->deleted_by_sender)
            || ((int) $message->receiver_id === $meId && !$message->deleted_by_receiver);

        if (!$isParticipant || $message->deleted_for_everyone || empty($message->attachment_path)) {
            abort(404);
        }

        if (!Storage::disk('local')->exists($message->attachment_path)) {
            abort(404);
        }

        $fullPath = Storage::disk('local')->path($message->attachment_path);
        $mime = $message->attachment_mime ?: 'application/octet-stream';
        $filename = $message->attachment_name ?: basename($fullPath);

        if ($message->isImageAttachment() || $mime === 'application/pdf') {
            return response()->file($fullPath, [
                'Content-Type' => $mime,
                'Content-Disposition' => 'inline; filename="' . addslashes($filename) . '"',
            ]);
        }

        return response()->download($fullPath, $filename, [
            'Content-Type' => $mime,
        ]);
    }

    public function createUser(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:100|unique:users,email',
            'phone' => 'nullable|string|max:20',
            'role' => 'required|in:admin,staff,cashier,delivery',
            'password' => 'required|string|min:6|max:100',
        ]);

        $user = User::create([
            'name' => trim($validated['name']),
            'email' => trim($validated['email']),
            'phone' => !empty($validated['phone']) ? trim($validated['phone']) : null,
            'role' => $validated['role'],
            'provider' => 'local',
            'password' => Hash::make($validated['password']),
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Contact user created successfully! You can now chat with them or sign in with their credentials in another browser.',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
            ],
        ]);
    }

    private function touchPresence(int $userId): void
    {
        $now = now();
        User::where('id', $userId)->update(['last_seen_at' => $now]);

        DirectMessage::where('receiver_id', $userId)
            ->whereNull('delivered_at')
            ->update(['delivered_at' => $now]);
    }

    private function buildContactsData(int $meId, string $search = ''): array
    {
        $users = User::where('id', '!=', $meId)
            ->when($search !== '', function ($q) use ($search) {
                $like = '%' . $search . '%';
                $q->where(function ($sub) use ($like) {
                    $sub->where('name', 'like', $like)
                        ->orWhere('email', 'like', $like)
                        ->orWhere('phone', 'like', $like);
                });
            })
            ->orderBy('name')
            ->get();

        if ($users->isEmpty()) {
            return [];
        }

        $unreadCounts = DirectMessage::where('receiver_id', $meId)
            ->where('deleted_by_receiver', false)
            ->whereNull('read_at')
            ->selectRaw('sender_id, COUNT(*) as total')
            ->groupBy('sender_id')
            ->pluck('total', 'sender_id');

        $contacts = $users->map(function (User $contact) use ($meId, $unreadCounts) {
            $lastMsg = DirectMessage::conversationVisibleTo($meId, (int) $contact->id)
                ->orderByDesc('id')
                ->first();

            $isTyping = $contact->isTypingTo($meId);

            return [
                'id' => $contact->id,
                'name' => $contact->name,
                'initials' => $this->makeInitials($contact->name),
                'role' => ucfirst($contact->role ?? 'Member'),
                'phone' => $contact->phone,
                'email' => $contact->email,
                'is_online' => $contact->isOnline(),
                'is_typing' => $isTyping,
                'last_seen_label' => $this->formatLastSeen($contact, $meId),
                'unread_count' => (int) ($unreadCounts[$contact->id] ?? 0),
                'sort_timestamp' => $lastMsg ? $lastMsg->created_at->timestamp : 0,
                'last_message' => $lastMsg ? [
                    'id' => $lastMsg->id,
                    'preview' => $this->makePreview($lastMsg),
                    'is_mine' => (int) $lastMsg->sender_id === $meId,
                    'status' => $this->resolveTickStatus($lastMsg),
                    'time_label' => $this->formatSidebarTime($lastMsg->created_at),
                    'deleted_for_everyone' => (bool) $lastMsg->deleted_for_everyone,
                    'has_attachment' => !empty($lastMsg->attachment_path),
                ] : null,
            ];
        });

        return $contacts
            ->sort(function ($a, $b) {
                if ($a['sort_timestamp'] !== $b['sort_timestamp']) {
                    return $b['sort_timestamp'] <=> $a['sort_timestamp'];
                }
                return strcasecmp($a['name'], $b['name']);
            })
            ->values()
            ->all();
    }

    private function formatPeerHeader(User $peer, int $meId): array
    {
        return [
            'id' => $peer->id,
            'name' => $peer->name,
            'initials' => $this->makeInitials($peer->name),
            'role' => ucfirst($peer->role ?? 'Member'),
            'phone' => $peer->phone,
            'email' => $peer->email,
            'is_online' => $peer->isOnline(),
            'is_typing' => $peer->isTypingTo($meId),
            'status_text' => $this->formatLastSeen($peer, $meId),
        ];
    }

    private function formatMessage(DirectMessage $msg, int $meId): array
    {
        $isMine = (int) $msg->sender_id === $meId;
        $replyPayload = null;

        if ($msg->replyTo) {
            $replyVisible = ((int) $msg->replyTo->sender_id === $meId && !$msg->replyTo->deleted_by_sender)
                || ((int) $msg->replyTo->receiver_id === $meId && !$msg->replyTo->deleted_by_receiver);

            if ($replyVisible) {
                $replyPayload = [
                    'id' => $msg->replyTo->id,
                    'sender_name' => (int) $msg->replyTo->sender_id === $meId ? 'You' : ($msg->replyTo->sender->name ?? 'Contact'),
                    'preview' => $this->makePreview($msg->replyTo),
                ];
            }
        }

        return [
            'id' => $msg->id,
            'is_mine' => $isMine,
            'body' => $msg->deleted_for_everyone ? null : $msg->body,
            'deleted_for_everyone' => (bool) $msg->deleted_for_everyone,
            'status' => $isMine ? $this->resolveTickStatus($msg) : null,
            'time_formatted' => $msg->created_at ? $msg->created_at->format('h:i A') : '',
            'date_key' => $msg->created_at ? $msg->created_at->format('Y-m-d') : '',
            'date_label' => $msg->created_at ? $this->formatDateDivider($msg->created_at) : 'Today',
            'reply_to' => $replyPayload,
            'attachment' => (!$msg->deleted_for_everyone && $msg->attachment_path) ? [
                'name' => $msg->attachment_name,
                'mime' => $msg->attachment_mime,
                'size_label' => $this->formatFileSize((int) $msg->attachment_size),
                'is_image' => $msg->isImageAttachment(),
                'url' => route('messages.attachment', $msg->id),
            ] : null,
        ];
    }

    private function resolveTickStatus(DirectMessage $msg): string
    {
        if ($msg->read_at !== null) {
            return 'read';
        }
        if ($msg->delivered_at !== null) {
            return 'delivered';
        }
        return 'sent';
    }

    private function makePreview(DirectMessage $msg): string
    {
        if ($msg->deleted_for_everyone) {
            return 'This message was deleted';
        }
        if (!empty($msg->body)) {
            $prefix = !empty($msg->attachment_path) ? ($msg->isImageAttachment() ? '📷 ' : '📎 ') : '';
            return mb_strimwidth($prefix . preg_replace('/\s+/', ' ', $msg->body), 0, 52, '...');
        }
        if (!empty($msg->attachment_path)) {
            return ($msg->isImageAttachment() ? '📷 Photo: ' : '📎 File: ') . ($msg->attachment_name ?? 'Attachment');
        }
        return '';
    }

    private function formatLastSeen(User $user, int $meId): string
    {
        if ($user->isTypingTo($meId)) {
            return 'typing...';
        }
        if ($user->isOnline()) {
            return 'online';
        }
        if ($user->last_seen_at === null) {
            return $user->phone ?: ($user->email ?: 'Offline');
        }
        if ($user->last_seen_at->isToday()) {
            return 'last seen today at ' . $user->last_seen_at->format('h:i A');
        }
        if ($user->last_seen_at->isYesterday()) {
            return 'last seen yesterday at ' . $user->last_seen_at->format('h:i A');
        }
        return 'last seen ' . $user->last_seen_at->format('d M Y, h:i A');
    }

    private function formatSidebarTime(?Carbon $dt): string
    {
        if (!$dt) {
            return '';
        }
        if ($dt->isToday()) {
            return $dt->format('h:i A');
        }
        if ($dt->isYesterday()) {
            return 'Yesterday';
        }
        return $dt->format('d/m/y');
    }

    private function formatDateDivider(Carbon $dt): string
    {
        if ($dt->isToday()) {
            return 'Today';
        }
        if ($dt->isYesterday()) {
            return 'Yesterday';
        }
        return $dt->format('d M Y');
    }

    private function formatFileSize(int $bytes): string
    {
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 1) . ' MB';
        }
        if ($bytes >= 1024) {
            return number_format($bytes / 1024, 0) . ' KB';
        }
        return $bytes . ' B';
    }

    private function makeInitials(string $name): string
    {
        $parts = preg_split('/\s+/', trim($name));
        if (count($parts) >= 2) {
            return strtoupper(mb_substr($parts[0], 0, 1) . mb_substr($parts[1], 0, 1));
        }
        return strtoupper(mb_substr($name, 0, 2));
    }
}
