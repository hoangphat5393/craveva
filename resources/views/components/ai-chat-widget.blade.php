<!-- Craveva AI Chatbot Floating Widget -->
<div id="ai-chat-widget-root" style="font-family: inherit;">
    <!-- Floating Trigger Button -->
    <button id="ai-chat-launcher" class="craveva-chat-button" type="button" aria-label="Mở Trợ Lý Craveva AI" title="Trợ Lý Doanh Nghiệp Craveva AI (24/7)">
        <div class="ai-launcher-inner">
            <span class="ai-sparkle">✨</span>
            <svg class="ai-chat-icon" viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
            </svg>
            <svg class="ai-close-icon" viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <line x1="18" y1="6" x2="6" y2="18"></line>
                <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
        </div>
        <span class="ai-badge-pulse">Craveva AI</span>
    </button>

    <!-- Chat Window Container -->
    <div id="ai-chat-window" class="ai-window-hidden" role="dialog" aria-modal="true" aria-labelledby="ai-chat-title">
        <!-- Header -->
        <div class="ai-chat-header">
            <div class="ai-header-info">
                <div class="ai-avatar">
                    🤖
                    <span class="ai-status-dot" title="Sẵn sàng hỗ trợ"></span>
                </div>
                <div>
                    <h3 id="ai-chat-title" class="ai-header-title">Craveva AI</h3>
                    <p class="ai-header-subtitle">Trợ Lý Quản Trị ERP (Gemini AI)</p>
                </div>
            </div>
            <div class="ai-header-actions">
                <button type="button" id="ai-chat-reset-btn" class="ai-action-btn" title="Làm mới phiên trò chuyện">
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"></path>
                        <path d="M3 3v5h5"></path>
                    </svg>
                </button>
                <button type="button" id="ai-chat-close-btn" class="ai-action-btn" title="Thu nhỏ">
                    <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Quick Prompts Chips -->
        <div class="ai-quick-chips">
            <span class="ai-chip" data-prompt="Quy trình tạo đơn mua (PO) và nhập kho (GRN) trong hệ thống như thế nào?">📦 Mua hàng & Nhập kho</span>
            <span class="ai-chip" data-prompt="Hướng dẫn duyệt đơn xin nghỉ phép và xuất bảng tính lương nhân sự?">👥 Nghỉ phép & Tính lương</span>
            <span class="ai-chip" data-prompt="Làm thế nào để chuyển đổi Lead thành Khách hàng và tạo Báo giá?">💼 Bán hàng & Báo giá</span>
            <span class="ai-chip" data-prompt="Xem báo cáo doanh thu, chi phí và công nợ khách hàng ở phân hệ nào?">📊 Doanh thu & Công nợ</span>
        </div>

        <!-- Message Body -->
        <div id="ai-chat-messages" class="ai-chat-body">
            <!-- Welcome Bot Message -->
            <div class="ai-msg ai-msg-bot">
                <div class="ai-msg-avatar">🤖</div>
                <div class="ai-msg-bubble">
                    <p>Xin chào! Tôi là <strong>Craveva AI</strong> — Trợ lý điều hành & Quản trị ERP thông minh của hệ thống Craveva 💼.</p>
                    <p>Tôi có thể hỗ trợ anh/chị tra cứu quy trình, hướng dẫn thao tác trên các phân hệ <strong>Nhân sự, Bán hàng, Mua hàng, Kho vận, Sản xuất và Kế toán</strong>. Hãy đặt câu hỏi hoặc chọn gợi ý bên trên nhé!</p>
                </div>
            </div>
        </div>

        <!-- Typing Indicator -->
        <div id="ai-chat-typing" class="ai-typing-indicator ai-typing-hidden">
            <div class="ai-msg-avatar">🤖</div>
            <div class="ai-typing-bubble">
                <span class="ai-dot"></span>
                <span class="ai-dot"></span>
                <span class="ai-dot"></span>
                <span class="ai-typing-text">Craveva AI đang soạn câu trả lời...</span>
            </div>
        </div>

        <!-- Footer / Input Box -->
        <form id="ai-chat-form" class="ai-chat-footer" autocomplete="off">
            <div class="ai-input-wrap">
                <textarea id="ai-chat-input" rows="1" placeholder="Nhập câu hỏi hoặc yêu cầu nghiệp vụ... (Enter để gửi)" required></textarea>
                <button type="submit" id="ai-chat-send-btn" aria-label="Gửi tin nhắn" disabled>
                    <svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor">
                        <path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"></path>
                    </svg>
                </button>
            </div>
            <div class="ai-footer-note">
                Trợ lý AI hỗ trợ vận hành ERP • Vui lòng kiểm tra đối chiếu số liệu chứng từ thực tế
            </div>
        </form>
    </div>
