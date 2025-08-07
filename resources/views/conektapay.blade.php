<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8"/>
        <meta content="width=device-width, initial-scale=1, shrink-to-fit=no, maximum-scale=1.0, user-scalable=0" name="viewport"/>
        <meta content="{{csrf_token()}}" name="csrf-token">
            <meta content="sondealo,encuestas,especializadas" name="keywords"/>
            <link href="{{asset('libs/bootstrap/css/bootstrap.css')}}" rel="stylesheet"/>
            <link href="{{asset('css/registro.min.css').'?'.rand()}}" rel="stylesheet"/>
            <title>
                Sondealo Regístrate
            </title>
        </meta>
    </head>
    <body>
        <nav class="navbar sondealo-color fixed-top">
            <a class="navbar-brand" href="https://sondealo.com">
                <img src="{{asset('assets/images/logos/logo_h_1900_800_blanco.png')}}"/>
            </a>
        </nav>
        <div class="container-fluid" id="wrapper">
            <div class="container">
                <form action="{{route('nuevo_usuario')}}" id="form-registro" method="post" onsubmit="return false;">
                    <p class="h4 text-center">
                        Ingresa tu Información
                    </p>
                    <small class="text-muted" style="display:block;width:100%;text-align:center;color:red!important;">
                        Todos los campos son obligatorios
                    </small>
                    <div class="dropdown-divider">
                    </div>
                    @if($errors->any())
                    <div class="alert alert-warning" role="alert" style="margin-top:1rem;">
                        {{ $errors->first()}}
                    </div>
                    <div class="dropdown-divider">
                    </div>
                    @endif
            @if(Session::has('msg_success'))
                    <div class="alert alert-success" role="alert" style="margin-top:1rem;">
                        {{ Session::get('msg_success')}}
                        <br/>
                        <a href="/sitio/">
                            Iniciar Sesión
                        </a>
                    </div>
                    <div class="dropdown-divider">
                    </div>
                    @endif
          @csrf
                    <label class="form-label" for="fullname">
                        Nombre completo
                    </label>
                    <input class="form-control input-sm" id="fullname" maxlength="50" name="fullname" placeholder="Nombre" type="text" value="{{old('fullname')}}"/>
                    <label class="form-label" for="username">
                        Escoge un nombre de usuario
                    </label>
                    <input class="form-control input-sm" id="username" maxlength="30" name="username" onkeypress="validarUserName(event);" placeholder="Nombre usuario(sín espacios)" type="text" value="{{old('username')}}"/>
                    <label class="form-label" for="email">
                        Correo electrónico
                    </label>
                    <input class="form-control input-sm" id="email" maxlength="100" name="email" placeholder="Correo electrónico" type="email" value="{{old('email')}}"/>
                    <label class="form-label" for="phone">
                        Teléfono
                    </label>
                    <input class="form-control input-sm" id="phone" maxlength="10" name="phone" onkeypress="validarTelefono(event);" placeholder="Telefóno" type="phone" value="{{old('phone')}}"/>
                    <label class="form-label" for="password">
                        Contraseña
                    </label>
                    <div class="input-group mb-3">
                        <input aria-describedby="btn-show-password" aria-label="Contraseña" class="form-control" id="password" maxlength="30" name="password" placeholder="Contraseña" type="password" value="{{old('password')}}">
                            <div class="input-group-append">
                                <button class="btn btn-outline-secondary" id="btn-show-password" type="button">
                                    👁
                                </button>
                            </div>
                        </input>
                    </div>
                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                            <div class="input-group-text">
                                <input id="check-terminos" name="check-terminos" type="checkbox">
                                </input>
                            </div>
                        </div>
                        <input class="form-control" id="terminos-enlace" readonly="" type="text" value="Acepto los términos de uso y la declaración de privacidad">
                        </input>
                    </div>
                    <button class="btn btn-primary float-right" id="btn-new-subscription">
                        Inicia tus 15 días de prueba
                    </button>
                </form>
            </div>
        </div>
        <footer class="sticky-footer sondealo-color">
            <div class="container my-auto">
                <div class="copyright text-center my-auto">
                    <span>
                        © Powered by CBAPP S.A de C.V | 2020
                    </span>
                </div>
            </div>
        </footer>
        <script src="{{asset('libs/jquery/jquery.min.js')}}">
        </script>
        <script src="{{asset('libs/bootstrap/js/bootstrap.min.js')}}">
        </script>
        <script src="{{asset('libs/sweet-alert/sweetalert29.js')}}">
        </script>
        <script type="text/javascript">
            const PATRON_LETRAS_NUMEROS = new RegExp('^[a-zA-Z0-9]+$');
            const PATRON_NUMEROS = new RegExp('^[0-9]+$');
    const PATRON_EMAIL = new RegExp('^[^@]+@[^@]+\.[a-zA-Z]{2,}$');

    function validarUserName(evt){
      if(!PATRON_LETRAS_NUMEROS.test(evt.key)){
        return evt.preventDefault();
      }
    }
    function validarTelefono(evt){
      if(!PATRON_NUMEROS.test(evt.key)){
        return evt.preventDefault();
      }
    }

    document.getElementById('btn-show-password').addEventListener('click', function(){
      let input_password = document.getElementById('password');
      let type = (input_password.getAttribute('type') == 'password') ? 'text':'password';
      input_password.setAttribute('type', type);
      this.classList.toggle('clicked');
    });

    document.getElementById('terminos-enlace').addEventListener('click', function(){
      window.location='https://sondealo.com/terminos-y-condiciones';
    });

    document.getElementById('btn-new-subscription').addEventListener('click', newSubscriptor);

    function newSubscriptor()
    {
      let txt_fullname = document.getElementById('fullname');
      let txt_username = document.getElementById('username');
      let txt_email    = document.getElementById('email');
      let txt_phone    = document.getElementById('phone');
      let txt_password = document.getElementById('password');
      let chk_terminos = document.getElementById('check-terminos');

      let fullname = txt_fullname.value.trim();
      let username = txt_username.value.trim();
      let email    = txt_email.value.trim();
      let phone    = txt_phone.value.trim();
      let password = txt_password.value;

      if(fullname == '' || username == '' || email == '' || phone == '' || password == ''){
        return Swal.fire({icon:'info', text:'Todos los campos son obligatorios'});
      }
      if(!PATRON_LETRAS_NUMEROS.test(username)){
        return Swal.fire({icon:'info', text:'Nombre de usuario no valido, letras y números sin espacios'});
      }
      if(!PATRON_NUMEROS.test(phone) || phone.length != 10){
        return Swal.fire({icon:'info', text:'Telefóno no valido'});
      }
      if(!PATRON_EMAIL.test(email)){
        return Swal.fire({icon:'info', text:'Correo electrónico no valido'});
      }
      if(!chk_terminos.checked){
        return Swal.fire({icon:'info', text:'Acepte los términos y condiciones'});
      }

      document.getElementById('form-registro').submit();
    }
        </script>
    </body>
</html>
