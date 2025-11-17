<?php
// catalogo.php
session_start();
include 'conexion.php';

// Inicializar carrito en sesión si no existe
if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

// Contador para el header (cantidad total de items en carrito)
$cart_count = 0;
foreach ($_SESSION['carrito'] as $c) {
    $cart_count += $c['cantidad'] ?? 1;
}

// Si el usuario envía por formulario (opcional: aún mantenemos la ruta POST)
// Este bloque permite que si algún botón usa POST añada al carrito (también usamos agregar_carrito.php si prefieres)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['agregar_carrito'])) {
    $pid = intval($_POST['id']);
    $pname = $_POST['nombre'];
    $pprice = floatval($_POST['precio']);

    if (isset($_SESSION['carrito'][$pid])) {
        $_SESSION['carrito'][$pid]['cantidad']++;
    } else {
        $_SESSION['carrito'][$pid] = [
            'id' => $pid,
            'nombre' => $pname,
            'precio' => $pprice,
            'cantidad' => 1
        ];
    }
    // recalc cart count
    $cart_count = 0;
    foreach ($_SESSION['carrito'] as $c) $cart_count += $c['cantidad'];
    // evitar reenvío
    header("Location: catalogo.php");
    exit;
}

// Traer productos desde la base de datos
// Asume tabla `productos` con columnas al menos: id, nombre, precio (imagen opcional)
$consulta = "SELECT * FROM productos";
$resultado = mysqli_query($conn, $consulta);
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Catálogo de perfumes Elixir">
  <title>Elixir · Catálogo</title>
  <link rel="icon" href="img/favicon-placeholder.png">
  <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="./style.css">
</head>
<body class="theme-dark">
<header>
    <nav class="navbar navbar-dark navbar-expand-lg py-3">
        <div class="container">
            <a href="index.html" class="navbar-brand logo-title">Elixir</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-end" id="navMenu">
                <ul class="navbar-nav gap-3">
                    <li><a href="index.html" class="nav-link">Inicio</a></li>
                    <li><a href="catalogo.php" class="nav-link">Catálogo</a></li>
                    <li><a href="quienes_somos.html" class="nav-link">Quiénes Somos</a></li>
                    <li><a href="login.php" class="nav-link">Login</a></li>
                    <li><a href="carrito.php" class="nav-link">🛒 <span><?= $cart_count ?></span></a></li>
                </ul>
            </div>
        </div>
    </nav>
</header>

  <main class="container py-5">
    <header class="mb-4 d-flex justify-content-between align-items-center">
      <h2 class="text-light mb-0">Nuestro Catálogo</h2>
      <p class="text-muted mb-0">selección boutique de perfumes</p>
    </header>

    <div class="row g-4">
<?php
// Si hay productos en la BD, respetamos tu estructura de cards
if ($resultado && mysqli_num_rows($resultado) > 0) {
    while ($fila = mysqli_fetch_assoc($resultado)) {
        // columnas esperadas: id, nombre, precio, (imagen opcional), (descripcion opcional)
        $id = $fila['id'];
        $nombre = htmlspecialchars($fila['nombre']);
        // precio formateado para mostrar, pero guardamos float para el carrito
        $precio_num = floatval($fila['precio']);
        $precio_display = number_format($precio_num, 2, '.', ',');
        $descripcion = isset($fila['descripcion']) ? htmlspecialchars($fila['descripcion']) : '';
        $imagen = '';
        if (isset($fila['imagen']) && !empty($fila['imagen'])) {
            // Si en la BD guardaste solo el nombre de archivo, asumimos carpeta 'img' o 'imagenes'
            $imagen = $fila['imagen'];
            // intentamos varias rutas comunes:
            if (file_exists(__DIR__ . '/img/' . $imagen)) {
                $img_src = 'img/' . $imagen;
            } elseif (file_exists(__DIR__ . '/imagenes/' . $imagen)) {
                $img_src = 'imagenes/' . $imagen;
            } else {
                // si no existe el archivo, mostrar una placeholder
                $img_src = 'img/favicon-placeholder.png';
            }
        } else {
            // No hay imagen en BD: intentamos buscar por nombre de producto en la carpeta img (opcional)
            // si no existe, usamos placeholder
            // Sanitizamos posible nombre de archivo
            $guess = strtolower(preg_replace('/[^a-z0-9]/', '', $nombre)) . '.jpg';
            if (file_exists(__DIR__ . '/img/' . $guess)) {
                $img_src = 'img/' . $guess;
            } elseif (file_exists(__DIR__ . '/img/' . $id . '.jpg')) {
                $img_src = 'img/' . $id . '.jpg';
            } else {
                $img_src = 'img/favicon-placeholder.png';
            }
        }

        // Si quieres exactamente la misma estructura visual que tenías en HTML, aquí reconstruimos la card:
        echo '
        <div class="col-12 col-sm-6 col-lg-3">
          <article class="product-card premium h-100 p-3">
            <img src="'. $img_src .'" alt="'. $nombre .'" class="img-fluid mb-3">
            <h3 class="h6 text-light">'. $nombre .'</h3>
            <p class="small text-muted mb-2">'. ($descripcion ?: '') .'</p>
            <p class="price text-gold mb-3">$'. $precio_display .' MXN</p>
            <form method="POST" style="margin:0;">
                <input type="hidden" name="id" value="'. $id .'">
                <input type="hidden" name="nombre" value="'. htmlspecialchars($fila['nombre'], ENT_QUOTES) .'">
                <input type="hidden" name="precio" value="'. $precio_num .'">
                <button class="btn btn-primary w-100" type="submit" name="agregar_carrito">Agregar al carrito</button>
            </form>
          </article>
        </div>';
    }
} else {
    // Si no hay productos
    echo '<div class="col-12"><p class="text-muted">No hay productos registrados.</p></div>';
}
?>
    </div>
  </main>

  <footer class="site-footer py-4">
    <div class="container d-md-flex justify-content-between align-items-center">
      <div>
        <a class="logo-footer" href="index.html">Elixir</a>
        <p class="mb-0 small text-muted">© 2025 Elixir Todos los derechos reservados</p>
      </div>
      <div class="text-md-end">
        <p class="mb-1 small text-muted">Contacto: hola@elixir.com</p>
        <div class="socials">
          <a href="#" class="me-2 text-light" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
          <a href="#" class="me-2 text-light" aria-label="Facebook"><i class="fab fa-facebook"></i></a>
          <a href="#" class="text-light" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
        </div>
      </div>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
