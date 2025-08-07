import SupernovaApps from "./SupernovaApps"

export default class Access extends SupernovaApps {

  signIn(credentials) {
    this.send("POST", "/oauth/token", credentials, this.success, this.error);
  }

  success(scope, response) {
    let res = response.data;
    localStorage.setItem("JSONApp", res.access_token);
    window.location.href = "/administrador"
  }

  error(scope, error) {
    console.log("response error", error);
    switch (error.status) {
      case 400:
        scope.message({
          title: "Atención",
          message: "Ingresa tus datos completamente",
          type: "info"
        });
        break;
      case 401:
        scope.message({
          title: "Atención",
          message: "Las credenciales de acceso ingresadas son incorrectas",
          type: "info"
        });
        break;
        console.log("response error", error.response);
        scope.message({
          title: "Error",
          message:
            "Se detectado un error imprevisto, intentalo nuevamente más tarde",
          type: "error"
        });
      default:
        break;
    }
    document.getElementById('btn-login').disabled = false;
    document.getElementById('btn-login').innerHTML = "Entrar";
  }

}