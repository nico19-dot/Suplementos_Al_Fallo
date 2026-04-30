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

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse navbar-dark bg-dark" id="navbarSupportedContent">

                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('Home') ? 'active text-warning' : '' }}" href="/"
                            target="_blank">
                            Principal
                        </a>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('sobre-nosotros') ? 'active text-warning' : '' }}"
                            href="/sobre-nosotros" target="_blank">
                            Sobre nosotros
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('contacto') ? 'active text-warning' : '' }}"
                            href="/contacto" target="_blank">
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
                        <a class="nav-link dropdown-toggle " href="#" id="navbarDropdown" role="button"
                            data-bs-toggle="dropdown" aria-expanded="false">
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
                <img src="{{ asset('imagenes/productos/Proteinas/sabor-100-whey-protein-2lb-chocolate-gold-nutrition.jpg') }}" class="card-img-top producto" alt="...">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title fw-bold text-black">$62.536</h5>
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
                    <h5 class="card-title fw-bold text-black">$62.536</h5>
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
                    <h5 class="card-title fw-bold text-black">$62.536</h5>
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
                    <h5 class="card-title fw-bold text-black">$62.536</h5>
                    <div class="mt-auto">
                        <p class="card-text text-black mb-2">Gold Nutrition 100% Whey Protein 2lb - Sabor Vainilla</p>
                        <a href="/Pagina_en_construccion" class="btn btn-dark">Ver detalles</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-4 d-flex justify-content-sm-center justify-content-md-center">
            <div class="card mb-3 mt-3 h-100" style="width: 18rem;">
                <img src="{{ asset('imagenes/productos/Proteinas/doypack-vegetal-protein-isolate-gold-nutrition-vegan-vegetariano-proteina-plantas-sabor-manzana.jpg') }}" class="card-img-top producto" alt="...">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title fw-bold text-black">$69.486</h5>
                    <div class="mt-auto">
                        <p class="card-text text-black mb-2">Gold Nutrition Vegetal Protein Isolate Vegan - Sabor Manzana</p>
                        <a href="/Pagina_en_construccion" class="btn btn-dark">Ver detalles</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-4 d-flex justify-content-sm-center justify-content-md-start">
            <div class="card mb-3 mt-3 h-100" style="width: 18rem;">
                <img src="{{ asset('imagenes/productos/Proteinas/sabor-coco-vegetal-gold.jpg') }}" class="card-img-top producto" alt="...">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title fw-bold text-black">$69.486</h5>
                    <div class="mt-auto">
                        <p class="card-text text-black mb-2">Gold Nutrition Vegetal Protein - Sabor Coco</p>
                        <a href="/Pagina_en_construccion" class="btn btn-dark">Ver detalles</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-4 d-flex justify-content-sm-center justify-content-md-end">
            <div class="card mb-3 mt-3 h-100" style="width: 18rem;">
                <img src="{{ asset('imagenes/productos/Proteinas/sabor-neutro-vegetal-gold.jpg') }}" class="card-img-top producto" alt="...">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title fw-bold text-black">$69.486</h5>
                    <div class="mt-auto">
                        <p class="card-text text-black mb-2">Gold Nutrition Vegetal Protein - Sabor Neutro</p>
                        <a href="/Pagina_en_construccion" class="btn btn-dark">Ver detalles</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-4 d-flex justify-content-sm-center justify-content-md-center">
            <div class="card mb-3 mt-3 h-100" style="width: 18rem;">
                <img src="{{ asset('imagenes/productos/Proteinas/sabor_muescle_mass_gainer_gold_nutrition_gourmet_vainilla.jpg') }}" class="card-img-top producto" alt="...">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title fw-bold text-black">$76.436</h5>
                    <div class="mt-auto">
                        <p class="card-text text-black mb-2">Gold Nutrition Muscle Mass Gainer - Gourmet Vainilla</p>
                        <a href="/Pagina_en_construccion" class="btn btn-dark">Ver detalles</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-4 d-flex justify-content-sm-center justify-content-md-start">
            <div class="card mb-3 mt-3 h-100" style="width: 18rem;">
                <img src="{{ asset('imagenes/productos/Proteinas/sabor_whey_ripped_protein_gold_nutrition_gourmet_chocolate_suplemento_nutricional_deportivo.jpg') }}" class="card-img-top producto" alt="...">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title fw-bold text-black">$90.336</h5>
                    <div class="mt-auto">
                        <p class="card-text text-black mb-2">Gold Nutrition Whey Ripped Protein - Gourmet Chocolate</p>
                        <a href="/Pagina_en_construccion" class="btn btn-dark">Ver detalles</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-4 d-flex justify-content-sm-center justify-content-md-end">
            <div class="card mb-3 mt-3 h-100" style="width: 18rem;">
                <img src="{{ asset('imagenes/productos/Proteinas/sabor_whey_ripped_protein_gold_nutrition_gourmet_vainilla_suplemento_nutricional_deportivo.jpg') }}" class="card-img-top producto" alt="...">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title fw-bold text-black">$90.336</h5>
                    <div class="mt-auto">
                        <p class="card-text text-black mb-2">Gold Nutrition Whey Ripped Protein - Gourmet Vainilla</p>
                        <a href="/Pagina_en_construccion" class="btn btn-dark">Ver detalles</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-4 d-flex justify-content-sm-center justify-content-md-center">
            <div class="card mb-3 mt-3 h-100" style="width: 18rem;">
                <img src="{{ asset('imagenes/productos/Proteinas/sabor_iso_gold_protein_gold_nutrition_gourmet_milk_chocolate.jpg') }}" class="card-img-top producto" alt="...">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title fw-bold text-black">$97.286</h5>
                    <div class="mt-auto">
                        <p class="card-text text-black mb-2">Gold Nutrition ISO Gold Protein - Gourmet Milk Chocolate</p>
                        <a href="/Pagina_en_construccion" class="btn btn-dark">Ver detalles</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-4 d-flex justify-content-sm-center justify-content-md-start">
            <div class="card mb-3 mt-3 h-100" style="width: 18rem;">
                <img src="{{ asset('imagenes/productos/Proteinas/sabor-100-whey-protein-5lb-2lb-chocolate-gold-nutrition.jpg') }}" class="card-img-top producto" alt="...">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title fw-bold text-black">$118.136</h5>
                    <div class="mt-auto">
                        <p class="card-text text-black mb-2">Gold Nutrition 100% Whey Protein 5lb - Sabor Chocolate</p>
                        <a href="/Pagina_en_construccion" class="btn btn-dark">Ver detalles</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-4 d-flex justify-content-sm-center justify-content-md-end">
            <div class="card mb-3 mt-3 h-100" style="width: 18rem;">
                <img src="{{ asset('imagenes/productos/Proteinas/sabor-100-whey-protein-5lb-2lb-frutilla-gold-nutrition.jpg') }}" class="card-img-top producto" alt="...">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title fw-bold text-black">$118.136</h5>
                    <div class="mt-auto">
                        <p class="card-text text-black mb-2">Gold Nutrition 100% Whey Protein 5lb - Sabor Frutilla</p>
                        <a href="/Pagina_en_construccion" class="btn btn-dark">Ver detalles</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-4 d-flex justify-content-sm-center justify-content-md-center">
            <div class="card mb-3 mt-3 h-100" style="width: 18rem;">
                <img src="{{ asset('imagenes/productos/Proteinas/sabor-100-whey-protein-5lb-2lb-vainilla-gold-nutrition.jpg') }}" class="card-img-top producto" alt="...">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title fw-bold text-black">$118.136</h5>
                    <div class="mt-auto">
                        <p class="card-text text-black mb-2">Gold Nutrition 100% Whey Protein 5lb - Sabor Vainilla</p>
                        <a href="/Pagina_en_construccion" class="btn btn-dark">Ver detalles</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-4 d-flex justify-content-sm-center justify-content-md-start">
            <div class="card mb-3 mt-3 h-100" style="width: 18rem;">
                <img src="{{ asset('imagenes/productos/Creatinas/creatina_monohidrato_gold_nutrition_doypack-300.jpg') }}" class="card-img-top producto" alt="...">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title fw-bold text-black">$29.176</h5>
                    <div class="mt-auto">
                        <p class="card-text text-black mb-2">Gold Nutrition Creatina 300</p>
                        <a href="/Pagina_en_construccion" class="btn btn-dark">Ver detalles</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-4 d-flex justify-content-sm-center justify-content-md-end">
            <div class="card mb-3 mt-3 h-100" style="width: 18rem;">
                <img src="{{ asset('imagenes/productos/Pre-entreno/pre-work_gold_nutrition.jpg') }}" class="card-img-top producto" alt="...">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title fw-bold text-black">$38.906</h5>
                    <div class="mt-auto">
                        <p class="card-text text-black mb-2">Gold Nutrition Pre-Work (20 servs)</p>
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