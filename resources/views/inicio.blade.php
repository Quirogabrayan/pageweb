<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fan Page - Los Simpson</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>

<body style="background-color: #FFD90F;">



<!-- CARRUSEL -->
<div id="carouselExample" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-inner">

        <div class="carousel-item active">
            <img src="{{ asset('img/marge.jpg') }}" class="d-block w-100" style="height: 400px; object-fit: cover;">
        </div>

        <div class="carousel-item">
            <img src="{{ asset('img/El_Barto.webp') }}" class="d-block w-100" style="height: 400px; object-fit: cover;">
        </div>

        <div class="carousel-item">
            <img src="{{ asset('img/lisa.avif') }}" class="d-block w-100" style="height: 400px; object-fit: cover;">
        </div>

        <div class="carousel-item">
            <img src="{{ asset('img/familys.jpg') }}" class="d-block w-100" style="height: 400px; object-fit: cover;">
        </div>

        <div class="carousel-item">
            <img src="{{ asset('img/beatles_S.jpg') }}" class="d-block w-100" style="height: 400px; object-fit: cover;">
        </div>

    </div>

    <button class="carousel-control-prev" type="button"
            data-bs-target="#carouselExample"
            data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>

    <button class="carousel-control-next" type="button"
            data-bs-target="#carouselExample"
            data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>
</div>

<!-- INTRODUCCIÓN -->
<section class="py-5 text-center">
    <div class="container">
        <h1 class="fw-bold display-4 text-dark">Bienvenido a Springfield</h1>
        <p class="lead text-dark">
            Los Simpson es una de las series animadas más famosas del mundo.
            Creada por Matt Groening en 1989, ha marcado generaciones con su humor y sátira social.
        </p>
    </div>
</section>

<!-- PERSONAJES -->
<section class="container my-5">
    <h2 class="text-center mb-4">Personajes Principales</h2>

    <div class="row g-4 text-center">

        <div class="col-md-3">
            <div class="card shadow">
                <img src="{{ asset('img/marge.jpg') }}" class="card-img-top">
                <div class="card-body">
                    <h5 class="fw-bold">Marge</h5>
                    <p>La madre responsable y corazón de la familia.</p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow">
                <img src="{{ asset('img/El_Barto.webp') }}" class="card-img-top">
                <div class="card-body">
                    <h5 class="fw-bold">Bart</h5>
                    <p>El rebelde travieso de Springfield.</p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow">
                <img src="{{ asset('img/lisa.avif') }}" class="card-img-top">
                <div class="card-body">
                    <h5 class="fw-bold">Lisa</h5>
                    <p>Inteligente, talentosa y amante del saxofón.</p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow">
                <img src="{{ asset('img/homero.webp') }}" class="card-img-top">
                <div class="card-body">
                    <h5 class="fw-bold">homero</h5>
                    <p>Padre divertido, amante de donas 🍩 y algo torpe.</p>
                </div>
            </div>
        </div>

                <div class="col-md-3">
            <div class="card shadow">
                <img src="{{ asset('img/maggie.jpg') }}" class="card-img-top">
                <div class="card-body">
                    <h5 class="fw-bold">maggie</h5>
                    <p>Bebé callada, tierna y sorprendentemente valiente.</p>
                </div>
            </div>
        </div>

                        <div class="col-md-3">
            <div class="card shadow">
                    <img src="{{ asset('img/ned.jpg') }}"
     class="card-img shadow"
     style="height: 200px; object-fit: cover;">
                <div class="card-body">
                    <h5 class="fw-bold">ned</h5>
                    <p>Vecino amable, optimista y muy religioso..</p>
            
                </div>
         </div>
     
    </div>

     <div class="col-md-3">
            <div class="card shadow">
                <img src="{{ asset('img/abuelo.png') }}" class="card-img-top">
                <div class="card-body">
                    <h5 class="fw-bold">abraham</h5>
                    <p>El patriarca de la familia Simpson.</p>
                </div>
            </div>
        </div>

     <div class="col-md-3">
            <div class="card shadow">
                <img src="{{ asset('img/burns.jpg') }}" class="card-img-top">
                <div class="card-body">
                    <h5 class="fw-bold">Sr. Burns</h5>
                    <p>Jefe millonario, ambicioso y algo malvado.</p>
                </div>
            </div>
        </div>

    



    </div>
</section>

<!-- DATOS CURIOSOS -->
<section class="py-5" style="background-color:#4FC3F7;">
    <div class="container text-center text-dark">
        <h2 class="fw-bold mb-4">Datos Curiosos</h2>

        <ul class="list-group list-group-flush">
            <li class="list-group-item">La serie comenzó como cortos animados en 1987.</li>
            <li class="list-group-item">Ha ganado más de 30 premios Emmy.</li>
            <li class="list-group-item">Springfield nunca revela su ubicación exacta.</li>
        </ul>
    </div>
</section>

<!-- FRASES -->
<section class="container my-5 text-center">
    <h2 class="mb-4">Frases Icónicas</h2>

    <blockquote class="blockquote">
        <p>"¡D'oh!" - Homero</p>
    </blockquote>

    <blockquote class="blockquote">
        <p>"¡Ay, caramba!" - Bart</p>
    </blockquote>

    <blockquote class="blockquote">
        <p>"Excelente..." - Sr. Burns</p>
    </blockquote>
</section>

<!-- TEMPORADAS -->
<section class="text-center py-5 bg-warning">
    <h2>Temporadas</h2>
    <h1 class="display-3 fw-bold">35+</h1>
    <p>Y siguen aumentando </p>
</section>

<!-- FORMULARIO -->
<section class="container my-5">
    <h2 class="text-center mb-4">Comparte tu Opinión</h2>

    @if(session('success'))
        <div class="alert alert-success text-center">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="/contacto" class="card p-4 shadow-lg">
        @csrf

        <div class="mb-3">
            <label class="form-label fw-bold">Tu Nombre</label>
            <input type="text" name="nombre" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Dato Curioso</label>
            <textarea name="dato" class="form-control"></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Tu Opinión</label>
            <textarea name="opinion" class="form-control"></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Personaje Favorito</label>
            <select name="personaje" class="form-select">
                <option>Homero</option>
                <option>Marge</option>
                <option>Bart</option>
                <option>Lisa</option>
                <option>Maggie</option>
                <option>Sr. Burns</option>
            </select>
        </div>

        <button type="submit" class="btn btn-warning fw-bold w-100">
            Enviar Opinión 🍩
        </button>

    </form>
</section>

<footer style="background-color:#4FC3F7;" class="text-center py-3">
    <small class="text-dark fw-bold">
        © 2026 Fan Page Los Simpson - Proyecto en Laravel
    </small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>