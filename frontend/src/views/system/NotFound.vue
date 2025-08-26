// Provides the component that will be displayed when a route is requested that does not exist. // @version 2.3.1_657_23a89a6_2025-08-26_10:43:20
2.3.1_609_c84acd5_2025-08-15_15:11:43 1.7.2_231_ceddecf_2025-06-03_11:05:59

<template>
  <Fluid>
    <div class="row">
      <div class="col-12">
        <H1>404 - Not Found</H1>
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

<script>
import PVImage from 'primevue/image';
import Fluid from 'primevue/fluid';

export default {
  name: 'NotFound',
  components: {
    PVImage,
    Fluid
  }
};
</script>

<!-- Add "scoped" attribute to limit CSS to this component only -->
<style scoped></style>
