// Provides help text that goes along with input fields and labels. // * @version 2.3.1_802_f1ed596_2025-12-09_13:03:15
<script>
/*
Usage:

<SAHelpText :hasWhiteBackground="false"
            helpText="This is a help text for the field." />
*/

export default {
  // Name of the component.
  name: 'SAHelpText',

  /** Setup **/
  setup() {},

  /** Created **/
  created() {},

  /** Mounted **/
  mounted() {},

  /** Data **/
  data() {
    return {};
  },

  /* Props */
  props: {
    hasWhiteBackground: {type: Boolean, default: false},
    helpText: {type: String, default: ''},
    customStyle: {type: String, default: ''}
  },

  /* Emits */
  emits: [],

  /* Directives */
  directives: {},

  /* Components */
  components: {},

  /* Methods */
  methods: {
    /**
     * Returns the classes for the Help Text.
     * @returns {string}
     */
    getClasses() {
      let classes = 'd-block sa-help-text';
      if (this.hasWhiteBackground) {
        classes += ' text-dark';
      } else {
        classes += ' text-white';
      }
      return classes;
    }
  },

  /** Watch **/
  watch: {}
};
</script>

<template>
  <span
    :class="this.getClasses()"
    :style="customStyle">
    {{ helpText }}
  </span>
</template>

<style scoped>
/*noinspection CssUnusedSymbol*/
.sa-help-text {
  font-style: italic;
}
</style>
