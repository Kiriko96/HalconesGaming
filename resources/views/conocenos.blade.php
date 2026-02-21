<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conócenos - Halcones Gaming</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="halcones-layout">
    <div class="sidebar-brand"><img src="{{ asset('assets/img/LogoHG.png') }}" class="img-fluid" style="max-width: 150px;"></div>
    <div class="main-panel">
        <nav class="d-flex gap-2 mb-5 flex-wrap">
            <a href="{{ route('ir.torneos') }}" class="btn btn-primary rounded-pill px-4 shadow">Torneos</a>
            <a href="{{ route('ir.perfil') }}" class="btn btn-primary rounded-pill px-4 shadow">Perfil</a>
            <a href="{{ route('ir.resultados') }}" class="btn btn-primary rounded-pill px-4 shadow">Resultados</a>
            <a href="{{ route('ir.conocenos') }}" class="btn btn-danger rounded-pill px-4 shadow">Conócenos</a>
            <a href="{{ route('ir.admin') }}" class="btn btn-dark rounded-pill px-4 shadow border-light">Admin</a>
            <a href="{{ route('login') }}" class="btn btn-danger rounded-pill px-4 shadow ms-auto">Salir</a>
        </nav>
        <div class="row">
            <div class="col-md-6">
                <h3 class="fw-bold mb-4">REDES SOCIALES</h3>
                <div class="d-flex flex-column gap-3">
                    <div class="h5 d-flex align-items-center"><img src="{{ asset('assets/img/DS.png') }}" width="45" class="me-3"> DISCORD - HALCONES</div>
                    <div class="h5 d-flex align-items-center"><img src="{{ asset('assets/img/FB.png') }}" width="45" class="me-3"> FACEBOOK - HALCONES UTP</div>
                    <div class="h5 d-flex align-items-center"><img src="{{ asset('assets/img/IG.png') }}" width="45" class="me-3"> INSTAGRAM - @HG</div>
                    <div class="h5 d-flex align-items-center"><img src="{{ asset('assets/img/TW.png') }}" width="45" class="me-3"> TWITTER - HALCONES</div>
                    <div class="h5 d-flex align-items-center"><img src="{{ asset('assets/img/TK.png') }}" width="45" class="me-3"> TIKTOK - HG</div>
                </div>
            </div>
            <div class="col-md-6 text-center">
                <div class="row">
                    <div class="col-6"><b>Lider del Club</b><div class="bg-light rounded shadow mt-2" style="height: 150px;"></div></div>
                    <div class="col-6"><b>Patrocinio</b><div class="bg-light rounded shadow mt-2" style="height: 150px;"></div></div>
                </div>
            </div>
        </div>
        <div class="mascot-wrapper"><img src="{{ asset('assets/img/Halcon4.png') }}"></div>
    </div>
</body>
</html>