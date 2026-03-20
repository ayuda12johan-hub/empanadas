<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'POS Empanadas') | Sistema POS</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f0f2f5;
            color: #333;
            min-height: 100vh;
        }

        /* NAV */
        nav {
            background: linear-gradient(135deg, #c0392b, #922b21);
            padding: 0 24px;
            display: flex;
            align-items: center;
            gap: 0;
            box-shadow: 0 2px 8px rgba(0,0,0,.25);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .nav-brand {
            font-size: 1.2rem;
            font-weight: 700;
            color: #fff;
            text-decoration: none;
            padding: 14px 0;
            margin-right: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .nav-brand span { font-size: 1.4rem; }

        nav a {
            color: rgba(255,255,255,.85);
            text-decoration: none;
            padding: 16px 16px;
            font-size: .92rem;
            font-weight: 500;
            transition: background .2s, color .2s;
            border-bottom: 3px solid transparent;
        }

        nav a:hover, nav a.active {
            background: rgba(255,255,255,.12);
            color: #fff;
            border-bottom-color: #f9ca24;
        }

        .nav-sep {
            margin-left: auto;
            color: rgba(255,255,255,.4);
            font-size: .8rem;
            padding: 16px 0;
        }

        /* MAIN */
        main { max-width: 1200px; margin: 0 auto; padding: 24px 16px; }

        /* ALERTS */
        .alert {
            padding: 12px 18px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: .95rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-success { background: #d4edda; border-left: 4px solid #28a745; color: #155724; }
        .alert-error   { background: #f8d7da; border-left: 4px solid #dc3545; color: #721c24; }
        .alert-info    { background: #d1ecf1; border-left: 4px solid #17a2b8; color: #0c5460; }

        /* CARD */
        .card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 1px 6px rgba(0,0,0,.08);
            padding: 24px;
            margin-bottom: 24px;
        }

        .card-title {
            font-size: 1.15rem;
            font-weight: 700;
            color: #922b21;
            margin-bottom: 18px;
            padding-bottom: 12px;
            border-bottom: 2px solid #f5e6e6;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* TABLE */
        table { width: 100%; border-collapse: collapse; }
        th {
            background: #f8f0f0;
            color: #922b21;
            font-weight: 600;
            padding: 10px 14px;
            text-align: left;
            font-size: .85rem;
            text-transform: uppercase;
            letter-spacing: .5px;
        }
        td { padding: 11px 14px; border-bottom: 1px solid #f0f0f0; font-size: .93rem; }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background: #fdf7f7; }

        /* BUTTONS */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 18px;
            border-radius: 7px;
            border: none;
            cursor: pointer;
            font-size: .9rem;
            font-weight: 600;
            text-decoration: none;
            transition: opacity .2s, transform .1s;
        }
        .btn:hover { opacity: .88; transform: translateY(-1px); }
        .btn:active { transform: translateY(0); }

        .btn-primary   { background: #c0392b; color: #fff; }
        .btn-secondary { background: #6c757d; color: #fff; }
        .btn-success   { background: #27ae60; color: #fff; }
        .btn-warning   { background: #f39c12; color: #fff; }
        .btn-danger    { background: #e74c3c; color: #fff; }
        .btn-outline   { background: transparent; border: 2px solid #c0392b; color: #c0392b; }
        .btn-sm        { padding: 5px 12px; font-size: .82rem; }

        /* FORM */
        .form-group { margin-bottom: 18px; }
        label { display: block; font-weight: 600; margin-bottom: 6px; font-size: .9rem; color: #555; }
        input[type=text], input[type=number], input[type=date],
        select, textarea {
            width: 100%;
            padding: 9px 13px;
            border: 2px solid #e0e0e0;
            border-radius: 7px;
            font-size: .93rem;
            transition: border-color .2s;
            outline: none;
            font-family: inherit;
        }
        input:focus, select:focus, textarea:focus { border-color: #c0392b; }
        .form-error { color: #dc3545; font-size: .82rem; margin-top: 4px; }

        /* BADGE */
        .badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: .78rem;
            font-weight: 600;
        }
        .badge-green  { background: #d4edda; color: #155724; }
        .badge-red    { background: #f8d7da; color: #721c24; }
        .badge-blue   { background: #d1ecf1; color: #0c5460; }
        .badge-yellow { background: #fff3cd; color: #856404; }

        @yield('extra-styles')
    </style>
</head>
<body>

<nav>
    <a href="/" class="nav-brand"><span>🥟</span> POS Empanadas</a>
    <a href="{{ route('pos.index') }}" class="{{ request()->is('pos*') ? 'active' : '' }}">🛒 Punto de Venta</a>
    <a href="{{ route('admin.productos.index') }}" class="{{ request()->is('admin/productos*') ? 'active' : '' }}">📦 Productos</a>
    <a href="{{ route('admin.clientes.index') }}" class="{{ request()->is('admin/clientes*') ? 'active' : '' }}">👥 Clientes</a>
    <a href="{{ route('admin.informes.index') }}" class="{{ request()->is('admin/informes*') ? 'active' : '' }}">📊 Informes</a>
    <span class="nav-sep">Sistema v1.0</span>
</nav>

<main>
    @if(session('success'))
        <div class="alert alert-success">✅ {{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-error">❌ {{ session('error') }}</div>
    @endif

    @yield('content')
</main>

@yield('scripts')
</body>
</html>
