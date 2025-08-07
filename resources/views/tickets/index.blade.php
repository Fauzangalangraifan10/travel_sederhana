@extends('layouts.dashboard')

@section('content')
<div class="container mx-auto">
    <h1 class="text-2xl font-bold mb-6">Daftar Tiket</h1>

    <!-- Tombol tambah tiket -->
    <div class="mb-4">
        <a href="{{ route('tickets.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded shadow">
            <i class="fas fa-plus"></i> Tambah Tiket
        </a>
    </div>

    <!-- Tabel tiket -->
    <div class="bg-white shadow rounded-lg overflow-hidden">
        <table class="min-w-full table-auto border-collapse">
            <thead class="bg-blue-600 text-white">
                <tr>
                    <th class="px-4 py-3 text-left">#</th>
                    <th class="px-4 py-3 text-left">User</th>
                    <th class="px-4 py-3 text-left">Rute</th>
                    <th class="px-4 py-3 text-left">Jumlah</th>
                    <th class="px-4 py-3 text-left">Tanggal</th>
                    <th class="px-4 py-3 text-left">Pembayaran</th>
                    <th class="px-4 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($tickets as $ticket)
                    <tr class="border-b hover:bg-gray-100">
                        <td class="px-4 py-2">{{ $ticket->id }}</td>
                        <td class="px-4 py-2">
                            {{ $ticket->user ? $ticket->user->name : 'Tidak ada user' }}
                        </td>
                        <td class="px-4 py-2">{{ $ticket->rute }}</td>
                        <td class="px-4 py-2">{{ $ticket->jumlah }}</td>
                        <td class="px-4 py-2">{{ $ticket->tanggal }}</td>
                        <td class="px-4 py-2">{{ $ticket->pembayaran }}</td>
                        <td class="px-4 py-2 text-center">
                            <div class="flex justify-center gap-2">
                                <a href="{{ route('tickets.edit', $ticket->id) }}" class="bg-yellow-400 hover:bg-yellow-500 text-white px-3 py-1 rounded">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('tickets.destroy', $ticket->id) }}" method="POST" onsubmit="return confirm('Yakin hapus tiket ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-gray-500">Tidak ada tiket tersedia</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
