<!-- Floating Chat Trigger Button -->
<button type="button" class="help-chat-trigger" id="helpChatTrigger" title="Need Help? Chat with Karyana AI Assistant" aria-label="Open Help Chat">
    <i class="fa-solid fa-headset" id="chatTriggerIcon"></i>
    <span class="help-chat-badge-pulse" id="chatPulseBadge"></span>
</button>

<!-- Chat Window Modal -->
<div class="help-chat-window d-none" id="helpChatWindow" role="dialog" aria-labelledby="chatBotTitle" aria-modal="true">
    <div class="help-chat-header">
        <div class="d-flex align-items-center gap-2">
            <div class="chat-bot-avatar">
                <i class="fa-solid fa-robot"></i>
            </div>
            <div>
                <div class="fw-bold fs-6 lh-1" id="chatBotTitle">Karyana AI Support 🤖</div>
                <small class="text-white-50 d-flex align-items-center gap-1 mt-1 font-monospace" style="font-size: 0.7rem;">
                    <span class="chat-online-dot"></span> Online &bull; Mahajan CRM
                </small>
            </div>
        </div>
        <div class="d-flex align-items-center gap-1">
            <button type="button" class="chat-action-btn" id="btnChatClear" title="Clear Chat History">
                <i class="fa-solid fa-trash-can"></i>
            </button>
            <button type="button" class="chat-action-btn" id="btnChatClose" title="Close Chat">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
    </div>

    <div class="chat-chips-tray" id="chatChipsTray">
        <button type="button" class="chat-chip-pill" onclick="sendQuickChatMessage('What are today\'s counter sales?')">
            🌾 Today's Sales?
        </button>
        <button type="button" class="chat-chip-pill" onclick="sendQuickChatMessage('What is the total customer khata credit balance?')">
            📒 Total Khata Credit?
        </button>
        <button type="button" class="chat-chip-pill" onclick="sendQuickChatMessage('How do I scan Aadhaar with live camera?')">
            📷 Aadhaar Camera KYC?
        </button>
        <button type="button" class="chat-chip-pill" onclick="sendQuickChatMessage('How do I add a new customer?')">
            ➕ Add Customer?
        </button>
        <button type="button" class="chat-chip-pill" onclick="sendQuickChatMessage('What is the ration stock inventory status?')">
            ⚠️ Low Stock Alert?
        </button>
        <button type="button" class="chat-chip-pill" onclick="sendQuickChatMessage('Show me the staff and delivery team')">
            👔 Staff Team?
        </button>
    </div>

    <div class="help-chat-body" id="helpChatBody">
        <div class="chat-msg-row bot">
            <div class="chat-bubble-content">
                Hello! 🙏 I am your <b>Mahajan Karyana Store CRM</b> AI Assistant.<br><br>
                Feel free to ask me anything about <b>today's counter sales, customer credit balances, ration stock levels, live Aadhaar scanning,</b> or any store management features!
                <span class="chat-bubble-time">Just now</span>
            </div>
        </div>

        <div class="chat-msg-row bot d-none" id="chatTypingIndicator">
            <div class="chat-typing-dots">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </div>

    <form class="help-chat-footer" id="helpChatForm" onsubmit="handleChatSubmit(event)">
        <input type="text" class="help-chat-input" id="helpChatInput"
               placeholder="Ask a question... e.g. 'What are today\'s sales?'" autocomplete="off" maxlength="300" required>
        <button type="submit" class="help-chat-send-btn" id="btnChatSend" title="Send Message">
            <i class="fa-solid fa-paper-plane"></i>
        </button>
    </form>
</div>

