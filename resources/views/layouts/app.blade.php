<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | EDUVIA</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --primary: #4f46e5;
            --primary-dark: #3730a3;
            --accent: #06b6d4;
            --bg: #f3f5fb;
        }
        * { font-family: 'Poppins', sans-serif; }
        body { background: var(--bg); color: #334155; }

        /* Sidebar */
        .sidebar {
            width: 260px; min-height: 100vh; position: fixed; top: 0; left: 0;
            background: linear-gradient(180deg, #1e1b4b 0%, #312e81 60%, #4338ca 100%);
            z-index: 100; display: flex; flex-direction: column;
        }
        .sidebar .brand { padding: 28px 24px 20px; color: #fff; }
        .sidebar .brand h4 { font-weight: 700; letter-spacing: 1px; margin: 0; }
        .sidebar .brand small { color: #a5b4fc; font-size: 11px; }
        .sidebar .menu-label {
            color: #818cf8; font-size: 11px; font-weight: 600;
            padding: 18px 24px 6px; letter-spacing: 1px;
        }
        .sidebar a {
            color: #c7d2fe; text-decoration: none; display: flex; align-items: center;
            padding: 12px 24px; margin: 2px 14px; border-radius: 10px; font-size: 14px;
            transition: .2s;
        }
        .sidebar a i { font-size: 18px; margin-right: 12px; }
        .sidebar a:hover { background: rgba(255,255,255,.1); color: #fff; }
        .sidebar a.active { background: #fff; color: var(--primary-dark); font-weight: 600; box-shadow: 0 4px 14px rgba(0,0,0,.2); }
        .sidebar .sidebar-footer { margin-top: auto; padding: 20px 24px; color: #818cf8; font-size: 11px; }

        /* Konten */
        .content { margin-left: 260px; padding: 28px 32px; min-height: 100vh; }

        /* Card */
        .card { border: 0; border-radius: 16px; box-shadow: 0 4px 20px rgba(30,27,75,.06); }
        .stat-card { transition: .25s; }
        .stat-card:hover { transform: translateY(-4px); box-shadow: 0 10px 28px rgba(79,70,229,.15); }
        .stat-icon {
            width: 54px; height: 54px; border-radius: 14px; display: flex;
            align-items: center; justify-content: center; font-size: 24px; color: #fff;
        }

        /* Tombol & form */
        .btn { border-radius: 10px; font-weight: 500; }
        .btn-primary { background: var(--primary); border-color: var(--primary); }
        .btn-primary:hover { background: var(--primary-dark); border-color: var(--primary-dark); }
        .form-control, .form-select { border-radius: 10px; padding: 10px 14px; border-color: #e2e8f0; }
        .form-control:focus, .form-select:focus { border-color: var(--primary); box-shadow: 0 0 0 .2rem rgba(79,70,229,.15); }
        .form-label { font-weight: 500; font-size: 14px; }

        /* Tabel */
        .table thead th {
            background: #eef2ff; color: var(--primary-dark); font-size: 13px;
            font-weight: 600; border: 0; padding: 14px;
        }
        .table tbody td { padding: 14px; border-color: #f1f5f9; vertical-align: middle; }
        .table-hover tbody tr:hover { background: #f8faff; }
       .avatar {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: linear-gradient(135deg, #4361ee, #ad00d8);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }
        .btn-icon { width: 34px; height: 34px; padding: 0; display: inline-flex; align-items: center; justify-content: center; border-radius: 8px; }

        .page-title { font-weight: 700; color: #1e1b4b; }

        @media (max-width: 768px) {
            .sidebar { position: static; width: 100%; min-height: auto; }
            .content { margin-left: 0; padding: 20px 16px; }
        }
    </style>
</head>
<body>

    @include('layouts.sidebar')

    <div class="content">
        @include('layouts.navbar')

        @if(session('success'))
            <div class="alert alert-success border-0 shadow-sm alert-dismissible fade show" style="border-radius:12px">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')

        @include('layouts.footer')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>