@extends('layouts.app')

@section('title', '1-to-1 WhatsApp Chat | Mahajan Karyana Store CRM')

@section('topbar')
<header class="app-topbar">
    <div class="d-flex align-items-center gap-3">
        <button type="button" class="btn btn-light d-lg-none p-2 border" id="sidebarToggle" title="Toggle Navigation">
            <i class="fa-solid fa-bars fs-4"></i>
        </button>
        <div class="d-flex align-items-center gap-2">
            <span class="rounded-circle bg-success text-white d-inline-flex align-items-center justify-content-center" style="width: 34px; height: 34px;">
                <i class="fa-brands fa-whatsapp fs-5"></i>
            </span>
            <div>
                <h6 class="fw-bold text-dark mb-0 lh-1">1-to-1 WhatsApp Chat</h6>
                <small class="text-muted" style="font-size: 0.74rem;">Instant team &amp; user direct messaging</small>
            </div>
        </div>
    </div>

    <div class="d-flex align-items-center gap-3">
        <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 rounded-pill d-none d-sm-inline-flex align-items-center gap-2">
            <span class="spinner-grow spinner-grow-sm text-success status-spinner-dot"></span>
            <span class="fw-bold small">Live Sync Active</span>
        </span>
        @include('partials.topbar-user-menu')
    </div>
</header>
@endsection

@section('content')
@php
    $myName = $me->name ?? 'Store Owner';
    $myParts = preg_split('/\s+/', trim($myName));
    $myInitials = count($myParts) >= 2
        ? strtoupper(mb_substr($myParts[0], 0, 1) . mb_substr($myParts[1], 0, 1))
        : strtoupper(mb_substr($myName, 0, 2));
@endphp

