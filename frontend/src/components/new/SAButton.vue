// Provides the SAButton component. // @version 2.0.0_396_4117dad_2025-05-22_09:46:19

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
    customClass: { type: [String], default: null },
    /**
     * Many more props are missing below that can be found on the
     * PrimeVue documentation page for the Button component but
     * the important ones are included below.
     */
    ariaLabel: { type: String, default: '' },
    as: { type: [String, Object], default: 'Button' },
    badge: { type: String, default: null },
    badgeSeverity: { type: String, default: null },
    buttonType: { type: String, default: 'button', validator: value => ['button', 'submit', 'reset'].includes(value) },
    customStyle: { type: String, default: '' },
    dt: { type: [String, Object], default: null },
    fieldID: { type: String, default: '' },
    fullWidth: { type: Boolean, default: false },
    hasWhiteBackground: { type: Boolean, default: false },
    icon: { type: String, default: null },
    iconClass: { type: [String, Object], default: null },
    iconPos: { type: String, default: null },
    label: { type: String, default: null },
    loading: { type: Boolean, default: false },
    loadingIcon: { type: String, default: null },
    onClick: { type: Function, default: () => {} },
    outlined: { type: Boolean, default: false },
    pt: { type: [String, Object], default: null },
    ptOptions: { type: [String, Object], default: null },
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
    :badge="badge"
    :badge-severity="badgeSeverity"
    :class="this.getClasses()"
    :dt="dt"
    :fluid="fullWidth"
    :icon="icon"
    :iconClass="iconClass"
    :iconPos="iconPos"
    :id="theFieldID"
    :label="label"
    :loading="loading"
    :loading-icon="loadingIcon"
    :outlined="outlined"
    :pt-options="ptOptions"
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