</div>

<style>
/* Scoped styles for Craveva AI Chatbot */
#ai-chat-widget-root {
    position: fixed;
    bottom: 24px;
    right: 24px;
    z-index: 99999;
}

#ai-chat-launcher {
    display: flex;
    align-items: center;
    gap: 8px;
    background: linear-gradient(135deg, #1d4ed8 0%, #0f172a 100%);
    color: #ffffff;
    border: none;
    border-radius: 9999px;
    padding: 10px 18px 10px 14px;
    cursor: pointer;
    box-shadow: 0 10px 25px -5px rgba(29, 78, 216, 0.4), 0 8px 10px -6px rgba(15, 23, 42, 0.3);
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    outline: none;
}

#ai-chat-launcher:hover {
    transform: translateY(-2px) scale(1.03);
    box-shadow: 0 14px 28px -4px rgba(29, 78, 216, 0.5), 0 10px 12px -5px rgba(15, 23, 42, 0.35);
}

.ai-launcher-inner {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 32px;
    height: 32px;
}

.ai-sparkle {
    position: absolute;
    top: -6px;
    right: -6px;
    font-size: 13px;
    animation: ai-twinkle 2s infinite ease-in-out;
}

@keyframes ai-twinkle {
    0%, 100% { opacity: 0.3; transform: scale(0.8); }
    50% { opacity: 1; transform: scale(1.2); }
}

#ai-chat-launcher .ai-close-icon {
    display: none;
}

#ai-chat-launcher.is-active .ai-chat-icon {
    display: none;
}

#ai-chat-launcher.is-active .ai-close-icon {
    display: block;
}

.ai-badge-pulse {
    font-size: 14px;
    font-weight: 600;
    letter-spacing: 0.3px;
}

/* Chat Window */
#ai-chat-window {
    position: fixed;
    bottom: 88px;
    right: 24px;
    width: 390px;
    max-width: calc(100vw - 32px);
    height: 560px;
    max-height: calc(100vh - 120px);
    background: #ffffff;
    border-radius: 20px;
    box-shadow: 0 20px 40px -15px rgba(15, 23, 42, 0.25), 0 0 0 1px rgba(226, 232, 240, 0.8);
    display: flex;
    flex-direction: column;
    overflow: hidden;
    z-index: 99999;
    transition: opacity 0.25s cubic-bezier(0.16, 1, 0.3, 1), transform 0.25s cubic-bezier(0.16, 1, 0.3, 1), visibility 0.25s;
    transform-origin: bottom right;
}

#ai-chat-window.ai-window-hidden {
    opacity: 0;
    visibility: hidden;
    pointer-events: none;
    transform: scale(0.92) translateY(20px);
}

#ai-chat-window.ai-window-visible {
    opacity: 1;
    visibility: visible;
    pointer-events: auto;
    transform: scale(1) translateY(0);
}

/* Header */
.ai-chat-header {
    background: linear-gradient(135deg, #1e3a8a 0%, #0f172a 100%);
    color: #ffffff;
    padding: 14px 18px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.15);
}

.ai-header-info {
    display: flex;
    align-items: center;
    gap: 12px;
}

.ai-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.15);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    position: relative;
    border: 1.5px solid rgba(255, 255, 255, 0.3);
}

.ai-status-dot {
    position: absolute;
    bottom: 0;
    right: 0;
    width: 11px;
    height: 11px;
    background: #10b981;
    border: 2px solid #0f172a;
    border-radius: 50%;
}

.ai-header-title {
    margin: 0;
    font-size: 15px;
    font-weight: 700;
    color: #ffffff;
    line-height: 1.2;
}

