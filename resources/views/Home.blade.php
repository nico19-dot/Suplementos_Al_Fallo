<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <title>Principal - Suplementos al fallo</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Montserrat:wght@400;600&display=swap"
    rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

</head>

<body class="bg-dark text-light d-flex flex-column min-vh-100">
  <!--Barra de Navegacion-->

  <nav class="encabezado navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">

      <a class="navbar-brand" href="/">
        <img src="{{ asset('imagenes/logos/logo_mascaracFondo.png') }}" alt="Logo de la página" height="100">
      </a>

      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
        aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse navbar-dark bg-dark" id="navbarSupportedContent">

        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          <li class="nav-item">
            <a class="nav-link {{ request()->is('/') ? 'active text-warning' : '' }}"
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
            <a class="nav-link {{ request()->is('contacto') ? 'active text-warning' : '' }}" href="/contacto">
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
            <a class="nav-link dropdown-toggle " href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown"
              aria-expanded="false">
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
  <!-- navbar termina-->

  <!--contenido de la pagina principal-->
  <div class="container-fluid">
    <h1 class="display-1 text-warning ">
      <div class="row justify-content-center">
        <div class="col-sm-8 rounded-pill bg-dark">
          <p>Suplementos al fallo</p>

        </div>

      </div>

    </h1>
    <div class="row mt-5">
      <div class="col-lg-2"></div>
      <div class="col-lg-8">
        <div class="d-flex justify-content-center">

          <!-- 🟡 IMAGEN -->
          <img src="{{ asset('imagenes/logos/logo-home.png') }}" class="img-fluid shadow-lg" style="max-width: 505px;">
        </div>
      </div>
    </div>

    <div class="row">
      <!-- Informacion de Comercializacion -->
      <div class="card-body p-4 border-dark rounded bg-dark text-white mx-auto fs-5"
        style="max-width: 1200px; text-align: justify;">

        <h4 class="text-warning welcome-container text-center text-uppercase mb-3"> Bienvenido a suplementos al fallo
        </h4>

        <p>
          ¡Bienvenido a Suplementos al Fallo! La mejor tienda online de nutrición deportiva. Sabemos que en el gimnasio no
          te guardás nada, por eso acá conseguís los productos de más alta calidad para mutar y llevar tu rendimiento al
          siguiente nivel. Proteínas, creatinas, pre-entrenos y todo el arsenal que necesitás de las mejores marcas.
          Entrená duro, nutrite mejor y llegá al fallo con los que saben.



        </p>
      </div>

    </div>

    <div class="w-60 justify-content-center rounded-pill">

      <h5 class="text-warning welcome-container text-center text-uppercase mb-3">Productos Destacados</h5>

    </div>



    <div id="carouselExampleCaptions" class="carousel slide">
      <div class="carousel-indicators">
        <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active"
          aria-current="true" aria-label="Slide 1"></button>
        <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1"
          aria-label="Slide 2"></button>
        <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2"
          aria-label="Slide 3"></button>
      </div>
      <div class="carousel-inner">
        <div class="carousel-item active">
          <img src="{{ asset('imagenes/productos/Carousel/star-crea-FrutosRojos.jpeg') }}"
            class=" container-xl image-fluid" alt="Logo star">
          <div class="carousel-caption text-center text-warning d-md-block bg-dark bg-opacity-50 w-50 mx-auto rounded">
            <h5>PUREZA QUE SE SIENTE</h5>
            <p> <b> Elevá tus entrenamientos de la forma más limpia. Máxima pureza y rápida absorción para ganar fuerza real y
                masa muscular.</b> </b> </p>
          </div>
        </div>
        <div class="carousel-item">
          <img src="{{ asset('imagenes/productos/Carousel/psycho.jpeg') }}" class="container-xl image-fluid"
            alt="Logo psycho">
          <div class="carousel-caption text-center text-warning d-md-block bg-dark bg-opacity-50 w-50 mx-auto rounded">
            <h5>DESATÁ TU LOCURA</h5>
            <p><b> Olvidate de los límites. Cuando la motivación no alcanza, la demencia toma el control. Preparate para el
                bombeo más brutal de tu vida.</b></p>
          </div>
        </div>
        <div class="carousel-item">
          <img src="{{ asset('imagenes/productos/Carousel/gold.png') }}" class="container-xl image-fluid"
            alt="Logo slide3">
          <div class="carousel-caption text-center text-warning d-md-block bg-dark bg-opacity-50 w-50 mx-auto rounded">
            <h5>RECUPERACIÓN PREMIUM</h5>
            <p><b>Entrenar al fallo es solo la mitad del trabajo. Nutrí tus fibras con la mejor proteína del mercado.</b></p>
          </div>
        </div>
      </div>
      <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
      </button>
    </div>
    <div>


      <!---inician logos de marcas -->
      <h5 class="text-center text-dark mt-4 bg-white rounded-pill w-50 mx-auto">¡Descubre las mejores marcas de nuestros
        suplementos!

      </h5>

      <div class="container text-center mt-5 mb-5">
        <div class="row gx-5 ">
          <div class="col-lg-4">
            <div class="p-0 bg-light text-dark fs-5 w-75 mx-auto mb-3 " style="text-align: left;">

              <a href="/Productos-star">
                <img src="{{ asset('imagenes/logos/logo-star.png') }}" class="img-fluid bg-light " alt="Logo Star">
              </a>
              <p class="mx-3 mb-3">¿Dando tus primeros pasos en la suplementación deportiva? Sabemos que elegir tu primera
                prote o creatina
                puede ser difícil. Por eso te recomendamos esta marca: es la opción número uno para principiantes. Sus
                productos están diseñados para una asimilación rápida, dándote la energía y recuperación justa para que
                dejes de ser el nuevo y pases al siguiente nivel.</p>
              <div class="text-center ">

                <a href="/Productos-star" class="btn btn-dark mb-3">Ver catalogo de Star Nutrition</a>

              </div>

            </div>


          </div>
          <div class="col-lg-4">
            <div class="p-0 bg-light text-dark fs-5 w-75 mx-auto mb-3 " style="text-align: left;">

              <a href="/Productos-gold">
                <img src="{{ asset('imagenes/logos/logo-gold.png') }}" class="img-fluid bg-light " alt="Logo gold">
              </a>
              <p class="mx-3 mb-5"> Sabemos que llevar tu cuerpo
                al límite exige una
                mejor nutrición. Por eso te presentamos Gold Nutrition: el equilibrio perfecto para intermedios. Sus
                fórmulas premium están diseñadas para garantizar máxima pureza, dándote la potencia y recuperación exacta
                para que
                rompas estancamientos sin irte a los extremos.</p>
              <div class="text-center ">

                <a href="/Productos-gold" class="btn btn-dark mb-3">Ver catalogo de Gold Nutrition</a>

              </div>

            </div>


          </div>

          <div class="col-lg-4">
            <div class="p-0 bg-light text-dark fs-5 w-75 mx-auto mb-3 " style="text-align: left;">

              <a href="/Productos-insane">
                <img src="{{ asset('imagenes/logos/logo-insane.png') }}" class="img-fluid bg-light " alt="Logo gold">
              </a>
              <p class="mx-3 mb-3"> ¿Tu nivel de locura hace que los
                productos normales
                te queden chicos? Sabemos que dejás la vida tirando pesado.
                Por eso te traemos Insane
                Labz: la línea definitiva para los más dementes del gym. Sus
                fórmulas extremas están diseñadas para una estimulación brutal, dándote la
                energía y concentración explosiva para que vayas a mutar.</p>
              <div class="text-center ">

                <a href="/Productos-insane" class="btn btn-dark mb-3">Ver catalogo de Insane Labz</a>

              </div>

            </div>

          </div>
        </div>
        <div class="row mb-5 mt-5"></div>


      </div>
    </div>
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