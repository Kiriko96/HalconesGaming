<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Torneos - Halcones Gaming</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        /* Estilo de la tabla azul según tu referencia */
        .halcones-table {
            background-color: #4895ef; /* Azul de las píldoras */
            border-radius: 25px;
            overflow: hidden;
            border-collapse: separate;
            border-spacing: 0;
            border: 2px solid black;
        }
        .halcones-table th, .halcones-table td {
            border: 1px solid black;
            padding: 15px;
            vertical-align: middle;
            color: black;
            font-weight: bold;
        }
        .halcones-table thead {
            background-color: rgba(0,0,0,0.1);
        }
    </style>
</head>
<body class="halcones-layout">
    <div class="sidebar-brand">
        <img src="{{ asset('assets/img/LogoHG.png') }}" class="img-fluid mb-4" style="max-width: 150px;">
        <span class="badge bg-dark px-3 py-1 text-uppercase">Próximos Encuentros</span>
    </div>

    <div class="main-panel">
        <nav class="d-flex gap-2 mb-5 flex-wrap align-items-center">
            <a href="{{ route('ir.torneos') }}" class="btn btn-danger rounded-pill px-4 shadow">Torneos</a>
            <a href="{{ route('ir.perfil') }}" class="btn btn-primary rounded-pill px-4 shadow">Perfil</a>
            <a href="{{ route('ir.resultados') }}" class="btn btn-primary rounded-pill px-4 shadow">Resultados</a>
            <a href="{{ route('ir.conocenos') }}" class="btn btn-primary rounded-pill px-4 shadow">Conócenos</a>
            <a href="{{ route('ir.admin') }}" class="btn btn-dark rounded-pill px-4 shadow border-light">Admin</a>
            <a href="{{ route('login') }}" class="btn btn-danger rounded-pill px-4 shadow ms-auto">Salir</a>
        </nav>

        <div class="container-fluid px-0">
            <div class="table-responsive" style="max-width: 900px;">
                <table class="table halcones-table text-center shadow-lg">
                    <thead>
                        <tr>
                            <th>Torneo</th>
                            <th>Fecha</th>
                            <th>Juego</th>
                            <th>Líder</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Copa Invernal</td>
                            <td>25/02/2026</td>
                            <td>League of Legends</td>
                            <td>SlayerK</td>
                        </tr>
                        <tr>
                            <td>Circuito Regional</td>
                            <td>02/03/2026</td>
                            <td>Valorant</td>
                            <td>Viper_Ghost</td>
                        </tr>
                        <tr>
                            <td>Torneo Relámpago</td>
                            <td>15/03/2026</td>
                            <td>Fortnite</td>
                            <td>ZeroBuild_Master</td>
                        </tr>
                        <tr>
                            <td>Duelo de Escuadras</td>
                            <td>20/03/2026</td>
                            <td>Free Fire</td>
                            <td>Kiriko_HG</td>
                        </tr>
                        <tr>
                            <td>Major Cup</td>
                            <td>05/04/2026</td>
                            <td>Rocket League</td>
                            <td>TurboDash</td>
                        </tr>
                        <tr>
                            <td>Open Campus</td>
                            <td>12/04/2026</td>
                            <td>Super Smash Bros</td>
                            <td>Cloud_Strife</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mascot-wrapper">
            <img src="{{ asset('assets/img/Halcon3.png') }}" alt="Halcón Gamer">
        </div>
    </div>
</body>
</html>