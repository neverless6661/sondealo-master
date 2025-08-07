'use strict'

import Landing from "../objects/Landing"
import $ from "jquery"
window.onload = __boot()

function __boot() {

  const landing = new Landing()
  const totalValue = document.getElementById("total")
  const intervalValue = document.getElementById("interval")
  const tryPay = document.getElementById("try-to-pay")
  var branchOfficeInput = document.getElementById("value-sucursal")
  var branchOffices = branchOfficeInput.value
  var typePlan = 'Mensual'
  var initialValuePlan
  var plans
  var urlPay

  var TxtType = function (el, toRotate, period) {
    this.toRotate = toRotate;
    this.el = el;
    this.loopNum = 0;
    this.period = parseInt(period, 10) || 2000;
    this.txt = '';
    this.tick();
    this.isDeleting = false;
  };

  TxtType.prototype.tick = function () {
    var i = this.loopNum % this.toRotate.length;
    var fullTxt = this.toRotate[i];

    if (this.isDeleting) {
      this.txt = fullTxt.substring(0, this.txt.length - 1);
    } else {
      this.txt = fullTxt.substring(0, this.txt.length + 1);
    }

    this.el.innerHTML = '<span class="wrap">' + this.txt + '</span>';

    var that = this;
    var delta = 200 - Math.random() * 100;

    if (this.isDeleting) { delta /= 2; }

    if (!this.isDeleting && this.txt === fullTxt) {
      delta = this.period;
      this.isDeleting = true;
    } else if (this.isDeleting && this.txt === '') {
      this.isDeleting = false;
      this.loopNum++;
      delta = 500;
    }

    setTimeout(function () {
      that.tick();
    }, delta);
  }

  var elements = document.getElementsByClassName('typewrite');
  for (var i = 0; i < elements.length; i++) {
    var toRotate = elements[i].getAttribute('data-type');
    var period = elements[i].getAttribute('data-period');
    if (toRotate) {
      new TxtType(elements[i], JSON.parse(toRotate), period);
    }
  }

  landing.initDefault()
  landing.formatMoney()
  $('body').scrollspy({ target: '#navbar' })

  // ***************************************************************************

  // Agregar o restar sucursales
  let controlPrices = document.getElementsByClassName("control-price")
  for (let index = 0; index < controlPrices.length; index++) {
    controlPrices[index].children[0].addEventListener('click', (e) => {
      changeBranchOfficeValue(e.target.parentElement)
    })
    controlPrices[index].addEventListener('click', (e) => {
      changeBranchOfficeValue(e.target)
    })
  }

  // Cambiar entre anual y mensual
  let typesPlan = document.getElementsByClassName("btn-type-plan")
  for (let index = 0; index < typesPlan.length; index++) {
    typesPlan[index].addEventListener('click', (e) => {
      // changePlanType(e)
    })
  }

  // Obtener todos los planes disponibles
  landing.send('GET', '/api/plans', null, catchPlans, error, this)

  // ***************************************************************************

  function catchPlans(sp, response, scope) {
    plans = response.data.plans
    changeValuePrice(branchOfficeInput)
  }

  function error(sp, err) {
    console.error(err)
  }

  function changeBranchOfficeValue(target) {
    switch (target.id) {
      case 'substract':
        branchOffices = (parseInt(branchOffices) > 1) ? parseInt(branchOffices) - 1 : 1
        break
      case 'add':
        branchOffices = (parseInt(branchOffices) < 31) ? parseInt(branchOffices) + 1 : 31
        break
    }
    branchOfficeInput.value = branchOffices.toString()
    changeValuePrice(branchOfficeInput)
  }

  function changeValuePrice(branchOfficeInput) {
    branchOffices = branchOfficeInput.value
    for (let index = 0; index < plans.length; index++) {
      if (plans[index].limit == branchOffices && plans[index].interval == "month") {
        if (plans[index].trial_period_days == 0) {
          tryPay.innerHTML = "Contratar Membresía"
        }
        else {
          tryPay.innerHTML = `Pruebalo gratis ${plans[index].trial_period_days} días`
        }
        urlPay = `/plan/${plans[index].id}`
        totalValue.innerHTML = (plans[index].amount / 100).toString()
        landing.elementFormatMoney(totalValue)
        totalValue.innerHTML += " MXN"
        tryPay.href = urlPay
        return
      }
      else {
        totalValue.innerHTML = (branchOffices >= 4) ? (branchOffices * 799).toString() : (branchOffices * 899).toString()
        landing.elementFormatMoney(totalValue)
        totalValue.innerHTML += " MXN"
        tryPay.href = "#contacto"
        tryPay.innerHTML = "Comunícate con nosotros"
      }
    }
  }

}