<div class="wa-chat-shell" id="waChatShell">
    <!-- LEFT SIDEBAR: CONTACTS & CONVERSATIONS -->
    <aside class="wa-sidebar">
        <div class="wa-sidebar-header">
            <div class="d-flex align-items-center gap-2 min-w-0">
                <div class="wa-avatar">
                    {{ $myInitials }}
                    <span class="wa-online-dot" title="Online"></span>
                </div>
                <div class="min-w-0">
                    <div class="fw-bold text-dark text-truncate small">{{ $myName }}</div>
                    <div class="text-success fw-semibold" style="font-size: 0.72rem;">Online &bull; {{ ucfirst($me->role ?? 'Admin') }}</div>
                </div>
            </div>
            <div class="d-flex align-items-center gap-1">
                <button type="button" class="wa-icon-btn" data-bs-toggle="modal" data-bs-target="#newChatUserModal" title="Add New Chat User">
                    <i class="fa-solid fa-user-plus"></i>
                </button>
                <button type="button" class="wa-icon-btn" id="btnRefreshContacts" title="Refresh Contacts">
                    <i class="fa-solid fa-rotate-right"></i>
                </button>
            </div>
        </div>

        <div class="wa-search-bar">
            <div class="wa-search-inner">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" id="waContactSearch" placeholder="Search name, phone or email..." autocomplete="off">
            </div>
        </div>

        <div class="wa-contact-list" id="waContactList"></div>
    </aside>

    <!-- RIGHT PANE: CONVERSATION THREAD -->
    <section class="wa-main">
        <!-- Empty Welcome Screen -->
        <div class="wa-welcome-pane" id="waWelcomePane">
            <div class="wa-welcome-badge">
                <i class="fa-brands fa-whatsapp"></i>
            </div>
            <h4 class="fw-bold text-dark mb-2">Mahajan Karyana 1-to-1 Chat</h4>
            <p class="text-muted small mb-3" style="max-width: 390px;">
                Select any team member or registered user from the left sidebar to start a private, WhatsApp-style conversation with read ticks, typing status, replies, and file sharing.
            </p>
            <button type="button" class="btn btn-success btn-sm rounded-pill px-3 fw-semibold" data-bs-toggle="modal" data-bs-target="#newChatUserModal">
                <i class="fa-solid fa-user-plus me-1"></i> Add Another User to Chat
            </button>
        </div>

        <!-- Active Thread View -->
        <div class="wa-thread-view d-none" id="waThreadView">
            <div class="wa-chat-header">
                <div class="wa-chat-peer-info">
                    <button type="button" class="wa-icon-btn d-md-none" id="waBackToContacts" title="Back to Contacts">
                        <i class="fa-solid fa-arrow-left"></i>
                    </button>
                    <div class="wa-avatar wa-avatar-sm" id="waPeerAvatar">
                        <span id="waPeerInitials">--</span>
                        <span class="wa-online-dot d-none" id="waPeerOnlineDot"></span>
                    </div>
                    <div class="min-w-0">
                        <div class="d-flex align-items-center gap-2">
                            <span class="fw-bold text-dark text-truncate" id="waPeerName">Contact</span>
                            <span class="badge bg-light text-secondary border small d-none d-sm-inline" id="waPeerRole" style="font-size: 0.68rem;">Role</span>
                        </div>
                        <div class="wa-peer-status text-truncate" id="waPeerStatus">Offline</div>
                    </div>
                </div>

                <div class="dropdown">
                    <button type="button" class="wa-icon-btn" data-bs-toggle="dropdown" aria-expanded="false" title="Chat Options">
                        <i class="fa-solid fa-ellipsis-vertical"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end border-0 shadow rounded-3">
                        <li>
                            <button type="button" class="dropdown-item py-2 small" id="btnPeerInfo">
                                <i class="fa-regular fa-circle-user me-2 text-success"></i> Contact Info
                            </button>
                        </li>
                        <li>
                            <button type="button" class="dropdown-item py-2 small text-danger" id="btnClearChat">
                                <i class="fa-solid fa-broom me-2"></i> Clear Chat for Me
                            </button>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="wa-messages-area" id="waMessagesArea"></div>

            <!-- Reply Preview Banner -->
            <div class="wa-composer-banner d-none" id="waReplyBanner">
                <div class="wa-composer-banner-inner">
                    <div class="fw-bold text-success small" id="waReplyBannerName">Replying to</div>
                    <div class="text-muted small text-truncate" id="waReplyBannerText"></div>
                </div>
                <button type="button" class="wa-icon-btn" id="btnCancelReply" title="Cancel Reply">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <!-- Attachment Preview Banner -->
            <div class="wa-composer-banner d-none" id="waAttachmentBanner">
                <div class="wa-composer-banner-inner d-flex align-items-center gap-2">
                    <i class="fa-solid fa-paperclip text-success"></i>
                    <span class="small fw-semibold text-dark text-truncate" id="waAttachmentName">file.png</span>
                    <small class="text-muted" id="waAttachmentSize"></small>
                </div>
                <button type="button" class="wa-icon-btn" id="btnCancelAttachment" title="Remove Attachment">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <!-- Composer -->
            <form class="wa-composer-footer" id="waComposerForm">
                <div class="wa-emoji-picker d-none" id="waEmojiPicker"></div>

                <button type="button" class="wa-icon-btn" id="btnToggleEmoji" title="Insert Emoji">
                    <i class="fa-regular fa-face-smile fs-5"></i>
                </button>
                <button type="button" class="wa-icon-btn" id="btnAttachFile" title="Attach Photo or File">
                    <i class="fa-solid fa-paperclip fs-5"></i>
                </button>
                <input type="file" id="waFileInput" class="d-none" accept=".jpg,.jpeg,.png,.gif,.webp,.pdf,.txt,.doc,.docx,.csv,.xlsx">

                <textarea class="wa-message-input" id="waMessageInput" rows="1" placeholder="Type a message" maxlength="4000"></textarea>

                <button type="submit" class="wa-send-btn" id="btnSendMsg" title="Send Message">
                    <i class="fa-solid fa-paper-plane"></i>
                </button>
            </form>
        </div>
    </section>
</div>

