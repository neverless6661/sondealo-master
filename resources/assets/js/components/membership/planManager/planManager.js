import Supernova from "../../../development/objects/SupernovaApps"
const sp = new Supernova()
export default {
  data() {
    return {
      fullscreenLoading: false,
      planForm: {
        id: null,
        name: "",
        currency: "MXN",
        amount: `${1500 / 100}`,
        interval: "month",
        frequency: "1",
        trial_period_days: 0,
        limit: 1
      },
      rules: {
        name: [
          {
            required: true,
            message: "Ingresa un nombre",
            trigger: "blur"
          }
        ],
        currency: [
          {
            required: true,
            message: "Selecciona el tipo de moneda",
            trigger: "change"
          }
        ],
        amount: [
          {
            type: "number",
            required: true,
            message: "Ingresa una cantidad numerica",
            trigger: "change"
          }
        ],
        frequency: [
          {
            required: true,
            message: "Ingresa un valor numerico para el intervalo",
            trigger: "blur"
          }
        ],
        interval: [
          {
            required: true,
            message: "Ingresa el intervalo de tiempo",
            trigger: "change"
          }
        ],
        trial_period_days: [
          {
            required: true,
            message: "Ingresa la cantidad de días de prueba",
            trigger: "blur"
          }
        ],
        limit: [
          {
            required: true,
            message: "Ingresa la cantidad de sucursales",
            trigger: "blur"
          }
        ]
      }
    };
  },
  methods: {
    hasRouteId() {
      return (this.$route.params.id) ? true : false
    },
    getPlanDetails() {
      sp.send("GET", `/api/plans/${this.$route.params.id}`, null, this.successDetails, this.errorCallback)
    },
    changeTitleForm() {
      this.titleForm = (this.hasRouteId()) ? "Actualizar detalles de plan" : "Crear nuevo plan para membresía"
    },
    submitForm(formName) {
      let btnSave = document.getElementById("save")
      let btnCancel = document.getElementById("cancel")
      btnSave.innerHTML = `<i class="fas fa-circle-notch fa-spin"></i>`
      btnSave.disabled = true
      btnCancel.disabled = true
      this.$refs[formName].validate(valid => {
        if (valid) {
          switch (btnSave.dataset.type) {
            case 'update':
              sp.send("PUT", `/api/plans/${this.planForm.id}`, this.planForm, this.successSave, this.errorCallback)
              break;
            case 'create':
              sp.send("POST", "/api/plans", this.planForm, this.successSave, this.errorCallback)
              break;
          }
        } else {
          sp.message({
            title: "Información",
            message: "Falta información por ingresar",
            type: "info"
          });
          btnSave.disabled = false
          btnCancel.disabled = false
          btnSave.innerHTML = `<i class="fas fa-check"></i>&nbsp; Crear`
          return false;
        }
      })
    },
    successDetails(supernovaScope, response, scope) {
      this.planForm = response.data.plan
      this.planForm.amount = response.data.plan.amount / 100
      this.fullscreenLoading = false
    },
    successSave(supernovaScope, response, scope) {
      if (response.data.status == 401) {
        supernovaScope.message({
          title: "¡Cuidado!",
          message: "Ya existe un recurso con las mismas características",
          type: "warning"
        });
        let btnSave = document.getElementById("save")
        let btnCancel = document.getElementById("cancel")
        btnSave.innerHTML = `<i class="fas fa-circle-notch fa-spin"></i>`
        btnSave.disabled = false
        btnCancel.disabled = false
        btnSave.innerHTML = `<i class="fas fa-check"></i>&nbsp; Crear`
      }
      else {
        supernovaScope.message({
          title: "¡Muy Bien!",
          message: (this.hasRouteId()) ? "Recurso actualizado exitosamente" : "Recurso creado exitosamente",
          type: "success"
        });
        supernovaScope.trigger(document.getElementById("cancel"), 'click')
      }
    },
    errorCallback(scopeSupernova, error, scope) {
      console.error("HTTP Error", error)
      scopeSupernova.message({
        title: "Algo va mal",
        message: "Se ha detectado un error, vuelve a intentar",
        type: 'error'
      })
      let btnSave = document.getElementById("save")
      let btnCancel = document.getElementById("cancel")
      btnSave.innerHTML = `<i class="fas fa-circle-notch fa-spin"></i>`
      btnSave.disabled = false
      btnCancel.disabled = false
      btnSave.innerHTML = `<i class="fas fa-check"></i>&nbsp; Crear`
      scope.fullscreenLoading = false
    },
    deletePlan() {
      this.fullscreenLoading = true
      this.$confirm('¿Estás seguro de querer eliminar el recurso?', 'Warning', {
        confirmButtonText: 'Sí, Eliminar',
        cancelButtonText: 'Cancelar',
        type: 'warning',
        title: 'Eliminar Recurso'
      }).then(() => {
        sp.send('DELETE', `/api/plans/${this.planForm.id}`, null, this.successDelete, this.errorCallback)
      }).catch(() => {
        return
      });
    },
    successDelete(supernovaScope, response, scope) {
      supernovaScope.message({
        title: "¡Muy Bien!",
        message: "El recurso se ha eliminado correctamente",
        type: "success"
      });
      supernovaScope.trigger(document.getElementById("cancel"), 'click')
    }
  },
  created() {
    this.changeTitleForm()
    if (this.hasRouteId()) {
      this.fullscreenLoading = true
      this.getPlanDetails()
    }
  },
  mounted() {
    if (this.hasRouteId()) {
      document.getElementById("delete").style.display = 'inline-block'
      document.getElementById("save").dataset.type = "update"
      document.getElementById("save").innerHTML = `<i class="fas fa-check"></i>&nbsp; Actualizar`
    }
    else {
      document.getElementById("save").dataset.type = "create"
      document.getElementById("save").innerHTML = `<i class="fas fa-check"></i>&nbsp; Crear`
    }
  }
};