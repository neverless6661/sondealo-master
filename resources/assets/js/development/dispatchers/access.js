'use strict'
import Login from "../objects/Access"

let oauth = localStorage.getItem("JSONApp")
if (oauth != null && oauth != "") {
  window.location.href = "/administrador"
}
else {

  window.onload = __boot();

  function __boot() {

    const login = new Login()
    const btnLogin = document.getElementById("btn-login")
    const txtUsername = document.getElementById("username")
    const txtPassword = document.getElementById("password")

    txtUsername.addEventListener("keyup", function (event) {
      if (event.which == 13) {
        login.trigger(btnLogin, 'click')
      }
    })

    txtPassword.addEventListener("keyup", function (event) {
      if (event.which == 13) {
        login.trigger(btnLogin, 'click')
      }
    })


    btnLogin.addEventListener("click", function (e) {
      e.target.disabled = true;
      e.target.innerHTML = "Verificando..."
      if (txtUsername.value == "" || txtPassword.value == "") {
        login.message({
          title: "Información",
          message: "Rellena todos los campos",
          type: "info"
        })
        e.target.disabled = false
        e.target.innerHTML = "Entrar"
      }
      else {
        login.signIn({
          username: txtUsername.value,
          password: txtPassword.value,
          client_id: 2,
          client_secret: "9Gzj6udjP7RgqQ1JZ8ATBSuaDfuGm2NUvGjvngEp",
          grant_type: "password"
        });
      }
    });

  }
}