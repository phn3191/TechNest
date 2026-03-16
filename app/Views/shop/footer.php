

<button class="chat-widget-btn" onclick="toggleChat()" title="Chat với TechNest">
    <svg viewBox="0 0 24 24"><path d="M20 2H4c-1.1 0-2 .9-2 2v18l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm0 14H6l-2 2V4h16v12z"/></svg>
</button>

<div class="chat-box-container" id="chatBox">
    <div class="chat-header">
        <div class="header-title">
            <img src="upload/1.png"></img>
        </div>
        <div class="header-controls">
            <span onclick="clearHistory()" title="Xóa lịch sử">🗑️</span>
            <span onclick="toggleChat()" title="Đóng">✕</span>
        </div>
    </div>

    <div class="chat-body" id="chatBody">
        </div>

    <div class="chat-footer">
        <input type="text" id="chatInput" placeholder="Bạn cần tìm linh kiện gì..." onkeypress="handleEnter(event)">
        <button class="send-btn" onclick="sendMsg()">
            <svg style="width:20px;height:20px;fill:currentColor;margin-left:2px" viewBox="0 0 24 24"><path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/></svg>
        </button>
    </div>
</div>
<footer class="bg-[#1A1A1A] text-neutral mt-10">
                <div class="w-full max-w-7xl px-4 sm:px-8 lg:px-10 mx-auto py-12">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                        <div>
                            <div class="flex items-center gap-3 mb-4">
                                <div class="w-[200px] text-primary justify-center flex items-center">
                  <img src="upload/1.png"></img>
                </div>
                               
                            </div>
                            <p class="text-sm text-neutral/70">Cửa hàng cung cấp linh kiện và phụ kiện PC hiệu suất cao.</p>
                        </div>
                        <div>
                            <h3 class="font-bold text-white mb-4">Liên kết nhanh</h3>
                            <ul class="space-y-2">
                                <li><a class="text-sm text-neutral/70 hover:text-primary" href="#">Về chúng tôi</a></li>
                                <li><a class="text-sm text-neutral/70 hover:text-primary" href="#">Liên hệ</a></li>
                                <li><a class="text-sm text-neutral/70 hover:text-primary" href="#">Blog</a></li>
                                <li><a class="text-sm text-neutral/70 hover:text-primary" href="#">Công việc</a></li>
                            </ul>
                        </div>
                        <div>
                            <h3 class="font-bold text-white mb-4">Dịch vụ khách hàng</h3>
                            <ul class="space-y-2">
                                <li><a class="text-sm text-neutral/70 hover:text-primary" href="#">FAQs</a></li>
                                <li><a class="text-sm text-neutral/70 hover:text-primary" href="#"> Chính sách bán hàng</a>
                                </li>
                                <li><a class="text-sm text-neutral/70 hover:text-primary" href="#">Chính sách đổi trả &amp;
                                        Refunds</a></li>
                                <li><a class="text-sm text-neutral/70 hover:text-primary" href="#">Bảo mật</a>
                                </li>
                            </ul>
                        </div>
                        <div>
                            <h3 class="font-bold text-white mb-4"> Theo dõi</h3>
                            <div class="flex gap-4">
                                <a class="text-neutral/70 hover:text-primary" href="#"><svg aria-hidden="true"
                                        class="h-6 w-6" fill="currentColor" viewbox="0 0 24 24">
                                        <path
                                            d="M8.29 20.251c7.547 0 11.675-6.253 11.675-11.675 0-.178 0-.355-.012-.53A8.348 8.348 0 0022 5.92a8.19 8.19 0 01-2.357.646 4.118 4.118 0 001.804-2.27 8.224 8.224 0 01-2.605.996 4.107 4.107 0 00-6.993 3.743 11.65 11.65 0 01-8.457-4.287 4.106 4.106 0 001.27 5.477A4.072 4.072 0 012.8 9.71v.052a4.105 4.105 0 003.292 4.022 4.095 4.095 0 01-1.853.07 4.108 4.108 0 003.834 2.85A8.233 8.233 0 012 18.407a11.616 11.616 0 006.29 1.84">
                                        </path>
                                    </svg></a>
                                <a class="text-neutral/70 hover:text-primary" href="#"><svg aria-hidden="true"
                                        class="h-6 w-6" fill="currentColor" viewbox="0 0 24 24">
                                        <path clip-rule="evenodd"
                                            d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z"
                                            fill-rule="evenodd"></path>
                                    </svg></a>
                                <a class="text-neutral/70 hover:text-primary" href="#"><svg aria-hidden="true"
                                        class="h-6 w-6" fill="currentColor" viewbox="0 0 24 24">
                                        <path clip-rule="evenodd"
                                            d="M12.315 2c2.43 0 2.784.013 3.808.06 1.064.049 1.791.218 2.427.465a4.902 4.902 0 011.772 1.153 4.902 4.902 0 011.153 1.772c.247.636.416 1.363.465 2.427.048 1.024.06 1.378.06 3.808s-.012 2.784-.06 3.808c-.049 1.064-.218 1.791-.465 2.427a4.902 4.902 0 01-1.153 1.772 4.902 4.902 0 01-1.772 1.153c-.636.247-1.363.416-2.427.465-1.024.048-1.378.06-3.808.06s-2.784-.013-3.808-.06c-1.064-.049-1.791-.218-2.427-.465a4.902 4.902 0 01-1.772-1.153 4.902 4.902 0 01-1.153-1.772c-.247-.636-.416-1.363-.465-2.427-.048-1.024-.06-1.378-.06-3.808s.012-2.784.06-3.808c.049-1.064.218-1.791.465-2.427a4.902 4.902 0 011.153-1.772A4.902 4.902 0 016.08 2.525c.636-.247 1.363-.416 2.427-.465C9.53 2.013 9.884 2 12.315 2zM12 7.177a4.823 4.823 0 100 9.646 4.823 4.823 0 000-9.646zm0 7.924a3.102 3.102 0 110-6.204 3.102 3.102 0 010 6.204zM16.949 5.345a1.238 1.238 0 10-2.475.001 1.238 1.238 0 002.475-.001z"
                                            fill-rule="evenodd"></path>
                                    </svg></a>
                            </div>
                        </div>
                    </div>
                    <div class="border-t border-neutral/20 mt-8 pt-6 text-center text-sm text-neutral/50">
                        <p>© 2025 TechNest. All Rights Reserved.</p>
                    </div>
                </div>
            </footer>
        </div>
    </div>
