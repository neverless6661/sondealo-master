import {
  Notification
} from "element-ui";

export default class Membership {

  constructor(...args) {
    this.args = args;
  }

  oxxo() {
    $.ajax({
      type: "POST",
      url: "/plan-oxxo",
      data: { data: this.args[0]},
      dataType: "JSON",
    })
    .done(res => {
      switch (res.status) {
        case 400:
          this.args[2].attr('disabled', false);
          this.args[2].text('Pagar e iniciar Suscripción');
          $.each(res.msj, (i, e) => {
            this.noti({ type: 'info', title: 'Información', message: e[0] })
          })
          break;

        case 201:
          var scope = this;
          window.open('/ficha-oxxo/'+res.data.charge.data.charges.data[0].payment_method.reference+'/'+res.data.charge.data.amount/100, '_blank');
          // console.log(`http://sondealo.com/wbregistro.php?nombre="${res.data.registro.nombre}"&apellido=&usuario=${res.data.registro.usuario}&contrasena=${res.data.registro.contra}&nocifrado=${res.data.usuario.password1}&correo=${res.data.registro.correo}&telefono=&empresa="${res.data.registro.empresa}"&estado="${res.data.registro.estado}"&ciudad="${res.data.registro.ciudad}"&pais="${res.data.registro.pais}"&cp=${res.data.registro.cp}&dir="${res.data.registro.direccion}"&customid=${res.data.registro.customer_id}&plan=${res.data.suscripcion.planes_id}`)
          window.location.href = `http://sondealo.com/wbregistro.php?nombre="${res.data.registro.nombre}"&apellido=&usuario=${res.data.registro.usuario}&contrasena=${res.data.registro.contra}&nocifrado=${res.data.usuario.password1}&correo=${res.data.registro.correo}&telefono=&empresa="${res.data.registro.empresa}"&estado="${res.data.registro.estado}"&ciudad="${res.data.registro.ciudad}"&pais="${res.data.registro.pais}"&cp=${res.data.registro.cp}&dir="${res.data.registro.direccion}"&customid=${res.data.registro.customer_id}&plan=${res.data.suscripcion.planes_id}`;S
          break;

        case 200:
          this.args[2].text('Pagar e iniciar Suscripción')
          this.args[2].attr('disabled', false)
          this.noti({ type: 'info', title: 'Información', message: res.msj })
          break;

        case 401:
          console.log(res.msj);
          this.args[2].attr('disabled', false);
          this.args[2].text('Pagar e iniciar Suscripción');
          this.noti({ type: 'info', title: 'Información', message: res.msj })
          break;

        // case 400:
        //   this.noti({ type: 'info', title: 'Información', message: "Hay un error en nuestros servidores, Por favor comunícate con nosotros" })
        //   break;

        default:
          break;
      }
    })
    .fail(err => {
      this.args[2].attr('disabled', false);
      this.args[2].text('Pagar e iniciar Suscripción');
      this.noti({ type: 'error', title: 'Error', message: 'Problemas con el servidor' })
      console.log(err);
    })
  }

  renewOxxo(){
    $.ajax({
      type: "POST",
      url: "/renovar-oxxo",
      data: { data: this.args[0]},
      dataType: "JSON",
    })
    .done(res => {
      switch (res.status) {
        case 400:
          this.args[2].attr('disabled', false);
          this.args[2].text('Iniciar Membresía');
          $.each(res.msj, (i, e) => {
            this.noti({ type: 'info', title: 'Información', message: e[0] })
          })
          break;

        case 201:
          this.noti({ type: 'info', title: 'success', message: 'Tu ficha de pago se ha realizado con éxito' })
          this.args[3].text(res.data.costo)
          this.args[4].text(res.data.reference)
          break;

        case 200:
          this.args[2].text('Iniciar Membresía')
          this.args[2].attr('disabled', false)
          this.noti({ type: 'info', title: 'Información', message: res.msj })
          break;

        case 401:
          console.log(res.msj);
          this.args[2].attr('disabled', false);
          this.args[2].text('Iniciar Membresía');
          this.noti({ type: 'info', title: 'Información', message: res.msj })
          break;

        default:
          break;
      }
    })
    .fail(err => {
      this.args[2].attr('disabled', false);
      this.args[2].text('Iniciar Membresía');
      this.noti({ type: 'error', title: 'Error', message: 'Problemas con el servidor' })
      console.log(err);
    })
    .always(() => {
      console.log("complete");
    })
  }


