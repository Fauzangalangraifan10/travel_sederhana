<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TicketController extends Controller
{
    public function index()
    {
        $tickets = Ticket::with('user')->get(); // ambil tiket beserta data user
        return view('tickets.index', compact('tickets'));
    }
    

    public function store(Request $request)
    {
        $request->validate([
            'rute' => 'required',
            'jumlah' => 'required|integer',
            'tanggal' => 'required|date',
            'pembayaran' => 'required'
        ]);

        Ticket::create([
            'rute' => $request->rute,
            'jumlah' => $request->jumlah,
            'tanggal' => $request->tanggal,
            'pembayaran' => $request->pembayaran,
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('tickets.index')->with('success', 'Tiket berhasil dipesan');
    }

    public function destroy(Ticket $ticket)
    {
        $ticket->delete();
        return redirect()->route('tickets.index')->with('success', 'Tiket berhasil dihapus');
    }
    
}
