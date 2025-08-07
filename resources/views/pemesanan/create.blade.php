<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemesanan Tiket - ZTRAVEL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: url('https://images.unsplash.com/photo-1529070538774-1843cb3265df?auto=format&fit=crop&w=1950&q=80') no-repeat center center/cover;
            min-height: 100vh;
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
        .booking-card h3 { text-align: center; margin-bottom: 20px; font-weight: 600; }
        .form-label { color: #fff; font-weight: 500; }
        .form-control, .form-select {
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: #fff; border-radius: 10px;
        }
        .form-control:focus, .form-select:focus { background: rgba(255, 255, 255, 0.2); border-color: rgba(255, 255, 255, 0.6); box-shadow: none; }
        select.form-select option { background-color: rgba(30, 30, 30, 0.95); color: #fff; }
        .btn-custom { background: linear-gradient(45deg, #007bff, #0056b3); color: white; border: none; border-radius: 25px; padding: 8px; font-weight: 500; }
        .btn-custom:hover { background: linear-gradient(45deg, #0056b3, #007bff); }
        .total-harga { font-size: 1.1rem; font-weight: 600; color: #fff; text-align: center; margin-top: 8px; }
        .qr-section { text-align: center; margin-top: 15px; display: none; }
        footer { text-align: center; color: white; padding: 10px; margin-top: 30px; font-size: 0.8rem; }
    </style>
</head>
<body>

<section class="booking-section">
    <div class="booking-card" data-aos="fade-up" data-aos-duration="800">
        <h3>Form Pemesanan Tiket</h3>

        @guest
            <div class="alert alert-warning text-center">
                Anda harus <a href="{{ route('login') }}" class="text-white fw-bold">Login</a> atau 
                <a href="{{ route('register') }}" class="text-white fw-bold">Register</a> untuk memesan tiket.
            </div>
        @else
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <form method="POST" action="{{ route('pemesanan.store') }}">
                @csrf
                <!-- Tambahkan input tersembunyi untuk user_id -->
                <input type="hidden" name="user_id" value="{{ auth()->user()->id }}">
                
                <div class="mb-2">
                    <label for="nama" class="form-label">Nama Lengkap</label>
                    <input type="text" class="form-control" name="nama" value="{{ old('nama', auth()->user()->name) }}" required>
                </div>
                <div class="mb-2">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" name="email" value="{{ old('email', auth()->user()->email) }}" required>
                </div>
                <div class="mb-2">
                    <label for="hp" class="form-label">No. HP</label>
                    <input type="text" class="form-control" name="hp" value="{{ old('hp') }}" required>
                </div>
                <div class="mb-2">
                    <label class="form-label">Pilih Rute</label>
                    <select class="form-select" id="rute" name="rute" required>
                        <option value="">Pilih Rute</option>
                        <option value="Jakarta - Bandung">Jakarta - Bandung</option>
                        <option value="Bandung - Yogyakarta">Bandung - Yogyakarta</option>
                        <option value="Jakarta - Surabaya">Jakarta - Surabaya</option>
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label">Jumlah Tiket</label>
                    <input type="number" id="jumlah" class="form-control" name="jumlah" min="1" value="1" required>
                </div>
                <div class="mb-2">
                    <label class="form-label">Tanggal Keberangkatan</label>
                    <input type="date" class="form-control" name="tanggal" required>
                </div>
                <div class="mb-2">
                    <label class="form-label">Metode Pembayaran</label>
                    <select class="form-select" id="pembayaran" name="pembayaran" required>
                        <option value="">Pilih Metode</option>
                        <option value="qrcode">QR Code</option>
                        <option value="manual">Transfer Manual</option>
                    </select>
                </div>

                <!-- Total Harga -->
                <div id="total-harga" class="total-harga">Total: Rp 0</div>

                <button type="submit" class="btn btn-custom w-100 mt-3">Pesan Tiket</button>
            </form>
        @endguest
    </div>
</section>

<footer>
    <p>&copy; 2025 ZTRAVEL. Semua hak dilindungi.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<script>
    AOS.init();

    const prices = {
        'Jakarta - Bandung': 150000,
        'Bandung - Yogyakarta': 300000,
        'Jakarta - Surabaya': 400000
    };

    const rute = document.getElementById('rute');
    const jumlah = document.getElementById('jumlah');
    const totalHarga = document.getElementById('total-harga');
    // const pembayaran = document.getElementById('pembayaran'); // Not needed for this logic
    // const qrSection = document.getElementById('qr-section'); // Not needed for this logic

    function updateTotal() {
        const selectedRute = rute.value;
        const harga = prices[selectedRute] || 0;
        const qty = parseInt(jumlah.value || 1);
        totalHarga.textContent = `Total: Rp ${new Intl.NumberFormat('id-ID').format(harga * qty)}`;
    }

    rute.addEventListener('change', updateTotal);
    jumlah.addEventListener('input', updateTotal);
    
    updateTotal();

    // The logic to show/hide the QR code section was removed in a previous update
    // pembayaran.addEventListener('change', () => {
    //     qrSection.style.display = pembayaran.value === 'qrcode' ? 'block' : 'none';
    // });
</script>
</body>
</html>
