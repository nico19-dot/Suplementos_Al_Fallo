<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Contacto - Suplementos al fallo</title>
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

        <div class="container-fluid text-center text-light mt-5">
            <div class="row">
                <div class="col-md-4 d-flex align-items-center justify-content-center">
                    <img src="{{ asset('imagenes/fondos/seccionContacto_1.png') }}" alt="Dueño de la empresa" class="img-fluid rounded shadow-lg">
                </div>
                <div class="col-md-8 d-flex align-items-center justify-content-center">
                    <img src="{{ asset('imagenes/fondos/seccionContacto_2.png') }}" alt="Información de contacto" class="img-fluid rounded shadow-lg">
                </div>
            </div>
            <div class="row d-flex justify-content-center mt-5">
                <div class="col-md-6">
                    <h1 class="text-warning fw-bold welcome-container">CONTACTO DIRECTO DESDE NUESTRA PÁGINA</h1> <!-- Título de la sección -->
                    <p class="fs-3 mt-3">¿Tienes alguna pregunta? ¡Estamos aquí para ayudarte!</p>
                    <div class="card bg-dark text-light border-0  px-5 mb-5 shadow-lg overflow-hidden">
                        <div class="card-body">
                            <form action="{{ url('/contacto') }}" method="POST">
                                @csrf

                                <div class="mb-3 text-start">
                                    <label class="form-label">Nombre completo</label>
                                    <input type="text" class="form-control" name="nombre" required>
                                    <div class="invalid-feedback">
                                        Por favor ingresá tu nombre.
                                    </div>
                                </div>

                                <div class="mb-3 text-start">
                                    <label class="form-label">Email</label>
                                    <input type="email" class="form-control" name="email" required>
                                    <div class="invalid-feedback">
                                        Ingresá un email válido.
                                    </div>
                                </div>

                                <div class="mb-3 text-start">
                                    <label class="form-label">Mensaje</label>
                                    <textarea class="form-control" name="mensaje" rows="4" required></textarea>
                                    <div class="invalid-feedback">
                                        El mensaje no puede estar vacío.
                                    </div>
                                </div>

                                <div class="text-center">
                                    <button type="submit" class="btn btn-warning px-4">
                                        Enviar
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        </div>

        <div class="container">
            <div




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