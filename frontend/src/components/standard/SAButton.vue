// Provides the SAButton component. // @version 2.2.2_529_566d239_2025-06-25_14:35:33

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
    /**
     * The props below are used for error messages and labels mainly
     * but also for styling outlines and float labels on both white
     * and dark background. Included any other custom properties.
     */
    errorMessage: { type: String, default: 'An error occurred' },
    fieldID: { type: String, default: '' },
    hasError: { type: Boolean, default: false },
    hasWhiteBackground: { type: Boolean, default: false },
    label: { type: String, default: '' },
    customClass: { type: [String], default: null },
    /**
     * The following props come directly from the Button component in PrimeVue.
     * Many more props are missing below that can be found on the
     * PrimeVue documentation page for the Button component but
     * the important ones are included below.
     */
    ariaLabel: { type: String, default: '' },
    as: { type: [String, Object], default: PVButton },
    asChild: { type: Boolean, default: false }, // to allow link button as child element. See PrimeVue docs.
    autofocus: { type: [Boolean, null], default: null },
    badge: { type: String, default: null },
    badgeSeverity: { type: String, default: null },
    buttonType: { type: String, default: 'button', validator: value => ['button', 'submit', 'reset'].includes(value) },
    customStyle: { type: String, default: '' },
    disabled: { type: [Boolean, null], default: null },
    dt: { type: [String, Object], default: null },
    fullWidth: { type: Boolean, default: false },
    icon: { type: String, default: null },
    iconClass: { type: [String, Object], default: null },
    iconPos: { type: String, default: "left" },
    loading: { type: Boolean, default: false },
    loadingIcon: { type: String, default: null },
    name: { type: [String, null], default: null },
    onClick: { type: Function, default: () => {} },
    outlined: { type: Boolean, default: false },
    pt: { type: [String, Object], default: null },
    ptOptions: { type: Object, default: null },
    raised: { type: Boolean, default: false },
    rounded: { type: Boolean, default: false },
    severity: { type: String, default: 'primary' },
    text: { type: Boolean, default: false },
    variant: { type: String }, // can be outlined, text, or link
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
      if (this.customClass) classes += ` ${this.customClass}`;
      return classes.trim(); // Ensure no leading/trailing spaces
    }
  },

  /** Watch **/
  watch: {}
}
</script>

<template>
  <PVButton
    :aria-label="ariaLabel ? ariaLabel : label"
    :as="as"
    :asChild="asChild"
    :autofocus="autofocus"
    :badge="badge"
    :badge-severity="badgeSeverity"
    :class="this.getClasses()"
    :disabled="disabled"
    :dt="dt"
    :fluid="fullWidth"
    :icon="icon"
    :iconClass="iconClass"
    :iconPos="iconPos"
    :id="theFieldID"
    :label="label"
    :loading="loading"
    :loadingIcon="loadingIcon"
    :name="name"
    :outlined="outlined"
    :ptOptions="ptOptions"
    :pt="pt"
    :raised="raised"
    :rounded="rounded"
    :severity="severity"
    :style="customStyle"
    :text="text"
    :type="buttonType"
    :variant="variant"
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
