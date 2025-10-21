// Provides the blank component view. // @version 2.3.1_618_ff10edc_2025-08-19_15:05:14

<script>
import PageTitleManager from '@/composables/PageTitleManager';
import Toast from 'primevue/toast';
import PVDialog from 'primevue/dialog';
import Fluid from 'primevue/fluid';

export default {
  // Name of the component.
  name: 'BlankVue',

  /** Setup **/
  setup() {},

  /** Created **/
  created() {
    this.pageTitleManager = new PageTitleManager(this.pageTitle);
  },

  /** Mounted **/
  async mounted() {},

  /** Data **/
  data() {
    return {
      pageTitle: 'Blank',
      showDialog: false
    };
  },

  /* Props */
  props: {},

  /* Emits */
  emits: [],

  /* Directives */
  directives: {},

  /* Components */
  components: {
    Toast,
    PVDialog,
    Fluid
  },

  /* Methods */
  methods: {},

  /** Watch **/
  watch: {}
};
</script>

<template>
  <Fluid>
    <div class="row">
      <div class="col-12 mt-2">
        <h2>Blank</h2>
      </div>
    </div>
  </Fluid>

  <PVDialog
    v-model:visible="showDialog"
    header="Search Results"
    :modal="true">
  </PVDialog>

  <Toast position="top-left" />
</template>

<!-- Add "scoped" attribute to limit CSS to this component only -->
<style scoped></style>
