@extends('layouts.dashboard')

@section('content')
<div class="container mx-auto">
    <h1 class="text-2xl font-bold mb-6">💬 Chat Customer</h1>
    <div class="row">
        <div class="col-md-4">
            <ul class="list-group">
                @foreach($users as $user)
                    <li class="list-group-item user-item" data-user="{{ $user->id }}">
                        {{ $user->name }}
                    </li>
                @endforeach
            </ul>
        </div>
        <div class="col-md-8">
            <div id="chatBox" class="border rounded p-3 mb-3" style="height: 400px; overflow-y: auto;">
                <p class="text-muted text-center">Pilih user untuk memulai chat.</p>
            </div>
            <div class="input-group">
                <input type="text" id="chatMessage" class="form-control" placeholder="Ketik pesan...">
                <button class="btn btn-primary" id="sendChatBtn">Kirim</button>
            </div>
        </div>
    </div>
</div>

<script>
    let selectedUserId = null;

    document.querySelectorAll('.user-item').forEach(item => {
        item.addEventListener('click', function() {
            selectedUserId = this.dataset.user;
            fetchChats();
        });
    });

    function fetchChats() {
        if (!selectedUserId) return;

        fetch(`/admin/chat/${selectedUserId}`)
            .then(res => res.json())
            .then(data => {
                const chatBox = document.getElementById('chatBox');
                chatBox.innerHTML = '';
                data.forEach(chat => {
                    const div = document.createElement('div');
                    div.className = chat.sender === 'admin' ? 'text-end mb-2' : 'text-start mb-2';
                    div.innerHTML = `<span class="badge bg-${chat.sender === 'admin' ? 'primary' : 'secondary'}">${chat.message}</span><br><small>${chat.time}</small>`;
                    chatBox.appendChild(div);
                });
                chatBox.scrollTop = chatBox.scrollHeight;
            });
    }

    document.getElementById('sendChatBtn').addEventListener('click', () => {
        if (!selectedUserId || !document.getElementById('chatMessage').value.trim()) return;

        fetch(`/admin/chat/${selectedUserId}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ message: document.getElementById('chatMessage').value })
        })
        .then(() => {
            document.getElementById('chatMessage').value = '';
            fetchChats();
        });
    });

    setInterval(fetchChats, 3000);
</script>
@endsection
