// Provides tabs for use with TabViews. // * @version 2.0.0_366_fcd9303_2025-05-14_09:41:02
<script>
import { getUID } from '@/composables/CI4Converters.js'
import Tabs from 'primevue/tabs'
import TabList from 'primevue/tablist'
import Tab from 'primevue/tab'
import TabPanels from 'primevue/tabpanels'
import TabPanel from 'primevue/tabpanel'

/*
Usage:

*/

export default {
  // Name of the component.
  name: 'SATabs',

  /** Setup **/
  setup() {},

  /** Created **/
  created() {},

  /** Mounted **/
  mounted() {},

  /** Data **/
  data() {
    return {
      theFieldID: ''
    }
  },

  /* Props */
  props: {
    /**
     * The following props come directly from the Tabs component in PrimeVue.
     */
    value: { type: [null, String,Number], default: null },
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
    Tabs,
    TabList,
    Tab,
    TabPanels,
    TabPanel
  },

  /* Methods */
  methods: {
  },

  /** Watch **/
  watch: {}
}
</script>

<template>
  <Tabs :scrollable="scrollable"
        :lazy="lazy"
        :show-navigators="showNavigators"
        :tabindex="tabindex"
        :select-on-focus="selectOnFocus"
        :dt="dt"
        :pt="pt"
        :pt-options="ptOptions"
        :unstyled="unstyled"
        @update:value="this.$emit('value')">
    <slot></slot>
  </Tabs>
</template>

<style scoped>
/*noinspection CssUnusedSymbol*/
.min_width {
  min-width: max(300px, 100%);
}

/*noinspection CssUnusedSymbol*/
.max_width {
  width: 100%;
}

.floatlabel_white_background.p-floatlabel .p-multiselect ~ label {
  color: #fff;
}

/*noinspection CssUnusedSymbol*/
.floatlabel_white_background.p-floatlabel .p-multiselect.p-inputwrapper-filled ~ label,
.floatlabel_white_background.p-floatlabel .p-multiselect.p-inputwrapper-focus ~ label,
.floatlabel_white_background.p-floatlabel .p-multiselect.p-inputwrapper-filled.p-invalid ~ label,
.floatlabel_white_background.p-floatlabel .p-multiselect.p-inputwrapper-focus.p-invalid ~ label,
.floatlabel_white_background.p-floatlabel
  .p-multiselect.p-inputwrapper-filled:has(.p-invalid)
  ~ label,
.floatlabel_white_background.p-floatlabel
  .p-multiselect.p-inputwrapper-focus:has(.p-invalid)
  ~ label {
  color: #000;
  top: -1.6em;
}

/*noinspection CssUnusedSymbol*/
.floatlabel_white_background.p-floatlabel
  .p-multiselect.p-invalid:not(.p-inputwrapper-filled)
  ~ label {
  top: 1.4em;
}

/*noinspection CssUnusedSymbol*/
.floatlabel_white_background.p-floatlabel
  .p-multiselect-open.p-invalid:not(.p-inputwrapper-filled)
  ~ label,
.floatlabel_white_background.p-floatlabel
  .p-multiselect-open.p-invalid:not(.p-inputwrapper-focus)
  ~ label {
  top: 0.9em !important;
  color: #fff !important;
}

/*noinspection CssUnusedSymbol*/
.floatlabel_dark_background.p-floatlabel .p-multiselect ~ label {
  color: #fff !important;
}

/*noinspection CssUnusedSymbol*/
.floatlabel_dark_background.p-floatlabel .p-multiselect.p-inputwrapper-filled ~ label,
.floatlabel_dark_background.p-floatlabel .p-multiselect.p-inputwrapper-focus ~ label,
.floatlabel_dark_background.p-floatlabel .p-multiselect.p-inputwrapper-filled.p-invalid ~ label,
.floatlabel_dark_background.p-floatlabel .p-multiselect.p-inputwrapper-focus.p-invalid ~ label,
.floatlabel_dark_background.p-floatlabel
  .p-multiselect.p-inputwrapper-filled:has(.p-invalid)
  ~ label,
.floatlabel_dark_background.p-floatlabel
  .p-multiselect.p-inputwrapper-focus:has(.p-invalid)
  ~ label {
  color: #fff;
  top: -1.6em;
}

/*noinspection CssUnusedSymbol*/
.floatlabel_dark_background.p-floatlabel
  .p-multiselect.p-invalid:not(.p-inputwrapper-filled)
  ~ label {
  top: 1.4em;
}

/*noinspection CssUnusedSymbol*/
.floatlabel_dark_background.p-floatlabel
  .p-multiselect-open.p-invalid:not(.p-inputwrapper-filled)
  ~ label,
.floatlabel_dark_background.p-floatlabel
  .p-multiselect-open.p-invalid:not(.p-inputwrapper-focus)
  ~ label {
  top: 0.9em !important;
}

/*noinspection CssUnusedSymbol*/
.outline-color:not(.p-disabled):focus-within {
  outline: 2px dashed var(--vt-impactOrange-9s);
  outline-offset: 3px;
}

/*noinspection CssUnusedSymbol*/
.outline-color-for-dark:not(.p-disabled):focus-within {
  outline: 2px dashed var(--vt-white);
  outline-offset: 3px;
}

/*noinspection CssUnusedSymbol*/
.outline-color.p-invalid,
.outline-color-for-dark.p-invalid {
  outline: 3px dotted red;
  outline-offset: 3px;
  margin-bottom: 0.8rem;
}

/*noinspection CssUnusedSymbol*/
.outline-color.p-invalid:not(> :has(.p-inputwrapper-filled)) ~ label {
  color: var(--vt-white) !important;
}

.outline-color-for-dark.p-invalid ~ label {
  color: var(--vt-white) !important;
}
</style>
