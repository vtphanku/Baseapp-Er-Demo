// Provides help text that goes along with input fields and labels. // * @version 2.1.1_461_f0dcda7_2025-06-03_16:58:44
<script>

/*
Usage:

-- On dark background
<SAHelpText :hasWhiteBackground="false" helpText="This is a help text for the field." />

-- On white background
<SAHelpText :hasWhiteBackground="false" helpText="This is a help text for the field." />
*/

export default {
  // Name of the component.
  name: 'SAHelpText',

  /** Setup **/
  setup() {},

  /** Created **/
  created() {
  },

  /** Mounted **/
  mounted() {},

  /** Data **/
  data() {
    return {
    }
  },

  /* Props */
  props: {
    hasWhiteBackground: { type: Boolean, default: false },
    helpText: { type: String, default: '' },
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
      let classes = 'd-block'
      if (this.hasWhiteBackground) {
        classes += ' text-dark'
      } else {
        classes += ' text-white'
      }
      return classes
    },
  },

  /** Watch **/
  watch: {
  }
}
</script>

<template>
	  <span :class="this.getClasses()">{{ helpText }}</span>
</template>

<style scoped>
</style>
