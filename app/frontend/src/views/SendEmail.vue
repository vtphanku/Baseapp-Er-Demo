/**
* Provides the send email interface.
* @author Joseph Pahl - phanku@vt.edu
* @version 0.0.0.A_001_5737dfa_2022-05-13_14:54:56
*/

<template>
  <div class="container-fluid">
    <div class="row">
      <div class="col">
        <h1>Send Email</h1>
      </div>
    </div>
  </div>
</template>

<script>
import PageTitleManager from "@/composables/PageTitleManager";

export default {
  name: 'SendEmail',
  data() {
    return {
      pageTitle: 'Send Email'
    }
  },
  created() {
    this.pageTitleManager = new PageTitleManager(this.pageTitle);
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
