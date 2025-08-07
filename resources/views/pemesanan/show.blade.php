<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tiket Pemesanan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; }
        .ticket-card {
            max-width: 600px;
            margin: 40px auto;
            border-radius: 12px;
            border: 1px solid #dee2e6;
        }
        .qr-image, .proof-preview {
            max-width: 200px;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            background: white;
            padding: 10px;
        }
        .btn-home { background: #0d6efd; color: white; transition: background 0.3s; }
        .btn-home:hover { background: #084298; }
        .info-label { font-weight: 600; }
        .loading-spinner { display: none; }
        .loading-spinner.active { display: inline-block; }

        /* Floating Chat */
        #floatingChat {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: #0d6efd;
            color: white;
            border-radius: 50%;
            width: 60px;
            height: 60px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 28px;
            cursor: pointer;
            z-index: 1000;
        }

        #chatPopup {
            position: fixed;
            bottom: 90px;
            right: 20px;
            width: 300px;
            background: white;
            border: 1px solid #dee2e6;
            border-radius: 10px;
            display: none;
            flex-direction: column;
            z-index: 1001;
        }

        #chatPopup header {
            background: #0d6efd;
            color: white;
            padding: 10px;
            border-radius: 10px 10px 0 0;
        }

        #chatPopup header span {
            float: right;
            cursor: pointer;
        }

        #chatBox {
            max-height: 200px;
            overflow-y: auto;
            padding: 10px;
        }

        .chat-user { background: #e7f1ff; padding: 6px; border-radius: 6px; margin-bottom: 5px; }
        .chat-admin { background: #f1f1f1; padding: 6px; border-radius: 6px; margin-bottom: 5px; }
    </style>
</head>
<body>

<div class="container">
    <div class="card ticket-card shadow p-4">
        <h3 class="text-center mb-4 text-primary">Detail Pemesanan Tiket</h3>

        {{-- Alert sukses --}}
        @if(session('success'))
            <div class="alert alert-success text-center">{{ session('success') }}</div>
        @endif

        {{-- Informasi Tiket --}}
        <div class="mb-3">
            <p><span class="info-label">Nama:</span> {{ $order->nama }}</p>
            <p><span class="info-label">Email:</span> {{ $order->email }}</p>
            <p><span class="info-label">No HP:</span> {{ $order->hp }}</p>
            <p><span class="info-label">Rute:</span> {{ $order->rute }}</p>
            <p><span class="info-label">Jumlah Tiket:</span> {{ $order->jumlah }}</p>
            <p><span class="info-label">Tanggal:</span> {{ \Carbon\Carbon::parse($order->tanggal)->format('d M Y') }}</p>
            <p>
                <span class="info-label">Pembayaran:</span>
                {{ ucfirst($order->pembayaran) }}
                @if ($order->is_paid)
                    <span class="badge bg-success ms-2">Lunas</span>
                @else
                    <span class="badge bg-warning text-dark ms-2">Belum Bayar</span>
                @endif
            </p>
            <p><span class="info-label">Total Bayar:</span>
                <strong class="text-success">Rp {{ number_format($order->total, 0, ',', '.') }}</strong>
            </p>

            {{-- Daftar Tiket User --}}
            <div class="mt-4">
                <h5 class="text-primary mb-3">🎫 Tiket Anda</h5>
                @if($tickets->isEmpty())
                    <p class="text-muted">Belum ada tiket yang dipesan.</p>
                @else
                    <table class="table table-bordered table-striped">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Rute</th>
                                <th>Jumlah</th>
                                <th>Tanggal</th>
                                <th>Pembayaran</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($tickets as $index => $ticket)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $ticket->rute }}</td>
                                    <td>{{ $ticket->jumlah }}</td>
                                    <td>{{ \Carbon\Carbon::parse($ticket->tanggal)->format('d M Y') }}</td>
                                    <td>{{ ucfirst($ticket->pembayaran) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>

        {{-- Logika Pembayaran --}}
        @if (!$order->is_paid)
            <div class="text-center mt-4">
                @if (strtolower($order->pembayaran) === 'qrcode')
                    <h5 class="mb-3">Silakan Pindai untuk Pembayaran</h5>
                    <img src="{{ asset('images/dana.png') }}" alt="QR Code DANA" class="qr-image">
                    <p class="mt-2 text-muted">Pindai QR ini atau gunakan VA:</p>
                    <p class="text-muted"><strong>082262899474</strong></p>
                @else
                    <h5 class="mb-3">Transfer Manual</h5>
                    <div class="card p-3 mb-3 border-info text-start">
                        <p class="mb-1"><span class="info-label">Bank:</span> BCA</p>
                        <p class="mb-1"><span class="info-label">Nomor Rekening:</span> 1234567890</p>
                        <p class="mb-0"><span class="info-label">Atas Nama:</span> NAMA ANDA</p>
                    </div>
                @endif

                {{-- Upload Bukti Pembayaran --}}
                <p class="mt-4">Upload bukti pembayaran di bawah ini:</p>
                <form action="{{ route('pemesanan.upload-proof', $order->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <input type="file" class="form-control" name="payment_proof" id="paymentProofInput" accept="image/*" required>
                    </div>
                    <img id="previewImage" class="proof-preview d-none mb-3">
                    <button type="submit" id="uploadProofBtn" class="btn btn-success" disabled>Unggah Bukti Pembayaran</button>
                </form>

                @if($order->payment_proof)
                    <div class="mt-4">
                        <p class="text-muted">Bukti pembayaran yang diunggah:</p>
                        <img src="{{ asset($order->payment_proof) }}" class="proof-preview mb-2">
                        <button id="confirmPaymentBtn" class="btn btn-primary mt-3">
                            <span class="loading-spinner spinner-border spinner-border-sm me-2"></span>
                            Saya Sudah Bayar
                        </button>
                    </div>
                @endif
            </div>
        @else
            <div class="text-center mt-4">
                <h5 class="mb-3 text-success">Pembayaran Berhasil!</h5>
                <p class="text-muted">QR Code untuk check-in:</p>
                @if($order->qr_code)
                    <img src="{{ asset($order->qr_code) }}" class="qr-image">
                @else
                    <p class="text-muted">QR Code akan dikirim ke email Anda.</p>
                @endif
            </div>
        @endif

        <div class="text-center mt-4">
            <a href="{{ route('landing') }}" class="btn btn-home px-4 py-2 rounded-pill">Kembali ke Beranda</a>
        </div>
    </div>
</div>

{{-- Floating Chat --}}
<div id="floatingChat">💬</div>

<div id="chatPopup">
    <header>
        Chat Admin
        <span id="closeChat">✖</span>
    </header>
    <div id="chatBox">
        <p class="text-muted text-center">Memuat chat...</p>
    </div>
    <div style="display: flex; border-top: 1px solid #dee2e6;">
        <input type="text" id="chatMessage" class="form-control" placeholder="Ketik pesan...">
        <button id="sendChatBtn" class="btn btn-primary">➤</button>
    </div>
</div>

{{-- Modal Konfirmasi Pembayaran --}}
<div class="modal fade" id="paymentSuccessModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Pembayaran Berhasil!</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Terima kasih! Pembayaran Anda telah dikonfirmasi.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-success" data-bs-dismiss="modal" onclick="location.reload();">Selesai</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const paymentProofInput = document.getElementById('paymentProofInput');
    const uploadProofBtn = document.getElementById('uploadProofBtn');
    const previewImage = document.getElementById('previewImage');
    const confirmPaymentBtn = document.getElementById('confirmPaymentBtn');
    const loadingSpinner = document.querySelector('.loading-spinner');
    const paymentSuccessModal = new bootstrap.Modal(document.getElementById('paymentSuccessModal'));

    if (paymentProofInput) {
        paymentProofInput.addEventListener('change', function () {
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = (e) => {
                    previewImage.src = e.target.result;
                    previewImage.classList.remove('d-none');
                };
                reader.readAsDataURL(this.files[0]);
                uploadProofBtn.disabled = false;
            }
        });
    }

    if (confirmPaymentBtn) {
        confirmPaymentBtn.addEventListener('click', () => {
            confirmPaymentBtn.disabled = true;
            loadingSpinner.classList.add('active');

            fetch(`{{ route('pemesanan.confirm-payment', $order->id) }}`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                body: JSON.stringify({ _token: '{{ csrf_token() }}' })
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    paymentSuccessModal.show();
                } else {
                    alert(data.message);
                    confirmPaymentBtn.disabled = false;
                    loadingSpinner.classList.remove('active');
                }
            })
            .catch(() => {
                alert('Terjadi kesalahan server.');
                confirmPaymentBtn.disabled = false;
                loadingSpinner.classList.remove('active');
            });
        });
    }

    // Floating Chat
    const chatBtn = document.getElementById('floatingChat');
    const chatPopup = document.getElementById('chatPopup');
    const closeChat = document.getElementById('closeChat');
    const chatBox = document.getElementById('chatBox');
    const chatMessage = document.getElementById('chatMessage');
    const sendChatBtn = document.getElementById('sendChatBtn');

    chatBtn.addEventListener('click', () => {
        chatPopup.style.display = chatPopup.style.display === 'flex' ? 'none' : 'flex';
    });

    closeChat.addEventListener('click', () => {
        chatPopup.style.display = 'none';
    });

    function fetchChats() {
        fetch(`/chats`)
            .then(res => res.json())
            .then(data => {
                chatBox.innerHTML = '';
                data.forEach(chat => {
                    const chatItem = document.createElement('div');
                    chatItem.classList.add(chat.sender === 'user' ? 'chat-user' : 'chat-admin');
                    chatItem.innerHTML = `<strong>${chat.sender === 'user' ? 'Anda' : 'Admin'}:</strong> ${chat.message}`;
                    chatBox.appendChild(chatItem);
                });
                chatBox.scrollTop = chatBox.scrollHeight;
            });
    }

    sendChatBtn.addEventListener('click', () => {
        if (!chatMessage.value.trim()) return;
        fetch(`/chats`, {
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
    fetchChats();
});
</script>
</body>
</html>
