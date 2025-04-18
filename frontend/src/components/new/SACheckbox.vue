// Provides a checkbox for boolean logic. // * @version 2.0.0_296_b6b0438_2025-04-18_14:50:09
<script>
import { getUID } from '@/composables/CI4Converters.js'
import Checkbox from 'primevue/checkbox'

/*
Usage:

-- On dark background
<SACheckbox v-model="this.newEmployee.preferred_name"
             :hasError="this.v$.newEmployee.preferred_name.$error"
             :disabled="this.pageLoading"
             label="Preferred name"
             @update:isError="this.v$.newEmployee.preferred_name.$reset()"/>

-- On white background
<SACheckbox v-model="this.newEmployee.preferred_name"
             :hasError="this.v$.newEmployee.preferred_name.$error"
             :disabled="this.pageLoading"
             label="Preferred name"
             :hasWhiteBackground="true"
             @update:isError="this.v$.newEmployee.preferred_name.$reset()"/>
*/

export default {
  // Name of the component.
  name: 'SACheckbox',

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
      theErrorMessage: 'An error occurred',
    }
  },

  /* Props */
  props: {
    hasError: Boolean,
    errorMessage: String,
    fieldID: String,
    label: String,
    // Defines if the float label will turn dark when the element has focus.
    hasWhiteBackground: Boolean,
    // Determines if the control will take the full width of the container.
    maxWidth: { type: Boolean, default: true },
    modelValue: { type: null, default: null }, // Value binding of the checkbox.
    name: { type: String, default: null }, // Name of the input element.
    binary: { type: Boolean, default: null }, // Allows selecting a boolean value.
    size: { type: String, default: null }, // Defines the size of the component.
    disabled: { type: Boolean, default: null }, // Specifies that the element should be disabled.
    required: { type: Boolean, default: null }, // Specifies that the element is required.
    tabindex: { type: Number, default: null }, // Index of the element in tabbing order.
    inputId: { type: String, default: null }, // Identifier of the underlying input element.
    inputClass: { type: Object, default: null }, // Style class of the input field.
    inputStyle: { type: [String, Object], default: null }, // Inline style of the input field.
    ariaLabelledby: { type: String, default: null }, // Relationships between the component and label(s).
    ariaLabel: { type: String, default: null }, // String value that labels the component.
    pt: { type: null, default: null }, // Pass-through attributes for DOM elements.
    ptOptions: { type: null, default: null }, // Configuration for pass-through options.
    unstyled: { type: Boolean, default: false } // Removes component-related styles.
  },

  /* Emits */
  emits: [
    'update:is-error',
    'update:model-value',
  ],

  /* Directives */
  directives: {},

  /* Components */
  components: {
    Checkbox
  },

  /* Methods */
  methods: {
    /**
     * Returns the classes for the button.
     * @returns {string}
     */
    getClasses() {
      let classes = ''
      if (this.hasWhiteBackground) {
        classes += ' outline-color'
      } else {
        classes += ' outline-color-for-dark'
      }
      if (this.hasError) classes += ' p-invalid'
      return classes
    },
    /**
     * Returns the classes for the wrapper that surround the input and label.
     * @returns {string}
     */
    getWrapperClasses() {
      let classes = 'checkbox_wrapper'
      if (this.hasWhiteBackground) {
        classes += ' wrapper_white_background'
      } else {
        classes += ' wrapper_dark_background'
      }
      if (this.maxWidth) classes += ' max_width'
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
      console.log(`modelValue: ${newValue}`)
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
  <div :class="this.getWrapperClasses()">
    <Checkbox
      v-bind="this.$props"
      :inputId="theFieldID"
      v-model="theValue"
      @focus="this.resetError()" />
    <label :for="theFieldID" class="mb-0">{{ theLabel }}</label>
  </div>
  <small v-if="isError" class="p-error">{{ theErrorMessage }}</small>
</template>

<style scoped>
/*noinspection CssUnusedSymbol*/
.max_width {
  width: 100%;
}

/*noinspection CssUnusedSymbol*/
.checkbox_wrapper {
  display: flex;
  align-items: center;
  gap: 0.5rem;
}
.checkbox_wrapper, .checkbox_wrapper * {
  cursor: pointer;
}

.checkbox_wrapper:has(.p-invalid) > label {
  margin-bottom: 0.8rem!important;
}

.wrapper_white_background:has(input.p-checkbox-input) > label{
  color: #000;
}
.wrapper_white_background:has(input.p-filled) > label,
.wrapper_white_background:has(input:focus) > label {
  color: #000;
}

.wrapper_dark_background:has(input.p-checkbox-input) > label,
.wrapper_dark_background:has(input.p-filled) > label,
.wrapper_dark_background:has(input:focus) > label {
  color: #fff!important;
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
</style>
