/**
* Provides the main interface.
* @author Joseph Pahl - phanku@vt.edu
* @version 0.0.0.A_001_5737dfa_2022-05-13_14:54:56
*/

<template>
  <div class="container-fluid">
    <div class="row">
      <div class="col">
        <h1>Home</h1>
      </div>
    </div>
    <div class="row">
      <div class="col-12">
        <h2>Welcome to CIDSAF 2.0.0</h2>
      </div>
    </div>
    <div class="row">
      <div class="col-12">
        <p>
          This project contains the base framework that should be used within SAIT development. <br>
          This project contains examples for both SPA and NON-SPA examples.
        </p>
      </div>
    </div>
  </div>
</template>

<script>
import PageTitleManager from "@/composables/PageTitleManager";

export default {
  name: 'MainView',

  components: {
  },

  data() {
    return {
      pageTitle: 'Home',
    }
  },
  created() {
    this.pageTitleManager = new PageTitleManager(this.pageTitle);
  },
  mounted() {
  }
}
</script>

<!-- Add "scoped" attribute to limit CSS to this component only -->
<style lang="scss" scoped>

@import "../assets/scss/hr";

h1 {
  @extend %hr_bottom_1_black;
  margin-bottom: 10px;
}

</style>
