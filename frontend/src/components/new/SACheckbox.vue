// Provides a checkbox field. // * @version 2.1.1_463_7093336_2025-06-04_09:31:38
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
      theLabel: '',
      theValue: '',
      isError: false,
      theErrorMessage: '',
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
    labelPosition: { type: String, default: 'left' }, // to the right, left, above or below the checkbox
    /**
     * The following props come directly from the DatePicker component in PrimeVue.
     */
    ariaLabel: { type: String, default: null }, // String value that labels the component.
    ariaLabelledby: { type: String, default: null }, // Relationships between the component and label(s).
    binary: { type: Boolean, default: null }, // Allows selecting a boolean value.
    disabled: { type: Boolean, default: null }, // Specifies that the element should be disabled.
    falseValue: { type: null, default: false }, // Value to be assigned when the checkbox is unchecked.
    fluid: { type: [Boolean, null], default: null },
    formControl: { type: Boolean, default: null }, // Indicates if the component is a form control.
    indeterminate: { type: Boolean, default: null }, // Sets the checkbox to indeterminate state.
    inputClass: { type: Object, default: null }, // Style class of the input field.
    inputId: { type: String, default: null }, // Identifier of the underlying input element.
    inputStyle: { type: [String, Object], default: null }, // Inline style of the input field.
    modelValue: { type: [null, Date], default: null }, // Value binding of the checkbox.
    name: { type: String, default: null }, // Name of the input element.
    pt: { type: null, default: null }, // Pass-through attributes for DOM elements.
    ptOptions: { type: null, default: null }, // Configuration for pass-through options.
    readonly: { type: Boolean, default: false  }, // Specifies that the element is read-only.
    required: { type: Boolean, default: null }, // Specifies that the element is required.
    size: { type: String, default: null }, // Defines the size of the component.
    tabindex: { type: Number, default: null }, // Index of the element in tabbing order.
    trueValue: { type: null, default: true }, // Value to be assigned when the checkbox is checked.
    unstyled: { type: Boolean, default: false }, // Removes component-related styles.
    variant: { type: String, default: null }, // Variant of the checkbox.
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
      if (this.labelPosition === 'top') {
        classes += ' label_position_top'
      } else if (this.labelPosition === 'bottom') {
        classes += ' label_position_bottom'
      } else if (this.labelPosition === 'left') {
        classes += ' label_position_left'
      } else if (this.labelPosition === 'right') {
        classes += ' label_position_right'
      }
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
    },
    /**
     * Updates the model value and emits the change.
     * @param {any} value The new value.
     */
    updateModelValue(value) {
      this.$emit('update:model-value', value);
    }
  },

  /** Watch **/
  watch: {
    /**
     * Watches for updates to the model value prop.
     * @param newValue The new value.
     */
    modelValue(newValue) {
      if(typeof newValue === 'string' && this.$props.binary === true) {
        this.theValue = newValue === 'on'
      }
      this.theValue = newValue
    },

    /**
     * Watches for the changes in the has error prop.
     * @param newVal
     */
    hasError(newVal) {
      this.isError = newVal
      this.theErrorMessage = this.$props.errorMessage
    }
  }
}
</script>

<template>
  <div :class="this.getWrapperClasses()">
    <Checkbox
      :aria-label="ariaLabel"
      :aria-labelledby="ariaLabelledby"
      :binary="binary"
      :class="this.getClasses()"
      :disabled="disabled"
      :false-value="falseValue"
      :indeterminate="indeterminate"
      :inputClass="inputClass"
      :inputId="theFieldID"
      :inputStyle="inputStyle"
      :name="name"
      :pt-options="ptOptions"
      :pt="pt"
      :readonly="readonly"
      :required="required"
      :size="size"
      :tabindex="tabindex"
      :true-value="trueValue"
      :unstyled="unstyled"
      :variant="variant"
      @focus="this.resetError()"
      @update:model-value="updateModelValue($event)"
      v-model="theValue" />
    <label :for="theFieldID" class="mb-0">
      <span
        v-if="required"
        class="required"
      >*</span
      >
      {{ theLabel }}
    </label>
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
/*noinspection CssUnusedSymbol*/
.label_position_top {
  flex-direction: column-reverse;
  justify-content: flex-start;
}
/*noinspection CssUnusedSymbol*/
.label_position_bottom {
  flex-direction: column;
  justify-content: flex-start;
}
/*noinspection CssUnusedSymbol*/
.label_position_left {
  flex-direction: row-reverse;
  justify-content: flex-end;
}
/*noinspection CssUnusedSymbol*/
.label_position_right {
  flex-direction: row;
  justify-content: flex-start;
}
/*noinspection CssUnusedSymbol*/
.checkbox_wrapper, .checkbox_wrapper * {
  cursor: pointer;
}
/*noinspection CssUnusedSymbol*/
.checkbox_wrapper:has(.p-invalid) > label {
  margin-bottom: 0.8rem!important;
}
/*noinspection CssUnusedSymbol*/
.wrapper_white_background:has(input.p-checkbox-input) > label{
  color: #000;
}
/*noinspection CssUnusedSymbol*/
.wrapper_white_background:has(input.p-filled) > label,
.wrapper_white_background:has(input:focus) > label {
  color: #000;
}
/*noinspection CssUnusedSymbol*/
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
