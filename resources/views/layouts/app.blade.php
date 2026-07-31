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
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root {
            --perfect-pear: #F3EEB6;
            --avocado-cream: #D4DB74;
            --green-jujube: #9ABF17;
            --delltone: #84BF93;
            --peppermint: #AED9C5;
            --sparkling-frost: #DDECF1;
            --sidebar-width: 280px;
            --text-main: #1A2B1E;
            --text-muted: #64748b;
            --bg-body: #f8fafc;
        }

        /* Custom SweetAlert2 Styling */
        .swal2-popup {
            border-radius: 2rem !important;
            background: rgba(255, 255, 255, 0.9) !important;
            backdrop-filter: blur(15px) !important;
            border: 1px solid rgba(132, 191, 147, 0.2) !important;
            font-family: 'Plus Jakarta Sans', sans-serif !important;
        }
        .swal2-title {
            color: var(--text-main) !important;
            font-weight: 800 !important;
        }
        .swal2-confirm {
            background: linear-gradient(135deg, var(--green-jujube), var(--delltone)) !important;
            border-radius: 1rem !important;
            padding: 0.8rem 2rem !important;
            font-weight: 700 !important;
            box-shadow: 0 4px 12px rgba(154, 191, 23, 0.2) !important;
        }
        .swal2-cancel {
            border-radius: 1rem !important;
            padding: 0.8rem 2rem !important;
            font-weight: 700 !important;
        }
        .swal2-success-circular-line, .swal2-success-fix {
            display: none !important;
        }
        .swal2-icon.swal2-success {
            border-color: var(--green-jujube) !important;
            color: var(--green-jujube) !important;
        }
        .swal2-icon.swal2-success [class^='swal2-success-line'] {
            background-color: var(--green-jujube) !important;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--text-main);
            background-color: #f6f9f0;
            background-image:
                radial-gradient(at 0% 0%, rgba(221, 236, 241, 0.8) 0px, transparent 50%),
                radial-gradient(at 100% 0%, rgba(243, 238, 182, 0.6) 0px, transparent 50%),
                radial-gradient(at 100% 100%, rgba(174, 217, 197, 0.4) 0px, transparent 50%),
                radial-gradient(at 0% 100%, rgba(212, 219, 116, 0.3) 0px, transparent 50%),
                url("data:image/svg+xml,%3Csvg width='100' height='100' viewBox='0 0 100 100' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M11 18c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm48 25c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm-43-7c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm63 31c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM34 90c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm56-76c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM12 86c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zm66-3c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zm-46-45c.552 0 1-.448 1-1s-.448-1-1-1-1 .448-1 1 .448 1 1 1zm26 18c.552 0 1-.448 1-1s-.448-1-1-1-1 .448-1 1 .448 1 1 1zm16 18c.552 0 1-.448 1-1s-.448-1-1-1-1 .448-1 1 .448 1 1 1zM9 56c.552 0 1-.448 1-1s-.448-1-1-1-1 .448-1 1 .448 1 1 1zm73 28c.552 0 1-.448 1-1s-.448-1-1-1-1 .448-1 1 .448 1 1 1zm-67-30c.552 0 1-.448 1-1s-.448-1-1-1-1 .448-1 1 .448 1 1 1zm4-34c.552 0 1-.448 1-1s-.448-1-1-1-1 .448-1 1 .448 1 1 1zm62 51c.552 0 1-.448 1-1s-.448-1-1-1-1 .448-1 1 .448 1 1 1z' fill='%239abf17' fill-opacity='0.03' fill-rule='evenodd'/%3E%3C/svg%3E");
            background-attachment: fixed;
            overflow-x: hidden;
        }

        .wrapper {
            display: flex;
            width: 100%;
            align-items: stretch;
            position: relative;
        }

        .wrapper::before {
            content: '';
            position: fixed;
            top: 20%;
            left: 20%;
            width: 300px;
            height: 300px;
            background: var(--sparkling-frost);
            filter: blur(100px);
            opacity: 0.5;
            z-index: -1;
            animation: float 20s infinite alternate;
        }

        .wrapper::after {
            content: '';
            position: fixed;
            bottom: 10%;
            right: 10%;
            width: 400px;
            height: 400px;
            background: var(--perfect-pear);
            filter: blur(120px);
            opacity: 0.4;
            z-index: -1;
            animation: float 25s infinite alternate-reverse;
        }

        @keyframes float {
            from { transform: translate(0, 0) rotate(0deg); }
            to { transform: translate(100px, 50px) rotate(15deg); }
        }

        #sidebar {
            min-width: var(--sidebar-width);
            max-width: var(--sidebar-width);
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(20px);
            color: var(--text-main);
            transition: all 0.3s;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            z-index: 1001;
            border-right: 1px solid rgba(132, 191, 147, 0.2);
            display: flex;
            flex-direction: column;
        }

        #sidebar .sidebar-header {
            padding: 2rem 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .brand-logo {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, var(--green-jujube), var(--delltone));
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            box-shadow: 0 4px 12px rgba(154, 191, 23, 0.2);
        }

        #sidebar ul.components {
            padding: 0 1rem;
            flex-grow: 1;
            overflow-y: auto;
            scrollbar-width: thin;
            scrollbar-color: var(--peppermint) transparent;
        }

        #sidebar ul.components::-webkit-scrollbar {
            width: 4px;
        }

        #sidebar ul.components::-webkit-scrollbar-thumb {
            background: rgba(132, 191, 147, 0.3);
            border-radius: 10px;
        }

        #sidebar ul.components::-webkit-scrollbar-track {
            background: transparent;
        }

        #sidebar ul li {
            list-style: none;
            margin-bottom: 0.5rem;
        }

        #sidebar ul li a {
            padding: 0.8rem 1rem;
            font-size: 0.95rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.85rem;
            color: var(--text-muted);
            text-decoration: none;
            border-radius: 0.75rem;
            transition: all 0.2s;
        }

        #sidebar ul li a i {
            font-size: 1.2rem;
            transition: all 0.2s;
        }

        #sidebar ul li a:hover {
            color: var(--green-jujube);
            background: rgba(154, 191, 23, 0.05);
        }

        #sidebar ul li a.active {
            color: white;
            background: var(--green-jujube);
            box-shadow: 0 4px 12px rgba(154, 191, 23, 0.25);
        }

        #sidebar ul li a.active i {
            color: white;
        }

        #content {
            width: calc(100% - var(--sidebar-width));
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            transition: all 0.3s;
        }

        .top-navbar {
            padding: 1.25rem 2rem;
            background: rgba(255, 255, 255, 0.4);
            backdrop-filter: blur(10px);
            position: sticky;
            top: 0;
            z-index: 1000;
            border-bottom: 1px solid rgba(132, 191, 147, 0.1);
        }

        .main-container {
            padding: 1rem 2.5rem 4rem 2.5rem;
        }

        .card-soft {
            background: rgba(255, 255, 255, 0.6);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.5);
            border-radius: 1.25rem;
            box-shadow: 0 8px 32px rgba(132, 191, 147, 0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card-interactive:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(154, 191, 23, 0.15);
            background: rgba(255, 255, 255, 0.85);
        }

        .text-gradient {
            background: linear-gradient(135deg, var(--green-jujube), var(--delltone));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .btn-isp {
            background: linear-gradient(135deg, var(--green-jujube), var(--delltone));
            border: none;
            color: white !important;
            font-weight: 700;
            padding: 0.75rem 1.5rem;
            border-radius: 0.85rem;
            box-shadow: 0 4px 12px rgba(154, 191, 23, 0.2);
            transition: all 0.3s;
        }

        .btn-isp:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(154, 191, 23, 0.3);
            filter: brightness(1.05);
        }

        .badge-isp-active {
            background-color: #9ABF17 !important;
            color: #ffffff !important;
            padding: 0.5rem 1rem !important;
            font-weight: 700 !important;
            border: none !important;
        }

        .badge-isp-inactive {
            background-color: #64748b !important;
            color: #ffffff !important;
            padding: 0.5rem 1rem !important;
            font-weight: 700 !important;
            border: none !important;
        }

        .table thead th {
            background-color: rgba(221, 236, 241, 0.5);
            border-bottom: 1px solid rgba(132, 191, 147, 0.2);
            color: var(--text-muted);
            text-transform: uppercase;
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.05em;
            padding: 1.25rem 1.5rem;
        }

        .table tbody td {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid rgba(132, 191, 147, 0.05);
            font-size: 0.95rem;
        }


        .form-control.is-invalid, .form-select.is-invalid {
            border-color: #ff6b6b !important;
            background-image: none !important;
            box-shadow: 0 0 0 0.25rem rgba(255, 107, 107, 0.1) !important;
        }

        .invalid-feedback-isp {
            color: #ff6b6b;
            font-size: 0.8rem;
            font-weight: 600;
            margin-top: 0.4rem;
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }

        .invalid-feedback-isp::before {
            content: '\F33A'; /* bi-exclamation-circle-fill */
            font-family: 'bootstrap-icons';
        }

        .form-label {
            font-weight: 700;
            color: var(--text-main);
            margin-bottom: 0.6rem;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.02em;
        }

        .form-control, .form-select {
            border-radius: 0.75rem;
            padding: 0.75rem 1rem;
            border: 1.5px solid rgba(132, 191, 147, 0.15);
            background-color: rgba(255, 255, 255, 0.6);
            transition: all 0.2s ease;
        }

        .form-control:focus, .form-select:focus {
            background-color: #fff;
            border-color: var(--green-jujube);
            box-shadow: 0 0 0 0.25rem rgba(154, 191, 23, 0.1);
        }

        .input-group-text button, .input-group-text {
            border-radius: 0.75rem;
            border: 1.5px solid rgba(132, 191, 147, 0.15);
            transition: all 0.2s ease;
        }

        .input-group button.input-group-text:hover {
            background-color: var(--green-jujube) !important;
            border-color: var(--green-jujube) !important;
        }

        .input-group button.input-group-text:hover i {
            color: white !important;
        }

        @media (max-width: 992px) {
            #sidebar {
                margin-left: calc(-1 * var(--sidebar-width));
            }
            #sidebar.active {
                margin-left: 0;
            }
            #content {
                width: 100%;
                margin-left: 0;
            }
        }

        .fade-up {
            animation: fadeUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) both;
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

