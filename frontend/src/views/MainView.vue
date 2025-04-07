// Provides the main view for the application.
// @version 1.7.2_274_ccaa852_2025-04-07_14:46:44
<script>
import PageTitleManager from "@/composables/PageTitleManager";
import SAITForm from "@/components/SAITForm.vue";
import SAITDataTable from "@/components/SAITDataTable.vue";
import useVuelidate from "@vuelidate/core";
import {requiredWithFieldName} from "@/composables/ValidationHelpers.js";
import PVButton from "primevue/button"

export default {
  name: 'MainView',

  components: {
    SAITDataTable,
    SAITForm,
    PVButton
  },

  setup(){
    // Informing Vue that vuelidate is going to be used.
    return {v$: useVuelidate()}
  },

  // Configurations for Vuelidate.
  // @see https://vuelidate-next.netlify.app/guide.html#lazy-validations
  validationConfig: {
    $autoDirty: true
    // $lazy: true
  },

  /**
   * Provides the validation rules for Vuelidate for the create user form.
   */
  validations() {
    // @see https://vuelidate-next.netlify.app/
    // Returning the validation rules for Vuelidate
    return {
      newUser: {
        username: requiredWithFieldName('Username'),
        password: requiredWithFieldName('Password')
      }
    }
  },

  data() {
    return {
      pageTitle: 'Home',
      username: '',
      password: '',
    }
  },
  created() {
    this.pageTitleManager = new PageTitleManager(this.pageTitle);
  },
  mounted() {
    // Check permissions here.
  }
}
</script>
<template>
  <div class="row">
    <div class="col">
      <h1>{{ pageTitle }}</h1>
    </div>
  </div>
  <div class="row">
    <div class="col-6">
      <PVButton class="btn btn-primary" label="Primary color" />
    </div>
    <div class="col-6">
      <PVButton severity="secondary" label="Secondary color" />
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
    <div class="col-12">
      <SAITForm/>
    </div>
  </div>
  <br>
  <div class="row">
    <div class="col-12">
      <h3>This is an example of a form that uses the NEW Form Component from PrimeVue</h3>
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
</template>

<!-- Add "scoped" attribute to limit CSS to this component only -->
<style scoped>
</style>
