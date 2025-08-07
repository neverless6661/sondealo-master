'use strict'
import Supernova from "../objects/SupernovaApps"
import Membership from "../objects/Membership"
import Payment from "./payment"
import moment from "moment"
require("bootstrap")

$(".nav-link").css('background-color', '#f5f7fa');

$.ajaxSetup({
  headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
  }
});

const supernova = new Supernova()
const btnPayment = $('#btn-payment')
const montoSpei = $('#monto-spei')
const montoOxxo = $("#monto-oxxo")
const referenciaOxxo = $('#referencia-oxxo')
const clabeSpei = $('#clabe-spei')
const btnrenewOxxo = $("#btn-renew-oxxo")
const btnPaymentSpei = $("#btn-payment-spei")
const btnPaymentOxxo = $("#btn-payment-oxxo")
const btnRenewSpei = $("#btn-renew-spei")
const btnRenew = $('#btn-renew')
const username = $('#username'),
  password = $('#password'),
  passwordConf = $('#password-conf'),
  email = $('#email'),
  name = $('#name'),
  card_number = $('#card_number'),
  exp_month = $('#exp_month'),
  exp_year = $('#exp_year'),
  cvc = $('#cvc'),
  cp = $("#cp"),
  pais = $("#country"),
  estado = $("#state"),
  city = $("#city"),
  domicilio = $("#address"),
  accept = $("#accept"),
  company = $("#company"),
  fullname = $("#fullname"),
  //
  rfc = $("#rfc"),
  domicilio_fiscal = $("#domicilio-fiscal"),
  cp_factura = $("#cp-factura"),
  razon_social = $("#razon-social"),
  uso_de_factura = $("#uso-de-factura"),
  metodo_de_pago = $("#metodo-de-pago"),
  correo_factura = $("#correo-factura"),

  //spei form
  usernameSpei = $('#username-spei'),
  passwordSpei = $('#password-spei'),
  passwordConfSpei = $('#password-conf-spei'),
  emailSpei = $('#email-spei'),
  cpSpei = $("#cp-spei"),
  paisSpei = $("#country-spei"),
  estadoSpei = $("#state-spei"),
  citySpei = $("#city-spei"),
  domicilioSpei = $("#address-spei"),
  acceptSpei = $("#accept-spei"),
  companySpei = $("#company-spei"),
  fullnameSpei = $("#fullname-spei"),
  //
  rfcSpei = $("#rfc-spei"),
  domicilio_fiscalSpei = $("#domicilio-fiscal-spei"),
  cp_facturaSpei = $("#cp-factura-spei"),
  razon_socialSpei = $("#razon-social-spei"),
  uso_de_facturaSpei = $("#uso-de-factura-spei"),
  metodo_de_pagoSpei = $("#metodo-de-pago-spei"),
  correo_facturaSpei = $("#correo-factura-spei"),
  // oxxo form
  usernameOxxo = $('#username-oxxo'),
  passwordOxxo = $('#password-oxxo'),
  passwordConfOxxo = $('#password-conf-oxxo'),
  emailOxxo = $('#email-oxxo'),
  cpOxxo = $("#cp-oxxo"),
  paisOxxo = $("#country-oxxo"),
  estadoOxxo = $("#state-oxxo"),
  cityOxxo = $("#city-oxxo"),
  domicilioOxxo = $("#address-oxxo"),
  acceptOxxo = $("#accept-oxxo"),
  companyOxxo = $("#company-oxxo"),
  fullnameOxxo = $("#fullname-oxxo"),
  //
  rfcOxxo = $("#rfc-oxxo"),
  domicilio_fiscalOxxo = $("#domicilio-fiscal-oxxo"),
  cp_facturaOxxo = $("#cp-factura-oxxo"),
  razon_socialOxxo = $("#razon-social-oxxo"),
  uso_de_facturaOxxo = $("#uso-de-factura-oxxo"),
  metodo_de_pagoOxxo = $("#metodo-de-pago-oxxo"),
  correo_facturaOxxo = $("#correo-factura-oxxo")

var object_plan_card,
  btnPayText = "",
  object_plan_card_spei,
  object_plan_card_oxxo


$("body").on('click', '#fact1', function(){
  $("#fact1Btn").trigger('click');
});

