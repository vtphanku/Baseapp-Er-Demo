// Provides an example of how to handle forms within Vue. // @version 2.4.0_816_f06e43c_2025-12-19_16:19:39

<script>
// @see https://www.primefaces.org/primevue/tooltip
import SAButton from '@/components/standard/SAButton.vue';
import PageTitle from '@/components/PageTitle.vue';

export default {
  // Name of the component.
  name: 'StepTwo',

  emits: ['nextPage', 'previousPage'],

  // Registering the other components used in this component.
  components: {PageTitle, SAButton},

  /*
   * Registers any Vue directives needed.
   */
  directives: {},

  setup() {},

  created() {},

  // Mounting actions.
  mounted() {},

  // Setting up data points for this component.
  data() {
    return {
      pageTitle: 'Step One',
      // Determines if the loading overlay is showing.
      isLoading: false
    };
  },

  // Methods available in this component.
  methods: {
    nextPage() {
      this.$emit('nextPage');
    },
    previousPage() {
      this.$emit('previousPage');
    }
  },
  watch: {}
};
</script>

<template>
  <section class="container-fluid">
    <PageTitle :pageTitle="pageTitle" />
    <div class="row">
      <div class="col-12">
        <SAButton
          label="Previous Page"
          fieldID="previousPage"
          buttonType="button"
          severity="primary"
          :fullWidth="false"
          :hasWhiteBackground="false"
          @click="previousPage"
          icon="pi pi-send"
          iconPos="left"
          customStyle="" />
      </div>
    </div>
    <div class="row">
      <div class="col-12">
        <SAButton
          label="Next Page"
          fieldID="nextPage"
          buttonType="button"
          severity="primary"
          :fullWidth="false"
          :hasWhiteBackground="false"
          @click="nextPage"
          icon="pi pi-send"
          iconPos="left"
          customStyle="" />
      </div>
    </div>
  </section>
</template>

<!-- Add "scoped" attribute to limit CSS to this component only -->
<style scoped>
.max-width {
  width: 100%;
  height: 300px;
}
</style>
