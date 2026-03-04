// Provides the CodeOutputSection component. // @version 2.4.0_869_fc319e0_2026-03-04_10:45:22

<script>
import SAButton from '@/components/standard/SAButton.vue';
import SATextarea from '@/components/standard/SATextarea.vue';

export default {
  // Name of the component.
  name: 'CodeOutputSection',

  /** Setup **/
  setup() {},

  /** Created **/
  created() {},

  /** Mounted **/
  async mounted() {},

  /** Data **/
  data() {},

  /* Props */
  props: {
    /**
     * The code prop is used to pass the code output to the textarea.
     */
    code: {type: String, default: ''}
  },

  /* Emits */
  emits: ['click'],

  /* Directives */
  directives: {},

  /* Components */
  components: {
    SATextarea,
    SAButton
  },

  /* Methods */
  methods: {
    /**
     * This method is called when the button is clicked.
     * It emits a 'click' event to the parent component.
     */
    handleClick(event) {
      this.$emit('click', event);
    }
  },

  /** Watch **/
  watch: {}
};
</script>

<template>
  <div class="row mt-4">
    <div class="col-12">
      <h2>Usage</h2>
    </div>
  </div>
  <div class="row">
    <div class="col-12 pt-4 pb-4">
      <SATextarea
        :modelValue="code"
        label="Code Output"
        fieldID="code_output"
        :hasWhiteBackground="true"
        ariaLabel="Code Output" />
    </div>
  </div>
  <div class="row">
    <div class="col">
      <SAButton
        label="Copy Code"
        fieldID="copy-code-button"
        buttonType="button"
        severity="secondary"
        :fullWidth="false"
        :hasWhiteBackground="true"
        :onClick="handleClick" />
    </div>
  </div>
</template>

<!-- Add "scoped" attribute to limit CSS to this component only -->
<style scoped></style>
