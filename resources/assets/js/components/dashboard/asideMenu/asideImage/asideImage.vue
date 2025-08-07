<template>
  <div>
    <div class="sidenav-header-inner text-center">
      <div class="user-logo">{{image}}</div>
      <h2 class="h5">
        {{name}}
      </h2>
    </div>
    <div class="sidenav-header-logo">
      <a href="javascript:void(0)" class="brand-small text-center">
        <div class="user-logo-small">{{image}}</div>
      </a>
    </div>
  </div>
</template>

<script>
export default {
  data() {
    return {
      scope: this,
      name: "",
      image: ""
    };
  },
  // props: [],
  // propsData: {},
  // computed: {},
  methods: {
    getData(scope) {
      // this.$http({
      //   method: 'post',
      //   url: '',
      //   type: 'JSON',
      //   data: {}
      // })
      // .then(function(res) {
      scope.name = "Wilvardo Rmz C.";
      scope.image = "W";
      // })
      // .catch(function(err) {
      // });
    }
  },
  // beforeCreate () {},
  created() {
    let scope = this;
    this.getData(scope);
  }
  // beforeMount () {},
  // mounted: () => {},
  // beforeUpdate () {},
  // updated () {},
  // beforeDestroy () {},
  // destroyed () {}
};
</script>

<style lang="sass" scoped>
  @import "./asideImage.sass"
</style>