<script>
    const STORAGE_KEY_HISTORY = 'technest_chat_history_v2'; 
    const STORAGE_KEY_STATE   = 'technest_chat_isOpen_v2';  
    const STORAGE_KEY_CONTEXT = 'technest_chat_context_v2'; 

    document.addEventListener("DOMContentLoaded", function() {
        loadChatHistory();
        const isOpen = localStorage.getItem(STORAGE_KEY_STATE) === 'true';
        const box = document.getElementById('chatBox');
        if (isOpen) {
            box.style.display = 'flex';
            setTimeout(() => {
                const body = document.getElementById('chatBody');
                body.scrollTop = body.scrollHeight;
            }, 100);
        }
        lastUserMessage = localStorage.getItem(STORAGE_KEY_CONTEXT) || "";
    });

    function toggleChat() {
        const box = document.getElementById('chatBox');
        const isCurrentlyOpen = box.style.display === 'flex';
        
        if (isCurrentlyOpen) {
            box.style.display = 'none';
            localStorage.setItem(STORAGE_KEY_STATE, 'false');
        } else {
            box.style.display = 'flex';
            localStorage.setItem(STORAGE_KEY_STATE, 'true');
            document.getElementById('chatInput').focus();
            const body = document.getElementById('chatBody');
            body.scrollTop = body.scrollHeight;
        }
    }

    function handleEnter(e) { if (e.key === 'Enter') sendMsg(); }

    function appendMessage(role, text) {
        const body = document.getElementById('chatBody');
        const isUser = role === 'user';
        // HTML đã được tối ưu UI
        const html = `
            <div class="message-wrapper ${isUser ? 'user' : 'bot'}">
                <div class="avatar">${isUser ? '<svg style="width:16px;height:16px;fill:currentColor" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>' : '🤖'}</div>
                <div class="msg-bubble">${text}</div>
            </div>
        `;
        body.innerHTML += html;
        body.scrollTop = body.scrollHeight;
    }

    function saveToHistory(role, text) {
        let history = JSON.parse(localStorage.getItem(STORAGE_KEY_HISTORY)) || [];
        history.push({ role: role, text: text });
        if (history.length > 50) history.shift(); 
        localStorage.setItem(STORAGE_KEY_HISTORY, JSON.stringify(history));
    }

    function loadChatHistory() {
        let history = JSON.parse(localStorage.getItem(STORAGE_KEY_HISTORY)) || [];
        const body = document.getElementById('chatBody');
        body.innerHTML = ''; 
        if (history.length === 0) {
            // Câu chào mừng đồng bộ màu sắc
            appendMessage('bot', 'Xin chào! TechNest (TN) sẵn sàng hỗ trợ bạn build PC và tìm linh kiện. Bạn cần giúp gì không?');
            return;
        }
        history.forEach(item => { appendMessage(item.role, item.text); });
    }

    let lastUserMessage = "";

    async function sendMsg() {
        const input = document.getElementById('chatInput');
        const currentMsg = input.value.trim();
        if (!currentMsg) return;

        appendMessage('user', currentMsg);
        saveToHistory('user', currentMsg);
        input.value = '';

        let messageToSend = currentMsg;
        if (currentMsg.length < 15 && lastUserMessage !== "") {
            messageToSend = lastUserMessage + " " + currentMsg;
        }
        
        lastUserMessage = currentMsg; 
        localStorage.setItem(STORAGE_KEY_CONTEXT, lastUserMessage);

        const body = document.getElementById('chatBody');
        const loadingId = 'loading-' + Date.now();
        // Hiệu ứng loading dấu chấm vàng
        body.innerHTML += `
            <div class="message-wrapper bot" id="${loadingId}">
                <div class="avatar">🤖</div>
                <div class="msg-bubble"><span class="typing-dots">...</span></div>
            </div>`;
        body.scrollTop = body.scrollHeight;

        try {
            // SỬA LẠI ĐƯỜNG DẪN NÀY CHO ĐÚNG VỚI WEBSITE CỦA BẠN
            const response = await fetch('app/Controller/ChatController.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ message: messageToSend })
            });

            if (!response.ok) throw new Error('Network error');
            const data = await response.json();
            
            document.getElementById(loadingId).remove();
            const replyText = data.reply || "Xin lỗi, AI không phản hồi.";
            appendMessage('bot', replyText);
            saveToHistory('bot', replyText);

        } catch (error) {
            console.error(error);
            if(document.getElementById(loadingId)) document.getElementById(loadingId).remove();
            appendMessage('bot', '⚠️ Kết nối gián đoạn. Vui lòng thử lại.');
        }
    }

    function clearHistory() {
        if(confirm('Xóa toàn bộ hội thoại?')) {
            localStorage.removeItem(STORAGE_KEY_HISTORY);
            localStorage.removeItem(STORAGE_KEY_CONTEXT);
            localStorage.removeItem(STORAGE_KEY_STATE);
            document.getElementById('chatBody').innerHTML = '';
            appendMessage('bot', 'Đã xóa lịch sử. TechNest nghe bạn đây!');
            lastUserMessage = ""; 
        }
    }
</script>
</body>

</html>

