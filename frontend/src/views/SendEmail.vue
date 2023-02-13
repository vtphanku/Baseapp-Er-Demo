/**
* Provides the send email interface.
* @version 1.2.0_133_aed364f_2023-02-13_15:25:20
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
