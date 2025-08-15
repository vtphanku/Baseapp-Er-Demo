// Provides an example of how to handle forms within Vue. // @version 2.3.1_614_5ab2826_2025-08-15_16:00:24

<script>
// @see https://www.primefaces.org/primevue/tooltip
import PageTitleManager from '@/composables/PageTitleManager'
import SAButton from '@/components/standard/SAButton.vue'

export default {
  // Name of the component.
  name: 'StepTwo',

  emits: ['nextPage', 'previousPage'],

  // Registering the other components used in this component.
  components: {SAButton},

  /*
   * Registers any Vue directives needed.
   */
  directives: {},

  setup() {},

  created() {
    this.pageTitleManager = new PageTitleManager(this.pageTitle)
  },

  // Mounting actions.
  mounted() {},

  // Setting up data points for this component.
  data() {
    return {
      pageTitle: 'Step One',
      // Determines if the loading overlay is showing.
      isLoading: false
    }
  },

  // Methods available in this component.
  methods: {
    nextPage() {
      this.$emit('nextPage')
    },
    previousPage() {
      this.$emit('previousPage')
    }
  },
  watch: {}
}
</script>

<template>
  <section class="container-fluid">
    <div class="row">
      <div class="col-12">
        <h2>Step Two</h2>
      </div>
    </div>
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
          customStyle=""
        />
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
