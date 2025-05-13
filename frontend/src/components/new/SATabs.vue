// Provides tabs for use with TabViews. // * @version 2.0.0_364_828b1b0_2025-05-13_16:10:33
<script>
import { getUID } from '@/composables/CI4Converters.js'
import Tabs from 'primevue/tabs';
import TabList from 'primevue/tablist';
import Tab from 'primevue/tab';
import TabPanels from 'primevue/tabpanels';
import TabPanel from 'primevue/tabpanel';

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
    this.theFieldID = this.fieldID ? this.fieldID : getUID()
    if (this.label !== undefined) this.theLabel = this.label
    if (this.errorMessage) this.theErrorMessage = this.errorMessage
    if (this.modelValue) this.theValue = this.modelValue
    this.isError = this.hasError
  },

  /** Mounted **/
  mounted() {},

  /** Data **/
  data() {
    return {
      theFieldID: '',
      theLabel: 'Text Label',
      theValue: '',
      isError: false,
      theErrorMessage: 'required',
    }
  },

  /* Props */
  props: {
    /**
     * The props below are used for error messages and labels mainly
     * but also for styling outlines and float labels on both white
     * and dark background.
     */
    errorMessage: { type: String, default: 'An error occurred' },
    fieldID: { type: String, default: '' },
    hasError: { type: Boolean, default: false },
    hasWhiteBackground: { type: Boolean, default: false },
    label: { type: String, default: '' },
    /**
     * The following props come directly from the MultiSelect component in PrimeVue.
     */
    clearIcon: { type: String, default: null },
    disabled: Boolean,
    name: String,
    options: { type: Array, default: () => [] },
    optionLabel: { type: String, default: 'id' },
    optionValue: { type: String, default: 'id' },
    optionDisabled: { type: String, default: null },
    optionGroupLabel: { type: String, default: null },
    optionGroupChildren: { type: String, default: null },
    placeholder: String,
    fluid: Boolean,
    labelId: String,
    labelClass: { type: [String, Object], default: null },
    labelStyle: Object,
    maxSelectedLabels: { type: Number, default: 3 },
    overlayClass: { type: [String, Object], default: null },
    overlayStyle: Object,
    loading: Boolean,
    scrollHeight: { type: String, default: '14rem' },
    showClear: { type: Boolean, default: false },
    size: { type: null, default: null },
    dt: { type: [null, Object], default: null },
    pt: { type: [null, Object], default: null },
    ptOptions: { type: [null, Object], default: null },
    ariaLabel: String,
    ariaLabelledby: String,
    variant: { type: String, default: null }
  },

  /* Emits */
  emits: ['update:is-error', 'update:model-value', 'update:validate'],

  /* Directives */
  directives: {},

  /* Components */
  components: {
    Tabs,
    TabList,
    Tab,
    TabPanels,
    TabPanel,

  },

  /* Methods */
  methods: {
    /**
     * Returns the classes for the button.
     * @returns {string}
     */
    getClasses() {
      let classes = 'min_width'
      if (this.maxWidth) classes += ' max_width'
      if (this.hasWhiteBackground) {
        classes += ' outline-color'
      } else {
        classes += ' outline-color-for-dark'
      }
      if (this.hasError) classes += ' p-invalid'
      return classes
    },
    /**
     * Returns the classes for the float label.
     * @returns {string}
     */
    getFloatLabelClasses() {
      let classes = ''
      if (this.hasWhiteBackground) {
        classes += ' floatlabel_white_background'
      } else {
        classes += ' floatlabel_dark_background'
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
  <Tabs :scrollable="true">
    <TabList>
      <Tab value="0">Header I</Tab>
      <Tab value="1">Header II</Tab>
      <Tab value="2">Header III</Tab>
    </TabList>
    <TabPanels>
      <TabPanel value="0">
        <p>rem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum</p>
      </TabPanel>
      <TabPanel value="1" header="About">
        <p>Nam eget dui finibus, tristique quam a, dictum odio. Vivamus nec interdum dolor. Proin vitae dolor mollis urna accumsan molestie sed vitae erat. Nunc ac lectus dui. Integer elementum rhoncus varius. Mauris magna metus, tincidunt ac viverra id, mattis at elit. Nulla pretium eu mi a porta. Aenean molestie tortor a lorem blandit aliquet. Vestibulum non ante eget sem pulvinar porttitor. Pellentesque a tortor gravida nibh maximus egestas. Maecenas egestas eros at nisi viverra, at posuere sem mattis. In hac habitasse platea dictumst. Aliquam finibus erat ligula, nec vehicula arcu mollis id. Suspendisse quam lorem, molestie et justo eu, elementum tempus ex.</p>
      </TabPanel>
      <TabPanel value="2" header="Profile">
        <p>Integer ut finibus tellus. Donec lobortis dignissim velit non pretium. Phasellus sit amet blandit sem. Cras et tellus in justo efficitur fringilla nec sit amet ex. Aenean tempus neque tellus, nec suscipit sapien maximus ac. Morbi congue eros ut feugiat aliquet. Quisque quis porttitor metus, quis interdum arcu. Donec eget mauris rhoncus ligula blandit vestibulum ac eget felis. Vivamus efficitur eget sem vitae pellentesque. Ut eu odio tortor. Vivamus eu varius purus. Aenean vitae sapien tristique, maximus libero in, placerat elit. Integer eu semper mi, sed maximus augue.</p>
      </TabPanel>
    </TabPanels>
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
.floatlabel_white_background.p-floatlabel .p-multiselect.p-inputwrapper-filled:has(.p-invalid) ~ label,
.floatlabel_white_background.p-floatlabel .p-multiselect.p-inputwrapper-focus:has(.p-invalid) ~ label{
  color: #000;
  top: -1.6em;
}
/*noinspection CssUnusedSymbol*/
.floatlabel_white_background.p-floatlabel .p-multiselect.p-invalid:not(.p-inputwrapper-filled) ~ label {
  top: 1.4em;
}
/*noinspection CssUnusedSymbol*/
.floatlabel_white_background.p-floatlabel .p-multiselect-open.p-invalid:not(.p-inputwrapper-filled) ~ label,
.floatlabel_white_background.p-floatlabel .p-multiselect-open.p-invalid:not(.p-inputwrapper-focus) ~ label{
  top: 0.9em!important;
  color: #fff!important;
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
.floatlabel_dark_background.p-floatlabel .p-multiselect.p-inputwrapper-filled:has(.p-invalid) ~ label,
.floatlabel_dark_background.p-floatlabel .p-multiselect.p-inputwrapper-focus:has(.p-invalid) ~ label{
  color: #fff;
  top: -1.6em;
}
/*noinspection CssUnusedSymbol*/
.floatlabel_dark_background.p-floatlabel .p-multiselect.p-invalid:not(.p-inputwrapper-filled) ~ label{
  top: 1.4em;
}
/*noinspection CssUnusedSymbol*/
.floatlabel_dark_background.p-floatlabel .p-multiselect-open.p-invalid:not(.p-inputwrapper-filled) ~ label,
.floatlabel_dark_background.p-floatlabel .p-multiselect-open.p-invalid:not(.p-inputwrapper-focus) ~ label{
  top: 0.9em!important;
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
.outline-color.p-invalid:not(>:has(.p-inputwrapper-filled)) ~ label{
  color: var(--vt-white)!important;
}
.outline-color-for-dark.p-invalid ~ label {
  color: var(--vt-white)!important;
}
</style>
