// Provides the component that will be displayed when the server throws a 500. // @version 2.4.0_857_f2ce55a_2026-02-05_12:53:25
2.4.0_816_f06e43c_2025-12-19_16:19:39 2.3.1_612_8554acc_2025-08-15_15:43:21 1.7.2_231_ceddecf_2025-06-03_11:05:59
<script>
import PVImage from 'primevue/image';
import Fluid from 'primevue/fluid';

export default {
  name: 'ServerError',
  components: {
    PVImage,
    Fluid
  },
  data() {
    return {
      pageTitle: '500 - Server Error'
    };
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
<!-- Add "scoped" attribute to limit CSS to this component only -->
<style scoped></style>
