<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Live Chat - ZTRAVEL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://js.pusher.com/7.2/pusher.min.js"></script>
    <style>
        body { font-family: Arial, sans-serif; background: #f8f9fa; }
        .chat-box { max-width: 500px; margin: 50px auto; background: #fff; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .messages { height: 300px; overflow-y: auto; padding: 15px; border-bottom: 1px solid #ddd; }
        .message { margin-bottom: 10px; }
        .message.user { text-align: right; }
        .message.admin { text-align: left; color: #007bff; }
        .chat-input { display: flex; }
        .chat-input input { flex: 1; border: none; padding: 10px; }
        .chat-input button { border: none; background: #007bff; color: #fff; padding: 10px 15px; }
    </style>
</head>
<body>
    <div id="chat-box" style="position:fixed; bottom:20px; right:20px; width:300px; background:white; border:1px solid #ccc; border-radius:10px;">
        <div style="background:#007bff; color:white; padding:10px; border-radius:10px 10px 0 0;">Chat</div>
        <div id="messages" style="height:200px; overflow-y:auto; padding:10px;"></div>
        <div class="p-2">
            <input type="text" id="message" class="form-control" placeholder="Ketik pesan...">
        </div>
    </div>
    
    <script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
    <script>
        const messages = document.getElementById('messages');
    
        function fetchMessages() {
            fetch('/chat/messages')
                .then(res => res.json())
                .then(data => {
                    messages.innerHTML = '';
                    data.forEach(msg => {
                        messages.innerHTML += `<div><strong>${msg.user?.name ?? 'User'}:</strong> ${msg.message}</div>`;
                    });
                });
        }
    
        fetchMessages();
    
        document.getElementById('message').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                fetch('/chat/send', {
                    method: 'POST',
                    headers: { 
                        'Content-Type': 'application/json', 
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ message: this.value })
                }).then(() => {
                    this.value = '';
                    fetchMessages();
                });
            }
        });
    </script>
    
</body>
</html>
