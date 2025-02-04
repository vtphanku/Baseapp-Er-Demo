// Provides the blank component view. 
// @version 1.7.2_253_36667e1_2025-02-04_16:12:35

<script>
import PageTitleManager from '@/composables/PageTitleManager.js';
import Toast from 'primevue/toast';
import InputText from 'primevue/inputtext';
import Fluid from 'primevue/fluid';
import FloatLabel from "primevue/floatlabel";
import Card from 'primevue/card';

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
    Card
  },

  /* Methods */
  methods: {
  },

  /** Watch **/
  watch: {}
}
</script>

<template>
  <Card class="p-2 p-md-4 py-5 flex justify-center">
    <template #content>
      <div class="row">
        <div class="col">
          <Fluid>
            <FloatLabel>
              <InputText id="email"
                         v-model="email"
                         placeholder="" />
              <label for="email">Email</label>
            </FloatLabel>
          </Fluid>
        </div>
      </div>
    </template>
  </Card>
  <Toast position="top-left"/>
</template>

<!-- Add "scoped" attribute to limit CSS to this component only -->
<style scoped>
</style>
