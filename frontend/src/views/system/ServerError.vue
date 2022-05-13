/**
* Provides the component that will be displayed when the server throws a 500.
* @author Joseph Pahl - phanku@vt.edu
* @version 0.0.0.A_001_5737dfa_2022-05-13_14:54:56
*/

<template>
  <div class="container-fluid">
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
        <Image src="assets/HokieBird.gif" alt="Hokie Bird"/>
      </div>
    </div>
  </div>
</template>

<script>
import Image from 'primevue/image';

export default {
  name: 'ServerError',
  components: {
    Image
  }
}
</script>

<!-- Add "scoped" attribute to limit CSS to this component only -->
<style scoped>
</style>