.ai-header-subtitle {
    margin: 2px 0 0;
    font-size: 11.5px;
    color: #93c5fd;
    line-height: 1.2;
}

.ai-header-actions {
    display: flex;
    align-items: center;
    gap: 6px;
}

.ai-action-btn {
    background: rgba(255, 255, 255, 0.1);
    border: none;
    color: #ffffff;
    width: 32px;
    height: 32px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: background 0.2s;
    outline: none;
}

.ai-action-btn:hover {
    background: rgba(255, 255, 255, 0.25);
}

/* Quick Prompts Chips */
.ai-quick-chips {
    padding: 10px 14px 6px;
    background: #f8fafc;
    border-bottom: 1px solid #f1f5f9;
    display: flex;
    gap: 6px;
    overflow-x: auto;
    white-space: nowrap;
    scrollbar-width: none;
}

.ai-quick-chips::-webkit-scrollbar {
    display: none;
}

.ai-chip {
    display: inline-block;
    background: #ffffff;
    color: #1e3a8a;
    font-size: 12px;
    font-weight: 500;
    padding: 5px 11px;
    border-radius: 9999px;
    border: 1px solid #cbd5e1;
    cursor: pointer;
    transition: all 0.2s;
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
}

.ai-chip:hover {
    background: #eff6ff;
    border-color: #3b82f6;
    color: #1d4ed8;
    transform: translateY(-1px);
}

/* Chat Body */
.ai-chat-body {
    flex: 1;
    padding: 16px;
    overflow-y: auto;
    background: #f8fafc;
    display: flex;
    flex-direction: column;
    gap: 14px;
}

.ai-msg {
    display: flex;
    gap: 10px;
    max-width: 88%;
}

.ai-msg-bot {
    align-self: flex-start;
}

.ai-msg-user {
    align-self: flex-end;
    flex-direction: row-reverse;
}

.ai-msg-avatar {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    background: #e2e8f0;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    flex-shrink: 0;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
}

.ai-msg-bot .ai-msg-avatar {
    background: #eff6ff;
    color: #1d4ed8;
}

.ai-msg-user .ai-msg-avatar {
    background: #1e3a8a;
    color: #ffffff;
}

.ai-msg-bubble {
    padding: 10px 14px;
    border-radius: 14px;
    font-size: 13.5px;
    line-height: 1.5;
    word-break: break-word;
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
}

.ai-msg-bot .ai-msg-bubble {
    background: #ffffff;
    color: #1e293b;
    border-top-left-radius: 4px;
    border: 1px solid #e2e8f0;
}

.ai-msg-user .ai-msg-bubble {
    background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 100%);
    color: #ffffff;
    border-top-right-radius: 4px;
}

.ai-msg-bubble p {
    margin: 0 0 6px;
}

.ai-msg-bubble p:last-child {
    margin-bottom: 0;
}

.ai-msg-bubble ul, .ai-msg-bubble ol {
    margin: 4px 0 6px 18px;
    padding: 0;
}

.ai-msg-bubble li {
    margin-bottom: 3px;
}

.ai-msg-bubble strong {
    font-weight: 600;
}

/* Typing Indicator */
.ai-typing-indicator {
    display: flex;
    gap: 10px;
    padding: 0 16px 10px;
    background: #f8fafc;
    align-self: flex-start;
}

.ai-typing-hidden {
    display: none !important;
}

.ai-typing-bubble {
    display: flex;
    align-items: center;
    gap: 5px;
    background: #ffffff;
    padding: 8px 14px;
    border-radius: 14px;
    border-top-left-radius: 4px;
    border: 1px solid #e2e8f0;
}

.ai-dot {
    width: 6px;
    height: 6px;
    background: #3b82f6;
    border-radius: 50%;
    animation: ai-bounce 1.4s infinite ease-in-out;
}

.ai-dot:nth-child(2) { animation-delay: 0.2s; }
.ai-dot:nth-child(3) { animation-delay: 0.4s; }

@keyframes ai-bounce {
    0%, 80%, 100% { transform: translateY(0); }
    40% { transform: translateY(-6px); }
}

.ai-typing-text {
    font-size: 11.5px;
    color: #64748b;
    margin-left: 6px;
}

