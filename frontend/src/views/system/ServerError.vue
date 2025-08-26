// Provides the component that will be displayed when the server throws a 500. // @version 2.3.1_656_cb61590_2025-08-26_10:42:04
2.3.1_612_8554acc_2025-08-15_15:43:21 1.7.2_231_ceddecf_2025-06-03_11:05:59

<template>
  <Fluid>
    <div class="row">
      <div class="col-12">
        <H1>500 - Server Error</H1>
      </div>
    </div>
    <div class="row">
      <div class="col-8">
        <p>
          The Hokie Bird broke something.<br />
          Please check back later.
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
  name: 'ServerError',
  components: {
    PVImage,
    Fluid
  }
};
</script>

<!-- Add "scoped" attribute to limit CSS to this component only -->
<style scoped></style>