$("body").on('click', '#fact3', function(){
  $("#fact3Btn").trigger('click');
});

$("body").on('click', '#fact2', function(){
  $("#fact2Btn").trigger('click');
});



  btnPaymentOxxo.click(function () {
    btnPayText = btnPaymentSpei.html()
    if (acceptOxxo[0].checked == true) {
      $(this).attr('disabled', true)
      $(this).text('Comprobando...')
      let factura_estatus = false;
      if (usernameOxxo.val() != '' && cpOxxo.val() != '' && passwordOxxo.val() != '' && passwordConfOxxo.val() != '' && emailOxxo.val() != '' && paisOxxo.val() != '' && estadoOxxo.val() != '' && domicilioOxxo.val() != '' && companyOxxo.val() != '' && cityOxxo.val() != '' && fullnameOxxo.val() != '') {
        if (passwordOxxo.val().length >= 6) {
          if (passwordOxxo.val() == passwordConfOxxo.val()) {
            if ($("#fact3").is(":checked")) {
              if (rfcOxxo.val() == '' || domicilio_fiscalOxxo.val() == '' || cp_facturaOxxo.val() == '' || razon_socialOxxo.val() == '' || uso_de_facturaOxxo.val() == '' || metodo_de_pagoOxxo.val() == '' || correo_facturaOxxo.val() == '') {
                $(this).attr('disabled', false)
                btnPaymentSpei.html(btnPayText)
                let memberhip = new Membership({ type: 'info', title: 'Información', message: 'Llena todos los campos de facturación' })
                memberhip.message()
                return ;
              }else {
                factura_estatus = true;
              }
            }else {
              factura_estatus = false;
            }

            object_plan_card_oxxo = getClientInfo(
              $(this).data('planid'),
              emailOxxo.val(),
              usernameOxxo.val().toLowerCase(),
              passwordOxxo.val(),
              cpOxxo.val(),
              paisOxxo.val().toLowerCase(),
              estadoOxxo.val().toLowerCase(),
              domicilioOxxo.val().toLowerCase(),
              companyOxxo.val().toLowerCase(),
              cityOxxo.val().toLowerCase(),
              fullnameOxxo.val().toLowerCase(),
              rfcOxxo.val(),
              domicilio_fiscalOxxo.val(),
              cp_facturaOxxo.val(),
              razon_socialOxxo.val(),
              uso_de_facturaOxxo.val(),
              metodo_de_pagoOxxo.val(),
              correo_facturaOxxo.val(),
              factura_estatus
            );

            let memberhip = new Membership(object_plan_card_oxxo, null, btnPaymentOxxo);
            memberhip.oxxo();
            // let memberhip = new Membership({ type: 'info', title: 'Información', message: "No se arma" })
            // memberhip.message()
            // btnPaymentSpei.attr('disabled', false)
            // btnPaymentSpei.html(btnPayText)

          } else {
            let memberhip = new Membership({ type: 'info', title: 'Información', message: 'Las contraseñas no coinciden' })
            memberhip.message()
            btnPaymentSpei.attr('disabled', false)
            btnPaymentSpei.html(btnPayText)
          }
        }
        else {
          let memberhip = new Membership({ type: 'info', title: 'Información', message: 'La contraseña debe contener mínimo 6 letras o números' })
          memberhip.message()
          btnPaymentSpei.attr('disabled', false)
          btnPaymentSpei.html(btnPayText)
        }

      } else {
        $(this).attr('disabled', false)
        btnPaymentSpei.html(btnPayText)
        let memberhip = new Membership({ type: 'info', title: 'Información', message: 'Llena todos los campos' })
        memberhip.message()
      }
    }
    else {
      supernova.message({
        title: "Información",
        message: "No has aceptado los términos de uso y la declaración de privacidad",
        type: "info"
      })
    }
  })

