@extends('templates.landing')

@section('meta')
@endsection

@section('title')
  SONDEALO, Renovar
@endsection

@section('css')
  <link rel="stylesheet" href="/css/conekta.min.css?{{rand()}}">
  <link href="/css/speiCard.css" media="all" rel="stylesheet" type="text/css" />
  <link href="/css/fichaOxxo.css" media="all" rel="stylesheet" type="text/css" />
  <style>
    #reg-navs {
      display: none;
    }
    #renew-navs {
      display: inline;
    }
  </style>
@endsection

@section('content')
  <div class="container-fluid" id="wrapper">
    <div class="">
      <div class="">
        <div class="row">
          <div class="col-12">
            <div class="row" id="formpay">
              @if ($plan != null)
                <div class="col-md-8">
              @else
                  <div class="col-md-12">
              @endif
              <ul class="nav nav-pills nav-fill">
                <li data-id="1" style="margin-top:0;" class="nav-item">
                  <a class="nav-link active" style="border-radius: 0 !important;" href="#"><img style="width: 3rem; border-radius: 0 !important;" src="/assets/images/logo_cards-min.png" alt=""></a>
                </li>
                <li data-id="2" class="nav-item">
                  <a class="nav-link" style="border-radius: 0 !important;" href="#"><img style="width: 3rem; border-radius: 0 !important;" src="/assets/images/logo_spei-min.png" alt=""></a>
                </li>
                <li data-id="3" class="nav-item">
                  <a class="nav-link" style="border-radius: 0 !important;" href="#"><img style="width: 3rem;" src="/assets/images/logo_oxxo-min.png" alt=""></a>
                </li>
              </ul>
                <div class="card">
                    <div class="card-header">
                      @if ($plan != null)
                        <h4 class="text-center" id="cost">
                          Costo:
                          <span class="format-money">
                            {{$plan->amount / 100}}
                          </span>
                          {{$plan->currency}}
                          @switch($plan->interval)
                            @case('month')
                              <small class="text-center">/ Mensual</small>
                              @break
                            @case('year')
                              <small class="text-center">/ Anual</small>
                              @break
                            @default
                          @endswitch
                        </h4>
                      @endif
                    </div>

                    <div class="card-body">
                      @if ($plan != null)
                        <form action="">
                          <div class="col-md-12">
                            <div class="row">

                              <div class="1 card-pay">
                                <div class="col-md-12">
                                  <div id="card-form">
                                    <div class="row">
                                      <div class="col-md-12">
                                        <div id="cards">
                                          <div class="row">
                                            <div class="col-3"><img src="/assets/images/visa.svg" alt="Visa" class="img-fluid"></div>
                                            <div class="col-3"><img src="/assets/images/mastercard.svg" alt="Mastercard" class="img-fluid"></div>
                                            <div class="col-3"><img src="/assets/images/amex.svg" alt="AMEX" class="img-fluid"></div>
                                            <div class="col-3"><img src="/assets/images/carnet.svg" alt="CARNET" class="img-fluid"></div>
                                          </div>
                                        </div>
                                      </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="name">Nombre en la tarjeta</label>
                                        <input type="text" class="form-control is-letter" id="name" value="" maxlength="30">
                                      </div>
                                      <div class="form-group">
                                          <label for="card_number">Número de tarjeta (sin guiones)</label>
                                          <input type="text" class="form-control is-number" id="card_number" maxlength="16" value="">
                                        </div>
                                      <div class="row">
                                        <div class="col">
                                            <div class="form-group">
                                                <label for="exp_month">Mes vencimiento</label>
                                                <input type="text" class="form-control is-number" id="exp_month" maxlength="2" value="">
                                              </div>
                                        </div>
                                        <div class="col">
                                            <div class="form-group">
                                                <label for="exp_year">Año vencimiento</label>
                                                <input type="text" class="form-control is-number" id="exp_year" maxlength="2" value="">
                                              </div>
                                        </div>
                                        <div class="col">
                                            <div class="form-group">
                                                <label for="cvc">
                                                  Código CVV &nbsp;
                                                  <i class="fas fa-question-circle" id="cvv-question" data-toggle="modal" data-target="#cvv-modal" title="Click para ver detalles"></i>
                                                </label>
                                                <input type="password" class="form-control is-number" id="cvc" maxlength="4" value="">
                                              </div>
                                        </div>
                                      </div>
                                  </div>
                                </div>
                                <div class="col-12">
                                  <div>
                                    <div class="row">
                                      <div class="col-12">
                                        <div class="form-group">
                                          <br>
                                          <input type="checkbox" name="accept" id="accept">
                                          <label for="accept">
                                            Acepto los
                                            <a href="/terminos-y-condiciones" target="_blank">
                                              términos de uso y la declaración de privacidad
                                            </a>
                                          </label>
                                        </div>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                              </div>

                              <div style="display:none;" class="3 aling-card card-pay">
                                <button type="button" id="btn-renew-oxxo" data-planid="{{$plan->id_plan}}" data-regid="{{$id_reg}}" class="nueva-ficha" name="button">Generar ficha</button>
                                <div style="margin-left: 6.1rem" class="opps">
                            			<div class="opps-header">
                            				<div class="opps-reminder">Ficha digital. No es necesario imprimir.</div>
                            				<div class="opps-info">
                            					<div class="opps-brand"><img src="http://images2.imagebam.com/6b/ab/38/2e18fd978701474.png" alt="OXXOPay"></div>
                            					<div class="opps-ammount">
                            						<h3 class="">Monto a pagar</h3>
                            						<h2>$<span id="monto-oxxo"></span>.00 <sup>MXN</sup></h2>
                            						<p>OXXO cobrará una comisión adicional al momento de realizar el pago.</p>
                            					</div>
                            				</div>
                            				<div class="opps-reference">
                            					<h3>Referencia</h3>
                            					<h1 id="referencia-oxxo"></h1>
                            				</div>
                            			</div>
                            			<div class="opps-instructions">
                            				<h3>Instrucciones</h3>
                            				<ol>
                            					<li>Acude a la tienda OXXO más cercana. <a href="https://www.google.com.mx/maps/search/oxxo/" target="_blank">Encuéntrala aquí</a>.</li>
                            					<li>Indica en caja que quieres realizar un pago de <strong>OXXOPay</strong>.</li>
                            					<li>Dicta al cajero el número de referencia en esta ficha para que tecleé directamete en la pantalla de venta.</li>
                            					<li>Realiza el pago correspondiente con dinero en efectivo.</li>
                            					<li>Al confirmar tu pago, el cajero te entregará un comprobante impreso. <strong>En el podrás verificar que se haya realizado correctamente.</strong> Conserva este comprobante de pago.</li>
                            				</ol>
                            				<div class="opps-footnote">Al completar estos pasos recibirás un correo de <strong>SONDEALO</strong> confirmando tu pago.</div>
                            			</div>
                            		</div>
                              </div>

                              <div style="display:none;" class="2 card-pay">
                                <button type="button" id="btn-renew-spei" data-planid="{{$plan->id_plan}}" data-regid="{{$id_reg}}" class="nueva-ficha" name="button">Generar ficha</button>
                                <div style="margin-left: 6.1rem" class="ps">
                            			<div class="ps-header">
                            				<div class="ps-reminder">Ficha digital. No es necesario imprimir.</div>
                            				<div class="ps-info">
                            					<div class="ps-brand"><img src="http://images2.imagebam.com/81/ac/e7/0004d2978430604.png" alt="Banorte"></div>
                            					<div class="ps-amount">
                            						<h3>Monto a pagar</h3>
                            						<h2>$<span id="monto-spei"></span>.00 <sup>MXN</sup></h2>
                            						<p>Utiliza exactamente esta cantidad al realizar el pago.</p>
                            					</div>
                            				</div>
                            				<div class="ps-reference">
                            					<h3>CLABE</h3>
                            					<h1 id="clabe-spei"></h1>
                            				</div>
                            			</div>
                            			<div class="ps-instructions">
                            				<h3>Instrucciones</h3>
                            				<ol>
                            					<li>Accede a tu banca en línea.</li>
                            					<li>Da de alta la CLABE en esta ficha. <strong>El banco deberá de ser STP</strong>.</li>
                            					<li>Realiza la transferencia correspondiente por la cantidad exacta en esta ficha, <strong>de lo contrario se rechazará el cargo</strong>.</li>
                            					<li>Al confirmar tu pago, el portal de tu banco generará un comprobante digital. <strong>En el podrás verificar que se haya realizado correctamente.</strong> Conserva este comprobante de pago.</li>
                            				</ol>
                            				<div class="ps-footnote">Al completar estos pasos recibirás un correo de <strong>SONDEALO</strong> confirmando tu pago.</div>
                            			</div>
                            		</div>
                              </div>

                            </div>
                          </div>
                        </form>
                      @else
                        <h5 class="text-center"><b>Lo sentimos algo ha salido mal y el plan seleccionado no se encuentra disponible.</b></h5>
                      @endif
                    </div>

                    <div class="card-footer 1 card-pay">
                      <div class="row">
                        <div class="col-sm-7"></div>
                        <div class="col-sm-5">
                          <div>
                            @if ($plan != null)
                              <button type="button" class="btn btn-primary btn-block" id="btn-renew" data-planid="{{$plan->id_plan}}" data-regid="{{$id_reg}}">
                                Iniciar Membresía
                              </button>
                            @else
                              <a href="http://sondealo.com/login.php" class="btn btn-primary btn-block">
                                Regresar
                              </a>
                            @endif
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
              </div>
              <div class="col-md-4">
                @if ($plan != null)
                  <h6 id="title-information"><b>información Importante</b></h6>
                  <p id="information" class="text-justify">
                    Los pagos se procesarán internacionalmente. Es posible que se apliquen comisiones bancarias adicionales.
                    <br><br>
                    Al hacer clic en el botón "Iniciar membresía", aceptas nuestros <a href="/terminos-y-condiciones" target="_blank">Términos de uso y nuestra Declaración de privacidad</a>, y declaras que tienes más de 18 años. Puedes cancelar la membresía en cualquier momento. Para cancelarla, visita tu Cuenta online y haz clic en "Cancelar membresía".
                    <br><br>
                    <b>
                      SONDEALO continuará tu membresía de manera automática y te facturará el cargo mensual (actualmente de <span class="format-money">{{$plan->amount / 100}}</span> {{$plan->currency}} ) a través de la forma de pago elegida, esto,
                      hasta que la canceles.
                      <br>
                      No se ofrecen reembolsos ni créditos por meses parciales.
                    </b>
                    <br><br>
                  </p>
                  <div class="row">
                    <div class="col-md-12" id="info-secure">
                      <center>
                        <img src="/assets/images/img-logo-ssl-secure.png" alt="Secure" class="img-fluid" id="secure-shield">
                        <h2 id="secure">Tu información está segura</h2>
                        <br>
                        <a href="http://conekta.com" target="_blank">
                          <img src="/assets/images/1_ZPTrdto78YKj2RQ6DRfpwQ.png" alt="conekta" class="img-fluid" id="conekta">
                        </a>
                        <br><br>
                        <label for="">Powered by CBAPP S.A. DE C.V.</label>
                      </center>
                    </div>
                  </div>
                @endif
              </div>
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- Modal Información de CVV --}}
  <div class="modal fade" id="cvv-modal" tabindex="-1" role="dialog" aria-labelledby="cvv-modalLabel">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="cvv-modalLabel">¿Qué es el código CVV?</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <center>
            <img src="/assets/images/credit-card-cvv-768x310-min.png" alt="cvv" class="img-fluid" id="cvv-image">
            <p id="cvv-what">
              El <b>CVV (Card Verification Value)</b> es un código de verificación de la tarjeta bancaria que sirve para confirmar que quien utiliza la tarjeta la tiene en su poder.
            </p>
            <p id="cvv-where">
              El CVV se compone de tres dígitos en las tarjetas Visa y MasterCard que aparecen impresos en la banda de la firma, situado en el reverso de la tarjeta. En las American Express es diferente, porque el código tiene cuatro dígitos y está en la parte delantera.
            </p>
          </center>
        </div>
      </div>
    </div>
  </div>
@endsection

@section('js')
  <script src="/libs/jquery/jquery.min.js"></script>
  <script src="https://cdn.conekta.io/js/latest/conekta.js"></script>
  <script src="/js/conekta.min.js?{{rand()}}"></script>
@endsection
