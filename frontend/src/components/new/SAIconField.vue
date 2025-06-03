// Provides a input field for alpha numerical. // * @version 1.7.2_231_ceddecf_2025-06-03_11:05:59
<script>
import { getUID } from '@/composables/CI4Converters.js'
import FloatLabel from 'primevue/floatlabel'
import InputText from 'primevue/inputtext'
import IconField from 'primevue/iconfield'
import InputIcon from 'primevue/inputicon'

/*
Usage:

-- On dark background
<SAIconField v-model="this.newEmployee.preferred_name"
             :hasError="this.v$.newEmployee.preferred_name.$error"
             :disabled="this.pageLoading"
             label="Preferred name"
             @update:isError="this.v$.newEmployee.preferred_name.$reset()"/>

-- On white background
<SAIconField v-model="this.newEmployee.preferred_name"
             :hasError="this.v$.newEmployee.preferred_name.$error"
             :disabled="this.pageLoading"
             label="Preferred name"
             :hasWhiteBackground="true"
             @update:isError="this.v$.newEmployee.preferred_name.$reset()"/>
*/

export default {
  // Name of the component.
  name: 'SAIconField',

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
      theErrorMessage: 'required'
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
     * The following props come directly from the DatePicker component in PrimeVue.
     */
    disabled: Boolean,
    maxWidth: { type: Boolean, default: true },
    modelValue: { type: [null, Date], default: null }, // Value binding of the checkbox.
    placeholder: { type: [String, null], default: null },
    size: { type: null, default: null },
    /**
     * The following props are passed to the IconField component
     */
    // Provides props for IconField component
    pt: { type: [null, Object], default: null },
    ptOptions: { type: [null, Object], default: null },
    unstyled: { type: Boolean, default: false },
    /**
     * The following props are for the InputIcon component
     */
    icon: { type: [String, null], default: 'pi pi-search' },
    inputIconPt: { type: [null, Object], default: null },
    inputIconPtOptions: { type: [null, Object], default: null },
    inputIconUnstyled: { type: Boolean, default: false },
  },

  /* Emits */
  emits: ['update:is-error', 'update:model-value'],

  /* Directives */
  directives: {},

  /* Components */
  components: {
    FloatLabel,
    InputText,
    IconField,
    InputIcon
  },

  /* Methods */
  methods: {
    /**
     * Returns the classes for the input text.
     * @returns {string}
     */
    getInputTextClasses() {
      let classes = 'extra_padding_left'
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
     * Returns the classes for the button.
     * @returns {string}
     */
    getIconClasses() {
      let classes = ''
      classes += ` ${this.icon}`
      return classes
    },
    /**
     * Returns the classes for the float label.
     * @returns {string}
     */
    getFloatLabelClasses() {
      let classes = ''
      if (this.hasWhiteBackground) {
        classes += ` floatlabel_white_background`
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
    }
  }
}
</script>

<template>
  <FloatLabel :class="this.getFloatLabelClasses()">
    <IconField>
      <InputIcon :class="this.getIconClasses()" :pt="{ root: { 'class' : 'pb-4'} }" />
      <InputText
        :class="this.getInputTextClasses()"
        :disabled="disabled"
        :id="theFieldID"
        :invalid="isError"
        :pt="pt"
        :ptOptions="ptOptions"
        :size="size"
        @blur="this.$emit('update:model-value', $event.target.value)"
        @focus="this.resetError()"
        v-model="theValue"
      />
    </IconField>
    <label :for="theFieldID">{{ theLabel }}</label>
  </FloatLabel>
  <small v-if="isError" class="p-error">{{ theErrorMessage }}</small>
</template>

<style scoped>
/*noinspection CssUnusedSymbol*/
.max_width {
  width: 100%;
}

.floatlabel_white_background.p-floatlabel div:has(input) ~ label {
  color: #fff;
}

.floatlabel_white_background.p-floatlabel div:has(input.p-filled) ~ label,
.floatlabel_white_background.p-floatlabel div:has(input:focus) ~ label {
  color: #000;
}

.floatlabel_dark_background.p-floatlabel div:has(input) ~ label,
.floatlabel_dark_background.p-floatlabel div:has(input.p-filled) ~ label,
.floatlabel_dark_background.p-floatlabel div:has(input:focus) ~ label {
  color: #fff !important;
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
.p-inputicon {
  position: absolute;
  top: 1.4rem;
  right: 0;
  border: none;
  cursor: pointer;
  font-size: 1.2rem;
  color: var(--vt-white);
  width: min-content;
}
.extra_padding_left {
  padding-left: 2.5rem!important;
}
</style>
