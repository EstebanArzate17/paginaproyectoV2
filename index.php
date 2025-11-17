<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Elixir - Fragancias de lujo, perfumes de diseñador y árabes">
    <title>Elixir - Inicio</title>

    <link rel="icon" href="img/favicon-placeholder.png">
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="./style.css">
</head>

<body>

<header>
    <nav class="navbar navbar-dark navbar-expand-lg py-3">
        <div class="container">
            <a href="index.php" class="navbar-brand logo-title">Elixir</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-end" id="navMenu">
                <ul class="navbar-nav gap-3">
                    <li><a href="index.php" class="nav-link">Inicio</a></li>
                    <li><a href="catalogo.php" class="nav-link">Catálogo</a></li>
                    <li><a href="quienes_somos.php" class="nav-link">Quiénes Somos</a></li>
                    <li><a href="login.php" class="nav-link">Login</a></li>
                    <li><a href="carrito.php" class="nav-link">🛒</a></li>
                </ul>
            </div>
        </div>
    </nav>
</header>

<main>

    <!-- CARRUSEL -->
    <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">

            <div class="carousel-item active">
                <img src="scandal.webp" class="d-block w-100" alt="Fragancias de firma">
                <div class="carousel-caption">
                    <h5>Fragancias de Firma</h5>
                    <p>Elegancia que perdura</p>
                </div>
            </div>

            <div class="carousel-item">
                <img src="limitado.webp" class="d-block w-100" alt="Ediciones limitadas">
                <div class="carousel-caption">
                    <h5>Ediciones Limitadas</h5>
                    <p>Exclusividad en cada gota</p>
                </div>
            </div>

            <div class="carousel-item">
                <img src="savage.webp" class="d-block w-100" alt="Regalos memorables">
                <div class="carousel-caption">
                    <h5>Regalos Memorables</h5>
                    <p>El detalle perfecto</p>
                </div>
            </div>

        </div>

        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>

    <!-- DESTACADOS -->
    <section class="container py-5">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="section-title">Destacados</h2>
            <a href="catalogo.php" class="nav-link">Ver todo</a>
        </div>

        <div class="row g-4 mt-3">

            <div class="col-md-3">
                <div class="product-card p-3">
                    <img src="savage.webp" class="img-fluid rounded mb-2" alt="Dior Sauvage">
                    <h5>Dior Sauvage</h5>
                    <p class="m-0">$2,850.00 MXN</p>
                    <button class="btn btn-dorado w-100 mt-2">Agregar al carrito</button>
                </div>
            </div>

            <div class="col-md-3">
                <div class="product-card p-3">
                    <img src="bleu.jpg" class="img-fluid rounded mb-2" alt="Bleu de Chanel">
                    <h5>Bleu de Chanel</h5>
                    <p class="m-0">$3,200.00 MXN</p>
                    <button class="btn btn-dorado w-100 mt-2">Agregar al carrito</button>
                </div>
            </div>

            <div class="col-md-3">
                <div class="product-card p-3">
                    <img src="ylsedp.webp" class="img-fluid rounded mb-2" alt="YSL Y EDP">
                    <h5>YSL Y EDP</h5>
                    <p class="m-0">$2,950.00 MXN</p>
                    <button class="btn btn-dorado w-100 mt-2">Agregar al carrito</button>
                </div>
            </div>

            <div class="col-md-3">
                <div class="product-card p-3">
                    <img src="erosV.jpg" class="img-fluid rounded mb-2" alt="Versace Eros">
                    <h5>Versace Eros</h5>
                    <p class="m-0">$2,350.00 MXN</p>
                    <button class="btn btn-dorado w-100 mt-2">Agregar al carrito</button>
                </div>
            </div>

        </div>
    </section>

    <!-- SOBRE NOSOTROS -->
    <section class="text-center py-5">
        <h2 class="section-title">Sobre nosotros</h2>
        <p class="w-75 mx-auto">
            Elixir nace de la pasión por las fragancias finas y la búsqueda de ingredientes selectos que transmiten elegancia y carácter.
        </p>
        <a href="quienes_somos.php" class="btn btn-dorado mt-3">Conocer más</a>
    </section>

</main>

<footer class="text-center mt-5">
    <p class="logo-title">Elixir</p>
    <p>© 2025 Elixir Todos los derechos reservados</p>
    <p>Contacto: hola@elixir.com</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
