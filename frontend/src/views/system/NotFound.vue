/**
* Provides the component that will be displayed when a route is requested that does not exist.
* @author Joseph Pahl - phanku@vt.edu
* @version 0.0.0.A_001_5737dfa_2022-05-13_14:54:56
*/

<template>
  <div class="container-fluid">
    <div class="row">
      <div class="col-12">
        <H1>404 - Not Found</H1>
      </div>
    </div>
    <div class="row">
      <div class="col-8">
        <p>
          The Hokie Bird is not sure of what you are looking for but he knows it is not here.<br>
          Please check to see if this where you meant to end or if we have to task the Hokie Bird to find the page.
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
  name: 'NotFound',
  components: {
    Image
  }
}
</script>

<!-- Add "scoped" attribute to limit CSS to this component only -->
<style scoped>
</style>
