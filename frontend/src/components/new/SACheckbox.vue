// Provides a checkbox for boolean logic. // * @version 2.0.0_293_63302a0_2025-04-16_15:55:11
<script>
import { getUID } from '@/composables/CI4Converters.js'
import FloatLabel from 'primevue/floatlabel'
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
             :onWhiteBackground="true"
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
    onWhiteBackground: Boolean,
    // Determines if the control will take the full width of the container.
    maxWidth: { type: Boolean, default: true },
      value: { type: null, default: null }, // Value of the checkbox.
      modelValue: { type: null, default: null }, // Value binding of the checkbox.
      defaultValue: { type: null, default: null }, // Default value when not controlled by modelValue.
      name: { type: String, default: null }, // Name of the input element.
      binary: { type: Boolean, default: null }, // Allows selecting a boolean value.
      indeterminate: { type: Boolean, default: null }, // Specifies input state as indeterminate.
      size: { type: String, default: null }, // Defines the size of the component.
      invalid: { type: Boolean, default: false }, // Specifies invalid state style.
      disabled: { type: Boolean, default: null }, // Specifies that the element should be disabled.
      variant: { type: [String, null], default: null }, // Specifies the input variant.
      readonly: { type: Boolean, default: null }, // Specifies that the input field is read-only.
      required: { type: Boolean, default: null }, // Specifies that the element is required.
      tabindex: { type: Number, default: null }, // Index of the element in tabbing order.
      trueValue: { type: null, default: null }, // Value in checked state.
      falseValue: { type: null, default: null }, // Value in unchecked state.
      inputId: { type: String, default: null }, // Identifier of the underlying input element.
      inputClass: { type: Object, default: null }, // Style class of the input field.
      inputStyle: { type: [String, Object], default: null }, // Inline style of the input field.
      ariaLabelledby: { type: String, default: null }, // Relationships between the component and label(s).
      ariaLabel: { type: String, default: null }, // String value that labels the component.
      formControl: { type: Object, default: null }, // Form control object for validation and state.
      pt: { type: null, default: null }, // Pass-through attributes for DOM elements.
      ptOptions: { type: null, default: null }, // Configuration for pass-through options.
      unstyled: { type: Boolean, default: false } // Removes component-related styles.
  },

  /* Emits */
  emits: ['update:isError', 'update:modelValue'],

  /* Directives */
  directives: {},

  /* Components */
  components: {
    FloatLabel,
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
      if (this.maxWidth) classes += ' max_width'
      if (this.onWhiteBackground) {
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
      if (this.onWhiteBackground) {
        classes += ' floatlabel_white_background'
      } else {
        classes += ' floatlabel_dark_background'
      }
      return classes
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
  <FloatLabel :class="this.getFloatLabelClasses()">
    <Checkbox
      v-bind="{ ...this.$props }"
      :id="theFieldID"
      v-model="theValue"
      :class="this.getClasses()"
    />
    <label :for="theFieldID">{{ theLabel }}</label>
  </FloatLabel>
  <small v-if="isError" class="p-error">{{ theErrorMessage }}</small>
</template>

<style scoped>
/*noinspection CssUnusedSymbol*/
.max_width {
  width: 100%;
}

.floatlabel_white_background.p-floatlabel input ~ label{
  color: #fff;
}
.floatlabel_white_background.p-floatlabel input.p-filled ~ label,
.floatlabel_white_background.p-floatlabel input:focus ~ label {
  color: #000;
}

.floatlabel_dark_background.p-floatlabel input ~ label,
.floatlabel_dark_background.p-floatlabel input.p-filled ~ label,
.floatlabel_dark_background.p-floatlabel input:focus ~ label {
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
