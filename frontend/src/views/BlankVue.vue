/**
* @author Joseph Pahl - phanku@vt.edu
* @version 1.0.1_098_2ca01a2_2022-10-21_13:19:33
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
// @see https://www.primefaces.org/primevue/tooltip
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
  props: [],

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

@import "../assets/scss/hr";

h1, h2 {
  @extend %hr_bottom_1_black;
  margin-bottom: 10px;
}

</style>

