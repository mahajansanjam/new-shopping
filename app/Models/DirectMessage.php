<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DirectMessage extends Model
{
    use HasFactory;

    protected $fillable = [
        'sender_id',
        'receiver_id',
        'reply_to_id',
        'body',
        'attachment_path',
        'attachment_name',
        'attachment_mime',
        'attachment_size',
        'delivered_at',
        'read_at',
        'deleted_by_sender',
        'deleted_by_receiver',
        'deleted_for_everyone',
    ];

    protected $casts = [
        'delivered_at' => 'datetime',
        'read_at' => 'datetime',
        'deleted_by_sender' => 'boolean',
        'deleted_by_receiver' => 'boolean',
        'deleted_for_everyone' => 'boolean',
        'attachment_size' => 'integer',
    ];

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function receiver()
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }

    public function replyTo()
    {
        return $this->belongsTo(self::class, 'reply_to_id');
    }

    /**
     * Scope messages visible to $viewerId in a 1-to-1 conversation with $peerId.
     */
    public function scopeConversationVisibleTo(Builder $query, int $viewerId, int $peerId): Builder
    {
        return $query->where(function (Builder $q) use ($viewerId, $peerId) {
            $q->where(function (Builder $sent) use ($viewerId, $peerId) {
                $sent->where('sender_id', $viewerId)
                    ->where('receiver_id', $peerId)
                    ->where('deleted_by_sender', false);
            })->orWhere(function (Builder $received) use ($viewerId, $peerId) {
                $received->where('sender_id', $peerId)
                    ->where('receiver_id', $viewerId)
                    ->where('deleted_by_receiver', false);
            });
        });
    }

    public function isImageAttachment(): bool
    {
        return !empty($this->attachment_mime) && str_starts_with($this->attachment_mime, 'image/');
    }
}
