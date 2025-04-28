// Provides the SAPaginator View. // @version 2.0.0_312_785b738_2025-04-28_17:47:58

<script>
import PageTitleManager from '@/composables/PageTitleManager'
import Fluid from 'primevue/fluid'
import PVTextarea from 'primevue/textarea'
import FloatLabel from 'primevue/floatlabel'
import SAPaginator from '@/components/new/SAPaginator.vue'

export default {
  // Name of the component.
  name: 'SAPaginatorView',

  /** Setup **/
  setup() {},

  /** Created **/
  created() {
    this.pageTitleManager = new PageTitleManager(this.pageTitle)
  },

  /** Mounted **/
  async mounted() {},

  /** Data **/
  data() {
    return {
      pageTitle: 'SA Paginator View',
      code: '',
      fieldId: 'sa_paginator'
    }
  },

  /* Props */
  props: {},

  /* Emits */
  emits: [],

  /* Directives */
  directives: {},

  /* Components */
  components: {
    SAPaginator,
    Fluid,
    PVTextarea,
    FloatLabel
  },

  /* Methods */
  methods: {
    /**
     * Generates the code for the button component to display in the textarea.
     * @returns {void}
     */
    buildCode() {
      // show a button component's code with onClick event
      this.code += `\n <SAPaginator `
      this.code += `\n\t fieldID="${this.fieldId}"`
      this.code += `\n />`
    }
  },

  /** Watch **/
  watch: {}
}
</script>

<template>
  <Fluid>
    <div class="row">
      <div class="col-12 mt-2">
        <h2>Toast component</h2>
      </div>
    </div>
    <div class="row mt-4">
      <div class="col-12 white-background p-4">
        <div class="row mt-4 mb-4">
          <div class="col-12">
            <SAPaginator :totalRecords="40"
                         :rows="5"
                         :page-link-size="3"
                         :template="{
                            '640px': 'PrevPageLink PageLinks NextPageLink RowsPerPageDropdown JumpToPageInput',
                            '960px': 'FirstPageLink PrevPageLink PageLinks NextPageLink LastPageLink RowsPerPageDropdown JumpToPageInput',
                            '1300px': 'FirstPageLink PrevPageLink PageLinks NextPageLink LastPageLink RowsPerPageDropdown JumpToPageInput',
                            'default': 'FirstPageLink PrevPageLink PageLinks NextPageLink LastPageLink RowsPerPageDropdown JumpToPageInput'
                          }"
                         :rows-per-page-options="[5, 10, 20]"

            />
          </div>
        </div>
      </div>
    </div>
    <div class="row mt-4">
      <div class="col-12 dark-background p-4">
        <div class="row mt-4 mb-4">
          <div class="col-12">
            <SAPaginator :totalRecords="10" :rows="2" />
          </div>
        </div>
      </div>
    </div>
    <div class="row mt-4">
      <div class="col-12">
        <h2>Usage</h2>
      </div>
    </div>
    <div class="row">
      <div class="col-12 pt-4 pb-4">
        <FloatLabel>
          <PVTextarea v-model="code" id="code_output" rows="10" cols="30" />
          <label for="code_output">Code Output</label>
        </FloatLabel>
      </div>
    </div>
  </Fluid>
  <Toast position="top-left" />
</template>

<!-- Add "scoped" attribute to limit CSS to this component only -->
<style scoped>
.white-background {
  background-color: white;
  box-shadow: 0 0 4px 3px rgba(0, 0, 0, 0.1);
}

.dark-background {
  background-color: var(--card-bg);
}

textarea {
  min-height: 400px;
}
</style>
