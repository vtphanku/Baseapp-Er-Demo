// Provides the blank component view. // @version 2.4.0_857_f2ce55a_2026-02-05_12:53:25

<script>
import Toast from 'primevue/toast';
import SADialog from '@/components/standard/SADialog.vue';
import Fluid from 'primevue/fluid';
import PageTitleManager from '@/composables/PageTitleManager.js';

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
    SADialog,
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
      <div class="col-12">
        <h1>{{ pageTitle }}</h1>
      </div>
    </div>
  </Fluid>

  <SADialog
    :visible="showDialog"
    @update:visible="showDialog"
    header="Search Results"
    :modal="true">
  </SADialog>

  <Toast position="top-left" />
</template>

<!-- Add "scoped" attribute to limit CSS to this component only -->
<style scoped></style>
