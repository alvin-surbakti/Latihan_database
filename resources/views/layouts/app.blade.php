<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Menu Makanan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

        <style>
    :root {
        --primary-dark: #1c1c1c;     
        --primary-gold: #d4af37;  
        --secondary-bg: #f7f7f7;    
        --text-main: #222;
        --text-muted: #777;
        --card-bg: #ffffff;
    }

    body {
        background-color: var(--secondary-bg);
        font-family: 'Poppins', sans-serif;
        color: var(--text-main);
    }

    .navbar {
        background-color: var(--primary-dark);
        border-bottom: 2px solid var(--primary-gold);
        box-shadow: 0 2px 10px rgba(0,0,0,0.15);
    }

    .navbar-brand {
        font-weight: 700;
        color: var(--primary-gold) !important;
        letter-spacing: 0.8px;
        display: flex;
        align-items: center;
    }

    .navbar-brand i {
        color: var(--primary-gold);
        margin-right: 10px;
    }

    .main-container {
        max-width: 1100px;
        margin-top: 50px;
        margin-bottom: 60px;
    }

    .alert {
        border-radius: 12px;
        font-weight: 500;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    footer {
        background-color: var(--primary-dark);
        border-top: 1px solid var(--primary-gold);
        text-align: center;
        padding: 18px 0;
        color: #ccc;
        font-size: 0.9rem;
    }

    footer a {
        text-decoration: none;
        color: var(--primary-gold);
        font-weight: 500;
    }

    footer a:hover {
        color: #fff;
    }

    .btn-premium {
        background-color: var(--primary-gold);
        color: #fff;
        border: none;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-premium:hover {
        background-color: #c19e2e;
        color: #fff;
        box-shadow: 0 4px 12px rgba(212, 175, 55, 0.4);
    }

    .card-premium {
        background: var(--card-bg);
        border: 1px solid rgba(0,0,0,0.05);
        border-radius: 16px;
        box-shadow: 0 4px 14px rgba(0,0,0,0.08);
        padding: 24px;
    }

    .table thead {
        background-color: var(--primary-dark);
        color: var(--primary-gold);
            font-weight: 600;
    }

    .table tbody tr {
        transition: all 0.2s ease;
    }

    .table tbody tr:hover {
        background-color: rgba(212,175,55,0.05);
    }

    .btn-edit {
        background-color: var(--primary-dark);
        color: var(--primary-gold);
        border: 1px solid var(--primary-gold);
        font-weight: 500;
    }

    .btn-edit:hover {
        background-color: var(--primary-gold);
        color: #fff;
    }

    .btn-delete {
        background-color: transparent;
        border: 1px solid #c0392b;
        color: #c0392b;
        font-weight: 500;
    }

    .btn-delete:hover {
        background-color: #c0392b;
        color: #fff;
    }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="{{ url('/') }}">
        <i class="fas fa-utensils"></i> Menu Makanan
        </a>
    </div>
    </nav>

    <div class="container main-container">
    @if(session('success'))
    <div id="alertMessage" class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>

    <script>
        setTimeout(() => {
        const alertBox = document.getElementById('alertMessage');
        if (alertBox) {
            const bsAlert = new bootstrap.Alert(alertBox);
            bsAlert.close();
        }
        }, 3000);
    </script>
    @endif

    @yield('content')
    </div>

    <footer>
    <div class="container">
        <p class="mb-0">&copy; {{ date('Y') }} <a href="#">xnawasena</a>. Semua hak dilindungi.</p>
    </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.
