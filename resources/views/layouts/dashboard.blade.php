<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ZTRAVEL - Dashboard</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary-color: #0d6efd;
            --secondary-color: #6c757d;
            --background-light: #f8f9fa;
            --card-background: #ffffff;
            --text-dark: #343a40;
            --text-light: #ffffff;
        }
        body {
            font-family: 'Poppins', sans-serif;
            background: var(--background-light);
            color: var(--text-dark);
            margin: 0;
        }
        .sidebar {
            width: 250px;
            background: var(--primary-color);
            color: var(--text-light);
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            transition: all 0.3s ease;
        }
        .sidebar h4 {
            font-weight: 600;
            margin-bottom: 2rem;
        }
        .sidebar a {
            display: block;
            color: var(--text-light);
            padding: 12px 20px;
            text-decoration: none;
            font-weight: 500;
            transition: 0.3s;
            border-left: 5px solid transparent;
        }
        .sidebar a:hover,
        .sidebar a.active {
            background: rgba(255, 255, 255, 0.2);
            border-left: 5px solid var(--text-light);
            padding-left: 30px;
        }
        .content-container {
            margin-left: 250px;
            padding: 20px;
            transition: all 0.3s ease;
            min-height: 100vh;
        }
        .card-custom {
            background: var(--card-background);
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            margin-bottom: 20px;
            border: none;
        }
        .card-summary {
            background: linear-gradient(45deg, var(--primary-color), #4e90ff);
            color: var(--text-light);
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.2);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .card-summary:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
        }
        .card-summary .icon {
            font-size: 2.5rem;
        }
        .table thead {
            background: var(--primary-color);
            color: var(--text-light);
        }
        /* Modal */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0,0,0,0.4);
            justify-content: center;
            align-items: center;
        }
        .modal-content {
            background-color: #fefefe;
            padding: 20px;
            border-radius: 8px;
            width: 90%;
            max-width: 500px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }
            .content-container {
                margin-left: 0;
            }
        }
    </style>
</head>
<body class="bg-gray-100 flex">

    <!-- Sidebar -->
    <div class="sidebar p-6 flex flex-col items-center">
        <h4 class="text-2xl font-bold text-white mb-8">ZTRAVEL</h4>
        <ul class="nav flex-col w-full">
            <li class="nav-item">
                <a class="nav-link text-white {{ Request::routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                    <i class="fas fa-home me-2"></i>Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white {{ Request::routeIs('users.index') ? 'active' : '' }}" href="{{ route('users.index') }}">
                    <i class="fas fa-users me-2"></i>Manajemen User
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white {{ Request::routeIs('tickets.index') ? 'active' : '' }}" href="{{ route('tickets.index') }}">
                    <i class="fas fa-ticket-alt me-2"></i>Manajemen Tiket
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white {{ Request::routeIs('chats.index') ? 'active' : '' }}" href="{{ route('chats.index') }}">
                    <i class="fas fa-comment-dots me-2"></i>Pesan Customer
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white {{ Request::routeIs('profile.edit') ? 'active' : '' }}" href="{{ route('profile.edit') }}">
                    <i class="fas fa-user me-2"></i>Profil
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white {{ Request::routeIs('profile.edit') ? 'active' : '' }}" href="{{ route('profile.edit') }}">
                    <i class="fas fa-user me-2"></i>Profil Saya
                </a>
            </li>
            <li class="nav-item">
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
                <a class="nav-link text-white logout-link" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="fas fa-sign-out-alt me-2"></i>Logout
                </a>
            </li>
          
            
        </ul>
    </div>

    <!-- Content -->
    <div class="content-container flex-1 p-8">
        @yield('content')
    </div>

    <!-- Confirmation Modal -->
    <div id="confirmation-modal" class="modal">
        <div class="modal-content">
            <p id="modal-message" class="text-lg text-center mb-4">Apakah Anda yakin ingin menghapus data ini?</p>
            <div class="flex justify-center gap-4">
                <button id="confirm-delete-btn" class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 transition-colors">Hapus</button>
                <button id="cancel-delete-btn" class="bg-gray-400 text-white px-4 py-2 rounded-lg hover:bg-gray-500 transition-colors">Batal</button>
            </div>
        </div>
    </div>
    
    <script>
        let deleteCallback = null;
        window.showConfirmationModal = (collectionName, itemId, itemDescription) => {
            document.getElementById('modal-message').textContent = `Apakah Anda yakin ingin ${itemDescription}?`;
            document.getElementById('confirmation-modal').style.display = 'flex';
            deleteCallback = () => {
                fetch(`/${collectionName}/${itemId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                }).then(response => {
                    if (response.ok) {
                        alert('Data berhasil dihapus.');
                        window.location.reload();
                    } else {
                        alert('Gagal menghapus data.');
                    }
                }).catch(error => {
                    console.error('Error deleting data:', error);
                    alert('Gagal menghapus data.');
                });
                document.getElementById('confirmation-modal').style.display = 'none';
            };
        };

        document.getElementById('cancel-delete-btn').addEventListener('click', () => {
            document.getElementById('confirmation-modal').style.display = 'none';
            deleteCallback = null;
        });

        document.getElementById('confirm-delete-btn').addEventListener('click', () => {
            if (deleteCallback) deleteCallback();
        });
    </script>

    @stack('scripts')
</body>
</html>
