// For creating views that contain tabs. // * @version 2.2.2_558_68150e5_2025-07-30_16:18:45
<script>
import Tabs from 'primevue/tabs'

/*
Usage:

*/

export default {
  // Name of the component.
  name: 'SATabs',

  /** Setup **/
  setup() {},

  /** Created **/
  created() {
      if (this.value) this.theValue = this.value
  },

  /** Mounted **/
  mounted() {},

  /** Data **/
  data() {
    return {
      theValue: '',
    }
  },

  /* Props */
  props: {
    hasWhiteBackground: { type: Boolean, default: false },
    tabId: { type: String, default: '' },
    /**
     * The following props come directly from the Tabs component in PrimeVue.
     */
    value: { type: [null, String], default: null },
    scrollable: { type: Boolean, default: true },
    lazy: { type: Boolean, default: false },
    showNavigators: { type: Boolean, default: true },
    tabindex: { type: Number, default: 0 },
    selectOnFocus: { type: Boolean, default: false },
    dt: { type: [String, Object], default: null }, // Scoped CSS variables
    pt: { type: [null, Object], default: null },
    ptOptions: { type: [null, Object], default: null },
    unstyled: { type: Boolean, default: false } // Whether to apply default styles
  },

  /* Emits */
  emits: [],

  /* Directives */
  directives: {},

  /* Components */
  components: {
    Tabs
  },

  /* Methods */
  methods: {
    /**
     * Returns the classes for the component based on the props.
     * @returns {string} The classes to be applied to the component.
     */
    getClasses() {
      let classes = []
      if (this.hasWhiteBackground) {
        classes.push('tabs_on_white_background')
      } else {
        classes.push('tabs_on_dark_background')
      }
      return classes.join(' ')
    }
  },

  /** Watch **/
  watch: {
    /**
     * Watches for updates to the value prop.
     * @param newValue The new value.
     */
    value(newValue) {
      this.theValue = newValue
    },
  }
}
</script>

<template>
  <Tabs v-model:value="theValue"
        :scrollable="scrollable"
        :lazy="lazy"
        :show-navigators="showNavigators"
        :tabindex="tabindex"
        :select-on-focus="selectOnFocus"
        :dt="dt"
        :pt="pt"
        :ptOptions="ptOptions"
        :unstyled="unstyled"
        :class="getClasses()"
        :id="tabId"
        @update:value="this.$emit('value')">
    <slot></slot>
  </Tabs>
</template>

<style scoped>
/*noinspection CssUnusedSymbol*/
.tabs_on_white_background {
  background-color: var(--card-bg);
}
/*noinspection CssUnusedSymbol*/
.tabs_on_dark_background {
  background-color: var(--card-bg);
}
/*noinspection CssUnusedSymbol*/
:deep(.p-tablist-tab-list) {
  border-bottom: 1px solid #3f4b5b!important;
}
/*noinspection CssUnusedSymbol*/
:deep(.p-tab) {
  border: none;
}
/*noinspection CssUnusedSymbol*/
:deep(.p-tab-active) {
  border-bottom: 1px solid #fff;
}
</style>
