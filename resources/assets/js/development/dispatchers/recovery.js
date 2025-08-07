import Supernova from "../objects/SupernovaApps"
const supernova = new Supernova();

document.getElementById("btn-change").addEventListener('click', function (e) {
  e.preventDefault();
  e.stopPropagation();
  if (document.getElementById("pass").value == document.getElementById("cpass").value) {
    if (document.getElementById("pass").value.length >= 6) {
      let usernameSend = document.getElementById("btn-change").dataset.key
      let passwordSend = document.getElementById("pass").value
      window.location.href = `http://sondealo.com/wbrestablece.php?usuario=${usernameSend}&contra=${passwordSend}`;
    }
    else {
      supernova.message({
        'title': "Información",
        'message': "La contraseña debe contener mínimo 6 letras o números",
        'type': 'info'
      });
    }
  }
  else {
    supernova.message({
      'title': "Información",
      'message': "Las contraseñas no coinciden",
      'type': 'info'
    });
  }
});