<div id="chat-widget" style="position: fixed; bottom: 20px; right: 20px; width: 300px; background: rgba(255,255,255,0.95); border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.3); display: none; flex-direction: column;">
    <div style="background: #007bff; color: #fff; padding: 10px; border-radius: 12px 12px 0 0; cursor: pointer;" onclick="toggleChat()">
        💬 Chat dengan CS
    </div>
    <div id="chat-body" style="max-height: 250px; overflow-y: auto; padding: 10px; display: flex; flex-direction: column;"></div>
    <div style="display: flex; border-top: 1px solid #ccc;">
        <input type="text" id="chat-message" placeholder="Tulis pesan..." style="flex: 1; border: none; padding: 8px;">
        <button onclick="sendMessage()" style="background: #007bff; border: none; color: white; padding: 8px 12px;">Send</button>
    </div>
</div>

<button id="chat-toggle" style="position: fixed; bottom: 20px; right: 20px; background: #007bff; color: white; border: none; padding: 10px 15px; border-radius: 50%; font-size: 20px; cursor: pointer;">
    💬
</button>

<script>
    const chatWidget = document.getElementById('chat-widget');
    const chatToggle = document.getElementById('chat-toggle');
    const chatBody = document.getElementById('chat-body');

    chatToggle.addEventListener('click', () => {
        chatWidget.style.display = chatWidget.style.display === 'flex' ? 'none' : 'flex';
    });

    function toggleChat() {
        chatWidget.style.display = chatWidget.style.display === 'flex' ? 'none' : 'flex';
    }

    function sendMessage() {
        const message = document.getElementById('chat-message').value;
        if (!message) return;

        fetch('/chat/send', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ username: 'User', message })
        });

        document.getElementById('chat-message').value = '';
    }

    window.Echo.channel('chat').listen('MessageSent', (data) => {
        const msg = document.createElement('div');
        msg.style.margin = '5px 0';
        msg.innerHTML = `<strong>${data.username}:</strong> ${data.message}`;
        chatBody.appendChild(msg);
        chatBody.scrollTop = chatBody.scrollHeight;
    });
</script>
