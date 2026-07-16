<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Sistema ISP') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --floral-white: #f7f4ea;
            --lavender: #ded9e2;
            --periwinkle: #c0b9dd;
            --wisteria-blue: #80a1d4;
            --pearl-aqua: #75c9c8;
            --text-main: #2d384c;
        }

        body {
            font-family: 'Outfit', sans-serif;
            color: var(--text-main);
            background:
                radial-gradient(at 15% 15%, rgba(117, 201, 200, 0.44) 0px, transparent 48%),
                radial-gradient(at 85% 15%, rgba(128, 161, 212, 0.46) 0px, transparent 48%),
                radial-gradient(at 50% 68%, rgba(192, 185, 221, 0.45) 0px, transparent 52%),
                radial-gradient(at 80% 88%, rgba(222, 217, 226, 0.4) 0px, transparent 45%),
                radial-gradient(at 20% 88%, rgba(247, 244, 234, 0.6) 0px, transparent 48%),
                linear-gradient(135deg, #f0f4fa 0%, #e3e9f4 100%);
            background-attachment: fixed;
            min-height: 100vh;
            opacity: 1;
            transition: opacity .35s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .isp-navbar {
            background: rgba(255, 255, 255, 0.72);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.45);
            box-shadow: 0 10px 30px rgba(128, 161, 212, 0.07);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .isp-navbar .nav-link,
        .isp-navbar .navbar-brand {
            color: var(--text-main) !important;
        }

        .isp-navbar .nav-link {
            opacity: .85;
            position: relative;
            transition: all .25s ease;
            font-weight: 500;
            padding: 0.5rem 1rem !important;
            border-radius: 0.75rem;
        }

        .isp-navbar .nav-link:hover {
            opacity: 1;
            color: var(--wisteria-blue) !important;
            background: rgba(128, 161, 212, 0.08);
        }

        .isp-navbar .nav-link.active {
            opacity: 1;
            color: var(--wisteria-blue) !important;
            background: rgba(128, 161, 212, 0.12);
            font-weight: 600;
        }

        .isp-shell {
            padding-top: 2.5rem;
            padding-bottom: 4rem;
        }

        .card-soft {
            border: 1px solid rgba(255, 255, 255, 0.65);
            border-radius: 1.5rem;
            box-shadow: 0 12px 34px rgba(128, 161, 212, 0.07);
            background: rgba(255, 255, 255, 0.5);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            transition: transform 0.35s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.35s ease, border-color 0.35s ease, background-color 0.35s ease;
        }

        /* Tarjetas Tintadas */
        .card-tint-aqua {
            background: rgba(117, 201, 200, 0.15);
            border-color: rgba(117, 201, 200, 0.38);
            box-shadow: 0 12px 34px rgba(117, 201, 200, 0.07);
        }
        .card-tint-wisteria {
            background: rgba(128, 161, 212, 0.14);
            border-color: rgba(128, 161, 212, 0.38);
            box-shadow: 0 12px 34px rgba(128, 161, 212, 0.07);
        }
        .card-tint-periwinkle {
            background: rgba(192, 185, 221, 0.18);
            border-color: rgba(192, 185, 221, 0.4);
            box-shadow: 0 12px 34px rgba(192, 185, 221, 0.07);
        }
        .card-tint-lavender {
            background: rgba(222, 217, 226, 0.22);
            border-color: rgba(222, 217, 226, 0.45);
            box-shadow: 0 12px 34px rgba(222, 217, 226, 0.07);
        }

        .card-interactive:hover {
            transform: translateY(-6px);
            background: rgba(255, 255, 255, 0.72);
            border-color: rgba(128, 161, 212, 0.45);
            box-shadow: 0 20px 38px rgba(128, 161, 212, 0.15);
        }

        .card-tint-aqua.card-interactive:hover {
            background: rgba(117, 201, 200, 0.24);
            border-color: rgba(117, 201, 200, 0.6);
            box-shadow: 0 20px 38px rgba(117, 201, 200, 0.22);
        }
        .card-tint-wisteria.card-interactive:hover {
            background: rgba(128, 161, 212, 0.22);
            border-color: rgba(128, 161, 212, 0.6);
            box-shadow: 0 20px 38px rgba(128, 161, 212, 0.22);
        }
        .card-tint-periwinkle.card-interactive:hover {
            background: rgba(192, 185, 221, 0.26);
            border-color: rgba(192, 185, 221, 0.6);
            box-shadow: 0 20px 38px rgba(192, 185, 221, 0.22);
        }
        .card-tint-lavender.card-interactive:hover {
            background: rgba(222, 217, 226, 0.32);
            border-color: rgba(222, 217, 226, 0.65);
            box-shadow: 0 20px 38px rgba(222, 217, 226, 0.22);
        }

        .fade-up {
            animation: fadeUp .5s cubic-bezier(0.16, 1, 0.3, 1) both;
        }

        .fade-up.delay-1 { animation-delay: .08s; }
        .fade-up.delay-2 { animation-delay: .16s; }
        .fade-up.delay-3 { animation-delay: .24s; }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(16px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .btn-isp {
            background: linear-gradient(135deg, var(--wisteria-blue), var(--pearl-aqua));
            border: 0;
            color: #fff !important;
            font-weight: 600;
            border-radius: 0.75rem;
            padding: 0.65rem 1.4rem;
            box-shadow: 0 8px 20px rgba(117, 201, 200, 0.3);
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .btn-isp:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 26px rgba(117, 201, 200, 0.45);
            filter: brightness(1.05);
        }

        .btn-isp:active {
            transform: translateY(0);
            box-shadow: 0 6px 15px rgba(117, 201, 200, 0.35);
        }

        /* Botón Premium Nuevo Cliente */
        .btn-premium-action {
            background: linear-gradient(135deg, var(--pearl-aqua) 0%, var(--wisteria-blue) 50%, var(--periwinkle) 100%);
            background-size: 200% auto;
            border: 1px solid rgba(255, 255, 255, 0.4);
            color: #fff !important;
            font-weight: 700;
            border-radius: 1rem;
            padding: 0.7rem 1.5rem;
            font-size: 0.92rem;
            box-shadow: 0 8px 22px rgba(117, 201, 200, 0.35), 0 0 0 1px rgba(255, 255, 255, 0.15) inset;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            text-decoration: none;
            position: relative;
            overflow: hidden;
            letter-spacing: 0.02em;
        }

        .btn-premium-action::before {
            content: '';
            position: absolute;
            top: 0;
            left: -75%;
            width: 50%;
            height: 100%;
            background: linear-gradient(to right, rgba(255, 255, 255, 0) 0%, rgba(255, 255, 255, 0.5) 100%);
            transform: skewX(-25deg);
            transition: 0.75s;
            opacity: 0.6;
        }

        .btn-premium-action:hover {
            transform: translateY(-4px) scale(1.03);
            box-shadow: 0 14px 28px rgba(117, 201, 200, 0.55), 0 4px 10px rgba(128, 161, 212, 0.2);
            background-position: right center;
            border-color: rgba(255, 255, 255, 0.7);
        }

        .btn-premium-action:hover::before {
            left: 125%;
        }

        .btn-premium-action:active {
            transform: translateY(-1px) scale(0.98);
            box-shadow: 0 6px 14px rgba(117, 201, 200, 0.4);
        }

        .btn-premium-action i {
            display: inline-block;
            transition: transform 0.6s cubic-bezier(0.34, 1.56, 0.64, 1);
            font-size: 1.1rem;
        }

        .btn-premium-action:hover i {
            transform: scale(1.2) rotate(360deg);
        }

        .text-isp {
            color: var(--wisteria-blue) !important;
        }

        .chip-soft {
            background: rgba(192, 185, 221, 0.25);
            color: #555e78;
            border: 1px solid rgba(192, 185, 221, 0.4);
            border-radius: 999px;
            padding: .4rem .9rem;
            font-size: .8rem;
            font-weight: 600;
            letter-spacing: 0.03em;
            text-transform: uppercase;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .nav-pills .nav-link {
            color: var(--text-main);
            font-weight: 500;
            border-radius: 0.75rem;
            padding: 0.5rem 1.2rem;
            transition: all 0.25s ease;
            border: 1px solid transparent;
        }

        .nav-pills .nav-link:hover {
            background: rgba(192, 185, 221, 0.2);
            color: var(--text-main);
        }

        .nav-pills .nav-link.active {
            background: linear-gradient(135deg, var(--wisteria-blue), var(--periwinkle));
            color: #fff;
            box-shadow: 0 6px 18px rgba(128, 161, 212, 0.25);
        }

        @keyframes float-slow {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-6px) rotate(6deg); }
        }

        .animate-float {
            animation: float-slow 4s ease-in-out infinite;
        }

        body.page-leave {
            opacity: 0;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark isp-navbar">
    <div class="container">
        <a class="navbar-brand fw-semibold" href="{{ route('inicio') }}">
            <i class="bi bi-router-fill me-2"></i> Sistema ISP
        </a>
        <button class="navbar-toggler text-white" type="button" data-bs-toggle="collapse" data-bs-target="#ispNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="ispNav">
            <ul class="navbar-nav ms-auto gap-lg-1">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('inicio') ? 'active' : '' }}" href="{{ route('inicio') }}">Inicio</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('clientes.*') ? 'active' : '' }}" href="{{ route('clientes.index') }}">Clientes</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('planes-servicio.*') ? 'active' : '' }}" href="{{ route('planes-servicio.index') }}">Planes</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('inventario-equipos.*') ? 'active' : '' }}" href="{{ route('inventario-equipos.index') }}">Inventario</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('empleados.*') ? 'active' : '' }}" href="{{ route('empleados.index') }}">Empleados</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('tickets-soporte.*') ? 'active' : '' }}" href="{{ route('tickets-soporte.index') }}">Tickets</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('facturacion.*') ? 'active' : '' }}" href="{{ route('facturacion.index') }}">Facturación</a></li>
            </ul>
        </div>
    </div>
</nav>

<main class="container isp-shell">
    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.querySelectorAll('a[href]').forEach((link) => {
        link.addEventListener('click', (event) => {
            const href = link.getAttribute('href');
            const sameWindow = link.target !== '_blank' && !event.ctrlKey && !event.metaKey && !event.shiftKey;
            const skip =
                !sameWindow ||
                !href ||
                href.startsWith('#') ||
                href.startsWith('mailto:') ||
                href.startsWith('tel:') ||
                link.hasAttribute('download');

            if (skip) {
                return;
            }

            const target = new URL(href, window.location.origin);
            if (target.origin !== window.location.origin || target.pathname === window.location.pathname && target.search === window.location.search) {
                return;
            }

            event.preventDefault();
            document.body.classList.add('page-leave');
            setTimeout(() => {
                window.location.href = target.href;
            }, 180);
        });
    });
</script>
@stack('scripts')
</body>
</html>
