<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <title>Términos y Condiciones - Suplementos al fallo</title>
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
            <a class="nav-link {{ request()->is('Home') ? 'active text-warning' : '' }}" href="/">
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


<div class="container-fluid">
  <main class="flex-grow-1">
    <!--titulo terminos y condiciones-->
    <div class="text-center mt-5 position-center welcome-container">
      <h1 class="mb-4 bg-dark text-warning bg-opacity-50 rounded-pill text-center">Términos y Condiciones de Uso</h1>
    </div>

    <!--Contenido terminos y condiciones-->
    <div class="row">

      <!-- Informacion de Comercializacion -->
      <div class="card-body p-4 border rounded bg-white text-dark mx-auto fs-5"
        style="max-width: 1200px; text-align: justify;">

        <h4><b>I. DISPOSICIONES GENERALES Y SERVICIOS OFRECIDOS</b></h4>
        <p>La utilización del portal web de Suplementos al Fallo atribuye la condición de usuario a toda persona que
          acceda, navegue o interactúe con los elementos de software y hardware que integran la plataforma. El presente
          documento constituye el acuerdo íntegro entre el usuario y la entidad proveedora respecto al objeto del mismo,
          sustituyendo cualquier acuerdo o comunicación previa. Los servicios ofrecidos comprenden, de manera
          enunciativa mas no limitativa, la intermediación comercial, exhibición publicitaria y venta minorista de
          productos de nutrición deportiva, suplementación dietaria y accesorios para la actividad física. La entidad se
          reserva la facultad de modificar unilateralmente, en cualquier momento y sin necesidad de previo aviso, la
          configuración, presentación y condiciones de acceso a los servicios, sin que ello genere derecho a
          indemnización alguna en favor del usuario.
        </p>

        <h4><b>II. POLÍTICAS DE PRIVACIDAD Y TRATAMIENTO DE LA INFORMACIÓN</b></h4>
        <p>De conformidad con las normativas vigentes de protección de datos personales, el usuario consiente
          expresamente que los datos facilitados a través de los formularios de registro, navegación y transaccionalidad
          sean incorporados a sistemas de tratamiento automatizados titularidad de Suplementos al Fallo. La finalidad de
          dicho tratamiento incluye la gestión administrativa del pedido, la personalización de la interfaz de usuario,
          la prevención del fraude electrónico y, en caso de consentimiento explícito, la remisión de comunicaciones
          comerciales de carácter promocional. Se implementarán las medidas de seguridad de índole técnica y
          organizativa necesarias para garantizar la integridad, disponibilidad y confidencialidad de la información,
          evitando su alteración, pérdida o acceso no autorizado, de acuerdo con el estado de la tecnología y la
          naturaleza de los datos almacenados. El usuario podrá ejercer sus derechos de acceso, rectificación, supresión
          y portabilidad mediante comunicación escrita a los canales de soporte establecidos.
        </p>

        <h4><b>III. PROCEDIMIENTOS DE VENTA, TRANSACCIONALIDAD Y PAGOS</b></h4>
        <p>Toda orden de compra emitida a través de la interfaz constituye una oferta de compra vinculante sujeta a la
          validación de inventario y confirmación de pago por parte de las pasarelas bancarias externas. Los precios
          exhibidos están sujetos a fluctuaciones de mercado y cambios en las políticas arancelarias de los proveedores;
          en consecuencia, el precio final será el vigente al momento exacto de la confirmación de la transacción. El
          sistema de pago opera bajo estándares de cifrado SSL y protocolos de seguridad de terceros, por lo que la
          entidad no almacena ni procesa directamente credenciales bancarias sensibles. Una vez verificado el flujo de
          fondos, se procederá a la emisión del comprobante fiscal correspondiente y al inicio del protocolo de
          logística, momento en el cual el contrato de compraventa se considerará perfeccionado para todos los efectos
          legales
        </p>

        <h4><b>IV. LOGÍSTICA DE DISTRIBUCIÓN, PLAZOS Y CONDICIONES DE ENTREGA</b></h4>
        <p>La responsabilidad de la entrega se rige bajo los términos de logística interna o mediante operadores
          postales tercerizados, según la zona geográfica de destino. Los plazos de entrega comunicados durante el
          proceso de checkout son estimaciones de carácter informativo y no constituyen una obligación de resultado,
          toda vez que factores exógenos como contingencias climáticas, huelgas de transporte o problemas de
          infraestructura vial pueden alterar el cronograma previsto. El riesgo de pérdida o deterioro de los bienes se
          transmite al usuario en el instante de la entrega material en el domicilio consignado. En caso de ausencia del
          receptor en dos visitas consecutivas, el producto será retornado a los depósitos centrales, incurriendo el
          usuario en los costos adicionales de reenvío que pudieran derivarse.
        </p>




        <h4><b>V. POLÍTICAS DE DEVOLUCIONES, REEMBOLSOS Y GARANTÍAS</b></h4>
        <p>Los productos comercializados gozan de la garantía legal otorgada por el fabricante respecto a vicios
          ocultos, defectos de fabricación o falta de conformidad con la descripción técnica. Para hacer efectiva dicha
          garantía, el producto debe conservar sus precintos de seguridad, etiquetas y empaques originales sin signos de
          manipulación indebida. Dado que se trata de sustancias de ingesta humana, por estrictas razones de salud
          pública y seguridad biológica, se excluye el derecho de retracto sobre cualquier envase cuya apertura o rotura
          de sello de garantía haya ocurrido tras la entrega. El soporte postventa se canalizará exclusivamente a través
          de los mecanismos de resolución de disputas internos, requiriendo la presentación del número de pedido y
          evidencia fotográfica en caso de siniestros relacionados con el transporte. La responsabilidad total de la
          entidad por cualquier concepto derivado de la venta no excederá, en ningún caso, el monto efectivamente
          abonado por el producto objeto del reclamo.
        </p>


        <h4><b>VI. EXENCIÓN DE RESPONSABILIDAD POR USO INDEBIDO Y SOBREDOSIFICACIÓN</b></h4>
        <p>Los productos comercializados a través de esta plataforma revisten el carácter de suplementos dietarios y
          deportivos, no constituyendo en ningún caso medicamentos ni tratamientos médicos. La empresa actúa
          exclusivamente en calidad de intermediario y distribuidor minorista, por lo que no asume responsabilidad
          alguna por los efectos adversos, daños a la salud, o complicaciones fisiológicas derivadas del consumo
          excesivo, uso indebido, o inobservancia de las dosis diarias recomendadas por el fabricante en el rotulado de
          cada producto. El usuario asume plena y exclusiva responsabilidad por la administración e ingesta de los
          bienes adquiridos. Se recomienda de manera taxativa la consulta previa con un médico, nutricionista o
          profesional de la salud competente antes de iniciar la suplementación, especialmente ante la existencia de
          patologías previas, tratamientos farmacológicos en curso, embarazo o lactancia. Suplementos al Fallo queda
          expresamente eximida de cualquier acción legal o reclamo por daños directos, indirectos o incidentales
          originados por la negligencia o impericia del usuario en la dosificación y consumo de los productos.
        </p>

      </div>

    </div>
    <!--fin contenido terminos y condiciones-->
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

  <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}">
  </script>
</body>

</html>