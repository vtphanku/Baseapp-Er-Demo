/**
* Provides an example of how to handle forms within Vue.
* @author Joseph Pahl - phanku@vt.edu
* @version 1.0.1_092_3bf93c5_2022-10-18_12:27:54
*/

<template>
  <section class="container-fluid">
    <div class="row">
      <div class="col-12">
        <h2>Blank Vue</h2>
      </div>
    </div>
  </section>
</template>

<script>

// @see https://www.primefaces.org/primevue/tooltip
import PageTitleManager from "@/composables/PageTitleManager";

export default {
  // Name of the component.
  name: 'BlankVue',

  setup() {
  },

  created() {
    this.pageTitleManager = new PageTitleManager(this.pageTitle);
  },

  // Mounting actions.
  mounted() {
  },

  // Setting up data points for this component.
  data() {
    return {
      pageTitle: "Blank Vue",
      // Determines if the loading overlay is showing.
      isLoading: false,
    };
  },

  emits: {},
  /*
   * Registers any Vue directives needed.
   */
  directives: {},
  // Registering the other components used in this component.
  components: {},
  // Methods available in this component.
  methods: {},
  watch: {}
}
</script>

<!-- Add "scoped" attribute to limit CSS to this component only -->
<style lang="scss" scoped>

@import "../assets/scss/hr";

h1 {
  @extend %hr_bottom_1_black;
  margin-bottom: 10px;
}

.max-width {
  width: 100%;
  height: 300px;
}
</style>
