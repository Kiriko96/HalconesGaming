<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultados - Halcones Gaming</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        /* Contenedor que resalta (como el de tu imagen de perfil) */
        .highlight-container {
            background-color: white;
            border-radius: 30px;
            padding: 40px;
            box-shadow: 0px 10px 30px rgba(0, 0, 0, 0.3);
            max-width: 950px;
            margin: 0 auto;
        }

        /* Estilo de píldora azul para las celdas */
        .result-pill {
            background-color: #4895ef; 
            color: black;
            font-weight: bold;
            border-radius: 50px;
            padding: 12px;
            display: inline-block;
            width: 100%;
            border: none;
            transition: transform 0.2s;
        }

        .result-pill:hover {
            transform: scale(1.05);
        }

        .header-label {
            color: #30009c; /* Morado para contrastar en el fondo blanco */
            font-weight: 900;
            text-transform: uppercase;
            font-size: 1.1rem;
        }
    </style>
</head>
<body class="halcones-layout">
    <div class="sidebar-brand">
        <img src="{{ asset('assets/img/LogoHG.png') }}" class="img-fluid mb-4" style="max-width: 150px;">
        <span class="badge bg-dark px-3 py-1">RESULTADOS</span>
    </div>

    <div class="main-panel">
        <nav class="d-flex gap-2 mb-5 flex-wrap align-items-center">
            <a href="{{ route('ir.torneos') }}" class="btn btn-primary rounded-pill px-4 shadow">Torneos</a>
            <a href="{{ route('ir.perfil') }}" class="btn btn-primary rounded-pill px-4 shadow">Perfil</a>
            <a href="{{ route('ir.resultados') }}" class="btn btn-danger rounded-pill px-4 shadow">Resultados</a>
            <a href="{{ route('ir.conocenos') }}" class="btn btn-primary rounded-pill px-4 shadow">Conócenos</a>
            <a href="{{ route('ir.admin') }}" class="btn btn-dark rounded-pill px-4 shadow border-light">Admin</a>
            <a href="{{ route('login') }}" class="btn btn-danger rounded-pill px-4 shadow ms-auto">Salir</a>
        </nav>

        <div class="highlight-container">
            <h2 class="text-dark fw-bold mb-4 text-center">HISTORIAL DE COMPETENCIAS</h2>
            
            <div class="container-fluid px-0">
                <div class="row text-center header-label mb-3">
                    <div class="col-4">Torneo</div>
                    <div class="col-4">Equipos</div>
                    <div class="col-4">Posición Final</div>
                </div>

                <div class="d-flex flex-column gap-3">
                    @php
                        $datos = [
                            ['Copa UT 2026', 'Kiriko Squad', '1er Lugar'],
                            ['Torneo Valorant', 'Tuki Tuki G', '2do Lugar'],
                            ['League of Legends', 'Raratogas', 'Eliminados'],
                            ['Esports Master', 'ZetZek', '3er Lugar'],
                            ['Major Cup HG', 'Gambitos', '1er Lugar']
                        ];
                    @endphp

                    @foreach($datos as $fila)
                    <div class="row text-center align-items-center g-2">
                        <div class="col-4">
                            <div class="result-pill shadow-sm">{{ $fila[0] }}</div>
                        </div>
                        <div class="col-4">
                            <div class="result-pill shadow-sm">{{ $fila[1] }}</div>
                        </div>
                        <div class="col-4">
                            <div class="result-pill shadow-sm">{{ $fila[2] }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="mascot-wrapper">
            <img src="{{ asset('assets/img/Halcon2.png') }}" alt="Mascota">
        </div>
    </div>
</body>
</html>