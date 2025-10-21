// Provides help text that goes along with input fields and labels. // * @version 2.3.1_659_5ac6648_2025-08-26_16:17:45
<script>
/*
Usage:

-- On dark background
<SAHelpText :hasWhiteBackground="false" helpText="This is a help text for the field." />

-- On white background
<SAHelpText :hasWhiteBackground="true" helpText="This is a help text for the field." />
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
