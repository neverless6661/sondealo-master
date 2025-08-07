import Vue from 'vue'
import Router from 'vue-router'

Vue.use(Router)

import dashboard from '../components/dashboard/dashboard.vue'
import plan from '../components/membership/plan/plan.vue'
import planManager from '../components/membership/planManager/planManager.vue'

export default new Router({
  mode: "history",
  base: __dirname,
  routes: [
    {
      path: "/administrador",
      name: "dashboard",
      component: dashboard,
      redirect: { name: "plan" },
      children: [
        {
          path: "membresias/planes",
          name: "plan",
          component: plan
        },
        {
          path: "membresias/planes/crear",
          name: "planCreate",
          component: planManager
        },
        {
          path: "membresias/planes/:id/detalles",
          name: "planUpdate",
          component: planManager
        }
      ]
    },
  ]
})