<script>
(function() {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const trigger = document.getElementById('helpChatTrigger');
    const windowEl = document.getElementById('helpChatWindow');
    const closeBtn = document.getElementById('btnChatClose');
    const clearBtn = document.getElementById('btnChatClear');
    const chatBody = document.getElementById('helpChatBody');
    const chatInput = document.getElementById('helpChatInput');
    const typingIndicator = document.getElementById('chatTypingIndicator');
    const chipsTray = document.getElementById('chatChipsTray');
    const icon = document.getElementById('chatTriggerIcon');
    let isHistoryLoaded = false;

    if (trigger && windowEl) {
        trigger.addEventListener('click', function() {
            const isHidden = windowEl.classList.contains('d-none');
            if (isHidden) {
                windowEl.classList.remove('d-none');
                icon.classList.replace('fa-headset', 'fa-chevron-down');
                chatInput.focus();
                scrollChatToBottom();
                if (!isHistoryLoaded) {
                    loadChatHistory();
                }
            } else {
                windowEl.classList.add('d-none');
                icon.classList.replace('fa-chevron-down', 'fa-headset');
            }
        });
    }

    if (closeBtn && windowEl) {
        closeBtn.addEventListener('click', function() {
            windowEl.classList.add('d-none');
            if (icon) icon.classList.replace('fa-chevron-down', 'fa-headset');
        });
    }

    if (clearBtn) {
        clearBtn.addEventListener('click', function() {
            if (confirm('Are you sure you want to clear your chat history?')) {
                fetch('{{ route('chat.clear') }}', {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrfToken }
                })
                .then(res => res.json())
                .then(() => {
                    chatBody.innerHTML = `
                        <div class="chat-msg-row bot">
                            <div class="chat-bubble-content">
                                Chat history has been cleared! How may I assist you today?
                                <span class="chat-bubble-time">Just now</span>
                            </div>
                        </div>
                        <div class="chat-msg-row bot d-none" id="chatTypingIndicator">
                            <div class="chat-typing-dots">
                                <span></span>
                                <span></span>
                                <span></span>
                            </div>
                        </div>
                    `;
                })
                .catch(() => {});
            }
        });
    }

    function loadChatHistory() {
        isHistoryLoaded = true;
        fetch('{{ route('chat.history') }}')
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success' && data.history && data.history.length > 0) {
                    chatBody.innerHTML = '';
                    data.history.forEach(item => {
                        appendMessageBubble(item.sender, item.message, item.time_formatted);
                    });
                    chatBody.appendChild(typingIndicator);
                    scrollChatToBottom();
                }
            })
            .catch(() => {});
    }

    window.handleChatSubmit = function(e) {
        if (e) e.preventDefault();
        const text = chatInput.value.trim();
        if (!text) return;

        chatInput.value = '';
        executeSendMessage(text);
    };

    window.sendQuickChatMessage = function(promptText) {
        executeSendMessage(promptText);
    };

    function executeSendMessage(messageText) {
        const timeNow = new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
        appendMessageBubble('user', escapeHtml(messageText), timeNow);
        scrollChatToBottom();

        if (typingIndicator) {
            chatBody.appendChild(typingIndicator);
            typingIndicator.classList.remove('d-none');
            scrollChatToBottom();
        }

        const formData = new FormData();
        formData.append('message', messageText);

        fetch('{{ route('chat.send') }}', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrfToken },
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (typingIndicator) typingIndicator.classList.add('d-none');

            if (data.status === 'success') {
                appendMessageBubble('bot', data.reply, data.timestamp || timeNow);

                if (data.quick_replies && data.quick_replies.length > 0 && chipsTray) {
                    chipsTray.innerHTML = '';
                    data.quick_replies.forEach(chip => {
                        const btn = document.createElement('button');
                        btn.type = 'button';
                        btn.className = 'chat-chip-pill';
                        btn.innerText = chip;
                        btn.onclick = function() { executeSendMessage(chip); };
                        chipsTray.appendChild(btn);
                    });
                }
            } else {
                appendMessageBubble('bot', 'Sorry, an error occurred: ' + (data.message || 'Please try again.'), timeNow);
            }
            scrollChatToBottom();
        })
        .catch(() => {
            if (typingIndicator) typingIndicator.classList.add('d-none');
            appendMessageBubble('bot', 'Network connection error. Please try again shortly.', timeNow);
            scrollChatToBottom();
        });
    }

    function appendMessageBubble(sender, htmlContent, timeStr) {
        const row = document.createElement('div');
        row.className = 'chat-msg-row ' + sender;

        const bubble = document.createElement('div');
        bubble.className = 'chat-bubble-content';
        bubble.innerHTML = htmlContent;

        const timeSpan = document.createElement('span');
        timeSpan.className = 'chat-bubble-time';
        timeSpan.innerText = timeStr || 'Just now';
        bubble.appendChild(timeSpan);

        row.appendChild(bubble);

        if (typingIndicator && typingIndicator.parentNode === chatBody) {
            chatBody.insertBefore(row, typingIndicator);
        } else {
            chatBody.appendChild(row);
        }
    }

    function scrollChatToBottom() {
        setTimeout(() => {
            chatBody.scrollTop = chatBody.scrollHeight;
        }, 50);
    }

    function escapeHtml(string) {
        return String(string).replace(/[&<>"'`=\/]/g, function (s) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#39;',
                '/': '&#x2F;',
                '`': '&#x60;',
                '=': '&#x3D;'
            }[s];
        });
    }
})();
</script>
