<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ZTRAVEL - Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; margin: 0; background: #f8f9fa; }
        .navbar { background: #007bff; }
        .navbar-brand, .nav-link { color: #fff !important; }
        .hero { background: url('https://images.unsplash.com/photo-1529070538774-1843cb3265df?auto=format&fit=crop&w=1950&q=80') no-repeat center center/cover; height: 70vh; display:flex; align-items:center; justify-content:center; text-align:center; color:white; }
        .btn-custom { background: linear-gradient(45deg, #007bff, #0056b3); color: white; border-radius: 30px; padding: 10px 30px; border: none; }
        .btn-custom:hover { background: linear-gradient(45deg, #0056b3, #007bff); }
        .booking-card { background: white; border-radius: 10px; padding: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        footer { background: #222; color: white; text-align: center; padding: 10px; margin-top: 40px; }
        /* Chat bubble */
        #chat-box { position:fixed; bottom:20px; right:20px; width:300px; background:white; border:1px solid #ccc; border-radius:10px; display:flex; flex-direction:column; }
        #chat-header { background:#007bff; color:white; padding:10px; border-radius:10px 10px 0 0; cursor:pointer; }
        #chat-messages { height:200px; overflow-y:auto; padding:10px; font-size:0.9rem; }
        #chat-input { border-top: 1px solid #ddd; display:flex; }
        #chat-input input { border:none; padding:10px; flex:1; }
        #chat-input button { background:#007bff; border:none; color:white; padding:10px; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="#">ZTRAVEL</a>
        <div class="ms-auto">
            <a class="btn btn-light btn-sm" href="{{ route('logout') }}" 
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
            <form id="logout-form" method="POST" action="{{ route('logout') }}" class="d-none">@csrf</form>
        </div>
    </div>
</nav>

<section class="hero">
    <div>
        <h1>Selamat Datang di <span class="text-warning">ZTRAVEL</span></h1>
        <p>Pesan tiket & chat langsung dengan admin</p>
    </div>
</section>

<div class="container my-5">
    <div class="row">
        <div class="col-lg-6 mx-auto">
            <div class="booking-card">
                <h4 class="text-center mb-3">Form Pemesanan Tiket</h4>
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                <form method="POST" action="{{ route('pesan.store') }}">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label">Rute</label>
                        <select class="form-select" name="rute" required>
                            <option value="">Pilih Rute</option>
                            <option value="Jakarta - Bandung">Jakarta - Bandung (Rp 150.000)</option>
                            <option value="Bandung - Yogyakarta">Bandung - Yogyakarta (Rp 300.000)</option>
                            <option value="Jakarta - Surabaya">Jakarta - Surabaya (Rp 400.000)</option>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Jumlah Tiket</label>
                        <input type="number" class="form-control" name="jumlah" min="1" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Tanggal Keberangkatan</label>
                        <input type="date" class="form-control" name="tanggal" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Metode Pembayaran</label>
                        <select class="form-select" name="pembayaran" required>
                            <option value="QR Code">QR Code</option>
                            <option value="Tunai">Tunai</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-custom w-100">Pesan Tiket</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Chat Bubble -->
<div id="chat-box">
    <div id="chat-header">Chat Customer Service</div>
    <div id="chat-messages"></div>
    <div id="chat-input">
        <input type="text" id="message" placeholder="Ketik pesan...">
        <button id="sendBtn">Kirim</button>
    </div>
</div>

<footer>
    <p>&copy; 2025 ZTRAVEL. Semua hak dilindungi.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const chatMessages = document.getElementById('chat-messages');
    const messageInput = document.getElementById('message');

    function fetchMessages() {
        fetch('/chat/messages')
            .then(res => res.json())
            .then(data => {
                chatMessages.innerHTML = '';
                data.forEach(msg => {
                    chatMessages.innerHTML += `<div><strong>${msg.user?.name ?? 'User'}:</strong> ${msg.message}</div>`;
                });
                chatMessages.scrollTop = chatMessages.scrollHeight;
            });
    }

    document.getElementById('sendBtn').addEventListener('click', () => {
        const message = messageInput.value;
        if (message.trim() === '') return;
        fetch('/chat/send', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            body: JSON.stringify({ message })
        }).then(() => {
            messageInput.value = '';
            fetchMessages();
        });
    });

    setInterval(fetchMessages, 2000); // refresh setiap 2 detik
</script>
</body>
</html>
