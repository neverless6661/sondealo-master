<template>
  <nav class="side-navbar">
    <div class="side-navbar-wrapper">

      <div class="sidenav-header d-flex align-items-center justify-content-center">
        <aside-image></aside-image>
      </div>

      <div class="main-menu">
        <menu-links></menu-links>
      </div>
    </div>
  </nav>
</template>

<script>
import menuLinks from "./menuLinks/menuLinks.vue";
import asideImage from "./asideImage/asideImage.vue";
export default {
  components: {
    menuLinks,
    asideImage
  },
  data: () => ({})
};
</script>

<style lang="sass" scoped>
  @import './asideMenu.sass'
</style>