<!-- Add New Chat User Modal -->
<div class="modal fade" id="newChatUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold text-dark">
                    <i class="fa-brands fa-whatsapp text-success me-2"></i>Add New Chat User
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="newChatUserForm">
                <div class="modal-body pt-2">
                    <p class="small text-muted mb-3">Create a team/user account to chat 1-to-1. You can open another browser or incognito window and sign in as this user to test live chatting.</p>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Full Name *</label>
                        <input type="text" class="form-control" name="name" placeholder="e.g. Raju Delivery" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Email Address *</label>
                        <input type="email" class="form-control" name="email" placeholder="e.g. raju@shoping.com" required>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Phone</label>
                            <input type="text" class="form-control" name="phone" placeholder="9876543210">
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Role</label>
                            <select class="form-select" name="role">
                                <option value="staff">Staff</option>
                                <option value="cashier">Cashier</option>
                                <option value="delivery">Delivery</option>
                                <option value="admin">Admin</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-1">
                        <label class="form-label small fw-semibold">Password *</label>
                        <input type="password" class="form-control" name="password" placeholder="Minimum 6 characters" minlength="6" required>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success rounded-pill px-4 fw-semibold" id="btnCreateChatUser">
                        Create &amp; Open Chat
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const urls = {
        contacts: '{{ route('messages.contacts') }}',
        threadBase: '{{ url('/messages/thread') }}',
        sendBase: '{{ url('/messages/send') }}',
        typingBase: '{{ url('/messages/typing') }}',
        deleteBase: '{{ url('/messages/item') }}',
        clearBase: '{{ url('/messages/clear') }}',
        createUser: '{{ route('messages.create-user') }}',
    };

    const state = {
        contacts: @json($contacts),
        activePeerId: {{ $selectedUserId ?: 'null' }},
        activePeer: null,
        messages: [],
        replyTo: null,
        searchQuery: '',
        lastRenderSignature: '',
        typingTimeout: null,
        isTypingSent: false,
        isSending: false,
    };

    const els = {
        shell: document.getElementById('waChatShell'),
        contactList: document.getElementById('waContactList'),
        contactSearch: document.getElementById('waContactSearch'),
        btnRefreshContacts: document.getElementById('btnRefreshContacts'),
        welcomePane: document.getElementById('waWelcomePane'),
        threadView: document.getElementById('waThreadView'),
        backBtn: document.getElementById('waBackToContacts'),
        peerAvatar: document.getElementById('waPeerAvatar'),
        peerInitials: document.getElementById('waPeerInitials'),
        peerOnlineDot: document.getElementById('waPeerOnlineDot'),
        peerName: document.getElementById('waPeerName'),
        peerRole: document.getElementById('waPeerRole'),
        peerStatus: document.getElementById('waPeerStatus'),
        messagesArea: document.getElementById('waMessagesArea'),
        replyBanner: document.getElementById('waReplyBanner'),
        replyBannerName: document.getElementById('waReplyBannerName'),
        replyBannerText: document.getElementById('waReplyBannerText'),
        btnCancelReply: document.getElementById('btnCancelReply'),
        attachmentBanner: document.getElementById('waAttachmentBanner'),
        attachmentName: document.getElementById('waAttachmentName'),
        attachmentSize: document.getElementById('waAttachmentSize'),
        btnCancelAttachment: document.getElementById('btnCancelAttachment'),
        composerForm: document.getElementById('waComposerForm'),
        messageInput: document.getElementById('waMessageInput'),
        fileInput: document.getElementById('waFileInput'),
        btnAttachFile: document.getElementById('btnAttachFile'),
        btnSendMsg: document.getElementById('btnSendMsg'),
        btnToggleEmoji: document.getElementById('btnToggleEmoji'),
        emojiPicker: document.getElementById('waEmojiPicker'),
        btnPeerInfo: document.getElementById('btnPeerInfo'),
        btnClearChat: document.getElementById('btnClearChat'),
        sidebarUnreadBadge: document.getElementById('sidebarChatUnreadBadge'),
        newChatUserForm: document.getElementById('newChatUserForm'),
        btnCreateChatUser: document.getElementById('btnCreateChatUser'),
    };

    const emojis = [
        '😀','😃','😄','😁','😅','😂','🤣','😊',
        '😇','🙂','😉','😍','🥰','😘','😋','😜',
        '🤔','🤗','🤩','🥳','😎','🙏','👍','👎',
        '👏','🙌','🔥','❤️','💚','✨','🎉','💯',
        '📦','🛒','💰','📞','✅','❌','⏰','🚚'
    ];

    emojis.forEach(emoji => {
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'wa-emoji-btn';
        btn.textContent = emoji;
        btn.addEventListener('click', () => {
            insertAtCursor(els.messageInput, emoji);
            els.emojiPicker.classList.add('d-none');
            els.messageInput.focus();
        });
        els.emojiPicker.appendChild(btn);
    });

    function insertAtCursor(textarea, text) {
        const start = textarea.selectionStart ?? textarea.value.length;
        const end = textarea.selectionEnd ?? textarea.value.length;
        textarea.value = textarea.value.slice(0, start) + text + textarea.value.slice(end);
        textarea.selectionStart = textarea.selectionEnd = start + text.length;
        autoResizeTextarea();
    }

    function autoResizeTextarea() {
        els.messageInput.style.height = 'auto';
        els.messageInput.style.height = Math.min(els.messageInput.scrollHeight, 110) + 'px';
    }

    function escapeHtml(str) {
        return String(str ?? '').replace(/[&<>"']/g, s => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#39;',
        }[s]));
    }

    function renderTickHtml(status) {
        if (status === 'read') {
            return '<i class="fa-solid fa-check-double wa-tick wa-tick-read" title="Read"></i>';
        }
        if (status === 'delivered') {
            return '<i class="fa-solid fa-check-double wa-tick" title="Delivered"></i>';
        }
        return '<i class="fa-solid fa-check wa-tick" title="Sent"></i>';
    }

    function renderContacts() {
        const list = state.contacts || [];
        if (list.length === 0) {
            els.contactList.innerHTML = `
                <div class="text-center p-4 text-muted">
                    <i class="fa-regular fa-comments fs-2 mb-2 text-success opacity-75"></i>
                    <div class="fw-semibold text-dark small mb-1">${state.searchQuery ? 'No matching contacts' : 'No other chat users yet'}</div>
                    <div class="small mb-3">${state.searchQuery ? 'Try a different name, phone, or email.' : 'Add a team member or register a second user to start 1-to-1 chatting.'}</div>
                    ${!state.searchQuery ? '<button type="button" class="btn btn-sm btn-success rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#newChatUserModal"><i class="fa-solid fa-user-plus me-1"></i> Add Chat User</button>' : ''}
                </div>
            `;
            return;
        }

        els.contactList.innerHTML = list.map(contact => {
            const isActive = Number(contact.id) === Number(state.activePeerId);
            const hasUnread = Number(contact.unread_count) > 0;
            const last = contact.last_message;

            let previewHtml = '<span class="text-muted fst-italic">No messages yet &bull; Say hi!</span>';
            if (contact.is_typing) {
                previewHtml = 'typing...';
            } else if (last) {
                const tick = last.is_mine ? renderTickHtml(last.status) + ' ' : '';
                const text = last.deleted_for_everyone
                    ? '<i class="fa-solid fa-ban me-1 opacity-75"></i><i>This message was deleted</i>'
                    : escapeHtml(last.preview);
                previewHtml = `${tick}${text}`;
            }

            return `
                <div class="wa-contact-item ${isActive ? 'active' : ''} ${hasUnread ? 'has-unread' : ''}" data-contact-id="${contact.id}">
                    <div class="wa-avatar">
                        ${escapeHtml(contact.initials)}
                        ${contact.is_online ? '<span class="wa-online-dot" title="Online"></span>' : ''}
                    </div>
                    <div class="wa-contact-meta">
                        <div class="wa-contact-top">
                            <span class="wa-contact-name">${escapeHtml(contact.name)}</span>
                            <span class="wa-contact-time">${last ? escapeHtml(last.time_label) : ''}</span>
                        </div>
                        <div class="wa-contact-bottom">
                            <div class="wa-contact-preview ${contact.is_typing ? 'is-typing' : ''}">${previewHtml}</div>
                            ${hasUnread ? `<span class="wa-unread-pill">${contact.unread_count}</span>` : ''}
                        </div>
                    </div>
                </div>
            `;
        }).join('');

        els.contactList.querySelectorAll('.wa-contact-item').forEach(el => {
            el.addEventListener('click', () => {
                openConversation(Number(el.dataset.contactId));
            });
        });
    }

    function updateSidebarBadge(totalUnread) {
        if (!els.sidebarUnreadBadge) return;
        if (totalUnread > 0) {
            els.sidebarUnreadBadge.textContent = totalUnread;
            els.sidebarUnreadBadge.classList.remove('d-none');
        } else {
            els.sidebarUnreadBadge.classList.add('d-none');
        }
    }

    async function fetchContacts() {
        try {
            const q = encodeURIComponent(state.searchQuery.trim());
            const res = await fetch(`${urls.contacts}?q=${q}`, { headers: { 'Accept': 'application/json' } });
            if (!res.ok) return;
            const data = await res.json();
            if (data.status === 'success') {
                state.contacts = data.contacts || [];
                renderContacts();
                updateSidebarBadge(data.total_unread || 0);
            }
        } catch (err) {}
    }

    async function openConversation(peerId) {
        if (!peerId) return;
        state.activePeerId = peerId;
        state.lastRenderSignature = '';
        clearReply();
        clearAttachment();

        els.welcomePane.classList.add('d-none');
        els.threadView.classList.remove('d-none');
        els.shell.classList.add('mobile-thread-open');

        renderContacts();
        await fetchThread(true);
        els.messageInput.focus();
    }

    async function fetchThread(forceScrollBottom = false) {
        if (!state.activePeerId) return;
        try {
            const markRead = document.hidden ? 0 : 1;
            const res = await fetch(`${urls.threadBase}/${state.activePeerId}?mark_read=${markRead}`, {
                headers: { 'Accept': 'application/json' }
            });
            if (!res.ok) return;
            const data = await res.json();
            if (data.status !== 'success') return;

            state.activePeer = data.peer;
            state.messages = data.messages || [];
            renderPeerHeader();
            renderMessages(forceScrollBottom);
        } catch (err) {}
    }

    function renderPeerHeader() {
        const p = state.activePeer;
        if (!p) return;

        els.peerInitials.textContent = p.initials;
        els.peerOnlineDot.classList.toggle('d-none', !p.is_online);
        els.peerName.textContent = p.name;
        els.peerRole.textContent = p.role;
        els.peerStatus.textContent = p.status_text;
        els.peerStatus.className = 'wa-peer-status text-truncate'
            + (p.is_typing ? ' is-typing' : (p.is_online ? ' is-online' : ''));
    }

    function renderMessages(forceScrollBottom = false) {
        const msgs = state.messages || [];
        const sig = JSON.stringify(msgs.map(m => [m.id, m.status, m.deleted_for_everyone]));
        if (!forceScrollBottom && sig === state.lastRenderSignature) {
            return;
        }

        const area = els.messagesArea;
        const wasNearBottom = (area.scrollHeight - area.scrollTop - area.clientHeight) < 90;
        state.lastRenderSignature = sig;

        if (msgs.length === 0) {
            area.innerHTML = `
                <div class="m-auto text-center p-4">
                    <div class="badge bg-white text-secondary shadow-sm px-3 py-2 rounded-pill mb-2">
                        <i class="fa-solid fa-lock text-success me-1"></i> Private 1-to-1 CRM Chat
                    </div>
                    <p class="small text-muted mb-0">No messages yet. Say hello to start the conversation!</p>
                </div>
            `;
            return;
        }

        let html = '';
        let currentDateKey = '';

        msgs.forEach(msg => {
            if (msg.date_key !== currentDateKey) {
                currentDateKey = msg.date_key;
                html += `<div class="wa-date-divider">${escapeHtml(msg.date_label)}</div>`;
            }

            const rowClass = msg.is_mine ? 'mine' : 'theirs';
            let innerHtml = '';

            if (msg.deleted_for_everyone) {
                innerHtml = `<span class="wa-bubble-deleted"><i class="fa-solid fa-ban me-1"></i>This message was deleted</span>`;
            } else {
                const actionsHtml = `
                    <div class="wa-bubble-actions">
                        <button type="button" class="wa-bubble-action-btn" data-action="reply" data-msg-id="${msg.id}" title="Reply">
                            <i class="fa-solid fa-reply"></i>
                        </button>
                        <button type="button" class="wa-bubble-action-btn delete" data-action="delete" data-msg-id="${msg.id}" title="Delete">
                            <i class="fa-solid fa-trash-can"></i>
                        </button>
                    </div>
                `;

                let replyHtml = '';
                if (msg.reply_to) {
                    replyHtml = `
                        <div class="wa-reply-quote" data-jump-id="${msg.reply_to.id}">
                            <div class="wa-reply-quote-author">${escapeHtml(msg.reply_to.sender_name)}</div>
                            <div class="wa-reply-quote-text">${escapeHtml(msg.reply_to.preview)}</div>
                        </div>
                    `;
                }

                let attachHtml = '';
                if (msg.attachment) {
                    if (msg.attachment.is_image) {
                        attachHtml = `<img src="${escapeHtml(msg.attachment.url)}" alt="${escapeHtml(msg.attachment.name)}" class="wa-attachment-img" data-preview-url="${escapeHtml(msg.attachment.url)}" data-preview-name="${escapeHtml(msg.attachment.name)}">`;
                    } else {
                        attachHtml = `
                            <a href="${escapeHtml(msg.attachment.url)}" target="_blank" class="wa-attachment-file">
                                <i class="fa-solid fa-file-arrow-down fs-5 text-success"></i>
                                <div class="min-w-0">
                                    <div class="small fw-semibold text-truncate" style="max-width: 210px;">${escapeHtml(msg.attachment.name)}</div>
                                    <div class="text-muted" style="font-size: 0.7rem;">${escapeHtml(msg.attachment.size_label)}</div>
                                </div>
                            </a>
                        `;
                    }
                }

                const bodyHtml = msg.body ? `<span class="wa-bubble-text">${escapeHtml(msg.body)}</span>` : '';
                innerHtml = `${actionsHtml}${replyHtml}${attachHtml}${bodyHtml}`;
            }

            const tickHtml = msg.is_mine && !msg.deleted_for_everyone ? renderTickHtml(msg.status) : '';

            html += `
                <div class="wa-msg-row ${rowClass}" id="wa-msg-${msg.id}">
                    <div class="wa-bubble">
                        ${innerHtml}
                        <span class="wa-bubble-meta">
                            <span>${escapeHtml(msg.time_formatted)}</span>
                            ${tickHtml}
                        </span>
                    </div>
                </div>
            `;
        });

        area.innerHTML = html;

        area.querySelectorAll('[data-action="reply"]').forEach(btn => {
            btn.addEventListener('click', () => {
                const msg = state.messages.find(m => Number(m.id) === Number(btn.dataset.msgId));
                if (msg) setReplyTo(msg);
            });
        });

        area.querySelectorAll('[data-action="delete"]').forEach(btn => {
            btn.addEventListener('click', () => {
                const msg = state.messages.find(m => Number(m.id) === Number(btn.dataset.msgId));
                if (msg) promptDeleteMessage(msg);
            });
        });

        area.querySelectorAll('.wa-reply-quote').forEach(quote => {
            quote.addEventListener('click', () => {
                const target = document.getElementById(`wa-msg-${quote.dataset.jumpId}`);
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    target.classList.add('wa-highlight-flash');
                    setTimeout(() => target.classList.remove('wa-highlight-flash'), 1400);
                }
            });
        });

        area.querySelectorAll('.wa-attachment-img').forEach(img => {
            img.addEventListener('click', () => {
                Swal.fire({
                    title: img.dataset.previewName || 'Photo',
                    imageUrl: img.dataset.previewUrl,
                    imageAlt: img.dataset.previewName || 'Photo',
                    showCloseButton: true,
                    showConfirmButton: false,
                    width: 'auto',
                });
            });
        });

        if (forceScrollBottom || wasNearBottom) {
            area.scrollTop = area.scrollHeight;
        }
    }

    function setReplyTo(msg) {
        const senderName = msg.is_mine ? 'You' : (state.activePeer?.name || 'Contact');
        const preview = msg.body
            ? msg.body
            : (msg.attachment ? (msg.attachment.is_image ? '📷 Photo' : `📎 ${msg.attachment.name}`) : '');

        state.replyTo = { id: msg.id, senderName, preview };
        els.replyBannerName.textContent = `Replying to ${senderName}`;
        els.replyBannerText.textContent = preview;
        els.replyBanner.classList.remove('d-none');
        els.messageInput.focus();
    }

    function clearReply() {
        state.replyTo = null;
        els.replyBanner.classList.add('d-none');
    }

    function clearAttachment() {
        els.fileInput.value = '';
        els.attachmentBanner.classList.add('d-none');
    }

    async function promptDeleteMessage(msg) {
        if (msg.is_mine) {
            const result = await Swal.fire({
                title: 'Delete message?',
                icon: 'question',
                showDenyButton: true,
                showCancelButton: true,
                confirmButtonText: 'Delete for Everyone',
                denyButtonText: 'Delete for Me',
                confirmButtonColor: '#dc2626',
                denyButtonColor: '#059669',
            });
            if (result.isConfirmed) {
                await executeDeleteMessage(msg.id, 'everyone');
            } else if (result.isDenied) {
                await executeDeleteMessage(msg.id, 'me');
            }
        } else {
            const result = await Swal.fire({
                title: 'Delete message for you?',
                text: 'This message will be removed from your view only.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Delete for Me',
                confirmButtonColor: '#dc2626',
            });
            if (result.isConfirmed) {
                await executeDeleteMessage(msg.id, 'me');
            }
        }
    }

    async function executeDeleteMessage(messageId, mode) {
        const res = await fetch(`${urls.deleteBase}/${messageId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Content-Type': 'application/json',
                'Accept': 'application/json',
            },
            body: JSON.stringify({ mode }),
        });
        if (res.ok) {
            await fetchThread();
            await fetchContacts();
        }
    }

    async function sendTyping(isTyping) {
        if (!state.activePeerId || state.isTypingSent === isTyping) return;
        state.isTypingSent = isTyping;
        try {
            await fetch(`${urls.typingBase}/${state.activePeerId}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ is_typing: isTyping }),
            });
        } catch (err) {}
    }

    els.composerForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        if (!state.activePeerId || state.isSending) return;

        const text = els.messageInput.value.trim();
        const file = els.fileInput.files[0] || null;
        if (!text && !file) return;

        state.isSending = true;
        els.btnSendMsg.disabled = true;

        const formData = new FormData();
        if (text) formData.append('body', text);
        if (state.replyTo) formData.append('reply_to_id', state.replyTo.id);
        if (file) formData.append('attachment', file);

        try {
            const res = await fetch(`${urls.sendBase}/${state.activePeerId}`, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
                body: formData,
            });
            const data = await res.json();
            if (res.ok && data.status === 'success') {
                els.messageInput.value = '';
                autoResizeTextarea();
                clearReply();
                clearAttachment();
                state.isTypingSent = false;
                await fetchThread(true);
                await fetchContacts();
            } else {
                Swal.fire({ icon: 'error', title: 'Could not send', text: data.message || 'Please check your message or file.' });
            }
        } catch (err) {
            Swal.fire({ icon: 'error', title: 'Network Error', text: 'Failed to send message. Please try again.' });
        } finally {
            state.isSending = false;
            els.btnSendMsg.disabled = false;
            els.messageInput.focus();
        }
    });

    els.messageInput.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            els.composerForm.requestSubmit();
        }
    });

    els.messageInput.addEventListener('input', () => {
        autoResizeTextarea();
        sendTyping(true);
        clearTimeout(state.typingTimeout);
        state.typingTimeout = setTimeout(() => sendTyping(false), 2500);
    });

    els.btnAttachFile.addEventListener('click', () => els.fileInput.click());

    els.fileInput.addEventListener('change', () => {
        const file = els.fileInput.files[0];
        if (!file) {
            clearAttachment();
            return;
        }
        els.attachmentName.textContent = file.name;
        els.attachmentSize.textContent = file.size >= 1048576
            ? `(${(file.size / 1048576).toFixed(1)} MB)`
            : `(${Math.max(1, Math.round(file.size / 1024))} KB)`;
        els.attachmentBanner.classList.remove('d-none');
    });

    els.btnCancelReply.addEventListener('click', clearReply);
    els.btnCancelAttachment.addEventListener('click', clearAttachment);

    els.btnToggleEmoji.addEventListener('click', (e) => {
        e.stopPropagation();
        els.emojiPicker.classList.toggle('d-none');
    });

    document.addEventListener('click', (e) => {
        if (!els.emojiPicker.contains(e.target) && !els.btnToggleEmoji.contains(e.target)) {
            els.emojiPicker.classList.add('d-none');
        }
    });

    els.backBtn.addEventListener('click', () => {
        els.shell.classList.remove('mobile-thread-open');
    });

    els.contactSearch.addEventListener('input', () => {
        state.searchQuery = els.contactSearch.value;
        fetchContacts();
    });

    els.btnRefreshContacts.addEventListener('click', () => {
        fetchContacts();
        if (state.activePeerId) fetchThread();
    });

    els.btnPeerInfo.addEventListener('click', () => {
        if (!state.activePeer) return;
        const p = state.activePeer;
        Swal.fire({
            title: escapeHtml(p.name),
            html: `
                <div class="text-start small">
                    <div class="mb-2"><b>Role:</b> ${escapeHtml(p.role)}</div>
                    <div class="mb-2"><b>Phone:</b> ${escapeHtml(p.phone || 'Not provided')}</div>
                    <div class="mb-2"><b>Email:</b> ${escapeHtml(p.email || 'Not provided')}</div>
                    <div><b>Status:</b> ${escapeHtml(p.status_text)}</div>
                </div>
            `,
            confirmButtonColor: '#00a884',
        });
    });

    els.btnClearChat.addEventListener('click', async () => {
        if (!state.activePeerId) return;
        const result = await Swal.fire({
            title: 'Clear this chat?',
            text: 'All messages in this chat will be cleared from your view.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Clear Chat',
            confirmButtonColor: '#dc2626',
        });
        if (!result.isConfirmed) return;

        const res = await fetch(`${urls.clearBase}/${state.activePeerId}`, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
        });
        if (res.ok) {
            await fetchThread(true);
            await fetchContacts();
        }
    });

    els.newChatUserForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        els.btnCreateChatUser.disabled = true;
        const formData = new FormData(els.newChatUserForm);

        try {
            const res = await fetch(urls.createUser, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
                body: formData,
            });
            const data = await res.json();
            if (res.ok && data.status === 'success') {
                const modalEl = document.getElementById('newChatUserModal');
                bootstrap.Modal.getInstance(modalEl)?.hide();
                els.newChatUserForm.reset();
                await fetchContacts();
                if (data.user?.id) {
                    openConversation(Number(data.user.id));
                }
                Swal.fire({ icon: 'success', title: 'User Added!', text: data.message, confirmButtonColor: '#00a884' });
            } else {
                const firstErr = data.errors ? Object.values(data.errors)[0][0] : (data.message || 'Validation error');
                Swal.fire({ icon: 'error', title: 'Could not create user', text: firstErr });
            }
        } catch (err) {
            Swal.fire({ icon: 'error', title: 'Network Error', text: 'Failed to create user.' });
        } finally {
            els.btnCreateChatUser.disabled = false;
        }
    });

    document.addEventListener('visibilitychange', () => {
        if (!document.hidden) {
            fetchContacts();
            if (state.activePeerId) fetchThread();
        }
    });

    // Initial render + live polling
    renderContacts();
    if (state.activePeerId) {
        openConversation(state.activePeerId);
    }

    setInterval(() => {
        fetchContacts();
    }, 3200);

    setInterval(() => {
        if (state.activePeerId) {
            fetchThread();
        }
    }, 2200);
})();
</script>
@endpush
