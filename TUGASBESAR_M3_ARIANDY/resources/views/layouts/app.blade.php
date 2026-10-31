<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Perpustakaan Digital')</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            color: #1e293b;
            background: #f3f6fb;
        }

        a { text-decoration: none; }

        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            padding: 16px 4%;
            background: white;
            border-bottom: 1px solid #e2e8f0;
        }

        .brand { font-size: 23px; font-weight: bold; }

        .nav-links { display: flex; gap: 8px; flex-wrap: wrap; }

        .nav-links a {
            padding: 10px 13px;
            color: #475569;
            border-radius: 8px;
        }

        .nav-links a:hover {
            color: #2563eb;
            background: #eff6ff;
        }

        main { max-width: 1450px; margin: 28px auto; padding: 0 24px; }

        .card {
            padding: 24px;
            background: white;
            border-radius: 14px;
            box-shadow: 0 5px 25px #0f172a08;
        }

        .header-content, .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            margin-bottom: 22px;
        }

        h1 { font-size: 25px; margin: 0 0 8px; }
        h2 { font-size: 19px; margin: 0 0 8px; }
        p { color: #64748b; line-height: 1.6; margin: 0; }

        .btn {
            display: inline-block;
            border: 0;
            border-radius: 8px;
            padding: 10px 14px;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
            text-align: center;
        }

        .btn-primary { background: #2563eb; color: white; }
        .btn-secondary { background: #eef2f7; color: #334155; }
        .btn-edit { background: #fef3c7; color: #92400e; }
        .btn-delete { background: #fee2e2; color: #b91c1c; }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
        }

        table { width: 100%; border-collapse: collapse; }

        th, td {
            padding: 14px;
            text-align: center;
            border-bottom: 1px solid #e2e8f0;
            font-size: 13px;
        }

        th { background: #f8fafc; text-transform: uppercase; }
        tbody tr:last-child td { border-bottom: 0; }
        tbody tr:hover { background: #f8fbff; }

        .action-buttons { display: flex; justify-content: center; gap: 7px; }
        .action-buttons form { margin: 0; }
        .empty-data { padding: 30px; color: #64748b; }

        .form-layout {
            display: grid;
            grid-template-columns: 0.7fr 1.6fr;
            gap: 25px;
        }

        .form-intro {
            padding: 22px;
            border-radius: 12px;
            background: #eff6ff;
            border: 1px solid #dbeafe;
        }

        .form-icon { font-size: 35px; margin-bottom: 15px; }
        .form-intro h2 { color: #1d4ed8; margin: 12px 0; }

        .form-content { min-width: 0; }

        .input-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
            margin-top: 18px;
        }

        .form-group { min-width: 0; }
        .form-group label {
            display: block;
            margin-bottom: 6px;
            font-size: 13px;
            font-weight: bold;
        }

        .form-control {
            display: block;
            width: 100%;
            min-height: 39px;
            padding: 10px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            font: inherit;
            font-size: 13px;
        }

        .form-control:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px #2563eb18;
        }

        textarea.form-control { height: 65px; resize: vertical; }
        .full-width { grid-column: 1 / -1; }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 9px;
            margin-top: 18px;
            padding-top: 15px;
            border-top: 1px solid #e2e8f0;
        }

        .error-text { display: block; color: #dc2626; font-size: 12px; margin-top: 5px; }

        .alert {
            padding: 12px 16px;
            margin-bottom: 18px;
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-radius: 9px;
            color: #166534;
        }

        @media (max-width: 800px) {
            nav { align-items: flex-start; flex-direction: column; }
            main { margin: 18px auto; padding: 0 14px; }
            .form-layout { grid-template-columns: 1fr; }
            .form-intro { padding: 16px; }
        }

        @media (max-width: 500px) {
            .card { padding: 16px; }
            .header-content, .page-header { align-items: flex-start; flex-direction: column; }
            .input-grid { grid-template-columns: 1fr; }
            .full-width { grid-column: auto; }
            .form-actions { flex-direction: column-reverse; }
            .form-actions .btn { width: 100%; }
            .nav-links { gap: 3px; }
            .nav-links a { padding: 8px; font-size: 12px; }
        }

        @media (min-width: 801px) and (max-height: 800px) {
            main { margin-top: 18px; }
            .card { padding: 20px; }
            .form-layout { gap: 20px; }
            .form-intro { padding: 17px; }
            .input-grid { gap: 10px 14px; margin-top: 13px; }
            textarea.form-control { height: 52px; }
            .form-actions { margin-top: 12px; padding-top: 10px; }
        }
    </style>
</head>

<body>
    <nav>
        <a href="{{ route('home') }}" class="brand">📚 Perpustakaan Digital</a>

        <div class="nav-links">
            <a href="{{ route('home') }}">Beranda</a>
            <a href="{{ route('buku.placeholder') }}">Data Buku</a>
            <a href="{{ route('anggota.placeholder') }}">Data Anggota</a>
            <a href="{{ route('penerbit.index') }}">Data Penerbit</a>
            <a href="{{ route('supplier.index') }}">Data Supplier</a>
        </div>
    </nav>

    <main>
        @if (session('success'))
            <div class="alert">✓ {{ session('success') }}</div>
        @endif

        @yield('content')
    </main>
</body>
</html>