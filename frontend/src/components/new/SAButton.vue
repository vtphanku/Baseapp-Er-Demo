// Provides the SAButton component. // @version 2.0.0_286_01353db_2025-04-15_10:09:44

<script>
import PVButton from 'primevue/button'
import { getUID } from '@/composables/CI4Converters.js'

/*
Usage:

-- On dark background
<SAButton  type="button"
           severity="primary"
           :fullWidth="false"
           :onWhiteBackground="false"
           :onClick="console.log('Button clicked!')" />

-- On white background
<SAButton  type="button"
           severity="primary"
           :fullWidth="false"
           :onWhiteBackground="true"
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
    if (this.text) this.theText = this.text
    if (this.severity) this.theSeverity = this.severity
    if (this.buttonType) this.theButtonType = this.buttonType
    if (this.fullWidth) this.theFullWidth = this.fullWidth
    if (this.onWhiteBackground) this.theOnWhiteBackground = this.onWhiteBackground
  },

  /** Mounted **/
  mounted() {},

  /** Data **/
  data() {
    return {
      theFieldID: '',
      theText: 'Button',
      theSeverity: 'primary',
      theButtonType: 'button',
      theFullWidth: false,
      theOnWhiteBackground: false
    }
  },

  /* Props */
  props: {
    fieldID: {
      type: String,
      default: ''
    },
    text: {
      type: String,
      default: 'Button'
    },
    severity: {
      type: String,
      default: 'primary'
    },
    buttonType: {
      type: String,
      default: 'button'
    },
    fullWidth: {
      type: Boolean,
      default: false
    },
    onWhiteBackground: {
      type: Boolean,
      default: false
    },
    onClick: {
      type: Function,
      default: () => {}
    }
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
      if (!this.theFullWidth) classes += ' sa-btn-width';
      if (this.theOnWhiteBackground) {
        classes += ' sa-btn-white';
      } else {
        classes += ' sa-btn-dark';
      }
      console.log(`Classes: ${classes}`);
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
    :label="theText"
    :severity="theSeverity"
    :type="theButtonType"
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
