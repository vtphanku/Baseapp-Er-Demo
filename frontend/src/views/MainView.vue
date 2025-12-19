// Provides the main view for the application. 
// @version 2.4.0_810_ca5cc14_2025-12-19_16:04:00
<script>
import Fluid from 'primevue/fluid';
import PageTitle from '@/components/PageTitle.vue';

export default {
  name: 'MainView',

  components: {
    PageTitle,
    Fluid
  },

  data() {
    return {
      pageTitle: 'Home'
    };
  },
  created() {},
  mounted() {}
};
</script>
<template>
  <Fluid>
    <PageTitle :pageTitle="pageTitle" />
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

<!-- Add "scoped" attribute to limit CSS to this component only -->
<style scoped></style>