/* Footer / Input */
.ai-chat-footer {
    padding: 10px 14px 8px;
    background: #ffffff;
    border-top: 1px solid #e2e8f0;
}

.ai-input-wrap {
    display: flex;
    align-items: flex-end;
    gap: 8px;
    background: #f1f5f9;
    border: 1px solid #cbd5e1;
    border-radius: 12px;
    padding: 6px 8px 6px 12px;
    transition: border 0.2s, background 0.2s;
}

.ai-input-wrap:focus-within {
    border-color: #2563eb;
    background: #ffffff;
    box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.15);
}

#ai-chat-input {
    flex: 1;
    border: none;
    background: transparent;
    font-size: 13.5px;
    color: #0f172a;
    resize: none;
    outline: none;
    line-height: 1.4;
    max-height: 90px;
    padding: 4px 0;
    font-family: inherit;
}

#ai-chat-send-btn {
    background: #2563eb;
    border: none;
    color: #ffffff;
    width: 32px;
    height: 32px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.2s;
    outline: none;
    flex-shrink: 0;
}

#ai-chat-send-btn:disabled {
    background: #94a3b8;
    cursor: not-allowed;
    opacity: 0.6;
}

#ai-chat-send-btn:not(:disabled):hover {
    background: #1d4ed8;
    transform: scale(1.05);
}

.ai-footer-note {
    font-size: 10.5px;
    color: #94a3b8;
    text-align: center;
    margin-top: 6px;
    line-height: 1.2;
}

@media (max-width: 480px) {
    #ai-chat-window {
        bottom: 80px;
        right: 12px;
        left: 12px;
        width: auto;
        height: 500px;
    }
}
</style>

