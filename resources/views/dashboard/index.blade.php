@extends('layouts.dashboard')

@section('content')
<div class="container mx-auto">
    <h2 class="text-2xl font-bold mb-4">Dashboard</h2>
    <p class="text-gray-600">Pilih menu di sidebar untuk mengelola fitur.</p>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6">
        <!-- Card Manajemen User -->
        <a href="{{ route('users.index') }}" class="bg-blue-600 text-white p-6 rounded-lg shadow hover:bg-blue-700 transition">
            <div class="flex items-center space-x-4">
                <i class="fas fa-users text-3xl"></i>
                <div>
                    <h4 class="text-lg font-semibold">Manajemen User</h4>
                    <p class="text-sm opacity-90">Kelola data pengguna</p>
                </div>
            </div>
        </a>

        <!-- Card Manajemen Tiket -->
        <a href="{{ route('tickets.index') }}" class="bg-green-600 text-white p-6 rounded-lg shadow hover:bg-green-700 transition">
            <div class="flex items-center space-x-4">
                <i class="fas fa-ticket-alt text-3xl"></i>
                <div>
                    <h4 class="text-lg font-semibold">Manajemen Tiket</h4>
                    <p class="text-sm opacity-90">Atur tiket perjalanan</p>
                </div>
            </div>
        </a>

        <!-- Card Chat -->
        <a href="{{ route('chats.index') }}" class="bg-yellow-500 text-white p-6 rounded-lg shadow hover:bg-yellow-600 transition">
            <div class="flex items-center space-x-4">
                <i class="fas fa-comment-dots text-3xl"></i>
                <div>
                    <h4 class="text-lg font-semibold">Chat</h4>
                    <p class="text-sm opacity-90">Pesan customer</p>
                </div>
            </div>
        </a>
    </div>
</div>
@endsection
