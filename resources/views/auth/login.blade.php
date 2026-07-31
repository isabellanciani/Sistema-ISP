<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso - Sistema ISP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --perfect-pear: #F3EEB6;
            --avocado-cream: #D4DB74;
            --green-jujube: #9ABF17;
            --delltone: #84BF93;
            --peppermint: #AED9C5;
            --sparkling-frost: #DDECF1;
            --text-main: #1A2B1E;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--text-main);
            background-color: #f6f9f0;
            margin: 0;
            padding: 0;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
        }


        .bg-animation {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image:
                radial-gradient(at 0% 0%, rgba(221, 236, 241, 0.8) 0px, transparent 50%),
                radial-gradient(at 100% 0%, rgba(243, 238, 182, 0.6) 0px, transparent 50%),
                radial-gradient(at 100% 100%, rgba(174, 217, 197, 0.4) 0px, transparent 50%),
                radial-gradient(at 0% 100%, rgba(212, 219, 116, 0.3) 0px, transparent 50%);
            z-index: 0;
        }

        .orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(50px);
            opacity: 0.5;
            z-index: 1;
            animation: float-orb 15s infinite alternate ease-in-out;
        }

        .orb-1 { width: 350px; height: 350px; background: var(--green-jujube); top: -5%; left: -5%; }
        .orb-2 { width: 450px; height: 450px; background: var(--avocado-cream); bottom: -10%; right: -5%; animation-delay: -5s; }
        .orb-3 { width: 300px; height: 300px; background: var(--delltone); top: 20%; right: 15%; animation-duration: 20s; }
        .orb-4 { width: 250px; height: 250px; background: var(--peppermint); bottom: 20%; left: 10%; animation-duration: 18s; }

        @keyframes float-orb {
            0% { transform: translate(0, 0) scale(1); }
            50% { transform: translate(100px, 40px) scale(1.1); }
            100% { transform: translate(-20px, 80px) scale(0.9); }
        }

        .login-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(15px);
            border-radius: 2rem;
            border-left: 5px solid var(--green-jujube);
            box-shadow: 0 20px 60px rgba(132, 191, 147, 0.25);
            width: 100%;
            max-width: 400px;
            padding: 2.5rem;
            position: relative;
            z-index: 10;
        }

        .brand-logo {
            width: 56px;
            height: 56px;
            background: linear-gradient(135deg, var(--green-jujube), var(--delltone));
            border-radius: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.8rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 8px 16px rgba(154, 191, 23, 0.2);
        }

        .form-label {
            font-weight: 700;
            color: var(--text-main);
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 0.5rem;
        }

        .form-control {
            border-radius: 0.85rem;
            padding: 0.75rem 1.1rem;
            border: 1.5px solid rgba(132, 191, 147, 0.15);
            font-weight: 500;
            background: rgba(255, 255, 255, 0.9);
        }

        .form-control:focus {
            background: #fff;
            border-color: var(--green-jujube);
            box-shadow: 0 0 0 0.25rem rgba(154, 191, 23, 0.1);
        }

        .input-group-text {
            border-radius: 0 0.85rem 0.85rem 0 !important;
            background: white;
            border: 1.5px solid rgba(132, 191, 147, 0.15);
            border-left: none;
            cursor: pointer;
            color: var(--green-jujube);
        }

        .btn-isp {
            background: linear-gradient(135deg, var(--green-jujube), var(--delltone));
            border: none;
            color: white;
            font-weight: 800;
            padding: 0.9rem;
            border-radius: 1rem;
            width: 100%;
            transition: all 0.3s;
            margin-top: 1rem;
        }

        .btn-isp:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(154, 191, 23, 0.2);
        }
    </style>
</head>
<body>
    <div class="bg-animation">
        <div class="orb orb-1"></div>
        <div class="orb orb-2"></div>
        <div class="orb orb-3"></div>
        <div class="orb orb-4"></div>
    </div>

    <div class="login-card">
        <div class="brand-logo">
            <i class="bi bi-router"></i>
        </div>
        <h4 class="fw-bold mb-1">Acceso al Sistema</h4>
        <p class="text-muted small mb-4">Ingrese sus credenciales de ISP</p>

        @if ($errors->any())
            <div class="alert alert-danger border-0 small py-2 px-3 mb-4 rounded-3" style="background: #fff5f5; color: #c53030;">
                <i class="bi bi-exclamation-circle-fill me-2"></i> {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.submit') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Correo</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus placeholder="correo@ejemplo.com">
            </div>

            <div class="mb-4">
                <label class="form-label">Contraseña</label>
                <div class="input-group">
                    <input type="password" name="password" id="password" class="form-control" style="border-radius: 0.85rem 0 0 0.85rem !important;" required placeholder="••••••••">
                    <span class="input-group-text" onclick="togglePassword()">
                        <i class="bi bi-eye" id="toggleIcon"></i>
                    </span>
                </div>
            </div>

            <button type="submit" class="btn btn-isp">Ingresar</button>
        </form>
    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const icon = document.getElementById('toggleIcon');
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.classList.replace('bi-eye', 'bi-eye-slash');
            } else {
                passwordInput.type = 'password';
                icon.classList.replace('bi-eye-slash', 'bi-eye');
            }
        }
    </script>
</body>
</html>
