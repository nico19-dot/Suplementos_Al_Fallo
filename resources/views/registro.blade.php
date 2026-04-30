<!DOCTYPE html>
<html>

<head>
  <title>Registro - Al Fallo Store</title>

  <link rel="stylesheet" href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
</head>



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
        </form>

      </div>
    </div>
  </nav>


  <!-- Contenido de la pagina -->
  <main class="flex-grow-1">
    <div class="container pt-2 mt-1">

      <div class="row justify-content-center">

        <!-- Más ancho que login porque tiene más campos -->
        <div class="col-12 col-md-8 col-lg-9">

          <div class="card bg-dark p-4 shadow-lg w-100 text-light mb-5">

            <!-- Título -->
            <img src="imagenes/logos/logo_solo_mascara.jpg"
              class="mb-3 mx-auto d-block rounded float-start"
              alt="logo" width="100">


            <!-- 
          row: permite usar columnas dentro del form
          g-1: separaciones entre campos
          -->
            <form class="row g-1" style="text-align: justify;" action="/login" method="GET">

              <!-- Nombre -->
              <div class="col-md-4">
                <label class="form-label">Nombre</label>
                <input type="text" class="form-control" placeholder="Tu nombre" required>
              </div>

              <!-- Apellido -->
              <div class="col-md-4">
                <label class="form-label">Apellido</label>
                <input type="text" class="form-control" placeholder="Tu apellido" required>
              </div>

              <!-- Usuario -->
              <div class="col-md-4">
                <label class="form-label">Usuario</label>

                <!-- input-group: para agregar el @ -->
                <div class="input-group">
                  <span class="input-group-text">@</span>
                  <input type="text" class="form-control" placeholder="usuario" required>
                </div>
                <div class="invalid-feedback">
                  Por favor, ingresá un usuario válido.
                </div>
              </div>

              <!-- Email -->
              <div class="col-md-4">
                <label class="form-label">Email</label>
                <input type="email" class="form-control" placeholder="ejemplo@email.com" required>
                <div class="invalid-feedback">
                  Por favor, ingresá un email válido.
                </div>
              </div>

              <!-- Contraseña -->
              <div class="col-md-4">
                <label class="form-label">Contraseña</label>
                <input type="password" id="password" class="form-control" placeholder="Contraseña" required minlength="8">
                <div class="invalid-feedback">
                  La contraseña debe tener al menos 8 caracteres.
                </div>
              </div>

              <!-- Confirmar contraseña -->
              <div class="col-md-4">
                <label class="form-label">Confirmar contraseña</label>
                <input type="password" id="confirm_password" class="form-control" placeholder="Repetir contraseña" required minlength="8">
                <div class="invalid-feedback">
                  Las contraseñas no coinciden.
                </div>
              </div>

              <!-- Dirección -->
              <div class="col-6">
                <label class="form-label">Dirección</label>
                <input type="text" class="form-control" placeholder="Calle, número, etc" required>
                <div class="invalid-feedback">
                  Por favor, ingresá una dirección válida.
                </div>
              </div>

              <!-- Ciudad -->
              <div class="col-md-6">
                <label class="form-label">Ciudad</label>
                <input type="text" class="form-control" placeholder="Tu ciudad" required>
                <div class="invalid-feedback">
                  Por favor, ingresá una ciudad existente.
                </div>
              </div>

              <!-- País -->
              <div class="col-md-6">
                <label class="form-label">País</label>
                <input type="text" class="form-control" placeholder="Tu país" required>
                <div class="invalid-feedback">
                  Por favor, ingresá un pais existente.
                </div>
              </div>

              <!-- Checkbox -->
              <div class="col-12">
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" required>
                  <label class="form-check-label">
                    Acepto los 
                    <a href="/terminos-y-condiciones" class="text-decoration-underline">
                      términos y condiciones
                    </a>
                  </label>
                </div>
              </div>

              <div class="d-flex justify-content-center mt-3">
                <button type="submit" class="btn btn-warning px-4">
                  Registrarse
                </button>
              </div>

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


<script>
    // Agarramos los dos campos por su ID
    var password = document.getElementById("password");
    var confirm_password = document.getElementById("confirm_password");

    // Creamos la función que los compara
    function validarContraseñas() {
        if (password.value !== confirm_password.value) {
            // Si NO son iguales, le avisamos al navegador que hay un error
            confirm_password.setCustomValidity("Las contraseñas no coinciden");
        } else {
            // Si SON iguales, borramos el error (lo dejamos vacío)
            confirm_password.setCustomValidity('');
        }
    }

    // Le decimos que ejecute la validación cada vez que el usuario escriba algo
    password.onchange = validarContraseñas;
    confirm_password.onkeyup = validarContraseñas;
</script>


</body>

</html>