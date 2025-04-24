// Provides the SAButton component. // @version 2.0.0_303_a1fac3c_2025-04-24_14:54:32

<script>
import PVButton from 'primevue/button'
import { getUID } from '@/composables/CI4Converters.js'

/*
Usage:

-- On dark background
<SAButton  type="button"
           severity="primary"
           :fullWidth="false"
           :hasWhiteBackground="false"
           :onClick="console.log('Button clicked!')" />

-- On white background
<SAButton  type="button"
           severity="primary"
           :fullWidth="false"
           :hasWhiteBackground="true"
           :onClick="console.log('Button clicked!')" />
*/


export default {
  // Name of the component.
  name: 'SAButton',

  /** Setup **/
  setup() {},

  /** Created **/
  created() {
    this.theFieldID = this.fieldID ? this.fieldID : getUID()
  },

  /** Mounted **/
  mounted() {},

  /** Data **/
  data() {
    return {
      theFieldID: '',
    }
  },

  /* Props */
  props: {
    fieldID: { type: String, default: '' },
    text: { type: String, default: 'Button' },
    severity: { type: String, default: 'primary' },
    buttonType: { type: String, default: 'button', validator: value => ['button', 'submit', 'reset'].includes(value) },
    fullWidth: { type: Boolean, default: false },
    ariaLabel: { type: String, default: '' },
    hasWhiteBackground: { type: Boolean, default: false },
    onClick: { type: Function, default: () => {} }
  },

  /* Emits */
  emits: ['click'],

  /* Directives */
  directives: {},

  /* Components */
  components: {
    PVButton
  },

  /* Methods */
  methods: {
    /**
     * Returns the classes for the button.
     * @returns {string}
     */
    getClasses() {
      let classes = '';
      if (!this.fullWidth) classes += ' sa-btn-width';
      if (this.hasWhiteBackground) {
        classes += ' sa-btn-white';
      } else {
        classes += ' sa-btn-dark';
      }
      return classes.trim(); // Ensure no leading/trailing spaces
    }
  },

  /** Watch **/
  watch: {}
}
</script>

<template>
  <PVButton
    :class="this.getClasses()"
    :id="theFieldID"
    :label="text"
    :severity="severity"
    :type="buttonType"
    :aria-label="ariaLabel ? ariaLabel : text"
    @click="onClick"
  />
</template>

<!-- Add "scoped" attribute to limit CSS to this component only -->
<style scoped>
/*noinspection CssUnusedSymbol*/
.sa-btn-width {
  width: 100%;
  max-width: 300px;
}

/*noinspection CssUnusedSymbol*/
.sa-btn-dark {
  outline-color: var(--vt-white);
}

/*noinspection CssUnusedSymbol*/
.sa-btn-white {
  outline-color: var(--vt-impactOrange-9s)!important;
}
</style>