  renewSpei(){
    $.ajax({
      type: "POST",
      url: "/renovar-spei",
      data: { data: this.args[0]},
      dataType: "JSON",
    })
    .done(res => {
      switch (res.status) {
        case 400:
          this.args[2].attr('disabled', false);
          this.args[2].text('Iniciar Membresía');
          $.each(res.msj, (i, e) => {
            this.noti({ type: 'info', title: 'Información', message: e[0] })
          })
          break;

        case 201:
          this.noti({ type: 'info', title: 'success', message: 'Tu ficha de pago se ha realizado con éxito' })
          this.args[3].text(res.data.costo)
          this.args[4].text(res.data.clabe)
          break;

        case 200:
          this.args[2].text('Iniciar Membresía')
          this.args[2].attr('disabled', false)
          this.noti({ type: 'info', title: 'Información', message: res.msj })
          break;

        case 401:
          console.log(res.msj);
          this.args[2].attr('disabled', false);
          this.args[2].text('Iniciar Membresía');
          this.noti({ type: 'info', title: 'Información', message: res.msj })
          break;

        default:
          break;
      }
    })
    .fail(err => {
      this.args[2].attr('disabled', false);
      this.args[2].text('Iniciar Membresía');
      this.noti({ type: 'error', title: 'Error', message: 'Problemas con el servidor' })
      console.log(err);
    })
    .always(() => {
      console.log("complete");
    })
  }

  spei() {
    $.ajax({
      type: "POST",
      url: "/plan-spei",
      data: { data: this.args[0]},
      dataType: "JSON",
    })
    .done(res => {
      switch (res.status) {
        case 400:
          this.args[2].attr('disabled', false);
          this.args[2].text('Pagar e iniciar Suscripción');
          $.each(res.msj, (i, e) => {
            this.noti({ type: 'info', title: 'Información', message: e[0] })
          })
          break;

        case 201:
          var scope = this;
          window.open('/ficha-spei/'+res.data.charge.data.charges.data[0].payment_method.clabe+'/'+res.data.charge.data.amount/100, '_blank');
          window.location.href = `http://sondealo.com/wbregistro.php?nombre="${res.data.registro.nombre}"&apellido=&usuario=${res.data.registro.usuario}&contrasena=${res.data.registro.contra}&nocifrado=${res.data.usuario.password1}&correo=${res.data.registro.correo}&telefono=&empresa="${res.data.registro.empresa}"&estado="${res.data.registro.estado}"&ciudad="${res.data.registro.ciudad}"&pais="${res.data.registro.pais}"&cp=${res.data.registro.cp}&dir="${res.data.registro.direccion}"&customid=${res.data.registro.customer_id}&plan=${res.data.suscripcion.planes_id}`;
          break;

        case 200:
          this.args[2].text('Pagar e iniciar Suscripción')
          this.args[2].attr('disabled', false)
          this.noti({ type: 'info', title: 'Información', message: res.msj })
          break;

        case 401:
          console.log(res.msj);
          this.args[2].attr('disabled', false);
          this.args[2].text('Pagar e iniciar Suscripción');
          this.noti({ type: 'info', title: 'Información', message: res.msj })
          break;
        //
        // case 400:
        //   this.noti({ type: 'info', title: 'Información', message: "Hay un error en nuestros servidores, Por favor comunícate con nosotros" })
        //   break;

        default:
          break;
      }
    })

  }