btnPaymentSpei.click(function () {
  btnPayText = btnPaymentSpei.html()
  if (acceptSpei[0].checked == true) {
    $(this).attr('disabled', true)
    $(this).text('Comprobando...')
    let factura_estatus = false;
    if (usernameSpei.val() != '' && cpSpei.val() != '' && passwordSpei.val() != '' && passwordConfSpei.val() != '' && emailSpei.val() != '' && paisSpei.val() != '' && estadoSpei.val() != '' && domicilioSpei.val() != '' && companySpei.val() != '' && citySpei.val() != '' && fullnameSpei.val() != '') {
      if (passwordSpei.val().length >= 6) {
        if (passwordSpei.val() == passwordConfSpei.val()) {
          if ($("#fact2").is(":checked")) {
            if (rfcSpei.val() == '' || domicilio_fiscalSpei.val() == '' || cp_facturaSpei.val() == '' || razon_socialSpei.val() == '' || uso_de_facturaSpei.val() == '' || metodo_de_pagoSpei.val() == '' || correo_facturaSpei.val() == '') {
              $(this).attr('disabled', false)
              btnPaymentSpei.html(btnPayText)
              let memberhip = new Membership({ type: 'info', title: 'Información', message: 'Llena todos los campos de factura' })
              memberhip.message()
              return ;
            }else {
              factura_estatus = true;
            }
          }else {
            factura_estatus = false;
          }
          object_plan_card_spei = getClientInfo(
            $(this).data('planid'),
            emailSpei.val(),
            usernameSpei.val().toLowerCase(),
            passwordSpei.val(),
            cpSpei.val(),
            paisSpei.val().toLowerCase(),
            estadoSpei.val().toLowerCase(),
            domicilioSpei.val().toLowerCase(),
            companySpei.val().toLowerCase(),
            citySpei.val().toLowerCase(),
            fullnameSpei.val().toLowerCase(),
            rfcSpei.val(),
            domicilio_fiscalSpei.val(),
            cp_facturaSpei.val(),
            razon_socialSpei.val(),
            uso_de_facturaSpei.val(),
            metodo_de_pagoSpei.val(),
            correo_facturaSpei.val(),
            factura_estatus
          );

          let memberhip = new Membership(object_plan_card_spei, null, btnPaymentSpei);
          memberhip.spei();
          // let memberhip = new Membership({ type: 'info', title: 'Información', message: "No se arma" })
          // memberhip.message()
          // btnPaymentSpei.attr('disabled', false)
          // btnPaymentSpei.html(btnPayText)

        } else {
          let memberhip = new Membership({ type: 'info', title: 'Información', message: 'Las contraseñas no coinciden' })
          memberhip.message()
          btnPaymentSpei.attr('disabled', false)
          btnPaymentSpei.html(btnPayText)
        }
      }
      else {
        let memberhip = new Membership({ type: 'info', title: 'Información', message: 'La contraseña debe contener mínimo 6 letras o números' })
        memberhip.message()
        btnPaymentSpei.attr('disabled', false)
        btnPaymentSpei.html(btnPayText)
      }

    } else {
      $(this).attr('disabled', false)
      btnPaymentSpei.html(btnPayText)
      let memberhip = new Membership({ type: 'info', title: 'Información', message: 'Llena todos los campos' })
      memberhip.message()
    }
  }
  else {
    supernova.message({
      title: "Información",
      message: "No has aceptado los términos de uso y la declaración de privacidad",
      type: "info"
    })
  }
})


