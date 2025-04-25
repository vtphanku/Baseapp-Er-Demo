// Provides the SAButton component. // @version 2.0.0_305_18707b6_2025-04-25_15:47:11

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
    ariaLabel: { type: String, default: '' },
    buttonType: { type: String, default: 'button', validator: value => ['button', 'submit', 'reset'].includes(value) },
    fieldID: { type: String, default: '' },
    fullWidth: { type: Boolean, default: false },
    hasWhiteBackground: { type: Boolean, default: false },
    onClick: { type: Function, default: () => {} },
    severity: { type: String, default: 'primary' },
    text: { type: String, default: 'Button' },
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
    :aria-label="ariaLabel ? ariaLabel : text"
    :class="this.getClasses()"
    :id="theFieldID"
    :label="text"
    :severity="severity"
    :type="buttonType"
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