<script>
(function() {
    // Keys for LocalStorage
    const STORAGE_KEY_MESSAGES = 'craveva_ai_chat_messages';
    const STORAGE_KEY_IS_OPEN = 'craveva_ai_chat_open';
    const STORAGE_KEY_TIMESTAMP = 'craveva_ai_chat_time';
    const STORAGE_TTL = 2 * 60 * 60 * 1000; // 2 giờ không chat thì tự reset

    // DOM Elements
    const launcher = document.getElementById('ai-chat-launcher');
    const chatWindow = document.getElementById('ai-chat-window');
    const closeBtn = document.getElementById('ai-chat-close-btn');
    const resetBtn = document.getElementById('ai-chat-reset-btn');
    const chatForm = document.getElementById('ai-chat-form');
    const chatInput = document.getElementById('ai-chat-input');
    const sendBtn = document.getElementById('ai-chat-send-btn');
    const messagesContainer = document.getElementById('ai-chat-messages');
    const typingIndicator = document.getElementById('ai-chat-typing');

    // Default welcome message
    const initialWelcomeHtml = `
        <div class="ai-msg ai-msg-bot">
            <div class="ai-msg-avatar">🤖</div>
            <div class="ai-msg-bubble">
                <p>Xin chào! Tôi là <strong>Craveva AI</strong> — Trợ lý điều hành & Quản trị ERP thông minh của hệ thống Craveva 💼.</p>
                <p>Tôi có thể hỗ trợ anh/chị tra cứu quy trình, hướng dẫn thao tác trên các phân hệ <strong>Nhân sự, Bán hàng, Mua hàng, Kho vận, Sản xuất và Kế toán</strong>. Hãy đặt câu hỏi hoặc chọn gợi ý bên trên nhé!</p>
            </div>
        </div>
    `;

    // Initialize State from LocalStorage
    function initChatState() {
        const lastActivity = localStorage.getItem(STORAGE_KEY_TIMESTAMP);
        const now = Date.now();

        // Kiểm tra hết hạn TTL (2 tiếng)
        if (lastActivity && (now - parseInt(lastActivity, 10)) > STORAGE_TTL) {
            clearClientStorage();
        } else {
            loadMessagesFromStorage();
        }

        // Khôi phục trạng thái mở/đóng
        const isOpen = localStorage.getItem(STORAGE_KEY_IS_OPEN) === 'true';
        if (isOpen) {
            openChatWindow();
        }
    }

    // Toggle Chat Window
    function openChatWindow() {
        chatWindow.classList.remove('ai-window-hidden');
        chatWindow.classList.add('ai-window-visible');
        launcher.classList.add('is-active');
        localStorage.setItem(STORAGE_KEY_IS_OPEN, 'true');
        scrollToBottom();
        setTimeout(() => chatInput.focus(), 250);
    }

    function closeChatWindow() {
        chatWindow.classList.remove('ai-window-visible');
        chatWindow.classList.add('ai-window-hidden');
        launcher.classList.remove('is-active');
        localStorage.setItem(STORAGE_KEY_IS_OPEN, 'false');
    }

    function toggleChatWindow() {
        if (chatWindow.classList.contains('ai-window-visible')) {
            closeChatWindow();
        } else {
            openChatWindow();
        }
    }

    // Storage Management
    function getStoredMessages() {
        try {
            const raw = localStorage.getItem(STORAGE_KEY_MESSAGES);
            return raw ? JSON.parse(raw) : [];
        } catch(e) {
            return [];
        }
    }

    function saveStoredMessages(messages) {
        try {
            localStorage.setItem(STORAGE_KEY_MESSAGES, JSON.stringify(messages));
            localStorage.setItem(STORAGE_KEY_TIMESTAMP, Date.now().toString());
        } catch(e) {}
    }

    function clearClientStorage() {
        localStorage.removeItem(STORAGE_KEY_MESSAGES);
        localStorage.removeItem(STORAGE_KEY_TIMESTAMP);
        messagesContainer.innerHTML = initialWelcomeHtml;
    }

    // Render Messages from Storage
    function loadMessagesFromStorage() {
        const messages = getStoredMessages();
        if (messages.length === 0) {
            messagesContainer.innerHTML = initialWelcomeHtml;
            return;
        }

        let html = initialWelcomeHtml;
        messages.forEach(msg => {
            if (msg.sender === 'user') {
                html += createMessageHtml('user', escapeHtml(msg.text));
            } else {
                html += createMessageHtml('bot', parseMarkdown(msg.text));
            }
        });

        messagesContainer.innerHTML = html;
        scrollToBottom();
    }

    // Helper: Create Message HTML
    function createMessageHtml(sender, contentHtml) {
        const isBot = sender === 'bot';
        const avatar = isBot ? '🤖' : '👤';
        const msgClass = isBot ? 'ai-msg-bot' : 'ai-msg-user';

        return `
            <div class="ai-msg ${msgClass}">
                <div class="ai-msg-avatar">${avatar}</div>
                <div class="ai-msg-bubble">${contentHtml}</div>
            </div>
        `;
    }

    // Scroll to bottom of message list
    function scrollToBottom() {
        setTimeout(() => {
            messagesContainer.scrollTop = messagesContainer.scrollHeight;
        }, 50);
    }

    // Simple Markdown Parser for Assistant Responses
    function parseMarkdown(text) {
        if (!text) return '';
        let escaped = escapeHtml(text);

        // Bold: **text**
        escaped = escaped.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>');

        // Italic: *text*
        escaped = escaped.replace(/\*(.*?)\*/g, '<em>$1</em>');

        // Lists: lines starting with "- " or "* "
        const lines = escaped.split('\n');
        let inList = false;
        let result = [];

        lines.forEach(line => {
            const trimmed = line.trim();
            if (trimmed.startsWith('- ') || trimmed.startsWith('* ')) {
                if (!inList) {
                    result.push('<ul>');
                    inList = true;
                }
                result.push(`<li>${trimmed.substring(2)}</li>`);
            } else {
                if (inList) {
                    result.push('</ul>');
                    inList = false;
                }
                if (trimmed.length > 0) {
                    result.push(`<p>${line}</p>`);
                }
            }
        });

        if (inList) {
            result.push('</ul>');
        }

        return result.join('');
    }

    function escapeHtml(string) {
        const entityMap = {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#39;'
        };
        return String(string).replace(/[&<>"']/g, s => entityMap[s]);
    }

    // Send User Message
    async function sendMessage(text) {
        const trimmed = text.trim();
        if (!trimmed) return;

        // 1. Thêm tin nhắn của User vào DOM
        messagesContainer.insertAdjacentHTML('beforeend', createMessageHtml('user', escapeHtml(trimmed)));
        scrollToBottom();

        // 2. Lưu tin nhắn User vào Storage
        const messages = getStoredMessages();
        messages.push({ sender: 'user', text: trimmed });
        saveStoredMessages(messages);

        // 3. Clear Input
        chatInput.value = '';
        chatInput.style.height = 'auto';
        sendBtn.disabled = true;

        // 4. Hiển thị Typing Indicator
        typingIndicator.classList.remove('ai-typing-hidden');
        scrollToBottom();

        // 5. Gửi API Request
        try {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            const response = await fetch('/ai-chat', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken || ''
                },
                body: JSON.stringify({ message: trimmed })
            });

            const data = await response.json();

            // Ẩn typing indicator
            typingIndicator.classList.add('ai-typing-hidden');

            if (response.ok && data.status === 'success') {
                const reply = data.reply;
                messagesContainer.insertAdjacentHTML('beforeend', createMessageHtml('bot', parseMarkdown(reply)));
                messages.push({ sender: 'bot', text: reply });
                saveStoredMessages(messages);
            } else {
                const errorMsg = data.message || 'Hệ thống AI đang bận hoặc cần thiết lập API key, vui lòng thử lại sau!';
                messagesContainer.insertAdjacentHTML('beforeend', createMessageHtml('bot', `<p style="color: #ef4444;">⚠️ ${escapeHtml(errorMsg)}</p>`));
            }
        } catch (err) {
            typingIndicator.classList.add('ai-typing-hidden');
            messagesContainer.insertAdjacentHTML('beforeend', createMessageHtml('bot', '<p style="color: #ef4444;">⚠️ Lỗi kết nối mạng hoặc phiên làm việc đã hết hạn. Vui lòng tải lại trang!</p>'));
        }

        scrollToBottom();
    }

    // Reset Conversation
    async function resetChat() {
        if (!confirm('Bạn có chắc chắn muốn xóa lịch sử trò chuyện này không?')) {
            return;
        }

        clearClientStorage();
        closeChatWindow();

        try {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            await fetch('/ai-chat/reset', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken || ''
                }
            });
        } catch(e) {}
    }

    // Event Listeners
    launcher.addEventListener('click', toggleChatWindow);
    closeBtn.addEventListener('click', closeChatWindow);
    resetBtn.addEventListener('click', resetChat);

    // Click handler for external toggles (e.g. sidebar menu "Trợ lý")
    document.addEventListener('click', function(e) {
        const toggleEl = e.target.closest('.js-ai-assistant-widget-toggle');
        if (toggleEl) {
            e.preventDefault();
            toggleChatWindow();
        }
    });

    // Auto resize input & validate send button
    chatInput.addEventListener('input', function() {
        this.style.height = 'auto';
        this.style.height = (this.scrollHeight) + 'px';
        sendBtn.disabled = this.value.trim().length === 0;
    });

    // Enter to Send (Shift+Enter for new line)
    chatInput.addEventListener('keydown', function(e) {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            if (this.value.trim().length > 0) {
                sendMessage(this.value);
            }
        }
    });

    // Form submit
    chatForm.addEventListener('submit', function(e) {
        e.preventDefault();
        sendMessage(chatInput.value);
    });

    // Quick Chips click
    document.querySelectorAll('.ai-chip').forEach(chip => {
        chip.addEventListener('click', function() {
            const prompt = this.getAttribute('data-prompt');
            if (prompt) {
                chatInput.value = prompt;
                chatInput.style.height = 'auto';
                sendBtn.disabled = false;
                sendMessage(prompt);
            }
        });
    });

    // Multi-tab Sync via storage event
    window.addEventListener('storage', function(e) {
        if (e.key === STORAGE_KEY_MESSAGES) {
            loadMessagesFromStorage();
        }
        if (e.key === STORAGE_KEY_IS_OPEN) {
            if (e.newValue === 'true') {
                openChatWindow();
            } else {
                closeChatWindow();
            }
        }
    });

    // Initialize on DOM ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initChatState);
    } else {
        initChatState();
    }

    // Expose toggle helper globally
    window.toggleCravevaAiChat = toggleChatWindow;
})();
</script>
