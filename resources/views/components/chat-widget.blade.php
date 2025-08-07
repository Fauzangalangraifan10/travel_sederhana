<div id="chatWidget" style="position: fixed; bottom: 20px; right: 20px; z-index: 999;">
    <div id="chatBox" class="border bg-white rounded p-3 mb-2" style="width: 300px; height: 300px; overflow-y: auto; display: none;">
        <p class="text-muted text-center">Memuat chat...</p>
    </div>
    <div class="input-group" style="width: 300px; display: none;" id="chatInput">
        <input type="text" id="chatMessage" class="form-control" placeholder="Ketik pesan...">
        <button class="btn btn-primary" id="sendChatBtn">Kirim</button>
    </div>
    <button class="btn btn-success rounded-circle" id="toggleChat" style="width: 50px; height: 50px;">
        💬
    </button>
</div>

<script>
    const chatBox = document.getElementById('chatBox');
    const chatMessage = document.getElementById('chatMessage');
    const sendChatBtn = document.getElementById('sendChatBtn');
    const toggleChat = document.getElementById('toggleChat');
    const chatInput = document.getElementById('chatInput');

    toggleChat.addEventListener('click', () => {
        const isVisible = chatBox.style.display === 'block';
        chatBox.style.display = isVisible ? 'none' : 'block';
        chatInput.style.display = isVisible ? 'none' : 'flex';
        if (!isVisible) fetchChats();
    });

    function fetchChats() {
        fetch(`/chat/fetch`)
            .then(res => res.json())
            .then(data => {
                chatBox.innerHTML = '';
                data.forEach(chat => {
                    const div = document.createElement('div');
                    div.className = chat.sender === 'user' ? 'text-end mb-2' : 'text-start mb-2';
                    div.innerHTML = `<span class="badge bg-${chat.sender === 'user' ? 'primary' : 'secondary'}">${chat.message}</span><br><small>${chat.time}</small>`;
                    chatBox.appendChild(div);
                });
                chatBox.scrollTop = chatBox.scrollHeight;
            });
    }

    sendChatBtn.addEventListener('click', () => {
        if (!chatMessage.value.trim()) return;
        fetch(`/chat/send`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ message: chatMessage.value })
        }).then(() => {
            chatMessage.value = '';
            fetchChats();
        });
    });

    setInterval(fetchChats, 3000);
</script>
