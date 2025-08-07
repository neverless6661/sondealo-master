<template>
  <ul id="side-main-menu" class="side-menu list-unstyled" v-loading.fullscreen.lock="fullscreenLoading">
    <!-- <li>
      <router-link :to="{ name: 'routeName'}">
        <i class="fas fa-caret-right"></i>&nbsp;
        Landing Page
      </router-link>
    </li> -->
    <li>
      <a href="#exampledropdownDropdown" aria-expanded="false" data-toggle="collapse">
        <i class="fas fa-caret-down"></i>&nbsp;
        Membresías
      </a>
      <ul id="exampledropdownDropdown" class="collapse list-unstyled dropdown-list">
        <li><router-link :to="{ name: 'plan'}">Planes</router-link></li>
      </ul>
    </li>
    <li>
      <a href="javascript:void(0)" @click="signout">
        <i class="fas fa-sign-out-alt"></i>&nbsp;
        Salir
      </a>
    </li>
  </ul>
</template>

<script>
export default {
  data: () => ({
    fullscreenLoading: false
  }),
  methods: {
    signout() {
      let scope = this;
      this.fullscreenLoading = true;
      this.$http({
        method: "GET",
        url: `/api/logout-api`,
        headers: {
          Authorization: `Bearer ${localStorage.getItem("JSONApp")}`
        }
      })
        .then(function(response) {
          localStorage.removeItem("JSONApp");
          window.location.href = "/entrar";
        })
        .catch(function(error) {
          scope.fullscreenLoading = false;
          scope.$notify({
            title: "Error",
            message: "",
            type: "error"
          });
          console.log("ERROR", error);
        });
    }
  }
};
</script>

<style lang="sass" scoped>
  @import "./menuLinks.sass"
</style>
