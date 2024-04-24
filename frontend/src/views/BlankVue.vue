// Provides the blank component view.
// @version 1.5.2_194_522564f_2024-04-24_11:58:18

<script>
import PageTitleManager from '@/composables/PageTitleManager';
import Toast from 'primevue/toast';
import PVDialog from 'primevue/dialog';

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
    Toast,
    PVDialog
  },

  /* Methods */
  methods: {},

  /** Watch **/
  watch: {}
}
</script>

<template>
  <div class="container-fluid">
    <div class="row">
      <div class="col-12 mt-2">
        <h2>Blank</h2>
      </div>
    </div>
  </div>

  <PVDialog v-model:visible="showDialog" header="Search Results" :modal="true"> </PVDialog>

  <Toast position="top-left" />
</template>

<!-- Add "scoped" attribute to limit CSS to this component only -->
<style scoped>
</style>
