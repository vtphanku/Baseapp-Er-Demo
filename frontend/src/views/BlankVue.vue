/**
* @version 1.3.0_151_fa028d8_2023-04-11_14:44:05
*/

<template>
  <div class="row">
    <div class="col-12">
      <h2>Blank</h2>
    </div>
  </div>

  <Dialog v-model:visible="showDialog" header="Search Results" :modal="true">

  </Dialog>

  <Toast position="top-left"/>
</template>

<script>
import PageTitleManager from "@/composables/PageTitleManager";
import Toast from "primevue/toast";
import Dialog from 'primevue/dialog';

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
  async mounted() {

  },

  /** Data **/
  data() {
    return {
      pageTitle: "Manage trainings",
      showDialog: false,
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
    Dialog
  },

  /* Methods */
  methods: {},

  /** Watch **/
  watch: {}
}
</script>

<!-- Add "scoped" attribute to limit CSS to this component only -->
<style lang="scss" scoped>

</style>

