<!DOCTYPE html>
<html>

<head>
  <title>Inicio de Sesion - Al Fallo Store</title>

  <link rel="stylesheet" href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
</head>

<!-- 
d-flex: activa flexbox
vh-100: ocupa toda la altura de la pantalla
-->


<body class="fondo-login text-light d-flex flex-column min-vh-100">
  <!--Barra de Navegacion-->

  <nav class="encabezado navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">

      <a class="navbar-brand" href="/">
        <img src="{{ asset('imagenes/logos/logo_mascaracFondo.png') }}" alt="Logo de la página" height="100">
      </a>

      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse navbar-dark bg-dark" id="navbarSupportedContent">

        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          <li class="nav-item">
            <a class="nav-link {{ request()->is('Home') ? 'active text-warning' : '' }}"
              href="/">
              Principal
            </a>
          <li class="nav-item">
            <a class="nav-link {{ request()->is('sobre-nosotros') ? 'active text-warning' : '' }}"
              href="/sobre-nosotros">
              Sobre nosotros
            </a>
          </li>

          <li class="nav-item">
            <a class="nav-link {{ request()->is('contacto') ? 'active text-warning' : '' }}"
              href="/contacto">
              Contacto
            </a>
          </li>

          <li class="nav-item">
            <a class="nav-link {{ request()->is('Comercializacion') ? 'active text-warning' : '' }}"
              href="/Comercializacion">
              Comercializacion
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link {{ request()->is('terminos-y-condiciones') ? 'active text-warning' : '' }}"
              href="/terminos-y-condiciones">
              Términos y Condiciones
            </a>
          </li>

          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle " href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              Productos
            </a>
            <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
              <li><a class="dropdown-item" href="/creatinas">Creatinas</a></li>
              <li><a class="dropdown-item" href="/proteinas">Proteinas</a></li>
              <li><a class="dropdown-item" href="/pre-entrenos">Pre-entreno</a></li>
            </ul>
          </li>
        </ul>
        </ul>




          <!-- Botones de registro e inicio de sesión -->
          <a class="btn btn-outline-warning ms-2" href="/registro">Registro</a>
          <a class="btn btn-outline-warning ms-2" href="/login">Login</a>

      </div>
    </div>
  </nav>


  <!-- Contenido de la pagina -->
  <main class="flex-grow-1">
    <div class="container">

      <!-- row: fila del sistema de grillas -->
      <!-- justify-content-center: centra las columnas -->
      <div class="row justify-content-center">

        <!--col-md-6: en tablets ocupa la mitad-->
      
        <div class="col-md-6">

          <!-- 
        card: componente de Bootstrap
        p-4: padding interno
        shadow-lg: sombra grande
        w-100: ocupa todo el ancho de la columna
        -->
          <div class="card bg-dark p-4 mt-5 mb-4 shadow-lg w-100 text-light">

            <!-- Título centrado -->
            <h2 class="mb-3 text-center fw-bold text-warning">
              Inicio de Sesión <br>

              <!-- Imagen -->
              <img src="imagenes/logos/logo_mascaracFondo.png"
                alt="logo"
                width="300"
                height="290">
            </h2>

            <!-- Formulario -->
            <form action="/" method="GET">

              <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email"
                  class="form-control"
                  name="email"
                  required>
                <div class="invalid-feedback">
                  Por favor, ingresá un email válido.
                </div>
              </div>

              <div class="mb-3">
                <label class="form-label">Contraseña</label>
                <input type="password"
                  class="form-control"
                  name="password"
                  required
                  minlength="8">
              </div>

              <div class="d-flex justify-content-center mt-3">
                <button type="submit" class="btn btn-warning px-4">
                  Iniciar Sesión
                </button>
              </div>

            <label class="form-label">¿Todavia no tienes cuenta? <a href="/registro">Registrate aquí</a></label>
            </form>
          </div>

        </div>
      </div>
  </main>
  </div>

  <!--Footer Page/ Apertura nuevo container-->
  <footer class="bg-dark text-white">

    <div class="container-fluid pt-4 pb-0 mb-0 mf-0">
      <div class="row">
        <div class="col">
          <ul class="list-unstyled fs-4">
            <li><a href="/contacto" class="text-warning">Contacto</a>
            </li>
            <li><a href="/terminos-y-condiciones" class="text-warning">Términos y Condiciones</a>
            </li>
            <li><a href="/Comercializacion" class="text-warning">Comercializacion</a>
            </li>
          </ul>
        </div>
        <div class="col">

          <ul class="list-unstyled fs-4">
            <li><a href="/sobre-nosotros" class="text-warning">Sobre nosotros</a>
            </li>
            <li><a href="/" class="text-warning">Principal</a>
            </li>

            <li><a href="/registro" class="text-warning">Registro</a>
            </li>
            <li><a href="/login" class="text-warning">Login</a></li>
          </ul>

        </div>
        <div class="col">
          <h3>Redes Sociales</h3>
          <div class="row">
            <div class="col">
              <a href="https://www.instagram.com" class="text-warning" target="_blank">
                <i class="bi bi-instagram fs-1"></i>
              </a>
            </div>
            <div class="col">
              <a href="https://www.facebook.com" class="text-warning" target="_blank">
                <i class="bi bi-facebook fs-1"></i>
              </a>
            </div>
          </div>
          <div class="row py-4">
            <div class="col">
              <a href="https://www.twitter.com" class="text-warning" target="_blank">
                <i class="bi bi-twitter fs-1"></i>
              </a>
            </div>

            <div class="col">
              <a href="https://www.whatsapp.com" class="text-warning" target="_blank">
                <i class="bi bi-whatsapp fs-1"></i>
              </a>
            </div>
          </div>
        </div>

        <div class="row bg-black justify-content-center mb-0 py-4 text-white">
          <p class="mb-0">© 2026 Suplementos al Fallo. Todos los derechos reservados.</p>
        </div>
      </div>
  </footer>
  </div>
  </div>
  <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}">
  </script>
</body>

</html>