<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <title>Comercializacion - Suplementos al fallo</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Montserrat:wght@400;600&display=swap" rel="stylesheet">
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



  <!--Contenido de la pagina-->
  <main class="flex-grow-1">

    <div class="container-fluid text-center text-light mt-5 pb-5">
      <div class="row"></div>
      <div class="row"></div>
      <div class="row fw-bold text-warning">
        <h3>En Suplementos al Fallo, queremos que nada te detenga.
        </h3>
      </div>
      <div class="row fw-bold fs-1 text-light text-center align-items-center">
        <h4>
          Por eso, diseñamos un sistema de compra y entrega ágil para que tu
          única preocupación sea el entrenamiento.</h4>

      </div>

      <div class="row">
        <div class="col-lg-2"></div>
        <div class="col-lg-8">
          <div class="d-flex justify-content-center">

            <!-- 🟡 IMAGEN -->
            <img src="{{ asset('imagenes/logos/logo-comercializacion1.png') }}"
              class="img-fluid shadow-lg"
              style="max-width: 505px;">
          </div>
        </div>
      </div>
      <div class="row">
        <!-- Informacion de Comercializacion -->
        <div class="card-body p-4 border rounded bg-white text-dark mx-auto fs-5" style="max-width: 1200px; text-align: justify;">

          <h4><b>I. MODALIDADES DE ENTREGA</b></h4>
          <p>Contamos con dos opciones para que obtengas tus suplementos
            de la forma más cómoda:<br>
            <b>+ Retiro en Local:</b> Podés retirar tu pedido personalmente en nuestro
            local comercial ubicado en Calle Junín 2145, Corrientes Capital. Te esperamos
            para brindarte asesoramiento personalizado y despejar todas tus dudas.
            <br><b>+ Envíos a Domicilio:</b> Si preferís recibirlo en tu casa o gimnasio,
            contamos con un servicio de logística propio para todo el casco urbano de Corrientes
            Capital.<br><br>
          </p>

          <h4><b>II. TIEMPOS DE ENVIO</b></h4>
          <p>Sabemos que la constancia es clave, por eso garantizamos velocidad:<br>
            <b>+ Plazos:</b> Entregas garantizadas dentro de las 24 a 48 horas hábiles
            posteriores a la confirmación de tu compra.<br>
            <b>+ Zona de Cobertura:</b>Realizamos envíos a toda la ciudad de Corrientes Capital.<br>
            <b>+ Seguimiento:</b> Una vez procesado tu pedido, nuestro equipo se contactará con vos
            para coordinar el horario de entrega más conveniente.<br><br>
          </p>

          <h4><b>III.FORMAS DE PAGO</b></h4>
          <p>Aceptamos <b>todos los medios de pago</b> para que elijas el que mejor se adapte a vos:<br>
            <b>+ Tarjetas de Crédito y Débito:</b> Visa, MasterCard, American Express, entre otras.<br>
            <b>+ Transferencias Bancarias:</b> Podés realizar una transferencia a nuestra cuenta bancaria.
            Te proporcionaremos los datos necesarios al finalizar tu compra.<br>
            <b>+ Efectivo:</b> Si optás por el retiro en local, podés pagar en efectivo al momento de retirar tu pedido.<br>
            <b>+ Billeteras Virtuales:</b> Aceptamos pagos a través de billeteras virtuales como MercadoPago, PayPal, Ualá, Brubank
            entre otras.
          </p>
        </div>

      </div>

    </div>





  </main>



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