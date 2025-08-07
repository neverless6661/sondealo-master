@extends('templates.landing')

@section('meta')
<meta content="Sondealo" name="Title">
    <meta content="your, tags" name="keywords"/>
    <meta content="150 words" name="description"/>
    {{-- Facebook --}}
    <meta content="website" property="og:type"/>
    <meta content="{{ env('APP_URL') }}" property="og:url"/>
    <meta content="SONDEALO, CONOCE TU NEGOCIO" property="og:title"/>
    <meta content="Sondealo es el sistema de encuestas hecho para ti, con estadisticas en tiempo real, amigable y Personalizable" property="og:description"/>
    <meta content="{{ env('APP_URL') }}/" property="og:image"/>
    <style type="text/css">
        @media(min-width:1666px){
            .carousel-item{
                background-size:cover;	
            }    
        }
    </style>
@endsection

@section('title')
SONDEALO, Conoce tu negocio
@endsection

@section('css')
    <link href="/libs/slick/slick.css" rel="stylesheet">
        <link href="/libs/slick/slick-theme.css" rel="stylesheet">
            <link href="https://cdn.rawgit.com/sachinchoolur/lightgallery.js/master/dist/css/lightgallery.css" rel="stylesheet">
                <link href="/css/home.min.css?{{rand()}}" rel="stylesheet">
                    @endsection

