<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no, maximum-scale=1.0, user-scalable=0">
    <meta name="url" content="{{ env('APP_URL') }}">
    <meta name="api" content="{{ env('API_URL') }}" id="api-url">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta http-equiv="X-UA-Compatible" content="IE=7">
    <meta name="theme-color" content="#0658c9">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @yield('meta')

    <link rel="shortcut icon" href="/assets/images/logos/istotipo_512_512_color.png">
    @yield('css')

    <title>
      @yield('title')
    </title>
  </head>
  <body data-spy="scroll" data-target="#navbar">

    <audio id="sound-success" src="/assets/sounds/success.mp3"></audio>
    <audio id="sound-error" src="/assets/sounds/success.mp3"></audio>
    <audio id="sound-info" src="/assets/sounds/success.mp3"></audio>
    <audio id="sound-warning" src="/assets/sounds/success.mp3"></audio>

    <nav class="navbar nav-desing navbar-expand-lg navbar-dark fixed-top" id="navbar">
      <a class="navbar-brand" href="/">
        <img  src="/assets/images/logos/logo_h_1900_800_blanco.png" alt="Logotipo" class="img-fluid">
      </a>
      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav mr-auto">

        </ul>
        <div class="form-inline my-2 my-lg-0">
          <ul class="nav nav-pills" id="landing-navs">
            <li style="background-color:#0658c9 !important;" class="nav-item"><a class="nav-link" href="#Caracteristicas">Características</a></li>
            <li style="background-color:#0658c9 !important;" class="nav-item"><a class="nav-link" href="#nps">NPS</a></li>
            <li style="background-color:#0658c9 !important;" class="nav-item"><a class="nav-link" href="#nuestros_productos">Productos</a></li>
            <li style="background-color:#0658c9 !important;" class="nav-item"><a class="nav-link" href="#prices">Precios</a></li>
            <li style="background-color:#0658c9 !important;" class="nav-item"><a class="nav-link" href="#contacto">Contácto</a></li>
            <li style="background-color:#0658c9 !important;" class="nav-item"><a class="nav-link" target="_blank" href="http://sondealo.com/sitio/entrar">Iniciar Sesión</a></li>
          </ul>
          <ul  class="nav nav-pills" id="reg-navs">
            <li style="background-color:#0658c9 !important;" class="nav-item">
              <a style="background-color:#0658c9 !important; padding-left:1rem;" class="" target="_blank" href="http://sondealo.com/sitio/entrar">Iniciar Sesión</a>
            </li>
          </ul>
          <ul class="nav nav-pills" id="renew-navs">
            <li class="" style="background-color: #0658c9 !important"><a class="nav-link" style="background-color: #0658c9 !important" target="_blank" href="http://sondealo.com/sitio/entrar">Cancelar</a></li>
          </ul>
        </div>

      </div>
    </nav>

    @yield('content')

    <footer class="footer">
      <div class="Text-center container">
        <div class="row" style="justify-content: center;">
          <div class="iconos">
            <a href="https://www.facebook.com/Sondealo-451029975335804/" target="_blank" >
              <i class="fab fa-facebook-square"></i>
            </a>
          </div>
          <div class="iconos">
            <a href="https://www.instagram.com/sondealo.app/" target="_blank" >
              <i class="fab fa-instagram"></i>
            </a>
          </div>
        </div>
        <p class="footer-info">
          &copy; Todos los derechos reservados | SONDEALO {{date('Y')}} <br>
          <a href="javascript:void(0)">
            <small>Powered by CBAPP S.A. DE C.V.</small>
          </a>
        </p>
      </div>
    </footer>

    @yield('js')
  </body>
</html>
