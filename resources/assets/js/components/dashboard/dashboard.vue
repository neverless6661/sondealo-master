<template>
  <div class="">
    <!-- Navbar -->
    <aside-menu></aside-menu>
    <div class="page">
      <header class="header">
        <navbar></navbar>
      </header>

      <section id="content">
        <div class="container-fluid">
          <div class="row">
            <div class="col-sm-12">
              <transition name="fade">
                <router-view></router-view>
              </transition>
            </div>
          </div>
        </div>
      </section>      

    </div>
  </div>
</template>

<script>
import asideMenu from "./asideMenu/asideMenu.vue";
import navbar from "./navbar/navbar.vue";

export default {
  beforeRouteEnter(to, from, next) {
    let oauth = localStorage.getItem("JSONApp");
    if (oauth != null && oauth != "") {
      next();
    } else {
      window.location.href = "/entrar";
    }
  },
  components: {
    asideMenu,
    navbar
  },
  data: () => ({}),
  mounted() {}
};
</script>

<style lang="sass" scoped>
  @import "./style.sea.css"
  @import "./dashboard.sass"
</style>