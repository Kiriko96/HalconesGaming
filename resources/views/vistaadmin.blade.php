<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Halcones Gaming</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        /* ESTA ES LA PARTE QUE DEBES REVISAR PARA EL TAMAÑO */
        .mascot-admin-final {
            position: fixed;
            bottom: -5%; /* Sube un poco para que no se corte los pies */
            left: 12%;   /* Súper pegado a la línea rosa */
            width: 45vw; /* Tamaño extra grande para que se note el cambio */
            max-width: 600px;
            z-index: 0;
            pointer-events: none;
            /* Sombra para que resalte sobre el morado */
            filter: drop-shadow(10px 10px 20px rgba(0,0,0,0.6));
        }

        .admin-card-container {
            background-color: white;
            border-radius: 30px;
            overflow: hidden;
            border: 3px solid black;
            position: relative;
            z-index: 1; /* Para que la tabla esté por encima del halcón si se cruzan */
        }

        .btn-admin-action {
            background-color: white;
            color: black;
            font-weight: 900;
            border: 4px solid black;
            border-radius: 50px;
            padding: 18px;
            width: 100%;
            margin-bottom: 20px;
            font-size: 1.2rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            transition: 0.2s;
        }

        .btn-admin-action:hover {
            background-color: #e9ecef;
            transform: translateY(-3px);
        }
    </style>
</head>
<body class="halcones-layout">
    <div class="sidebar-brand">
        <img src="{{ asset('assets/img/LogoHG.png') }}" class="img-fluid mb-5" style="max-width: 160px;">
        <span class="badge bg-dark px-4 py-2 shadow-lg" style="font-size: 1rem;">PANEL CONTROL</span>
    </div>

    <div class="main-panel">
        <nav class="d-flex gap-2 mb-5 flex-wrap align-items-center">
            <a href="{{ route('ir.torneos') }}" class="btn btn-primary rounded-pill px-4 shadow">Torneos</a>
            <a href="{{ route('ir.perfil') }}" class="btn btn-primary rounded-pill px-4 shadow">Perfil</a>
            <a href="{{ route('ir.resultados') }}" class="btn btn-primary rounded-pill px-4 shadow">Resultados</a>
            <a href="{{ route('ir.conocenos') }}" class="btn btn-primary rounded-pill px-4 shadow">Conócenos</a>
            <a href="{{ route('ir.admin') }}" class="btn btn-danger rounded-pill px-4 shadow">Admin</a>
            <a href="{{ route('login') }}" class="btn btn-danger rounded-pill px-4 shadow ms-auto">Salir</a>
        </nav>

        <div class="row g-5">
            <div class="col-xl-8 col-lg-7">
                <div class="admin-card-container shadow-2xl">
                    <table class="table table-hover m-0 text-center align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th class="py-4">Matricula</th>
                                <th class="py-4">Nombre</th>
                                <th class="py-4">Carrera</th>
                                <th class="py-4">Rol</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr style="height: 350px;">
                                <td colspan="4" class="h4 text-muted fw-bold">No hay registros actuales</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="col-xl-4 col-lg-5">
                <button class="btn btn-admin-action">AGREGAR</button>
                <button class="btn btn-admin-action">EDITAR</button>
                <button class="btn btn-admin-action">ELIMINAR</button>
            </div>
        </div>

        <div class="mascot-admin-final">
            <img src="{{ asset('assets/img/Halcon1.png') }}" class="img-fluid" alt="Halcón Admin">
        </div>
    </div>
</body>
</html>