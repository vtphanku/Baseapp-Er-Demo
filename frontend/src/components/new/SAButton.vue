// Provides the blank component view. // @version 2.0.0_281_2206714_2025-04-11_16:00:43

<script>
import PVButton from 'primevue/button'
import { getUID } from '@/composables/CI4Converters.js'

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
    if (this.onDarkBackground) this.theOnDarkBackground = this.onDarkBackground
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
      theOnDarkBackground: false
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
    onDarkBackground: {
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
      if (this.theOnDarkBackground) classes += ' sa-btn-dark';
      return classes;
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
</style>
