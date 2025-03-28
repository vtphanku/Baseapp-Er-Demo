// Provides the component that will be displayed when the server throws a 500.
// @version 1.7.2_229_d1df6d5_2025-03-28_09:38:44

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
          The Hokie Bird broke something.<br>
          Please check back later.
        </p>
      </div>
      <div class="col-4">
        <PVImage src="assets/HokieBird.gif" alt="Hokie Bird"/>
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
}
</script>

<!-- Add "scoped" attribute to limit CSS to this component only -->
<style scoped>
</style>
