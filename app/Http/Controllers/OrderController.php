<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    /**
     * Halaman form pemesanan tiket
     */
    public function create()
    {
        return view('pemesanan.create');
    }

    /**
     * Menyimpan data pemesanan tiket
     */
    public function store(Request $request)
    {
        // Pastikan user sudah login
        if (!Auth::check()) {
            return back()->with('error', 'Anda harus login untuk memesan tiket.');
        }

        // Validasi input
        $validatedData = $request->validate([
            'nama'       => 'required|string|max:255',
            'email'      => 'required|email|max:255',
            'hp'         => 'required|string|max:20',
            'rute'       => 'required|string|max:255',
            'jumlah'     => 'required|integer|min:1',
            'tanggal'    => 'required|date',
            'pembayaran' => 'required|string|in:qrcode,manual',
        ]);

        $totalBayar = $this->calculateTotal($validatedData['rute'], $validatedData['jumlah']);

        try {
            DB::beginTransaction();

            // Simpan pesanan
            $order = new Order();
            $order->user_id       = Auth::id();
            $order->nama          = $validatedData['nama'];
            $order->email         = $validatedData['email'];
            $order->hp            = $validatedData['hp'];
            $order->rute          = $validatedData['rute'];
            $order->jumlah        = $validatedData['jumlah'];
            $order->tanggal       = $validatedData['tanggal'];
            $order->pembayaran    = $validatedData['pembayaran'];
            $order->total         = $totalBayar;
            $order->is_paid       = false;
            $order->payment_proof = null;
            $order->save();

            // Simpan tiket otomatis berdasarkan pesanan
            $ticket = new Ticket();
            $ticket->user_id     = Auth::id();
            $ticket->rute        = $validatedData['rute'];
            $ticket->jumlah      = $validatedData['jumlah'];
            $ticket->tanggal     = $validatedData['tanggal'];
            $ticket->pembayaran  = $validatedData['pembayaran'];
            $ticket->save();

            DB::commit();

            return redirect()->route('pemesanan.show', $order->id)
                ->with('success', 'Pemesanan berhasil dibuat!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan saat memproses pesanan: ' . $e->getMessage());
        }
    }

    /**
     * Menampilkan detail pemesanan + tiket user
     */
    public function show($id)
    {
        $order = Order::findOrFail($id);

        // Ambil semua tiket user terkait
        $tickets = Ticket::where('user_id', $order->user_id)->get();

        return view('pemesanan.show', compact('order', 'tickets'));
    }

    /**
     * Konfirmasi pembayaran (setelah upload bukti pembayaran)
     */
    public function confirmPayment($id)
    {
        $order = Order::findOrFail($id);

        if ($order->is_paid) {
            return response()->json(['status' => 'error', 'message' => 'Pembayaran sudah lunas.'], 400);
        }

        if (!$order->payment_proof) {
            return response()->json(['status' => 'error', 'message' => 'Harap unggah bukti pembayaran terlebih dahulu.'], 400);
        }

        try {
            $order->is_paid = true;
            $order->save();

            return response()->json(['status' => 'success', 'message' => 'Pembayaran berhasil dikonfirmasi.']);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'Gagal mengkonfirmasi pembayaran.'], 500);
        }
    }

    /**
     * Upload bukti pembayaran
     */
    public function uploadProof(Request $request, $id)
    {
        $request->validate([
            'payment_proof' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $order = Order::findOrFail($id);

        // Simpan file ke storage
        $path = $request->file('payment_proof')->store('public/payment_proofs');
        $order->payment_proof = str_replace('public/', 'storage/', $path);
        $order->save();

        return redirect()->route('pemesanan.show', $order->id)
            ->with('success', 'Bukti pembayaran berhasil diunggah. Klik "Saya Sudah Bayar" untuk konfirmasi.');
    }

    /**
     * Hitung total harga berdasarkan rute dan jumlah tiket
     */
    private function calculateTotal($rute, $jumlah)
    {
        $hargaPerRute = [
            'Jakarta - Bandung'     => 150000,
            'Bandung - Yogyakarta'  => 300000,
            'Jakarta - Surabaya'    => 400000,
        ];

        $hargaRute = $hargaPerRute[$rute] ?? 0;
        return $hargaRute * $jumlah;
    }
}