//==============================
btnPayment.click(function () {
  btnPayText = btnPayment.html()
  if (accept[0].checked == true) {
    $(this).attr('disabled', true)
    $(this).text('Comprobando...')
    let factura_estatus = false;
    if (username.val() != '' && password.val() != '' && passwordConf.val() != '' && email.val() != '' && name.val() != '' && card_number.val() != '' && exp_month.val() != '' && exp_year.val() != '' && cvc.val() != '' && cp.val() != '' && pais.val() != '' && estado.val() != '' && domicilio.val() != '' && company.val() != '' && city.val() != '' && fullname.val() != '') {

      if (password.val().length >= 6) {
        if (password.val() == passwordConf.val()) {

          if ($("#fact3").is(":checked")) {
            if (rfc.val() == '' || domicilio_fiscal.val() == '' || cp_factura.val() == '' || razon_social.val() == '' || uso_de_factura.val() == '' || metodo_de_pago.val() == '' || correo_factura.val() == '') {
              $(this).attr('disabled', false)
              btnPaymentSpei.html(btnPayText)
              let memberhip = new Membership({ type: 'info', title: 'Información', message: 'Llena todos los campos de factura' })
              memberhip.message()
              return ;
            }else {
              factura_estatus = true;
            }
          }else {
            factura_estatus = false;
          }

          object_plan_card = getCard(
            name.val().toLowerCase(),
            card_number.val(),
            exp_year.val(),
            exp_month.val(),
            cvc.val(),
            $(this).data('planid'),
            email.val(),
            username.val().toLowerCase(),
            password.val(),
            cp.val(),
            pais.val().toLowerCase(),
            estado.val().toLowerCase(),
            domicilio.val().toLowerCase(),
            company.val().toLowerCase(),
            city.val().toLowerCase(),
            fullname.val().toLowerCase(),
            rfc.val(),
            domicilio_fiscal.val(),
            cp_factura.val(),
            razon_social.val(),
            uso_de_factura.val(),
            metodo_de_pago.val(),
            correo_factura.val(),
            factura_estatus
          )

          // let memberhip = new Membership(object_plan_card, null, btnPayment)
          // memberhip.subscription()

          Payment.setParameters(object_plan_card)

          Payment.tryToPay((_token) => {
            let memberhip = new Membership(object_plan_card, _token, btnPayment)
            memberhip.subscription()
          }, (_error) => {
            let memberhip = new Membership({ type: 'info', title: 'Información', message: _error.message_to_purchaser })
            memberhip.message()
            btnPayment.attr('disabled', false)
            btnPayment.html(btnPayText)
          })

        } else {
          let memberhip = new Membership({ type: 'info', title: 'Información', message: 'Las contraseñas no coinciden' })
          memberhip.message()
          btnPayment.attr('disabled', false)
          btnPayment.html(btnPayText)
        }
      }
      else {
        let memberhip = new Membership({ type: 'info', title: 'Información', message: 'La contraseña debe contener mínimo 6 letras o números' })
        memberhip.message()
        btnPayment.attr('disabled', false)
        btnPayment.html(btnPayText)
      }

    } else {
      $(this).attr('disabled', false)
      btnPayment.html(btnPayText)
      let memberhip = new Membership({ type: 'info', title: 'Información', message: 'Llena todos los campos' })
      memberhip.message()
    }
  }
  else {
    supernova.message({
      title: "Información",
      message: "No has aceptado los términos de uso y la declaración de privacidad",
      type: "info"
    })
  }
})

function getCard(_name, _number, _exp_year, _exp_month, _cvc, _plan, _email, _username, _password, _cp, _pais, _estado, _domicilio, _company, _city, _fullname, _rfc, _domicilio_fiscal, _cp_factura, _razon_social, _uso_de_factura, _metodo_de_pago, _correo_factura, _factura_estatus) {
  const card = {
    nombre: _name,
    numero_tarjeta: _number,
    ano_vencimiento: _exp_year,
    mes_vencimiento: _exp_month,
    codigo: _cvc,
    plan_id: _plan,
    correo: _email,
    usuario: _username,
    password: _password,
    cp: _cp,
    pais: _pais,
    estado: _estado,
    domicilio: _domicilio,
    empresa: _company,
    ciudad: _city,
    nombre_completo: _fullname,
    rfc: _rfc,
    domicilio_fiscal: _domicilio_fiscal,
    cp_factura: _cp_factura,
    razon_social: _razon_social,
    uso_de_factura: _uso_de_factura,
    metodo_de_pago: _metodo_de_pago,
    correo_factura: _correo_factura,
    factura_estatus: _factura_estatus
  }
  return card
}

function getClientInfo(_plan, _email, _username, _password, _cp, _pais, _estado, _domicilio, _company, _city, _fullname, _rfc, _domicilio_fiscal, _cp_factura, _razon_social, _uso_de_factura, _metodo_de_pago, _correo_factura, _factura_estatus){
  const clientInfo = {
    plan_id: _plan,
    correo: _email,
    usuario: _username,
    password: _password,
    cp: _cp,
    pais: _pais,
    estado: _estado,
    domicilio: _domicilio,
    empresa: _company,
    ciudad: _city,
    nombre_completo: _fullname,
    rfc: _rfc,
    domicilio_fiscal: _domicilio_fiscal,
    cp_factura: _cp_factura,
    razon_social: _razon_social,
    uso_de_factura: _uso_de_factura,
    metodo_de_pago: _metodo_de_pago,
    correo_factura: _correo_factura,
    factura_estatus: _factura_estatus
  }
  return clientInfo
}

