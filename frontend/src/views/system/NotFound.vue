// Provides the component that will be displayed when a route is requested that does not exist. // @version 2.4.0_857_f2ce55a_2026-02-05_12:53:25
2.4.0_810_ca5cc14_2025-12-19_16:04:00
<script>
import PVImage from 'primevue/image';
import Fluid from 'primevue/fluid';

export default {
  name: 'NotFound',
  data() {
    return {
      pageTitle: '404 - Not Found'
    };
  },
  components: {
    PVImage,
    Fluid
  }
};
</script>
<template>
  <Fluid>
    <div class="row">
      <div class="col-12">
        <h1>{{ pageTitle }}</h1>
      </div>
    </div>
    <div class="row">
      <div class="col-8">
        <p>
          The Hokie Bird is not sure of what you are looking for but he knows it is not here.<br />
          Please check to see if this where you meant to end or if we have to task the Hokie Bird to find the page.
        </p>
      </div>
      <div class="col-4">
        <PVImage
          src="assets/HokieBird.gif"
          alt="Hokie Bird" />
      </div>
    </div>
  </Fluid>
</template>

<!-- Add "scoped" attribute to limit CSS to this component only -->
<style scoped></style>
