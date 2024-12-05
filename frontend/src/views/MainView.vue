// Provides the main view for the application.
// @version 1.7.1_230_e9ed665_2024-12-05_14:36:09

<template>
  <div class="row">
    <div class="col">
      <h1>{{ pageTitle }}</h1>
    </div>
  </div>
  <div class="row">
    <div class="col">
      <h2>Example Components</h2>
    </div>
  </div>
  <div class="row">
    <div class="col-12">
      <h3>This is an example of a form that does NOT utilize the Form Component from PrimeVue</h3>
    </div>
  </div>
  <div class="row">
    <div class="col-12 col-md-6 px-0">
      <SAITForm/>
    </div>
  </div>
  <br>
  <div class="row">
    <div class="col-12">
      <h3>This is an example of a Data Table</h3>
    </div>
  </div>
  <div class="row">
    <div class="col-12">
      <SAITDataTable/>
    </div>
  </div>
  <br>
  <div class="row">
    <div class="col-12">
      <h3>This is an example of a form that uses the NEW Form Component from PrimeVue</h3>
    </div>
  </div>
  <div class="row">
    <div class="col-12 col-md-6">
      <NewPrimeVueForm/>
    </div>
  </div>
</template>

<script>
import PageTitleManager from "@/composables/PageTitleManager";
import SAITForm from "@/components/SAITForm.vue";
import NewPrimeVueForm from "@/components/NewPrimeVueForm.vue";
import SAITDataTable from "@/components/SAITDataTable.vue";

export default {
  name: 'MainView',

  components: {
    SAITDataTable,
    SAITForm,
    NewPrimeVueForm
  },

  data() {
    return {
      pageTitle: 'Home',
    }
  },
  created() {
    this.pageTitleManager = new PageTitleManager(this.pageTitle);
  },
  mounted() {
  }
}
</script>

<!-- Add "scoped" attribute to limit CSS to this component only -->
<style scoped>
</style>
