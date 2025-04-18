// Provides a input field for alpha numerical. // * @version 2.0.0_297_9297576_2025-04-18_17:09:16
<script>
import Listbox from 'primevue/listbox'

/*
Usage:

-- On dark background
<SAListbox v-model="this.newEmployee.preferred_name"
             :hasError="this.v$.newEmployee.preferred_name.$error"
             :disabled="this.pageLoading"
             label="Preferred name"
             @update:isError="this.v$.newEmployee.preferred_name.$reset()"/>

-- On white background
<SAListbox v-model="this.newEmployee.preferred_name"
             :hasError="this.v$.newEmployee.preferred_name.$error"
             :disabled="this.pageLoading"
             label="Preferred name"
             :hasWhiteBackground="true"
             @update:isError="this.v$.newEmployee.preferred_name.$reset()"/>
*/

export default {
  // Name of the component.
  name: 'SAListbox',

  /** Setup **/
  setup() {},

  /** Created **/
  created() {
    if (this.errorMessage) this.theErrorMessage = this.errorMessage
    if (this.modelValue) this.theValue = this.modelValue
    this.isError = this.hasError
  },

  /** Mounted **/
  mounted() {},

  /** Data **/
  data() {
    return {
      theValue: '',
      isError: false,
      theErrorMessage: 'required',
    }
  },

  /* Props */
  props: {
    modelValue: { type: [null, String], default: null },
    name: String,
    options: { type: Array, required: true },
    optionLabel: { type: [String, Function], default: 'label' },
    optionValue: { type: [String, Function], default: 'value' },
    optionDisabled: { type: [String, Function], default: null },
    optionGroupLabel: { type: [String, Function, null], default: null },
    optionGroupChildren: { type: [String, Function, null], default: null },
    listStyle: { type: [null, String], default: null },
    scrollHeight: { type: String, default: "14rem" },
    disabled: Boolean,
    dataKey: { type: [null, String], default: null },
    multiple: { type: Boolean, default: false },
    metaKeySelection: { type: Boolean, default: false },
    filter: { type: Boolean, default: false },
    filterPlaceholder: { type: [null, String], default: null },
    filterLocale: { type: [null, String], default: null },
    filterMatchMode: { type: [null, String], default: "contains" },
    filterFields: { type: [null, Array], default: null },
    striped: { type: Boolean, default: false },
    tabIndex: { type: [null, Number], default: 1 },
    ariaLabel: { type: [null, String], default: null },
    ariaLabelledby: { type: [null, String], default: null },
    pt: { type: [null, Object], default: null },
    ptOptions: { type: [null, Object], default: null },
    //
    hasError: Boolean,
    errorMessage: String,
    maxWidth: { type: Boolean, default: false },
    // Defines if the float label will turn dark when the element has focus.
    hasWhiteBackground: Boolean,
    loading: Boolean
  },

  /* Emits */
  emits: ['update:is-error', 'update:model-value'],

  /* Directives */
  directives: {},

  /* Components */
  components: {
    Listbox
  },

  /* Methods */
  methods: {
    /**
     * Returns the classes for the button.
     * @returns {string}
     */
    getClasses() {
      let classes = ''
      if (this.maxWidth) classes += ' max_width'
      if (!this.hasWhiteBackground) {
        classes += ' dark'
      }
      if (this.hasError) classes += ' p-invalid'
      return classes
    },
    /**
     * Resets the error state.
     */
    resetError() {
      this.isError = false
      this.$emit('update:is-error')
    }
  },

  /** Watch **/
  watch: {
    /**
     * Watches for updates to the model value prop.
     * @param newValue The new value.
     */
    modelValue(newValue) {
      this.theValue = newValue
    },

    /**
     * Watches for the changes in the has error prop.
     * @param newVal
     */
    hasError(newVal) {
      this.isError = newVal
    }
  }
}
</script>

<template>
  <Listbox
    v-model="theValue"
    :aria-label="ariaLabel"
    :aria-labelledby="ariaLabelledby"
    :class="this.getClasses()"
    :data-key="dataKey"
    :disabled="loading || disabled"
    :invalid="isError"
    :filter="filter"
    :filter-placeholder="filterPlaceholder"
    :filter-match-mode="filterMatchMode"
    :filter-fields="filterFields"
    :list-style="listStyle"
    :multiple="multiple"
    :name="name"
    :optionDisabled="optionDisabled"
    :optionGroupChildren="optionGroupChildren"
    :optionGroupLabel="optionGroupLabel"
    :optionLabel="optionLabel"
    :optionValue="optionValue"
    :options="options"
    :pt="pt"
    :ptOptions="ptOptions"
    :scroll-height="scrollHeight"
    :striped="striped"
    :tabindex="tabIndex"
    @blur="this.$emit('update:model-value', $event.target.value)"
    @focus="this.resetError()" />
</template>

<style scoped>
/*noinspection CssUnusedSymbol*/
.max_width {
  width: 100%;
}
</style>