  subscription() {
    $.ajax({
      type: "POST",
      url: "/adquirir-plan",
      data: { data: this.args[0], token: this.args[1] },
      dataType: "JSON",
    })
      .done(res => {
        switch (res.status) {
          case 400:
            this.args[2].attr('disabled', false);
            this.args[2].text('Pagar e iniciar Suscripción');
            $.each(res.msj, (i, e) => {
              this.noti({ type: 'info', title: 'Información', message: e[0] })
            })
            break;

          case 201:
            var scope = this;
            window.location.href = `http://sondealo.com/wbregistro.php?nombre="${res.data.registro.nombre}"&apellido=&usuario=${res.data.registro.usuario}&contrasena=${res.data.registro.contra}&nocifrado=${res.data.usuario.password1}&correo=${res.data.registro.correo}&telefono=&empresa="${res.data.registro.empresa}"&estado="${res.data.registro.estado}"&ciudad="${res.data.registro.ciudad}"&pais="${res.data.registro.pais}"&cp=${res.data.registro.cp}&dir="${res.data.registro.direccion}"&customid=${res.data.registro.customer_id}&plan=${res.data.suscripcion.planes_id}`;
            break;

          case 200:
            this.args[2].text('Pagar e iniciar Suscripción')
            this.args[2].attr('disabled', false)
            this.noti({ type: 'info', title: 'Información', message: res.msj })
            break;

          case 401:
            console.log(res.msj);
            this.args[2].attr('disabled', false);
            this.args[2].text('Pagar e iniciar Suscripción');
            this.noti({ type: 'info', title: 'Información', message: res.msj })
            break;

          default:
            break;
        }
      })
      .fail(err => {
        this.args[2].attr('disabled', false);
        this.args[2].text('Pagar e iniciar Suscripción');
        this.noti({ type: 'error', title: 'Error', message: 'Problemas con el servidor' })
        console.log(err);
      })
      .always(() => {
        console.log("complete");
      })

  }

  message() {
    let sound = document.getElementById(`sound-${this.args[0].type}`);
    // sound.play();
    Notification({
      title: `${this.args[0].title}`,
      message: `${this.args[0].message}`,
      type: `${this.args[0].type}`
    });
  }

  noti(obj) {
    let sound = document.getElementById(`sound-${obj.type}`);
    // sound.play();
    Notification({
      title: `${obj.title}`,
      message: `${obj.message}`,
      type: `${obj.type}`
    });
  }

  renewSubscription() {
    $.ajax({
      type: "POST",
      url: "/renovar-plan",
      data: { data: this.args[0], token: this.args[1] },
      dataType: "JSON",
    })
      .done(res => {
        switch (res.status) {
          case 400:
            console.log(res.msj);
            this.args[2].attr('disabled', false);
            this.args[2].text('Iniciar Membresía');
            $.each(res.msj, (i, e) => {
              this.noti({ type: 'info', title: 'Información', message: e[0] })
            })
            break;

          case 201:
            window.location.href = `http://sondealo.com/webrenovar.php?plan=${res.data.id_plan}&reg=${res.data.id_reg}`;
            break;

          case 200:
            this.args[2].text('Iniciar Membresía')
            this.args[2].attr('disabled', false)
            this.noti({ type: 'info', title: 'Información', message: res.msj })
            break;

          case 401:
            console.log(res.msj);
            this.args[2].attr('disabled', false);
            this.args[2].text('Iniciar Membresía');
            this.noti({ type: 'info', title: 'Información', message: res.msj })
            break;

          default:
            break;
        }
      })
      .fail(err => {
        this.args[2].attr('disabled', false);
        this.args[2].text('Iniciar Membresía');
        this.noti({ type: 'error', title: 'Error', message: 'Problemas con el servidor' })
        console.log(err);
      })
      .always(() => {
        console.log("complete");
      })

  }

}

// module.exports = Membership