<div class="wrapper">
    <nav id="sidebar">
        <div class="sidebar-header">
            <div class="brand-logo">
                <i class="bi bi-router"></i>
            </div>
            <span class="fs-4 fw-bold text-gradient">Sistema ISP</span>
        </div>

        <ul class="components">
            <p class="text-uppercase small fw-bold text-muted px-3 mb-3" style="letter-spacing: 0.1em; opacity: 0.6;">Menú Principal</p>
            <li>
                <a href="{{ route('inicio') }}" class="{{ request()->routeIs('inicio') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2-fill"></i> Dashboard
                </a>
            </li>

            @if(auth()->user()->role === 'admin')
            <li>
                <a href="{{ route('clientes.index') }}" class="{{ request()->routeIs('clientes.*') ? 'active' : '' }}">
                    <i class="bi bi-people-fill"></i> Clientes
                </a>
            </li>
            <li>
                <a href="{{ route('planes-servicio.index') }}" class="{{ request()->routeIs('planes-servicio.*') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i> Planes de Servicio
                </a>
            </li>
            @endif

            @if(in_array(auth()->user()->role, ['admin', 'tecnico']))
            <li>
                <a href="{{ route('inventario-equipos.index') }}" class="{{ request()->routeIs('inventario-equipos.*') ? 'active' : '' }}">
                    <i class="bi bi-router-fill"></i> Inventario
                </a>
            </li>
            @endif

            @if(auth()->user()->role === 'admin')
            <li>
                <a href="{{ route('papelera.index') }}" class="{{ request()->routeIs('papelera.*') ? 'active' : '' }}">
                    <i class="bi bi-trash-fill"></i> Papelera
                </a>
            </li>
            @endif

            <p class="text-uppercase small fw-bold text-muted px-3 mt-4 mb-3" style="letter-spacing: 0.1em; opacity: 0.6;">Operaciones</p>
            <li>
                <a href="{{ route('tickets-soporte.index') }}" class="{{ request()->routeIs('tickets-soporte.*') ? 'active' : '' }}">
                    <i class="bi bi-life-preserver"></i> Tickets de Soporte
                </a>
            </li>
            <li>
                <a href="{{ route('facturacion.index') }}" class="{{ request()->routeIs('facturacion.*') ? 'active' : '' }}">
                    <i class="bi bi-receipt-cutoff"></i> Facturación
                </a>
            </li>

            @if(auth()->user()->role === 'admin')
            <li>
                <a href="{{ route('empleados.index') }}" class="{{ request()->routeIs('empleados.*') ? 'active' : '' }}">
                    <i class="bi bi-person-vcard-fill"></i> Empleados
                </a>
            </li>
            @endif
        </ul>

        <div class="p-4 mt-auto">
        </div>
    </nav>

    <div id="content">
        <nav class="top-navbar d-flex justify-content-between align-items-center">
            <h4 class="fw-bold mb-0">
                @yield('page_title', 'Bienvenido al Sistema')
            </h4>
            <div class="d-flex align-items-center gap-3">
                <div class="dropdown">
                    <button class="btn btn-light rounded-circle p-2" type="button" data-bs-toggle="dropdown">
                        <i class="bi bi-bell text-muted"></i>
                    </button>
                </div>
                <a href="{{ route('perfil') }}" class="d-flex align-items-center gap-2 ps-3 border-start text-decoration-none">
                    <div class="bg-light rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                        <i class="bi bi-person text-muted"></i>
                    </div>
                    <div>
                        <small class="d-block fw-bold text-main" style="line-height: 1;">{{ auth()->user()->name }}</small>
                        <small class="text-muted text-uppercase" style="font-size: 0.65rem; font-weight: 800;">{{ auth()->user()->role }}</small>
                    </div>
                </a>
            </div>
        </nav>

        <div class="main-container">
            @yield('content')
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Global SweetAlert2 Configuration
    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    });

    // Handle Flash Messages
    @if(session('success'))
        Toast.fire({
            icon: 'success',
            title: "{{ session('success') }}"
        });
    @endif

    @if(session('error'))
        Toast.fire({
            icon: 'error',
            title: "{{ session('error') }}"
        });
    @endif

    // Global Delete Confirmation
    document.addEventListener('submit', function(e) {
        if (e.target.classList.contains('delete-form')) {
            e.preventDefault();
            const form = e.target;

            Swal.fire({
                title: '¿Estás seguro?',
                text: "Esta acción no se puede deshacer.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        }
    });

    // Global Restore Confirmation
    document.addEventListener('submit', function(e) {
        if (e.target.classList.contains('restore-form')) {
            e.preventDefault();
            const form = e.target;

            Swal.fire({
                title: '¿Restaurar elemento?',
                text: "El elemento volverá a estar activo en el sistema.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Sí, restaurar',
                cancelButtonText: 'Cancelar',
                reverseButtons: true,
                confirmButtonColor: '#9ABF17'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        }
    });
</script>
@stack('scripts')
</body>
</html>
