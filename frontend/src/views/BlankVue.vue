// Provides the blank component view. // @version 2.4.0_810_ca5cc14_2025-12-19_16:04:00

<script>
import Toast from 'primevue/toast';
import SADialog from '@/components/standard/SADialog.vue';
import Fluid from 'primevue/fluid';
import PageTitle from '@/components/PageTitle.vue';

export default {
  // Name of the component.
  name: 'BlankVue',

  /** Setup **/
  setup() {},

  /** Created **/
  created() {},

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
    PageTitle,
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
    <PageTitle :pageTitle="pageTitle" />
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
