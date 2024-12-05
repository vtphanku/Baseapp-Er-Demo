// Provides the blank component view.
// @version 1.7.1_229_c0bd96a_2024-12-05_14:21:32

<script>
import PageTitleManager from '@/composables/PageTitleManager.js';
import Toast from 'primevue/toast';
import InputText from 'primevue/inputtext';
import Fluid from 'primevue/fluid';
import FloatLabel from "primevue/floatlabel";

export default {
  // Name of the component.
  name: 'FormExample',

  /** Setup **/
  setup() {
  },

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
      pageTitle: 'Form Example',
      showDialog: false,
      email: '',
      password: ''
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
    Fluid,
    InputText,
    FloatLabel,
  },

  /* Methods */
  methods: {
  },

  /** Watch **/
  watch: {}
}
</script>

<template>
  <div class="card p-2 p-md-4 py-5 flex justify-center">
    <div class="row">
      <div class="col">
        <Fluid>
          <FloatLabel>
            <InputText id="email"
                       v-model="email"
                       placeholder="Email"/>
            <label for="email">Email</label>
          </FloatLabel>
        </Fluid>
      </div>
    </div>
  </div>
  <Toast position="top-left"/>
</template>

<!-- Add "scoped" attribute to limit CSS to this component only -->
<style scoped>
</style>
