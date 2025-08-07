<template>
  <nav class="navbar">
    <div class="container-fluid">
      <div class="navbar-holder d-flex align-items-center justify-content-between">

        <div class="navbar-header">
          <a id="toggle-btn" href="#" class="menu-btn">
            <i class="fa fa-bars"></i>
          </a>
          <a href="javascript:void(0)" class="navbar-brand">
            <div class="brand-image d-none d-md-inline-block">
              <img src="/assets/images/logos/logo_h_1900_800_color.png" alt="logotipo" class="img-fluid">
            </div>
          </a>
        </div>
      </div>
    </div>
  </nav>
</template>

<script>
export default {
  name: "",
  data: () => ({})
};
</script>

<style lang="sass" scoped>
  @import "./navbar.sass"
</style>
