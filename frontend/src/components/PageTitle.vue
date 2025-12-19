// Provides the PageTitle component. // @version 2.4.0_809_686a9a1_2025-12-19_15:59:00

<script>
import PageTitleManager from '@/composables/PageTitleManager.js';

export default {
  name: 'PageTitle',

  components: {},

  props: {
    pageTitle: {
      type: String,
      required: true
    }
  },

  data() {
    return {};
  },
  /**
   * Code placed in this method will be automatically executed upon the component being mounted in the DOM.
   */
  async mounted() {},
  /**
   * Set up method.
   */
  setup() {},
  /**
   * Created method.
   */
  created() {
    this.pageTitleManager = new PageTitleManager(this.pageTitle);
  },
  methods: {},
  /* Computed properties for this component. */
  computed: {}
};
</script>
<template>
  <div class="row">
    <div class="col-12">
      <h1>{{ pageTitle }}</h1>
    </div>
  </div>
</template>
<!-- Add "scoped" attribute to limit CSS to this component only -->
<style scoped></style>