$('.is-number').keypress(onlyNumbers)
$('.is-letter').keypress(onlyLetter)

function onlyNumbers(e) {
  var key = window.event ? e.which : e.keyCode;
  if (key < 48 || key > 57) {
    e.preventDefault();
  }
}

function onlyLetter(e) {
  var key = window.event ? e.keyCode : e.which;
  var letras = " abcdefghijklmnñopqrstuvwxyzáéíóú";
  var tecla = String.fromCharCode(key).toLowerCase();
  var especiales = "8-37-39-46";
  var tecla_especial = false

  for (var i in especiales) {
    if (key == especiales[i]) {
      tecla_especial = true;
      break;
    }
  }
  if (letras.indexOf(tecla) == -1 && !tecla_especial) {
    return false;
  }

}

supernova.formatMoney()

moment.locale('es')
try {
  document.getElementById("day-to-pay").innerHTML = moment(document.getElementById("day-to-pay").innerHTML).format('LL')
} catch (error) { }

$('#username').on('keypress', function (e) {
  if (e.which == 32)
    return false;
});

// Renovar membresia
btnRenew.click(function () {
  btnPayText = btnRenew.html()
  if (accept[0].checked == true) {
    $(this).attr('disabled', true)
    $(this).text('Comprobando...')

    if (name.val() != '' && card_number.val() != '' && exp_month.val() != '' && exp_year.val() != '' && cvc.val() != '') {

      object_plan_card = getCardRenew(name.val(), card_number.val(), exp_year.val(), exp_month.val(), cvc.val(), $(this).data('planid'), $(this).data('regid'))

      Payment.setParameters(object_plan_card)

      Payment.tryToPay((_token) => {
        let memberhip = new Membership(object_plan_card, _token, btnRenew)
        memberhip.renewSubscription()
      }, (_error) => {
        let memberhip = new Membership({ type: 'info', title: 'Información', message: _error.message_to_purchaser })
        memberhip.message()
        btnRenew.attr('disabled', false)
        btnRenew.html(btnPayText)
      })

    } else {
      $(this).attr('disabled', false)
      btnRenew.html(btnPayText)
      let memberhip = new Membership({ type: 'info', title: 'Información', message: 'Llena todos los campos' })
      memberhip.message()
    }
  }
  else {
    supernova.message({
      title: "Información",
      message: "No has aceptado los términos de uso y la declaración de privacidad",
      type: "info"
    })
  }
})


btnrenewOxxo.click(function(){
  let object_card = CardRenewInfo($(this).data('planid'), $(this).data('regid'));
  let memberhip = new Membership(object_card, null, btnrenewOxxo, montoOxxo, referenciaOxxo)
  memberhip.renewOxxo()
})

btnRenewSpei.click(function(){
  let object_card = CardRenewInfo($(this).data('planid'), $(this).data('regid'));
  let memberhip = new Membership(object_card, null, btnRenewSpei, montoSpei, clabeSpei)
  memberhip.renewSpei()
})

function getCardRenew(_name, _number, _exp_year, _exp_month, _cvc, _plan, _reg) {
  const card = {
    nombre: _name,
    numero_tarjeta: _number,
    ano_vencimiento: _exp_year,
    mes_vencimiento: _exp_month,
    codigo: _cvc,
    plan_id: _plan,
    registro: _reg
  }
  return card
}


function CardRenewInfo(_plan, _reg){
  const cardRenew = {
    plan_id: _plan,
    registro: _reg
  }
  return cardRenew
}

$("body").on('click', '.nav-item', function(){
  let id = $(this).data('id');
  let single = $(this);
  $(".nav-link").removeClass('active');
  $(".nav-link").css('background-color', '#f5f7fa');
  $(this).children().addClass('active');
  single.children().css('background-color', '#ffffff');
  switch (id) {
    case 1:
      $(".card-pay").css('display', 'none');
      $(".1").css('display', 'initial');
    break;
    case 2:
      $(".card-pay").css('display', 'none');
      $(".2").css('display', 'initial');
    break;
    case 3:
      $(".card-pay").css('display', 'none');
      $(".3").css('display', 'initial');
    break;
  }
});
