@extends('layouts.dashboard')

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar daftar user -->
        <div class="col-md-3 border-end bg-white p-0">
            <h5 class="p-3 border-bottom bg-light">💬 Daftar Customer</h5>
            <ul class="list-group list-group-flush" id="userList">
                @forelse($users as $user)
                    <li class="list-group-item d-flex justify-content-between align-items-center user-item" data-user="{{ $user->id }}">
                        {{ $user->name ?? 'User' }}
                        <span class="badge bg-primary">{{ $user->chats_count ?? 0 }}</span>
                    </li>
                @empty
                    <li class="list-group-item text-muted text-center">Belum ada customer.</li>
                @endforelse
            </ul>
        </div>

        <!-- Panel Chat -->
        <div class="col-md-9 d-flex flex-column" style="height: 80vh;">
            <div class="p-3 border-bottom bg-light">
                <h5 id="chatWith">Pilih customer untuk memulai chat</h5>
            </div>

            <!-- Area chat -->
            <div id="chatBox" class="flex-grow-1 p-3 overflow-auto bg-white" style="border-bottom: 1px solid #dee2e6;">
                <p class="text-muted text-center mt-5">Belum ada chat yang dipilih.</p>
            </div>

            <!-- Form kirim pesan -->
            <div class="p-3 bg-light border-top d-flex">
                <input type="text" id="chatMessage" class="form-control me-2" placeholder="Ketik pesan...">
                <button id="sendChatBtn" class="btn btn-primary" disabled>Kirim</button>
            </div>
        </div>
    </div>
</div>

<style>
    .chat-bubble {
        max-width: 70%;
        padding: 10px 14px;
        border-radius: 16px;
        margin-bottom: 8px;
        display: inline-block;
        clear: both;
    }
    .chat-user {
        background: #e7f1ff;
        float: left;
    }
    .chat-admin {
        background: #d1f7d6;
        float: right;
    }
    .chat-time {
        font-size: 0.8rem;
        color: gray;
        display: block;
        margin-top: 2px;
    }
    .user-item {
        cursor: pointer;
    }
    .user-item.active {
        background: #f1f1f1;
        font-weight: bold;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const chatBox = document.getElementById('chatBox');
    const chatMessage = document.getElementById('chatMessage');
    const sendChatBtn = document.getElementById('sendChatBtn');
    const chatWith = document.getElementById('chatWith');
    let selectedUser = null;

    // Pilih user
    document.querySelectorAll('.user-item').forEach(item => {
        item.addEventListener('click', function () {
            document.querySelectorAll('.user-item').forEach(el => el.classList.remove('active'));
            this.classList.add('active');
            selectedUser = this.dataset.user;
            chatWith.textContent = "Chat dengan " + this.textContent.trim();
            sendChatBtn.disabled = false;
            fetchChats();
        });
    });

    // Ambil chat dari server
    function fetchChats() {
        if (!selectedUser) return;
        fetch(`/admin/chats/${selectedUser}`)
            .then(res => res.json())
            .then(data => {
                chatBox.innerHTML = '';
                data.forEach(chat => {
                    const chatBubble = document.createElement('div');
                    chatBubble.classList.add('chat-bubble', chat.sender === 'user' ? 'chat-user' : 'chat-admin');
                    chatBubble.innerHTML = `${chat.message}<span class="chat-time">${chat.time}</span>`;
                    chatBox.appendChild(chatBubble);
                });
                chatBox.scrollTop = chatBox.scrollHeight;
            });
    }

    // Kirim pesan
    sendChatBtn.addEventListener('click', () => {
        if (!chatMessage.value.trim() || !selectedUser) return;
        fetch(`/admin/chats/${selectedUser}`, {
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

    // Auto-refresh chat setiap 3 detik
    setInterval(fetchChats, 3000);
});
</script>
@endsection
