<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Suplementos al fallo</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Montserrat:wght@400;600&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

</head>

<body>
    <nav class="encabezado navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">

            <a class="navbar-brand" href="/" target="_blank">
                <img src="{{ asset('imagenes/logos/logo_mascaracFondo.png') }}" alt="Logo de la página" height="100">
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
                aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse navbar-dark bg-dark" id="navbarSupportedContent">

                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('Home') ? 'active text-warning' : '' }}" href="/" target="_blank">
                            Principal
                        </a>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('sobre-nosotros') ? 'active text-warning' : '' }}"
                            href="/sobre-nosotros" target="_blank">
                            Sobre nosotros
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('contacto') ? 'active text-warning' : '' }}" href="/contacto"
                            target="_blank">
                            Contacto
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('Comercializacion') ? 'active text-warning' : '' }}"
                            href="/Comercializacion" target="_blank">
                            Comercializacion
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('terminos-y-condiciones') ? 'active text-warning' : '' }}"
                            href="/terminos-y-condiciones" target="_blank">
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
                            <li><a class="dropdown-item" href="/pre-entreno">Pre-entreno</a></li>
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


    <!--Contenido de la pagina-->
    <main class="flex-grow-1">



        <div class="container-fluid text-center text-light mt-5">
            <div class="row mb-3 gy-md-4 gx-md-0">


                <div class="col-6 col-md-4 d-flex justify-content-sm-center justify-content-md-end">
                    <div class="card mb-3 mt-3 h-100" style="width: 18rem;">
                        <img src="{{ asset('imagenes/productos/Proteinas/WP-2Lb-Vainilla.jpg') }}" class="card-img-top producto" alt="...">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold text-black">$69.486</h5>
                            <div class="mt-auto">
                                <p class="card-text text-black mb-2">Star nutrition Whey protein 2lb doypack Vanilla ice cream</p>
                                <a href="/Pagina_en_construccion" class="btn btn-dark">Ver detalles</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-4 d-flex justify-content-sm-center justify-content-md-center">
                    <div class="card mb-3 mt-3 h-100" style="width: 18rem;">
                        <img src="{{ asset('imagenes/productos/Proteinas/WP-2Lb-Chocolate.jpg') }}" class="card-img-top producto" alt="...">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold text-black">$69.486</h5>
                            <div class="mt-auto">
                                <p class="card-text text-black mb-2">Star nutrition Whey protein 2lb doypack Chocolate Suizo</p>
                                <a href="/Pagina_en_construccion" class="btn btn-dark">Ver detalles</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-4 d-flex justify-content-sm-center justify-content-md-start">
                    <div class="card mb-3 mt-3 h-100" style="width: 18rem;">
                        <img src="{{ asset('imagenes/productos/Proteinas/WP-2Lb-Cookies.jpg') }}" class="card-img-top producto" alt="...">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold text-black">$69.486</h5>
                            <div class="mt-auto">
                                <p class="card-text text-black mb-2">Star nutrition Whey protein 2lb doypack Cookies & Cream</p>
                                <a href="/Pagina_en_construccion" class="btn btn-dark">Ver detalles</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-4 d-flex justify-content-sm-center justify-content-md-end">
                    <div class="card mb-3 mt-3 h-100" style="width: 18rem;">
                        <img src="{{ asset('imagenes/productos/Proteinas/WP-2Lb-Strawberry.jpg') }}" class="card-img-top producto" alt="...">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold text-black">$69.486</h5>
                            <div class="mt-auto">
                                <p class="card-text text-black mb-2">Star nutrition Whey protein 2lb doypack Strawberry Cream</p>
                                <a href="/Pagina_en_construccion" class="btn btn-dark">Ver detalles</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-4 d-flex justify-content-sm-center justify-content-md-center">
                    <div class="card mb-3 mt-3 h-100" style="width: 18rem;">
                        <img src="{{ asset('imagenes/productos/Proteinas/WP-2Lb-Banana.jpg') }}" class="card-img-top producto" alt="...">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold text-black">$69.486</h5>
                            <div class="mt-auto">
                                <p class="card-text text-black mb-2">Star nutrition Whey protein 2lb doypack Banana Cream</p>
                                <a href="/Pagina_en_construccion" class="btn btn-dark">Ver detalles</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-4 d-flex justify-content-sm-center justify-content-md-start">
                    <div class="card mb-3 mt-3 h-100" style="width: 18rem;">
                        <img src="{{ asset('imagenes/productos/Proteinas/JustPlantProteinNEWSF.jpg') }}" class="card-img-top producto" alt="...">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold text-black">$69.486</h5>
                            <div class="mt-auto">
                                <p class="card-text text-black mb-2">Star Nutrition Just Plant Protein 2lb</p>
                                <a href="/Pagina_en_construccion" class="btn btn-dark">Ver detalles</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-4 d-flex justify-content-sm-center justify-content-md-end">
                    <div class="card mb-3 mt-3 h-100" style="width: 18rem;">
                        <img src="{{ asset('imagenes/productos/Proteinas/PWP-2Lb-Vainilla.jpg') }}" class="card-img-top producto" alt="...">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold text-black">$76.436</h5>
                            <div class="mt-auto">
                                <p class="card-text text-black mb-2">Star nutrition Platinum Whey protein 2lb Vanilla ice cream</p>
                                <a href="/Pagina_en_construccion" class="btn btn-dark">Ver detalles</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-4 d-flex justify-content-sm-center justify-content-md-center">
                    <div class="card mb-3 mt-3 h-100" style="width: 18rem;">
                        <img src="{{ asset('imagenes/productos/Proteinas/PWP-2Lb-Chocolate.jpg') }}" class="card-img-top producto" alt="...">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold text-black">$76.436</h5>
                            <div class="mt-auto">
                                <p class="card-text text-black mb-2">Star nutrition Platinum Whey protein 2lb Chocolate Suizo</p>
                                <a href="/Pagina_en_construccion" class="btn btn-dark">Ver detalles</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-4 d-flex justify-content-sm-center justify-content-md-start">
                    <div class="card mb-3 mt-3 h-100" style="width: 18rem;">
                        <img src="{{ asset('imagenes/productos/Proteinas/PWP-2Lb-Cookies.jpg') }}" class="card-img-top producto" alt="...">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold text-black">$76.436</h5>
                            <div class="mt-auto">
                                <p class="card-text text-black mb-2">Star nutrition Platinum Whey protein 2lb Cookies & Cream</p>
                                <a href="/Pagina_en_construccion" class="btn btn-dark">Ver detalles</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-4 d-flex justify-content-sm-center justify-content-md-end">
                    <div class="card mb-3 mt-3 h-100" style="width: 18rem;">
                        <img src="{{ asset('imagenes/productos/Proteinas/PWP-2Lb-Strawberry.jpg') }}" class="card-img-top producto" alt="...">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold text-black">$76.436</h5>
                            <div class="mt-auto">
                                <p class="card-text text-black mb-2">Star nutrition Platinum Whey protein 2lb Strawberry Cream</p>
                                <a href="/Pagina_en_construccion" class="btn btn-dark">Ver detalles</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-4 d-flex justify-content-sm-center justify-content-md-center">
                    <div class="card mb-3 mt-3 h-100" style="width: 18rem;">
                        <img src="{{ asset('imagenes/productos/Proteinas/PWP-2Lb-Banana.jpg') }}" class="card-img-top producto" alt="...">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold text-black">$76.436</h5>
                            <div class="mt-auto">
                                <p class="card-text text-black mb-2">Star nutrition Platinum Whey protein 2lb Banana cream</p>
                                <a href="/Pagina_en_construccion" class="btn btn-dark">Ver detalles</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-4 d-flex justify-content-sm-center justify-content-md-start">
                    <div class="card mb-3 mt-3 h-100" style="width: 18rem;">
                        <img src="{{ asset('imagenes/productos/Proteinas/CollagenWheyProteinVanilla.jpg') }}" class="card-img-top producto" alt="...">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold text-black">$76.436</h5>
                            <div class="mt-auto">
                                <p class="card-text text-black mb-2">Star Nutrition Collagen Whey Protein 2lb Vainilla cream</p>
                                <a href="/Pagina_en_construccion" class="btn btn-dark">Ver detalles</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-4 d-flex justify-content-sm-center justify-content-md-end">
                    <div class="card mb-3 mt-3 h-100" style="width: 18rem;">
                        <img src="{{ asset('imagenes/productos/Proteinas/CollagenWheyProteinChocolate.jpg') }}" class="card-img-top producto" alt="...">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold text-black">$76.436</h5>
                            <div class="mt-auto">
                                <p class="card-text text-black mb-2">Star Nutrition Collagen Whey Protein 2lb Chocolate Suizo</p>
                                <a href="/Pagina_en_construccion" class="btn btn-dark">Ver detalles</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-4 d-flex justify-content-sm-center justify-content-md-center">
                    <div class="card mb-3 mt-3 h-100" style="width: 18rem;">
                        <img src="{{ asset('imagenes/productos/Proteinas/JustWheyNEWSF.jpg') }}" class="card-img-top producto" alt="...">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold text-black">$76.436</h5>
                            <div class="mt-auto">
                                <p class="card-text text-black mb-2">Star Nutrition Just Whey Protein Sin Sabor 2Lb</p>
                                <a href="/Pagina_en_construccion" class="btn btn-dark">Ver detalles</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-4 d-flex justify-content-sm-center justify-content-md-start">
                    <div class="card mb-3 mt-3 h-100" style="width: 18rem;">
                        <img src="{{ asset('imagenes/productos/Proteinas/PNW-Chocolate.jpg') }}" class="card-img-top producto" alt="...">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold text-black">$83.386</h5>
                            <div class="mt-auto">
                                <p class="card-text text-black mb-2">Star Nutrition Nitro Whey Protein 2lb Chocolate Suizo</p>
                                <a href="/Pagina_en_construccion" class="btn btn-dark">Ver detalles</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-4 d-flex justify-content-sm-center justify-content-md-end">
                    <div class="card mb-3 mt-3 h-100" style="width: 18rem;">
                        <img src="{{ asset('imagenes/productos/Proteinas/PWP-3Kg-Cookies.jpg') }}" class="card-img-top producto" alt="...">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold text-black">$111.186</h5>
                            <div class="mt-auto">
                                <p class="card-text text-black mb-2">Star nutrition Platinum Whey protein 3kg Cookies & Cream</p>
                                <a href="/Pagina_en_construccion" class="btn btn-dark">Ver detalles</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-4 d-flex justify-content-sm-center justify-content-md-center">
                    <div class="card mb-3 mt-3 h-100" style="width: 18rem;">
                        <img src="{{ asset('imagenes/productos/Proteinas/PWP-3Kg-Banana.jpg') }}" class="card-img-top producto" alt="...">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold text-black">$111.186</h5>
                            <div class="mt-auto">
                                <p class="card-text text-black mb-2">Star nutrition Platinum Whey protein 3kg Banana cream</p>
                                <a href="/Pagina_en_construccion" class="btn btn-dark">Ver detalles</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-4 d-flex justify-content-sm-center justify-content-md-start">
                    <div class="card mb-3 mt-3 h-100" style="width: 18rem;">
                        <img src="{{ asset('imagenes/productos/Proteinas/PWP-3Kg-Chocolate.jpg') }}" class="card-img-top producto" alt="...">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold text-black">$111.186</h5>
                            <div class="mt-auto">
                                <p class="card-text text-black mb-2">Star nutrition Platinum Whey protein 3kg Chocolate Suizo</p>
                                <a href="/Pagina_en_construccion" class="btn btn-dark">Ver detalles</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-4 d-flex justify-content-sm-center justify-content-md-end">
                    <div class="card mb-3 mt-3 h-100" style="width: 18rem;">
                        <img src="{{ asset('imagenes/productos/Proteinas/PWP-3Kg-Vainilla.jpg') }}" class="card-img-top producto" alt="...">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold text-black">$111.186</h5>
                            <div class="mt-auto">
                                <p class="card-text text-black mb-2">Star nutrition Platinum Whey protein 3kg Vainilla Ice Cream</p>
                                <a href="/Pagina_en_construccion" class="btn btn-dark">Ver detalles</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-4 d-flex justify-content-sm-center justify-content-md-center">
                    <div class="card mb-3 mt-3 h-100" style="width: 18rem;">
                        <img src="{{ asset('imagenes/productos/Proteinas/PWP-3Kg-Strawberry.jpg') }}" class="card-img-top producto" alt="...">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold text-black">$111.186</h5>
                            <div class="mt-auto">
                                <p class="card-text text-black mb-2">Star nutrition Platinum Whey protein 3kg Strawberry cream</p>
                                <a href="/Pagina_en_construccion" class="btn btn-dark">Ver detalles</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-4 d-flex justify-content-sm-center justify-content-md-start">
                    <div class="card mb-3 mt-3 h-100" style="width: 18rem;">
                        <img src="{{ asset('imagenes/productos/Creatinas/CreatineM-150g-star.jpg') }}" class="card-img-top producto" alt="...">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold text-black">$15.276</h5>
                            <div class="mt-auto">
                                <p class="card-text text-black mb-2">Star Nutrition Creatina 150g</p>
                                <a href="/Pagina_en_construccion" class="btn btn-dark">Ver detalles</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-4 d-flex justify-content-sm-center justify-content-md-end">
                    <div class="card mb-3 mt-3 h-100" style="width: 18rem;">
                        <img src="{{ asset('imagenes/productos/Creatinas/Creatine_300-star.jpg') }}" class="card-img-top producto" alt="...">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold text-black">$18.056</h5>
                            <div class="mt-auto">
                                <p class="card-text text-black mb-2">Star Nutrition Creatina 300g</p>
                                <a href="/Pagina_en_construccion" class="btn btn-dark">Ver detalles</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-4 d-flex justify-content-sm-center justify-content-md-center">
                    <div class="card mb-3 mt-3 h-100" style="width: 18rem;">
                        <img src="{{ asset('imagenes/productos/Creatinas/CreatineM-300g-star-pote.jpg') }}" class="card-img-top producto" alt="...">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold text-black">$23.616</h5>
                            <div class="mt-auto">
                                <p class="card-text text-black mb-2">Star Nutrition Creatina 300g Pote</p>
                                <a href="/Pagina_en_construccion" class="btn btn-dark">Ver detalles</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-4 d-flex justify-content-sm-center justify-content-md-start">
                    <div class="card mb-3 mt-3 h-100" style="width: 18rem;">
                        <img src="{{ asset('imagenes/productos/Creatinas/CreatineMonohydrate300g-frutos-rojos-star.jpg') }}" class="card-img-top producto" alt="...">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold text-black">$26.396</h5>
                            <div class="mt-auto">
                                <p class="card-text text-black mb-2">Star Nutrition Creatina Frutos Rojos 300g</p>
                                <a href="/Pagina_en_construccion" class="btn btn-dark">Ver detalles</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-4 d-flex justify-content-sm-center justify-content-md-end">
                    <div class="card mb-3 mt-3 h-100" style="width: 18rem;">
                        <img src="{{ asset('imagenes/productos/Creatinas/Crea-500-star.jpg') }}" class="card-img-top producto" alt="...">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold text-black">$38.906</h5>
                            <div class="mt-auto">
                                <p class="card-text text-black mb-2">Star Nutrition Creatina 500</p>
                                <a href="/Pagina_en_construccion" class="btn btn-dark">Ver detalles</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-4 d-flex justify-content-sm-center justify-content-md-center">
                    <div class="card mb-3 mt-3 h-100" style="width: 18rem;">
                        <img src="{{ asset('imagenes/productos/Creatinas/CreatineM-1Kg-star.jpg') }}" class="card-img-top producto" alt="...">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold text-black">$41.686</h5>
                            <div class="mt-auto">
                                <p class="card-text text-black mb-2">Star Nutrition Creatine 1Kg</p>
                                <a href="/Pagina_en_construccion" class="btn btn-dark">Ver detalles</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-4 d-flex justify-content-sm-center justify-content-md-start">
                    <div class="card mb-3 mt-3 h-100" style="width: 18rem;">
                        <img src="{{ asset('imagenes/productos/Pre-entreno/PumpV8-ACAI_star.jpg') }}" class="card-img-top producto" alt="...">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold text-black">$34.736</h5>
                            <div class="mt-auto">
                                <p class="card-text text-black mb-2">Star Nutrition Pump V8 (30 servs)</p>
                                <a href="/Pagina_en_construccion" class="btn btn-dark">Ver detalles</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-4 d-flex justify-content-sm-center justify-content-md-end">
                    <div class="card mb-3 mt-3 h-100" style="width: 18rem;">
                        <img src="{{ asset('imagenes/productos/Pre-entreno/Pump3dRipped-limon_star.jpg') }}" class="card-img-top producto" alt="...">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold text-black">$44.466</h5>
                            <div class="mt-auto">
                                <p class="card-text text-black mb-2">Star Nutrition Pump 3D Ripped - Sabor Limón (45 servs)</p>
                                <a href="/Pagina_en_construccion" class="btn btn-dark">Ver detalles</a>
                            </div>
                        </div>
                    </div>
                </div>




            </div>
    </main>
    <!--Footer Page/ Apertura nuevo container-->
    <footer class="bg-dark text-white mt-auto">

        <div class="container-fluid pt-4 pb-0 mb-0">
            <div class="row">
                <div class="col">
                    <ul class="list-unstyled fs-4">
                        <li><a href="/contacto" target="_blank" class="text-warning">Contacto</a>
                        </li>
                        <li><a href="/terminos-y-condiciones" target="_blank" class="text-warning">Términos y Condiciones</a>
                        </li>
                        <li><a href="/Comercializacion" target="_blank" class="text-warning">Comercializacion</a>
                        </li>
                    </ul>
                </div>
                <div class="col">

                    <ul class="list-unstyled fs-4">
                        <li><a href="/sobre-mi" target="_blank" class="text-warning">Sobre nosotros</a>
                        </li>
                        <li><a href="/" target="_blank" class="text-warning">Principal</a>
                        </li>
                        <li><a href="/registro" target="_blank" class="text-warning">Registro</a>
                        </li>
                        <li><a href="/login" target="_blank" class="text-warning">Login</a></li>
                    </ul>

                </div>
                <div class="col">
                    <h3>Redes Sociales</h3>
                    <div class="row">
                        <div class="col">
                            <a href="https://www.instagram.com" target="_blank" class="text-warning">
                                <i class="bi bi-instagram fs-1"></i>
                            </a>
                        </div>
                        <div class="col">
                            <a href="https://www.facebook.com" target="_blank" class="text-warning">
                                <i class="bi bi-facebook fs-1"></i>
                            </a>
                        </div>
                    </div>
                    <div class="row py-4">
                        <div class="col">
                            <a href="https://www.twitter.com" target="_blank" class="text-warning">
                                <i class="bi bi-twitter fs-1"></i>
                            </a>
                        </div>

                        <div class="col">
                            <a href="https://www.whatsapp.com" target="_blank" class="text-warning">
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
    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}">
    </script>
</body>

</html>



</body>