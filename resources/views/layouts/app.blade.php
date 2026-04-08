<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rumah IT</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <style>
        /* Style Modal Logout */
        .logout-modal {
            display: none; /* Hidden by default */
            position: fixed;
            z-index: 2000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5); /* Black w/ opacity */
            justify-content: center;
            align-items: center;
            animation: fadeIn 0.3s;
        }

        .logout-content {
            background-color: #e2e2e2;
            padding: 20px;
            border-radius: 20px;
            width: 90%;
            max-width: 350px;
            text-align: center;
            position: relative;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }

        .logout-buttons {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-top: 20px;
        }

        .btn-cancel {
            background-color: #ff0000;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            font-size: 0.9rem;
        }

        .btn-confirm {
            background-color: transparent;
            color: #ff0000;
            border: 1px solid #ff0000;
            padding: 12px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            font-size: 0.9rem;
        }

        @keyframes fadeIn {
            from {opacity: 0;}
            to {opacity: 1;}
        }
    </style>
</head>
<body>

    @yield('content')

    <!-- Modal Logout -->
    <div id="logoutModal" class="logout-modal">
        <div class="logout-content">
            <!-- Gambar Kucing Menangis -->
            <img src="{{ asset('assets/img/cat2.png') }}" onerror="this.src='https://placehold.co/150x120/png?text=Sad+Cat'" style="width: 150px; margin-bottom: 15px;">
            
            <h3 style="font-size: 1.1rem; margin-bottom: 10px; color: #333;">Oh Tidak! Anda ingin keluar<br>Apakah anda yakin?</h3>
            
            <div class="logout-buttons">
                <button class="btn-cancel" onclick="closeLogoutModal()">Tidak, saya hanya bercanda</button>
                <button class="btn-confirm" onclick="document.getElementById('logout-form').submit()">Ya, saya ingin keluar</button>
            </div>
        </div>
    </div>

    <!-- Form Logout Tersembunyi -->
    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>

    <script>
        function showLogoutModal() {
            document.getElementById('logoutModal').style.display = 'flex';
        }

        function closeLogoutModal() {
            const modal = document.getElementById('logoutModal');
            modal.style.opacity = '0';
            setTimeout(() => {
                modal.style.display = 'none';
                modal.style.opacity = '1';
            }, 300);
        }
    </script>
</body>
</html>