// Provides the main view for the application. // @version 2.3.1_656_cb61590_2025-08-26_10:42:04

<template>
  <Fluid>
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
          This project contains the base framework that should be used within SAIT development.
          <br />
          This project contains examples for both SPA and NON-SPA examples.
        </p>
      </div>
    </div>
  </Fluid>
</template>

<script>
import PageTitleManager from '@/composables/PageTitleManager';
import Fluid from 'primevue/fluid';

export default {
  name: 'MainView',

  components: {
    Fluid
  },

  data() {
    return {
      pageTitle: 'Home'
    };
  },
  created() {
    this.pageTitleManager = new PageTitleManager(this.pageTitle);
  },
  mounted() {}
};
</script>

<!-- Add "scoped" attribute to limit CSS to this component only -->
<style scoped></style>
