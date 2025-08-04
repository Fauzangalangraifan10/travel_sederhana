<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemesanan Tiket - ZTRAVEL</title>

    <!-- Framework -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: url('https://images.unsplash.com/photo-1529070538774-1843cb3265df?auto=format&fit=crop&w=1950&q=80') no-repeat center center/cover;
            min-height: 100vh;
            overflow-x: hidden;
        }

        body::before {
            content: "";
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.45);
            z-index: -1;
        }

        .booking-section {
            padding: 100px 15px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .booking-card {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(15px);
            border-radius: 15px;
            padding: 25px;
            width: 100%;
            max-width: 450px;
            color: #fff;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.4);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .booking-card h3 {
            text-align: center;
            margin-bottom: 20px;
            font-weight: 600;
            font-size: 1.4rem;
        }

        .form-label {
            color: #fff;
            font-weight: 500;
            font-size: 0.9rem;
        }

        .form-control,
        .form-select {
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: #fff;
            border-radius: 10px;
            font-size: 0.9rem;
            padding: 8px 12px;
        }

        .form-control:focus,
        .form-select:focus {
            background: rgba(255, 255, 255, 0.2);
            border-color: rgba(255, 255, 255, 0.6);
            box-shadow: none;
        }

        select.form-select option {
            background-color: rgba(30, 30, 30, 0.95);
            color: #fff;
        }

        .btn-custom {
            background: linear-gradient(45deg, #007bff, #0056b3);
            color: white;
            border: none;
            border-radius: 25px;
            padding: 8px;
            font-weight: 500;
            font-size: 0.95rem;
        }

        .btn-custom:hover {
            background: linear-gradient(45deg, #0056b3, #007bff);
        }

        .qr-section {
            display: none;
            margin-top: 15px;
            text-align: center;
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.5s ease, transform 0.5s ease;
        }

        .qr-section.show {
            display: block;
            opacity: 1;
            transform: translateY(0);
        }

        #qrcode {
            display: flex;
            justify-content: center;
            margin: 10px 0;
            transform: scale(0);
            transition: transform 0.4s ease-in-out;
        }

        #qrcode.show { transform: scale(1); }

        .total-harga {
            font-size: 1.1rem;
            font-weight: 600;
            color: #fff;
            text-align: center;
            margin-top: 8px;
        }

        footer {
            text-align: center;
            color: white;
            padding: 10px;
            margin-top: 30px;
            font-size: 0.8rem;
        }

        /* Chat Widget */
        .chat-widget {
            position: fixed;
            bottom: 20px;
            right: 20px;
            width: 300px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.3);
            display: none;
            flex-direction: column;
            overflow: hidden;
            z-index: 9999;
        }

        .chat-header {
            background: #007bff;
            color: white;
            padding: 10px;
            text-align: center;
            cursor: pointer;
        }

        .chat-body {
            max-height: 250px;
            overflow-y: auto;
            padding: 10px;
            font-size: 14px;
        }

        .chat-message {
            margin-bottom: 10px;
        }

        .chat-input {
            display: flex;
            border-top: 1px solid #ddd;
        }

        .chat-input input {
            flex: 1;
            border: none;
            padding: 8px;
        }

        .chat-input button {
            background: #007bff;
            color: white;
            border: none;
            padding: 8px 12px;
        }

        .chat-toggle {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: #007bff;
            color: white;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            text-align: center;
            line-height: 50px;
            cursor: pointer;
            font-size: 22px;
            z-index: 9998;
        }
    </style>
</head>
<body>

<!-- Booking Section -->
<section class="booking-section">
    <div class="booking-card" data-aos="fade-up" data-aos-duration="800">
        <h3>Form Pemesanan Tiket</h3>
        <form id="form-pesan">
            <div class="mb-2">
                <label for="nama" class="form-label">Nama Lengkap</label>
                <input type="text" class="form-control" id="nama" required>
            </div>
            <div class="mb-2">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" required>
            </div>
            <div class="mb-2">
                <label for="hp" class="form-label">No. HP</label>
                <input type="text" class="form-control" id="hp" required>
            </div>
            <div class="mb-2">
                <label for="rute" class="form-label">Pilih Rute</label>
                <select class="form-select" id="rute" required>
                    <option value="">Pilih Rute</option>
                    <option value="150000">Jakarta - Bandung</option>
                    <option value="300000">Bandung - Yogyakarta</option>
                    <option value="400000">Jakarta - Surabaya</option>
                </select>
            </div>
            <div class="mb-2">
                <label for="jumlah" class="form-label">Jumlah Tiket</label>
                <input type="number" class="form-control" id="jumlah" min="1" value="1" required>
            </div>
            <div class="mb-2">
                <label for="tanggal" class="form-label">Tanggal Keberangkatan</label>
                <input type="date" class="form-control" id="tanggal" required>
            </div>
            <div class="mb-2">
                <label for="pembayaran" class="form-label">Metode Pembayaran</label>
                <select class="form-select" id="pembayaran" required>
                    <option value="">Pilih Metode</option>
                    <option value="qrcode">QR Code</option>
                    <option value="tunai">Tunai</option>
                </select>
            </div>

            <div id="total-harga" class="total-harga">Total: Rp 0</div>

            <div class="qr-section" id="qr-section">
                <p>Scan QR Code untuk melakukan pembayaran:</p>
                <div id="qrcode"></div>
                <button type="button" id="scanBtn" class="btn btn-secondary mt-2" data-bs-toggle="modal" data-bs-target="#qrModal">Scan QR Code</button>
            </div>

            <div class="d-flex justify-content-between mt-3">
                <button type="button" class="btn btn-secondary" onclick="history.back()">Kembali</button>
                <button type="reset" class="btn btn-danger">Batal</button>
                <button type="submit" class="btn btn-custom">Pesan</button>
            </div>
        </form>
    </div>
</section>

<!-- Chat Toggle Button -->
<div class="chat-toggle" id="chatToggle">💬</div>

<!-- Chat Widget -->
<div class="chat-widget" id="chatWidget">
    <div class="chat-header">Live Chat - ZTRAVEL</div>
    <div class="chat-body" id="chatBody"></div>
    <div class="chat-input">
        <input type="text" id="chatMessage" placeholder="Ketik pesan...">
        <button id="sendMessage">Kirim</button>
    </div>
</div>

<!-- Footer -->
<footer>
    <p>&copy; 2025 ZTRAVEL. Semua hak dilindungi.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script src="https://unpkg.com/html5-qrcode/minified/html5-qrcode.min.js"></script>
<script src="https://js.pusher.com/8.2/pusher.min.js"></script>
<script>
    AOS.init();

    const pembayaran = document.getElementById('pembayaran');
    const qrSection = document.getElementById('qr-section');
    const qrcodeContainer = document.getElementById('qrcode');
    const rute = document.getElementById('rute');
    const jumlah = document.getElementById('jumlah');
    const totalHargaEl = document.getElementById('total-harga');

    pembayaran.addEventListener('change', function () {
        if (this.value === 'qrcode') {
            qrSection.classList.add('show');
            qrcodeContainer.innerHTML = "";

            const userId = "USR-987654";
            const qrUrl = `https://ztravel-payment.example.com/qr/${userId}`;

            new QRCode(qrcodeContainer, { text: qrUrl, width: 180, height: 180 });
            setTimeout(() => document.getElementById('qrcode').classList.add('show'), 100);
        } else {
            qrSection.classList.remove('show');
            qrcodeContainer.classList.remove('show');
        }
    });

    function updateTotal() {
        const harga = parseInt(rute.value || 0);
        const jumlahTiket = parseInt(jumlah.value || 1);
        totalHargaEl.textContent = `Total: Rp ${ (harga * jumlahTiket).toLocaleString('id-ID')}`;
    }
    rute.addEventListener('change', updateTotal);
    jumlah.addEventListener('input', updateTotal);

    // Chat
    const chatToggle = document.getElementById('chatToggle');
    const chatWidget = document.getElementById('chatWidget');
    const chatBody = document.getElementById('chatBody');
    const chatMessage = document.getElementById('chatMessage');
    const sendMessage = document.getElementById('sendMessage');

    chatToggle.addEventListener('click', () => {
        chatWidget.style.display = chatWidget.style.display === 'flex' ? 'none' : 'flex';
    });

    sendMessage.addEventListener('click', () => {
        if (chatMessage.value.trim() !== '') {
            const messageDiv = document.createElement('div');
            messageDiv.classList.add('chat-message');
            messageDiv.textContent = "Anda: " + chatMessage.value;
            chatBody.appendChild(messageDiv);
            chatBody.scrollTop = chatBody.scrollHeight;
            chatMessage.value = '';
        }
    });

    // Pusher Setup
    const pusher = new Pusher("APP_KEY", { cluster: "APP_CLUSTER" });
    const channel = pusher.subscribe('chat-channel');
    channel.bind('chat-event', function (data) {
        const messageDiv = document.createElement('div');
        messageDiv.classList.add('chat-message');
        messageDiv.textContent = "CS: " + data.message;
        chatBody.appendChild(messageDiv);
        chatBody.scrollTop = chatBody.scrollHeight;
    });
</script>

</body>
</html>
