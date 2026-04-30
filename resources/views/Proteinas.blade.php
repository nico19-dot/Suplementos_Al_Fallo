<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Suplementos al fallo</title>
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

        <h1 class="welcome-container text-center mt-5 mb-4 fs-0">Proteínas</h1>

        <div class="container-fluid text-center text-light mt-5">
            <div class="row mb-3 gy-md-4 gx-md-0">


                <div class="col-6 col-md-4 d-flex justify-content-sm-center justify-content-md-end">
                    <div class="card mb-3 mt-3 h-100" style="width: 18rem;">
                        <img src="{{ asset('imagenes/productos/Proteinas/sabor-100-whey-protein-2lb-chocolate-gold-nutrition.jpg') }}" class="card-img-top producto" alt="...">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold">$44.99</h5>
                            <div class="mt-auto">
                                <p class="card-text text-black mb-2">Gold Nutrition 100% Whey Protein 2lb - Sabor Chocolate</p>
                                <a href="/Pagina_en_construccion" class="btn btn-dark">Ver detalles</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-4 d-flex justify-content-sm-center justify-content-md-center">
                    <div class="card mb-3 mt-3 h-100" style="width: 18rem;">
                        <img src="{{ asset('imagenes/productos/Proteinas/sabor-100-whey-protein-2lb-frutilla-gold-nutrition.jpg') }}" class="card-img-top producto" alt="...">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold">$44.99</h5>
                            <div class="mt-auto">
                                <p class="card-text text-black mb-2">Gold Nutrition 100% Whey Protein 2lb - Sabor Frutilla</p>
                                <a href="/Pagina_en_construccion" class="btn btn-dark">Ver detalles</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-4 d-flex justify-content-sm-center justify-content-md-start">
                    <div class="card mb-3 mt-3 h-100" style="width: 18rem;">
                        <img src="{{ asset('imagenes/productos/Proteinas/sabor-100-whey-protein-2lb-unflavored-gold-nutrition-sin-sabor.jpg') }}" class="card-img-top producto" alt="...">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold">$44.99</h5>
                            <div class="mt-auto">
                                <p class="card-text text-black mb-2">Gold Nutrition 100% Whey Protein 2lb - Unflavored (Sin Sabor)</p>
                                <a href="/Pagina_en_construccion" class="btn btn-dark">Ver detalles</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-4 d-flex justify-content-sm-center justify-content-md-end">
                    <div class="card mb-3 mt-3 h-100" style="width: 18rem;">
                        <img src="{{ asset('imagenes/productos/Proteinas/sabor-100-whey-protein-2lb-vainilla-gold-nutrition.jpg') }}" class="card-img-top producto" alt="...">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold">$44.99</h5>
                            <div class="mt-auto">
                                <p class="card-text text-black mb-2">Gold Nutrition 100% Whey Protein 2lb - Sabor Vainilla</p>
                                <a href="/Pagina_en_construccion" class="btn btn-dark">Ver detalles</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-4 d-flex justify-content-sm-center justify-content-md-center">
                    <div class="card mb-3 mt-3 h-100" style="width: 18rem;">
                        <img src="{{ asset('imagenes/productos/Proteinas/WP-2Lb-Vainilla.jpg') }}" class="card-img-top producto" alt="...">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold">$49.99</h5>
                            <div class="mt-auto">
                                <p class="card-text text-black mb-2">Star nutrition Whey protein 2lb doypack Vanilla ice cream</p>
                                <a href="/Pagina_en_construccion" class="btn btn-dark">Ver detalles</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-4 d-flex justify-content-sm-center justify-content-md-start">
                    <div class="card mb-3 mt-3 h-100" style="width: 18rem;">
                        <img src="{{ asset('imagenes/productos/Proteinas/WP-2Lb-Chocolate.jpg') }}" class="card-img-top producto" alt="...">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold">$49.99</h5>
                            <div class="mt-auto">
                                <p class="card-text text-black mb-2">Star nutrition Whey protein 2lb doypack Chocolate Suizo</p>
                                <a href="/Pagina_en_construccion" class="btn btn-dark">Ver detalles</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-4 d-flex justify-content-sm-center justify-content-md-end">
                    <div class="card mb-3 mt-3 h-100" style="width: 18rem;">
                        <img src="{{ asset('imagenes/productos/Proteinas/WP-2Lb-Cookies.jpg') }}" class="card-img-top producto" alt="...">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold">$49.99</h5>
                            <div class="mt-auto">
                                <p class="card-text text-black mb-2">Star nutrition Whey protein 2lb doypack Cookies & Cream</p>
                                <a href="/Pagina_en_construccion" class="btn btn-dark">Ver detalles</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-4 d-flex justify-content-sm-center justify-content-md-center">
                    <div class="card mb-3 mt-3 h-100" style="width: 18rem;">
                        <img src="{{ asset('imagenes/productos/Proteinas/WP-2Lb-Strawberry.jpg') }}" class="card-img-top producto" alt="...">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold">$49.99</h5>
                            <div class="mt-auto">
                                <p class="card-text text-black mb-2">Star nutrition Whey protein 2lb doypack Strawberry Cream</p>
                                <a href="/Pagina_en_construccion" class="btn btn-dark">Ver detalles</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-4 d-flex justify-content-sm-center justify-content-md-start">
                    <div class="card mb-3 mt-3 h-100" style="width: 18rem;">
                        <img src="{{ asset('imagenes/productos/Proteinas/WP-2Lb-Banana.jpg') }}" class="card-img-top producto" alt="...">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold">$49.99</h5>
                            <div class="mt-auto">
                                <p class="card-text text-black mb-2">Star nutrition Whey protein 2lb doypack Banana Cream</p>
                                <a href="/Pagina_en_construccion" class="btn btn-dark">Ver detalles</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-4 d-flex justify-content-sm-center justify-content-md-end">
                    <div class="card mb-3 mt-3 h-100" style="width: 18rem;">
                        <img src="{{ asset('imagenes/productos/Proteinas/JustPlantProteinNEWSF.jpg') }}" class="card-img-top producto" alt="...">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold">$49.99</h5>
                            <div class="mt-auto">
                                <p class="card-text text-black mb-2">Star Nutrition Just Plant Protein 2lb</p>
                                <a href="/Pagina_en_construccion" class="btn btn-dark">Ver detalles</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-4 d-flex justify-content-sm-center justify-content-md-center">
                    <div class="card mb-3 mt-3 h-100" style="width: 18rem;">
                        <img src="{{ asset('imagenes/productos/Proteinas/doypack-vegetal-protein-isolate-gold-nutrition-vegan-vegetariano-proteina-plantas-sabor-manzana.jpg') }}" class="card-img-top producto" alt="...">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold">$49.99</h5>
                            <div class="mt-auto">
                                <p class="card-text text-black mb-2">Gold Nutrition Vegetal Protein Isolate Vegan - Sabor Manzana</p>
                                <a href="/Pagina_en_construccion" class="btn btn-dark">Ver detalles</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-4 d-flex justify-content-sm-center justify-content-md-start">
                    <div class="card mb-3 mt-3 h-100" style="width: 18rem;">
                        <img src="{{ asset('imagenes/productos/Proteinas/MotherProteinVanilla-WebsiteRendercopy.jpg') }}" class="card-img-top producto" alt="...">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold">$49.99</h5>
                            <div class="mt-auto">
                                <p class="card-text text-black mb-2">Mother Protein - Sabor Vanilla Ice Cream</p>
                                <a href="/Pagina_en_construccion" class="btn btn-dark">Ver detalles</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-4 d-flex justify-content-sm-center justify-content-md-end">
                    <div class="card mb-3 mt-3 h-100" style="width: 18rem;">
                        <img src="{{ asset('imagenes/productos/Proteinas/sabor-coco-vegetal-gold.jpg') }}" class="card-img-top producto" alt="...">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold">$49.99</h5>
                            <div class="mt-auto">
                                <p class="card-text text-black mb-2">Gold Nutrition Vegetal Protein - Sabor Coco</p>
                                <a href="/Pagina_en_construccion" class="btn btn-dark">Ver detalles</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-4 d-flex justify-content-sm-center justify-content-md-center">
                    <div class="card mb-3 mt-3 h-100" style="width: 18rem;">
                        <img src="{{ asset('imagenes/productos/Proteinas/sabor-neutro-vegetal-gold.jpg') }}" class="card-img-top producto" alt="...">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold">$49.99</h5>
                            <div class="mt-auto">
                                <p class="card-text text-black mb-2">Gold Nutrition Vegetal Protein - Sabor Neutro</p>
                                <a href="/Pagina_en_construccion" class="btn btn-dark">Ver detalles</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-4 d-flex justify-content-sm-center justify-content-md-start">
                    <div class="card mb-3 mt-3 h-100" style="width: 18rem;">
                        <img src="{{ asset('imagenes/productos/Proteinas/PWP-2Lb-Vainilla.jpg') }}" class="card-img-top producto" alt="...">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold">$54.99</h5>
                            <div class="mt-auto">
                                <p class="card-text text-black mb-2">Star nutrition Platinum Whey protein 2lb Vanilla ice cream</p>
                                <a href="/Pagina_en_construccion" class="btn btn-dark">Ver detalles</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-4 d-flex justify-content-sm-center justify-content-md-end">
                    <div class="card mb-3 mt-3 h-100" style="width: 18rem;">
                        <img src="{{ asset('imagenes/productos/Proteinas/PWP-2Lb-Chocolate.jpg') }}" class="card-img-top producto" alt="...">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold">$54.99</h5>
                            <div class="mt-auto">
                                <p class="card-text text-black mb-2">Star nutrition Platinum Whey protein 2lb Chocolate Suizo</p>
                                <a href="/Pagina_en_construccion" class="btn btn-dark">Ver detalles</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-4 d-flex justify-content-sm-center justify-content-md-center">
                    <div class="card mb-3 mt-3 h-100" style="width: 18rem;">
                        <img src="{{ asset('imagenes/productos/Proteinas/PWP-2Lb-Cookies.jpg') }}" class="card-img-top producto" alt="...">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold">$54.99</h5>
                            <div class="mt-auto">
                                <p class="card-text text-black mb-2">Star nutrition Platinum Whey protein 2lb Cookies & Cream</p>
                                <a href="/Pagina_en_construccion" class="btn btn-dark">Ver detalles</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-4 d-flex justify-content-sm-center justify-content-md-start">
                    <div class="card mb-3 mt-3 h-100" style="width: 18rem;">
                        <img src="{{ asset('imagenes/productos/Proteinas/PWP-2Lb-Strawberry.jpg') }}" class="card-img-top producto" alt="...">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold">$54.99</h5>
                            <div class="mt-auto">
                                <p class="card-text text-black mb-2">Star nutrition Platinum Whey protein 2lb Strawberry Cream</p>
                                <a href="/Pagina_en_construccion" class="btn btn-dark">Ver detalles</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-4 d-flex justify-content-sm-center justify-content-md-end">
                    <div class="card mb-3 mt-3 h-100" style="width: 18rem;">
                        <img src="{{ asset('imagenes/productos/Proteinas/PWP-2Lb-Banana.jpg') }}" class="card-img-top producto" alt="...">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold">$54.99</h5>
                            <div class="mt-auto">
                                <p class="card-text text-black mb-2">Star nutrition Platinum Whey protein 2lb Banana cream</p>
                                <a href="/Pagina_en_construccion" class="btn btn-dark">Ver detalles</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-4 d-flex justify-content-sm-center justify-content-md-center">
                    <div class="card mb-3 mt-3 h-100" style="width: 18rem;">
                        <img src="{{ asset('imagenes/productos/Proteinas/CollagenWheyProteinVanilla.jpg') }}" class="card-img-top producto" alt="...">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold">$54.99</h5>
                            <div class="mt-auto">
                                <p class="card-text text-black mb-2">Star Nutrition Collagen Whey Protein 2lb Vainilla cream</p>
                                <a href="/Pagina_en_construccion" class="btn btn-dark">Ver detalles</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-4 d-flex justify-content-sm-center justify-content-md-start">
                    <div class="card mb-3 mt-3 h-100" style="width: 18rem;">
                        <img src="{{ asset('imagenes/productos/Proteinas/CollagenWheyProteinChocolate.jpg') }}" class="card-img-top producto" alt="...">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold">$54.99</h5>
                            <div class="mt-auto">
                                <p class="card-text text-black mb-2">Star Nutrition Collagen Whey Protein 2lb Chocolate Suizo</p>
                                <a href="/Pagina_en_construccion" class="btn btn-dark">Ver detalles</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-4 d-flex justify-content-sm-center justify-content-md-end">
                    <div class="card mb-3 mt-3 h-100" style="width: 18rem;">
                        <img src="{{ asset('imagenes/productos/Proteinas/JustWheyNEWSF.jpg') }}" class="card-img-top producto" alt="...">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold">$54.99</h5>
                            <div class="mt-auto">
                                <p class="card-text text-black mb-2">Star Nutrition Just Whey Protein Sin Sabor 2Lb</p>
                                <a href="/Pagina_en_construccion" class="btn btn-dark">Ver detalles</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-4 d-flex justify-content-sm-center justify-content-md-center">
                    <div class="card mb-3 mt-3 h-100" style="width: 18rem;">
                        <img src="{{ asset('imagenes/productos/Proteinas/sabor_muescle_mass_gainer_gold_nutrition_gourmet_vainilla.jpg') }}" class="card-img-top producto" alt="...">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold">$54.99</h5>
                            <div class="mt-auto">
                                <p class="card-text text-black mb-2">Gold Nutrition Muscle Mass Gainer - Gourmet Vainilla</p>
                                <a href="/Pagina_en_construccion" class="btn btn-dark">Ver detalles</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-4 d-flex justify-content-sm-center justify-content-md-start">
                    <div class="card mb-3 mt-3 h-100" style="width: 18rem;">
                        <img src="{{ asset('imagenes/productos/Proteinas/PNW-Chocolate.jpg') }}" class="card-img-top producto" alt="...">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold">$59.99</h5>
                            <div class="mt-auto">
                                <p class="card-text text-black mb-2">Star Nutrition Nitro Whey Protein 2lb Chocolate Suizo</p>
                                <a href="/Pagina_en_construccion" class="btn btn-dark">Ver detalles</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-4 d-flex justify-content-sm-center justify-content-md-end">
                    <div class="card mb-3 mt-3 h-100" style="width: 18rem;">
                        <img src="{{ asset('imagenes/productos/Proteinas/insane-100_-Whey-Chocolate-Front.jpg') }}" class="card-img-top producto" alt="...">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold">$59.99</h5>
                            <div class="mt-auto">
                                <p class="card-text text-black mb-2">Insane Labz 100% Whey Protein - Sabor Chocolate</p>
                                <a href="/Pagina_en_construccion" class="btn btn-dark">Ver detalles</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-4 d-flex justify-content-sm-center justify-content-md-center">
                    <div class="card mb-3 mt-3 h-100" style="width: 18rem;">
                        <img src="{{ asset('imagenes/productos/Proteinas/Insane-Whey-Birthday-Cake-Front.jpg') }}" class="card-img-top producto" alt="...">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold">$59.99</h5>
                            <div class="mt-auto">
                                <p class="card-text text-black mb-2">Insane Labz Insane Whey - Sabor Birthday Cake</p>
                                <a href="/Pagina_en_construccion" class="btn btn-dark">Ver detalles</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-4 d-flex justify-content-sm-center justify-content-md-start">
                    <div class="card mb-3 mt-3 h-100" style="width: 18rem;">
                        <img src="{{ asset('imagenes/productos/Proteinas/Insane-ISO-Chocolate-Front.jpg') }}" class="card-img-top producto" alt="...">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold">$64.99</h5>
                            <div class="mt-auto">
                                <p class="card-text text-black mb-2">Insane Labz Insane ISO Isolate - Sabor Chocolate</p>
                                <a href="/Pagina_en_construccion" class="btn btn-dark">Ver detalles</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-4 d-flex justify-content-sm-center justify-content-md-end">
                    <div class="card mb-3 mt-3 h-100" style="width: 18rem;">
                        <img src="{{ asset('imagenes/productos/Proteinas/InsaneWheyRIPPEDVanilla-FRONT-650x650_1.jpg') }}" class="card-img-top producto" alt="...">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold">$64.99</h5>
                            <div class="mt-auto">
                                <p class="card-text text-black mb-2">Insane Labz Insane Whey Ripped - Sabor Vanilla</p>
                                <a href="/Pagina_en_construccion" class="btn btn-dark">Ver detalles</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-4 d-flex justify-content-sm-center justify-content-md-center">
                    <div class="card mb-3 mt-3 h-100" style="width: 18rem;">
                        <img src="{{ asset('imagenes/productos/Proteinas/sabor_whey_ripped_protein_gold_nutrition_gourmet_chocolate_suplemento_nutricional_deportivo.jpg') }}" class="card-img-top producto" alt="...">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold">$64.99</h5>
                            <div class="mt-auto">
                                <p class="card-text text-black mb-2">Gold Nutrition Whey Ripped Protein - Gourmet Chocolate</p>
                                <a href="/Pagina_en_construccion" class="btn btn-dark">Ver detalles</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-4 d-flex justify-content-sm-center justify-content-md-start">
                    <div class="card mb-3 mt-3 h-100" style="width: 18rem;">
                        <img src="{{ asset('imagenes/productos/Proteinas/sabor_whey_ripped_protein_gold_nutrition_gourmet_vainilla_suplemento_nutricional_deportivo.jpg') }}" class="card-img-top producto" alt="...">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold">$64.99</h5>
                            <div class="mt-auto">
                                <p class="card-text text-black mb-2">Gold Nutrition Whey Ripped Protein - Gourmet Vainilla</p>
                                <a href="/Pagina_en_construccion" class="btn btn-dark">Ver detalles</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-4 d-flex justify-content-sm-center justify-content-md-end">
                    <div class="card mb-3 mt-3 h-100" style="width: 18rem;">
                        <img src="{{ asset('imagenes/productos/Proteinas/sabor_iso_gold_protein_gold_nutrition_gourmet_milk_chocolate.jpg') }}" class="card-img-top producto" alt="...">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold">$69.99</h5>
                            <div class="mt-auto">
                                <p class="card-text text-black mb-2">Gold Nutrition ISO Gold Protein - Gourmet Milk Chocolate</p>
                                <a href="/Pagina_en_construccion" class="btn btn-dark">Ver detalles</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-4 d-flex justify-content-sm-center justify-content-md-center">
                    <div class="card mb-3 mt-3 h-100" style="width: 18rem;">
                        <img src="{{ asset('imagenes/productos/Proteinas/PWP-3Kg-Cookies.jpg') }}" class="card-img-top producto" alt="...">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold">$79.99</h5>
                            <div class="mt-auto">
                                <p class="card-text text-black mb-2">Star nutrition Platinum Whey protein 3kg Cookies & Cream</p>
                                <a href="/Pagina_en_construccion" class="btn btn-dark">Ver detalles</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-4 d-flex justify-content-sm-center justify-content-md-start">
                    <div class="card mb-3 mt-3 h-100" style="width: 18rem;">
                        <img src="{{ asset('imagenes/productos/Proteinas/PWP-3Kg-Banana.jpg') }}" class="card-img-top producto" alt="...">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold">$79.99</h5>
                            <div class="mt-auto">
                                <p class="card-text text-black mb-2">Star nutrition Platinum Whey protein 3kg Banana cream</p>
                                <a href="/Pagina_en_construccion" class="btn btn-dark">Ver detalles</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-4 d-flex justify-content-sm-center justify-content-md-end">
                    <div class="card mb-3 mt-3 h-100" style="width: 18rem;">
                        <img src="{{ asset('imagenes/productos/Proteinas/PWP-3Kg-Chocolate.jpg') }}" class="card-img-top producto" alt="...">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold">$79.99</h5>
                            <div class="mt-auto">
                                <p class="card-text text-black mb-2">Star nutrition Platinum Whey protein 3kg Chocolate Suizo</p>
                                <a href="/Pagina_en_construccion" class="btn btn-dark">Ver detalles</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-4 d-flex justify-content-sm-center justify-content-md-center">
                    <div class="card mb-3 mt-3 h-100" style="width: 18rem;">
                        <img src="{{ asset('imagenes/productos/Proteinas/PWP-3Kg-Vainilla.jpg') }}" class="card-img-top producto" alt="...">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold">$79.99</h5>
                            <div class="mt-auto">
                                <p class="card-text text-black mb-2">Star nutrition Platinum Whey protein 3kg Vainilla Ice Cream</p>
                                <a href="/Pagina_en_construccion" class="btn btn-dark">Ver detalles</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-4 d-flex justify-content-sm-center justify-content-md-start">
                    <div class="card mb-3 mt-3 h-100" style="width: 18rem;">
                        <img src="{{ asset('imagenes/productos/Proteinas/PWP-3Kg-Strawberry.jpg') }}" class="card-img-top producto" alt="...">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold">$79.99</h5>
                            <div class="mt-auto">
                                <p class="card-text text-black mb-2">Star nutrition Platinum Whey protein 3kg Strawberry cream</p>
                                <a href="/Pagina_en_construccion" class="btn btn-dark">Ver detalles</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-4 d-flex justify-content-sm-center justify-content-md-end">
                    <div class="card mb-3 mt-3 h-100" style="width: 18rem;">
                        <img src="{{ asset('imagenes/productos/Proteinas/sabor-100-whey-protein-5lb-2lb-chocolate-gold-nutrition.jpg') }}" class="card-img-top producto" alt="...">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold">$84.99</h5>
                            <div class="mt-auto">
                                <p class="card-text text-black mb-2">Gold Nutrition 100% Whey Protein 5lb - Sabor Chocolate</p>
                                <a href="/Pagina_en_construccion" class="btn btn-dark">Ver detalles</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-4 d-flex justify-content-sm-center justify-content-md-center">
                    <div class="card mb-3 mt-3 h-100" style="width: 18rem;">
                        <img src="{{ asset('imagenes/productos/Proteinas/sabor-100-whey-protein-5lb-2lb-frutilla-gold-nutrition.jpg') }}" class="card-img-top producto" alt="...">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold">$84.99</h5>
                            <div class="mt-auto">
                                <p class="card-text text-black mb-2">Gold Nutrition 100% Whey Protein 5lb - Sabor Frutilla</p>
                                <a href="/Pagina_en_construccion" class="btn btn-dark">Ver detalles</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-4 d-flex justify-content-sm-center justify-content-md-start">
                    <div class="card mb-3 mt-3 h-100" style="width: 18rem;">
                        <img src="{{ asset('imagenes/productos/Proteinas/sabor-100-whey-protein-5lb-2lb-vainilla-gold-nutrition.jpg') }}" class="card-img-top producto" alt="...">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold">$84.99</h5>
                            <div class="mt-auto">
                                <p class="card-text text-black mb-2">Gold Nutrition 100% Whey Protein 5lb - Sabor Vainilla</p>
                                <a href="/Pagina_en_construccion" class="btn btn-dark">Ver detalles</a>
                            </div>
                        </div>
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