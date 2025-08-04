<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TicketController extends Controller
{
    public function dashboard()
{
    return view('dashboard'); // gabungan tiket & chat bubble
}


    public function index()
    {
        return view('tickets.index');
    }

    public function store(Request $request)
    {
        $request->validate([
            'rute' => 'required|string',
            'jumlah' => 'required|integer|min:1',
            'tanggal' => 'required|date',
            'pembayaran' => 'required|string'
        ]);

        DB::table('tickets')->insert([
            'user_id' => Auth::id(),
            'rute' => $request->rute,
            'jumlah' => $request->jumlah,
            'tanggal' => $request->tanggal,
            'pembayaran' => $request->pembayaran,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return redirect()->route('pesan.index')->with('success', 'Tiket berhasil dipesan!');
    }
}
