<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil - Halcones Gaming</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="halcones-layout">
    <div class="sidebar-brand"><img src="{{ asset('assets/img/LogoHG.png') }}" class="img-fluid" style="max-width: 150px;"></div>
    <div class="main-panel">
        <nav class="d-flex gap-2 mb-5 flex-wrap align-items-center">
            <a href="{{ route('ir.torneos') }}" class="btn btn-primary rounded-pill px-4 shadow">Torneos</a>
            <a href="{{ route('ir.perfil') }}" class="btn btn-danger rounded-pill px-4 shadow">Perfil</a>
            <a href="{{ route('ir.resultados') }}" class="btn btn-primary rounded-pill px-4 shadow">Resultados</a>
            <a href="{{ route('ir.conocenos') }}" class="btn btn-primary rounded-pill px-4 shadow">Conócenos</a>
            <a href="{{ route('ir.admin') }}" class="btn btn-dark rounded-pill px-4 shadow border-light">Admin</a>
            <a href="{{ route('login') }}" class="btn btn-danger rounded-pill px-4 shadow ms-auto">Salir</a>
        </nav>

        <div class="row">
            <div class="col-lg-8 col-xl-7">
                <div class="p-4 rounded-4 shadow border border-dark bg-light text-dark">
                    <h4 class="fw-bold mb-4 border-bottom pb-2">MI INFORMACIÓN COMPLETA</h4>
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="badge bg-primary rounded-pill mb-2">Nombre Completo</label>
                            <input type="text" class="form-control rounded-pill border-0 py-2 shadow-sm bg-secondary bg-opacity-10" value="Kiriko" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="badge bg-primary rounded-pill mb-2">Nickname (Gamer Tag)</label>
                            <input type="text" class="form-control rounded-pill border-0 py-2 shadow-sm bg-secondary bg-opacity-10">
                        </div>
                        <div class="col-md-6">
                            <label class="badge bg-primary rounded-pill mb-2">Matrícula</label>
                            <input type="text" class="form-control rounded-pill border-0 py-2 shadow-sm bg-secondary bg-opacity-10">
                        </div>
                        <div class="col-12">
                            <label class="badge bg-primary rounded-pill mb-2">Carrera Universitaria</label>
                            <select class="form-select rounded-pill border-0 py-2 shadow-sm bg-secondary bg-opacity-10">
                                <option selected>Selecciona una opción...</option>
                                <option>Ing. en Software</option>
                                <option>Ing. en Mecatrónica</option>
                                <option>Lic. en Negocios</option>
                            </select>
                        </div>
                    </div>
                    <button class="btn btn-danger rounded-pill w-100 fw-bold mt-4 py-2 shadow">GUARDAR CAMBIOS</button>
                </div>
            </div>
        </div>
        <div class="mascot-wrapper"><img src="{{ asset('assets/img/Halcon2.png') }}"></div>
    </div>
</body>
</html>