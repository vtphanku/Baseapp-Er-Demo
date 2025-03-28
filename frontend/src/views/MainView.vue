// Provides the main view for the application.
// @version 1.7.2_229_d1df6d5_2025-03-28_09:38:44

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
  <div class="row">
    <div class="col-12 col-md-6">
      <NewPrimeVueForm/>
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

<script>
import PageTitleManager from "@/composables/PageTitleManager";
import SAITForm from "@/components/SAITForm.vue";
import NewPrimeVueForm from "@/components/NewPrimeVueForm.vue";
import SAITDataTable from "@/components/SAITDataTable.vue";
import useVuelidate from "@vuelidate/core";
import {requiredWithFieldName} from "@/composables/ValidationHelpers.js";

export default {
  name: 'MainView',

  components: {
    SAITDataTable,
    SAITForm,
    NewPrimeVueForm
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

<!-- Add "scoped" attribute to limit CSS to this component only -->
<style scoped>
</style>
