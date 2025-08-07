@extends('templates.landing')

@section('meta')
@endsection

@section('title')
  SONDEALO, Bienvenido
@endsection

@section('css')
  <link rel="stylesheet" href="/css/conekta.min.css?{{rand()}}">
@endsection

@section('content')
  <div class="container-fluid" id="wrapper">
    <div class="">
      <div class="">
        <div class="row">
          <div class="col-12">
            <div class="row" id="successpay">
              <div class="col-12">
                <div class="card">
                  <div class="card-header">
                    <h3 class="text-center">
                      <span class="format-money">
                        {{$plan->amount / 100}}
                      </span>
                      {{$plan->currency}}
                    </h3>
                  </div>
                  <div class="card-body">
                    <center><img src="/assets/images/checked.png" class="check-img"></center>
                    <br>
                    <h4 class="text-center">Membresía adquirida exitosamente</h4>
                    <p class="text-center">
                      Ahora puedes iniciar sesión con el usuario y contraseña con los cuales te registraste. <br>
                      Recuerda descargar las aplicaciones de manera oficial
                      <br>
                    </p>
                    <center>
                      <div class="row">
                        <div class="col-md-3"></div>
                        <div class="col-3">
                          <a href="https://play.google.com/store/apps/details?id=com.notificator.sondealo.sondealonotificador" target="_blank">
                            <img class="img-download-app img-fluid" src="{{asset('assets/images/google-play-badge.png')}}" alt="descargar android">
                          </a>
                        </div>
                        <div class="col-3">
                          <a href="https://itunes.apple.com/mx/app/sondealo/id1370941903?mt=8" target="_blank">
                            <img class="img-download-app img-fluid" src="{{asset('assets/images/app-store.png')}}" alt="descargar ios">
                          </a>
                        </div>
                        <div class="col-md-3"></div>
                      </div>
                    </center>
                  </div>
                  <div class="card-footer">
                    <center><a href="http://sondealo.com/login.php" class="btn btn-primary" target="_blank">
                      Iniciar sesión
                    </a></center>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

@endsection

@section('js')
  <script src="/libs/jquery/jquery.min.js"></script>
  <script src="https://cdn.conekta.io/js/latest/conekta.js"></script>
  <script src="/js/conekta.min.js?{{rand()}}"></script>
  <script type="text/javascript">
    
    
  </script>
@endsection
