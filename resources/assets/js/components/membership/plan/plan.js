import Supernova from "../../../development/objects/SupernovaApps"
const supernova = new Supernova()

export default {
  data() {
    return {
      fullscreenLoading: true,
      filterValue: "",
      plans: []
    }
  },
  methods: {
    getPlans() {
      supernova.send("GET", "/api/plans", null, this.success, this.error, this)
    },
    success(scopeSupernova, response, scope) {
      scope.plans = response.data.plans
      for (let index = 0; index < scope.plans.length; index++) {
        scope.plans[index].amount = scope.plans[index].amount / 100
      }
      this.fullscreenLoading = false
    },
    error(scopeSupernova, error, scope) {
      console.error("HTTP Error", error)
      scopeSupernova.message({
        title: "Algo va mal",
        message: "Se ha detectado un error, vuelve a intentar",
        type: 'error'
      })
    }
  },
  computed: {
    filterPlans() {
      var filter = this.filterValue;
      return this.plans.filter(function (plan) {
        let name = plan.name.toLowerCase().indexOf(filter.toLowerCase()) !== -1
        let currency = plan.currency.toLowerCase().indexOf(filter.toLowerCase()) !== -1
        let amount = plan.amount.toString().indexOf(filter) !== -1
        if (name) { return plan.name.toLowerCase().indexOf(filter.toLowerCase()) !== -1 }
        if (currency) { return plan.currency.toLowerCase().indexOf(filter.toLowerCase()) !== -1 }
        if (amount) { return plan.amount.toString().indexOf(filter) !== -1 }
      });
    }
  },
  created() {
    this.getPlans()
  }
}