@section('content')
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-12 container-fluid seccion1" id="alter-section">
                                <div class="contenido ">
                                    <div class="row">
                                        <div class="col-12">
                                            <br>
                                                <br>
                                                    <h1 class="h1">
                                                        Encuestas
                                                        <br>
                                                            <a class="typewrite" data-period="1000" data-type='[" a tu medida.", " especializadas."," en un app." ]' href="javascript:void(0)">
                                                            </a>
                                                            <span class="wrap">
                                                            </span>
                                                        </br>
                                                    </h1>
                                                </br>
                                            </br>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-12">
                                            <p class="text-justify">
                                                SONDEALO es el sistema de encuestas personalizadas para cualquier tipo de comercio con alertas y estadísticas en tiempo real, amigable y personalizable.
                                            </p>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-12">
                                            <button class="btn btn-default btn-block" data-target="#video-corp" data-toggle="modal" id="watch-video" type="button">
                                                Ver Video
                                            </button>
                                            <a class="btn btn-primary btn-block" href="#prices">
                                                Pruebalo gratis 15 días
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 container-fluid seccion1" id="alter-section-carousel">
                                <div class="contenido">
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="carousel slide carousel-fade" data-ride="carousel" id="carouselExampleFade">
                                                <div class="carousel-inner">
                                                    <div class="carousel-item active" style="background: url('/assets/images/1-min.png');
								background-size: 100% 100%;
								background-attachment: fixed;
								background-repeat: no-repeat;
								background-position: center;">
                                                    </div>
                                                    <div class="carousel-item" style="background: url('/assets/images/2-min.png');
								background-size: 100% 100%;
								background-attachment: fixed;
								background-repeat: no-repeat;
								background-position: center;">
                                                    </div>
                                                    <div class="carousel-item" style="background: url('/assets/images/3-min.png');
								background-size: 100% 100%;
								background-attachment: fixed;
								background-repeat: no-repeat;
								background-position: center;">
                                                    </div>
                                                    <div class="carousel-item" style="background: url('/assets/images/4-min.png');
								background-size: 100% 100%;
								background-attachment: fixed;
								background-repeat: no-repeat;
								background-position: center;">
                                                    </div>
                                                    <div class="carousel-item" style="background: url('/assets/images/5-min.png');
                                                    background-size: 100% 100%;
                                                    background-attachment: fixed;
                                                    background-repeat: no-repeat;
                                                    background-position: center;">
                                                                        </div>
                                                </div>
                                            </div>
                                            <a class="carousel-control-prev" data-slide="prev" href="#carouselExampleFade" role="button">
                                                <span aria-hidden="true" class="carousel-control-prev-icon">
                                                </span>
                                                <span class="sr-only">
                                                    Previous
                                                </span>
                                            </a>
                                            <a class="carousel-control-next" data-slide="next" href="#carouselExampleFade" role="button">
                                                <span aria-hidden="true" class="carousel-control-next-icon">
                                                </span>
                                                <span class="sr-only">
                                                    Next
                                                </span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12 seccion2" id="descarga">
                                <div class="container">
                                    <div class="row">
                                        <div class="col-md-8 contenido">
                                            <div class="row">
                                                <div class="col-12">
                                                    <h1 class="h1">
                                                        Encuestas
                                                        <a class="typewrite" data-period="1000" data-type='[" a tu medida.", " especializadas."," en un app." ]' href="">
                                                        </a>
                                                        <span class="wrap">
                                                        </span>
                                                    </h1>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-12">
                                                    <p class="text-justify">
                                                        SONDEALO es el sistema de encuestas personalizadas para cualquier tipo de comercio con alertas y estadísticas en tiempo real, amigable y personalizable.
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-8">
                                                    <button class="btn btn-default btn-block" data-target="#video-corp" data-toggle="modal" type="button">
                                                        Ver Video
                                                    </button>
                                                    <a class="btn btn-primary btn-block" href="#prices">
                                                        Pruebalo gratis 15 días
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        <div align="center" class="col-md-4">
                                            <img alt="tablet" class="img-fluid" id="img-tablet" src="{{asset('assets/images/Capa-2-min.png')}}">
                                            </img>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            {{-- Video --}}
                            <div aria-hidden="true" aria-labelledby="video-corpLabel" class="modal fade" id="video-corp" role="dialog" tabindex="-1">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <button aria-label="Close" class="close" data-dismiss="modal" type="button">
                                                <span aria-hidden="true">
                                                    ×
                                                </span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <iframe allow="autoplay; encrypted-media" allowfullscreen="" frameborder="0" id="modal-video" src="https://www.youtube.com/embed/POlP9vlR1Hw?rel=0&showinfo=0">
                                            </iframe>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12 seccion3" id="Caracteristicas">
                                <div class="container">
                                    <div class="row">
                                        <h2>
                                            Conoce
                                            <img alt="SONDEALO" id="icon-title" src="/assets/images/logos/logo_h_1900_800_color.png">
                                                app
                                            </img>
                                        </h2>
                                        <div class="col-12" id="lightgallery">
                                            <a href="{{asset('assets/images/login_v2.png')}}">
                                                <div class="gallery-item">
                                                    <img src="{{asset('assets/images/login_v2.png')}}"/>
                                                    <p>
                                                        Inicia sesión desde tu celular.
                                                    </p>
                                                </div>
                                            </a>
                                            <a href="{{asset('assets/images/sucursales_v2.png')}}">
                                                <div class="gallery-item">
                                                    <img src="{{asset('assets/images/sucursales_v2.png')}}"/>
                                                    <p>
                                                        Todas tus sucursales en una sola pantalla.
                                                    </p>
                                                </div>
                                            </a>
                                            <a href="{{asset('assets/images/funciones_v2.png')}}">
                                                <div class="gallery-item">
                                                    <img src="{{asset('assets/images/funciones_v2.png')}}"/>
                                                    <p>
                                                        Conoce por sucursales todas las funciones.
                                                    </p>
                                                </div>
                                            </a>
                                            <a href="{{asset('assets/images/estadisticas_v2.png')}}">
                                                <div class="gallery-item">
                                                    <img src="{{asset('assets/images/estadisticas_v2.png')}}"/>
                                                    <p>
                                                        Revisa las estadísticas de tus clientes y vendedores.
                                                    </p>
                                                </div>
                                            </a>
                                            <a href="{{asset('assets/images/estadistica.png')}}">
                                                <div class="gallery-item">
                                                    <img src="{{asset('assets/images/estadistica.png')}}"/>
                                                    <p>
                                                        Análisis de información.
                                                    </p>
                                                </div>
                                            </a>
                                            <a href="{{asset('assets/images/alerta.png')}}">
                                                <div class="gallery-item">
                                                    <img src="{{asset('assets/images/alerta.png')}}"/>
                                                    <p>
                                                        Notificaciones push.
                                                    </p>
                                                </div>
                                            </a>
                                            <a href="{{asset('assets/images/whatsapp.png')}}">
                                                <div class="gallery-item">
                                                    <img src="{{asset('assets/images/whatsapp.png')}}"/>
                                                    <p>
                                                        Enviar encuestas por WhatsApp
                                                    </p>
                                                </div>
                                            </a>
                                            <a href="{{asset('assets/images/configuracion_v2.png')}}">
                                                <div class="gallery-item">
                                                    <img src="{{asset('assets/images/configuracion_v2.png')}}"/>
                                                    <p>
                                                        Configura tus alertas.
                                                    </p>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-3">
                                        </div>
                                        <div class="col-3">
                                            <a href="https://play.google.com/store/apps/details?id=com.notificator.sondealo.sondealonotificador" target="_blank">
                                                <img alt="descargar android" class="img-download-app img-fluid" src="{{asset('assets/images/google-play-badge.png')}}">
                                                </img>
                                            </a>
                                        </div>
                                        <div class="col-3">
                                            <a href="https://itunes.apple.com/mx/app/sondealo/id1370941903?mt=8" target="_blank">
                                                <img alt="descargar ios" class="img-download-app img-fluid" src="{{asset('assets/images/app-store.png')}}">
                                                </img>
                                            </a>
                                        </div>
                                        <div class="col-md-3">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            {{--
                            <div class="col-12 seccion4" id="Regístrate">
                                <div class="container">
                                    <div class="row">
                                        <div class="col-md-6 texto">
                                            <h3>
                                                <strong>
                                                    ¡Haz tu prueba gratis!
                                                </strong>
                                            </h3>
                                            <h5>
                                                Te regalamos 15 días gratis al registrarte.
                                            </h5>
                                            <h1>
                                                Promociones
                                            </h1>
                                            <p>
                                                Al pagar tu primera mensualidad te llevas una carpeta de regalo.
                                            </p>
                                            <div style="text-align: center">
                                                <a class="btn btn-block" href="#prices">
                                                    Pruebalo gratis 15 días
                                                </a>
                                            </div>
                                            <div class="row" id="download-btns">
                                                <div class="col-6">
                                                    <a href="https://play.google.com/store/apps/details?id=com.notificator.sondealo.sondealonotificador" target="_blank">
                                                        <img alt="descargar android" class="img-download-app img-fluid" src="{{asset('assets/images/google-play-badge.png')}}">
                                                        </img>
                                                    </a>
                                                </div>
                                                <div class="col-6">
                                                    <a href="https://itunes.apple.com/mx/app/sondealo/id1370941903?mt=8" target="_blank">
                                                        <img alt="descargar ios" class="img-download-app img-fluid" src="{{asset('assets/images/app-store.png')}}">
                                                        </img>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 fondo">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            --}}
                            <div class="dropdown-divide">
                            </div>
                            <div class="col-12 seccion4" id="nps">
                                <div class="container">
                                    <div class="row">
                                        <h3>
                                            Agrega la opción NPS a tu encuesta de SONDEALO
                                        </h3>
                                        <div class="dropdown-divide">
                                        </div>
                                        <img src="{{asset('assets/images/nps.png')}}"/>
                                        <p class="text-center text-muted">
                                            Net Promoter Score sirve para medir la lealtad de los clientes, SONDEALO te permite introducir dos de las preguntas más importantes que impactarán positivamente en tu negocio
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 section4" id="nuestros_productos" style="min-height:565px;">
                                <div class="container">
                                    <h3 style="margin-top: 40px;color:#0658c9;">
                                        Productos Sondealo
                                    </h3>
                                    <section class="variable slider cont-slider">
                                        <div>
                                            <img src="{{asset('assets/images/productos_sondealo/i1.jpg')}}">
                                                <h5 class="h5">
                                                    Soporte de seguridad para Tablet 7” y 10”
                                                </h5>
                                                <p>
                                                    <strong>
                                                        Marca: SONDEALO
                                                    </strong>
                                                    <br/>
                                                    <i>
                                                        Líneas compatibles: Lenovo, Samsung, Acer, Huawei, Ghia, Techpad, Hyundai
                                                    </i>
                                                    <br/>
                                                    Precio: $1499.00 Incluye IVA
                                                </p>
                                            </img>
                                        </div>
                                        <div>
                                            <img src="{{asset('assets/images/productos_sondealo/i2.jpg')}}">
                                                <h5 class="h5">
                                                    Soporte de seguridad para Tablet 7” y 10”
                                                </h5>
                                                <p>
                                                    <strong>
                                                        Marca: SONDEALO
                                                    </strong>
                                                    <br/>
                                                    <i>
                                                        Líneas compatibles: Lenovo, Samsung, Acer, Huawei, Ghia, Techpad, Hyundai
                                                    </i>
                                                    <br/>
                                                    Precio: $1499.00 Incluye IVA
                                                </p>
                                            </img>
                                        </div>
                                        <div>
                                            <img src="{{asset('assets/images/productos_sondealo/i4.jpg')}}">
                                                <h5 class="h5">
                                                    Soporte de seguridad para Tablet 7” y 10”
                                                </h5>
                                                <p>
                                                    <strong>
                                                        Marca: SONDEALO
                                                    </strong>
                                                    <br/>
                                                    <i>
                                                        Líneas compatibles: Lenovo, Samsung, Acer, Huawei, Ghia, Techpad, Hyundai
                                                    </i>
                                                    <br/>
                                                    Precio: $1499.00 Incluye IVA
                                                </p>
                                            </img>
                                        </div>
                                        <div>
                                            <img src="{{asset('assets/images/productos_sondealo/i5.jpg')}}">
                                                <h5 class="h5">
                                                    Porta Tablet Comandera 7" y 8"
                                                </h5>
                                                <p>
                                                    <strong>
                                                        Marca: SONDEALO
                                                    </strong>
                                                    <br/>
                                                    <i>
                                                        Líneas compatibles: Lenovo, Samsung, Acer, Huawei, Ghia, Techpad, Hyundai
                                                    </i>
                                                    <br/>
                                                    Precio: $199.00 Incluye IVA
                                                </p>
                                            </img>
                                        </div>
                                        <div>
                                            <img src="{{asset('assets/images/productos_sondealo/i6.jpg')}}">
                                                <h5 class="h5">
                                                    Porta Tablet Comandera 7" y 8"
                                                </h5>
                                                <p>
                                                    <strong>
                                                        Marca: SONDEALO
                                                    </strong>
                                                    <br/>
                                                    <i>
                                                        Líneas compatibles: Lenovo, Samsung, Acer, Huawei, Ghia, Techpad, Hyundai
                                                    </i>
                                                    <br/>
                                                    Precio: $199.00 Incluye IVA
                                                </p>
                                            </img>
                                        </div>
                                        <div>
                                            <img src="{{asset('assets/images/productos_sondealo/i7.jpg')}}">
                                                <h5 class="h5">
                                                    Porta Tablet Comandera 7" y 8"
                                                </h5>
                                                <p>
                                                    <strong>
                                                        Marca: SONDEALO
                                                    </strong>
                                                    <br/>
                                                    <i>
                                                        Líneas compatibles: Lenovo, Samsung, Acer, Huawei, Ghia, Techpad, Hyundai
                                                    </i>
                                                    <br/>
                                                    Precio: $199.00 Incluye IVA
                                                </p>
                                            </img>
                                        </div>
                                    </section>
                                </div>
                            </div>
                            <div class="col-12" id="prices">
                                <div class="container">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div id="controls">
                                                <h4>
                                                    Número de sucursales
                                                    <br>
                                                        <small>
                                                            ¿Con cuántas sucursales cuenta?
                                                        </small>
                                                    </br>
                                                </h4>
                                                <div class="row">
                                                    <div class="col-3 text-right">
                                                        <button class="control-price" id="substract" type="button">
                                                            <i class="fas fa-minus">
                                                            </i>
                                                        </button>
                                                    </div>
                                                    <div class="col-6">
                                                        <input id="value-sucursal" readonly="" type="text" value="1">
                                                        </input>
                                                    </div>
                                                    <div class="col-3 text-left">
                                                        <button class="control-price" id="add" type="button">
                                                            <i class="fas fa-plus">
                                                            </i>
                                                        </button>
                                                    </div>
                                                </div>
                                                <div class="row" id="info-details-plans">
                                                    <div class="col-12">
                                                        <div id="info-details-plans-container">
                                                            <h5>
                                                                ¿Cómo Funciona?
                                                            </h5>
                                                            <p>
                                                                El costo varía según la cantidad de sucursales a registrar
                                                            </p>
                                                            <ul>
                                                                <li>
                                                                    De 1 a 3 sucursales : $899 MXN c/u
                                                                </li>
                                                                <li>
                                                                    De 4 sucursales en adelante : $799 MXN c/u
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="card" id="emulator">
                                                <div class="card-header">
                                                </div>
                                                <div class="card-body">
                                                    <h5 class="card-title">
                                                        Precio
                                                    </h5>
                                                    {{--
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <button class="btn btn-default btn-block btn-type-plan active" type="button">
                                                                Mensual
                                                            </button>
                                                        </div>
                                                    </div>
                                                    --}}
                                                    <hr>
                                                        <p id="card-text-total">
                                                            <span class="format-money" id="total">
                                                            </span>
                                                            <br>
                                                                <span id="interval">
                                                                    Por Mes / IVA Incluido
                                                                </span>
                                                            </br>
                                                        </p>
                                                    </hr>
                                                </div>
                                                <div class="card-footer">
                                                    <a class="btn btn-primary btn-block" href="/plan/1" id="try-to-pay" target="_blank">
                                                        Pruebalo gratis 15 días
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            {{--
                            <div class="col-md-12 container-fluid seccion7">
                                <h1>
                                    Subscríbete
                                </h1>
                                <p>
                                    Recibe novedades y promociones a tu correo.
                                </p>
                                <form action="/subscribirse" method="POST">
                                    <input name="_token" type="hidden" value="{{Session::token()}}">
                                        <div class="input-group col-md-6 form-correo">
                                            <input class="form-control" name="email" placeholder="Correo Electrónico" required="" type="email">
                                                <div class="input-group-append">
                                                    <button class="btn" type="submit">
                                                        Enviar
                                                    </button>
                                                </div>
                                            </input>
                                        </div>
                                    </input>
                                </form>
                            </div>
                            --}}
                            <div class="col-md-12" id="testimonial-section">
                                <div class="container">
                                    <h2>
                                        Testimonios
                                    </h2>
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="testimonials">
                                                <div class="slick">
                                                    <div>
                                                        <p>
                                                            "Desde que usamos Sondealo, nuestras decisiones las tomamos mejor informados."
                                                            <br>
                                                                <br>
                                                                </br>
                                                            </br>
                                                        </p>
                                                        <img class="img-fluid rounded-circle" src="/assets/images/testimonials/sr-kimono-min.jpg">
                                                            <label>
                                                                Sr Kimono
                                                            </label>
                                                        </img>
                                                    </div>
                                                    <div>
                                                        <p>
                                                            "Nos da mucha tranquilidad el saber que nos enteramos de todo lo que nuestros clientes opinan del servicio"
                                                            <br>
                                                                <br>
                                                                </br>
                                                            </br>
                                                        </p>
                                                        <img class="img-fluid rounded-circle" src="/assets/images/testimonials/baltico-min.jpg">
                                                            <label>
                                                                Baltico
                                                            </label>
                                                        </img>
                                                    </div>
                                                    <div>
                                                        <p>
                                                            "Tenemos mejor comunicación con nuestro personal ya que nos enteramos de todo lo que sucede."
                                                            <br>
                                                                ¡Gracias Sondealo!
                                                            </br>
                                                        </p>
                                                        <img class="img-fluid rounded-circle" src="/assets/images/testimonials/happy-love-min.jpg">
                                                            <label>
                                                                Happy Love
                                                            </label>
                                                        </img>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12 container-fluid seccion8" id="contacto">
                                <div class="container-fluid">
                                    <div class="row">
                                        <div class="col-md-6 d-none d-sm-none d-md-block">
                                            <div class="carousel slide carousel-fade" data-ride="carousel" id="carouselExampleIndicators">
                                                <ol class="carousel-indicators">
                                                    <li class="active" data-slide-to="0" data-target="#carouselExampleIndicators">
                                                    </li>
                                                    <li data-slide-to="1" data-target="#carouselExampleIndicators">
                                                    </li>
                                                    <li data-slide-to="2" data-target="#carouselExampleIndicators">
                                                    </li>
                                                </ol>
                                                <div class="carousel-inner" id="slide-contact">
                                                    <div class="carousel-item active">
                                                        <div class="fondo" style="background: url('/assets/images/capa-7-min.png');
								background-position: center;
								background-repeat: no-repeat;
								background-size: cover;">
                                                        </div>
                                                    </div>
                                                    <div class="carousel-item">
                                                        <div class="fondo" style="background: url('/assets/images/slide2-min.png');
								background-position: center;
								background-repeat: no-repeat;
								background-size: cover;">
                                                        </div>
                                                    </div>
                                                    <div class="carousel-item">
                                                        <div class="fondo" style="background: url('/assets/images/slide1-min.png');
								background-position: center;
								background-repeat: no-repeat;
								background-size: cover;">
                                                        </div>
                                                    </div>
                                                </div>
                                                <a class="carousel-control-prev" data-slide="prev" href="#carouselExampleIndicators" role="button">
                                                    <span aria-hidden="true" class="carousel-control-prev-icon">
                                                    </span>
                                                    <span class="sr-only">
                                                        Anterior
                                                    </span>
                                                </a>
                                                <a class="carousel-control-next" data-slide="next" href="#carouselExampleIndicators" role="button">
                                                    <span aria-hidden="true" class="carousel-control-next-icon">
                                                    </span>
                                                    <span class="sr-only">
                                                        Siguiente
                                                    </span>
                                                </a>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-6 form">
                                            <h1>
                                                ¡Contáctanos!
                                            </h1>
                                            <form action="contactando" id="form-contacto" method="POST" onsubmit="return false;"  autocomplete="off">
                                                <input name="_token" type="hidden" value="{{Session::token()}}">
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <input class="input-design form-control" name="Name" placeholder="Nombre" required="" type="text">
                                                            </input>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <input class="input-design form-control" name="Email" placeholder="Email" required="" type="email">
                                                            </input>
                                                        </div>
                                                    </div>
                                                    <input class="input-design form-control" name="Asunto" placeholder="Asunto" required="" type="text">
                                                        <textarea class="textarea-design form-control" name="Message" placeholder="Mensaje" required="" rows="5">
                                                        </textarea>
                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <span class="input-design form-control" id="code-span" style="color: red; text-align:center;">
                                                                    {{substr(sha1(random_int(101,999).date('Y-m-d')), 0,5)}}
                                                                </span>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <input class="input-design form-control" id="code" name="code" placeholder="Código" required="" type="text">
                                                                </input>
                                                            </div>
                                                        </div>
                                                        <button class="btn btn-block" id="btn-send-contacto">
                                                            Enviar
                                                        </button>
                                                    </input>
                                                </input>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endsection

@section('js')
        <script src="/libs/jquery/jquery.min.js">
        </script>
        <script src="/libs/slick/slick.min.js">
        </script>
        <script src="/libs/lightgallery/js/lightgallery.min.js">
        </script>
        <script src="/libs/lightgallery/js/lg-thumbnail.min.js">
        </script>
        <script src="/libs/lightgallery/js/lg-fullscreen.min.js">
        </script>
        <script src="/js/home.min.js?{{rand()}}">
        </script>
        <script>

        document.getElementById('btn-send-contacto').addEventListener('click', function(){
        let code_span = document.getElementById('code-span');
        let txt_code  = document.getElementById('code');

        let code_g = code_span.innerText;
        let code_u = txt_code.value.trim();

        if(code_g == code_u){
            document.getElementById('form-contacto').submit();
        }
    });


	$(function() {
		lightGallery(document.getElementById('lightgallery'));
		$('.slick').slick({
			dots: true,
			infinite: true,
			autoplay: true,
			speed: 500,
			slidesToShow: 1,
			slidesToScroll: 1,
			responsive: [{
				breakpoint: 2024,
				settings: {
					slidesToShow: 3,
					slidesToScroll: 1,
					infinite: true,
					dots: true
				}
			},
			{
				breakpoint: 600,
				settings: {
					slidesToShow: 2,
					slidesToScroll: 1
				}
			},
			{
				breakpoint: 480,
				settings: {
					slidesToShow: 1,
					slidesToScroll: 1
				}
			}
			]
		});




		$(".variable").slick({
			dots: true,
			infinite: true,
			variableWidth: true,
			speed: 150,
			centerMode: true,
			autoplay:true
		});

	});
                    </script>
                    @endsection
                </link>
            </link>
        </link>
    </link>
</meta>