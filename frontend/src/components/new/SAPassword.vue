// Provides a input field for alpha numerical. // * @version 2.0.0_300_ce0e917_2025-04-22_16:45:42
<script>
import { getUID } from '@/composables/CI4Converters.js'
import FloatLabel from 'primevue/floatlabel'
import Password from 'primevue/password'

/*
Usage:

-- On dark background
<SAPassword v-model="this.newEmployee.preferred_name"
             :hasError="this.v$.newEmployee.preferred_name.$error"
             :disabled="this.pageLoading"
             label="Preferred name"
             @update:isError="this.v$.newEmployee.preferred_name.$reset()"/>

-- On white background
<SAPassword v-model="this.newEmployee.preferred_name"
             :hasError="this.v$.newEmployee.preferred_name.$error"
             :disabled="this.pageLoading"
             label="Preferred name"
             :hasWhiteBackground="true"
             @update:isError="this.v$.newEmployee.preferred_name.$reset()"/>
*/

export default {
  // Name of the component.
  name: 'SAPassword',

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
      theLabel: 'Password',
      theValue: '',
      isError: false,
      theErrorMessage: ''
    }
  },

  /* Props */

  props: {
    hasError: { type: Boolean, default: false },
    errorMessage: { type: String, default: '' },
    fieldID: String,
    label: String,
    // Defines if the float label will turn dark when the element has focus.
    hasWhiteBackground: Boolean,
    // Determines if the control will take the full width of the container.
    maxWidth: { type: Boolean, default: true },
    modelValue: { type: [String, null], default: null },
    name: { type: [String, null], default: null },
    promptLabel: { type: [String, null], default: null },
    weakLabel: { type: [String, null], default: null },
    mediumLabel: { type: [String, null], default: null },
    strongLabel: { type: [String, null], default: null },
    feedback: { type: Boolean, default: true },
    toggleMask: { type: Boolean, default: false },
    maskIcon: { type: [String, null], default: null },
    unmaskIcon: { type: [String, null], default: null },
    size: { type: String, default: null, validator: value => ['small', 'large', null].includes(value) },
    invalid: { type: Boolean, default: false },
    disabled: { type: Boolean, default: false },
    variant: { type: [String, null], default: null, validator: value => ['outlined', 'filled', null].includes(value) },
    placeholder: { type: [String, null], default: null },
    required: { type: Boolean, default: false },
    fluid: { type: Boolean, default: null },
    autofocus: { type: Boolean, default: null },
    inputId: { type: [String, null], default: null },
    inputStyle: { type: Object, default: null },
    inputClass: { type: [String, Object], default: null },
    inputProps: { type: Object, default: null },
    panelId: { type: [String, null], default: null },
    panelClass: { type: [String, Object], default: null },
    panelStyle: { type: Object, default: null },
    panelProps: { type: Object, default: null },
    overlayId: { type: [String, null], default: null },
    overlayClass: { type: [String, Object], default: null },
    overlayStyle: { type: Object, default: null },
    overlayProps: { type: Object, default: null },
    ariaLabelledby: { type: [String, null], default: null },
    ariaLabel: { type: [String, null], default: null },
    formControl: { type: Object, default: null },
    dt: { type: null, default: null },
    pt: { type: Object, default: null },
    ptOptions: { type: null, default: null },
    unstyled: { type: Boolean, default: false }
  },
  /* Emits */
  emits: ['update:is-error', 'update:model-value'],

  /* Directives */
  directives: {},

  /* Components */
  components: {
    FloatLabel,
    Password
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
      if (this.hasWhiteBackground) {
        classes += ' .p-password.outline-color'
      } else {
        classes += ' .p-password.outline-color-for-dark'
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
      this.theErrorMessage = this.$props.errorMessage
    }
  }
}
</script>

<template>
  <FloatLabel :class="this.getFloatLabelClasses()">
    <Password
      :class="this.getClasses()"
      :id="theFieldID"
      v-model="theValue"
      :disabled="disabled"
      :invalid="isError"
      :feedback="feedback"
      :toggle-mask="toggleMask"
      :mask-icon="maskIcon"
      :unmask-icon="unmaskIcon"
      :size="size"
      :variant="variant"
      :placeholder="placeholder"
      :required="required"
      :autofocus="autofocus"
      :input-id="inputId"
      :input-style="inputStyle"
      :input-class="inputClass"
      :input-props="inputProps"
      :panel-id="panelId"
      :panel-class="panelClass"
      :panel-style="panelStyle"
      :panel-props="panelProps"
      :overlay-id="overlayId"
      :overlay-class="overlayClass"
      :overlay-style="overlayStyle"
      :overlay-props="overlayProps"
      :aria-labelledby="ariaLabelledby"
      :aria-label="ariaLabel"
      :pt="pt"
      :pt-options="ptOptions"
      :unstyled="unstyled"
      @update:model-value="this.$emit('update:model-value', $event)"
      @blur="this.$emit('update:model-value', $event.target.value)"
      @focus="this.resetError()"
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

.floatlabel_white_background.p-floatlabel .inputwrapper:has(input.p-password-input) ~ label {
  color: #fff;
}

.floatlabel_white_background.p-floatlabel .inputwrapper:has(input.p-password-input.p-filled) ~ label,
.floatlabel_white_background.p-floatlabel .inputwrapper:has(input.p-password-input:focus) ~ label {
  color: #000;
}

.floatlabel_dark_background.p-floatlabel .inputwrapper:has(input.p-password-input) ~ label,
.floatlabel_dark_background.p-floatlabel .inputwrapper:has(input.p-password-input.p-filled) ~ label,
.floatlabel_dark_background.p-floatlabel .inputwrapper:has(input.p-password-input:focus) ~ label {
  color: #fff !important;
}
/*noinspection CssUnusedSymbol*/
.p-password.outline-color:not(.p-disabled):focus-within {
  outline: 2px dashed var(--vt-impactOrange-9s);
  outline-offset: 3px;
}
/*noinspection CssUnusedSymbol*/
.p-password.outline-color-for-dark:not(.p-disabled):focus-within {
  outline: 2px dashed var(--vt-white);
  outline-offset: 3px;
}
/*noinspection CssUnusedSymbol*/
.p-password.outline-color.p-invalid,
.p-password.outline-color-for-dark.p-invalid {
  outline: 3px dotted red;
  outline-offset: 3px;
  margin-bottom: 0.8rem;
}
</style>
