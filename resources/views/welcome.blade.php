<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Halcones Gaming</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .social-icon {
            width: 45px;
            height: 45px;
            transition: transform 0.2s;
            cursor: pointer;
        }
        .social-icon:hover {
            transform: scale(1.2);
        }
    </style>
</head>
<body class="halcones-layout d-flex align-items-center justify-content-center">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 d-none d-lg-block text-center">
                <img src="{{ asset('assets/img/Halcon1.png') }}" class="img-fluid w-75" alt="Halcón Bienvenida">
            </div>

            <div class="col-lg-6 col-12 text-center">
                <div class="mx-auto" style="max-width: 400px;">
                    <div class="btn btn-primary rounded-pill w-100 fw-bold py-3 mb-4 shadow" style="cursor: default;">
                        Portal de usuarios
                    </div>

                    <div class="mb-3 text-start">
                        <label class="badge bg-primary rounded-pill px-3 mb-2">Usuario/Matrícula</label>
                        <input type="text" class="form-control rounded-pill border-0 py-2 bg-light shadow-sm">
                    </div>

                    <div class="mb-4 text-start">
                        <label class="badge bg-primary rounded-pill px-3 mb-2">Contraseña</label>
                        <input type="password" class="form-control rounded-pill border-0 py-2 bg-light shadow-sm">
                    </div>

                    <a href="{{ route('ir.torneos') }}" class="btn btn-light rounded-pill w-100 fw-bold py-2 border-dark shadow mb-5">
                        ENTRAR
                    </a>
                    
                    <div class="d-flex justify-content-center gap-3 mt-4">
                        <img src="{{ asset('assets/img/DS.png') }}" class="social-icon shadow rounded-circle" alt="Discord">
                        <img src="{{ asset('assets/img/FB.png') }}" class="social-icon shadow rounded-circle" alt="Facebook">
                        <img src="{{ asset('assets/img/IG.png') }}" class="social-icon shadow rounded-circle" alt="Instagram">
                        <img src="{{ asset('assets/img/TW.png') }}" class="social-icon shadow rounded-circle" alt="Twitter">
                        <img src="{{ asset('assets/img/TK.png') }}" class="social-icon shadow rounded-circle" alt="TikTok">
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>