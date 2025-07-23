// Provides an InputText field. // * @version 2.2.2_549_30d3a28_2025-07-23_17:17:20
<script>
import { getUID } from '@/composables/CI4Converters.js'
import FloatLabel from 'primevue/floatlabel'
import InputText from 'primevue/inputtext'
import SAHelpText from '@/components/standard/SAHelpText.vue'

/*
Usage:

-- On dark background
<SAInputText
 	:model-value="enterModelValueHere"
 	label="enterLabelHere"
 	fieldID="enterFieldIDHere"
 	:type="text"
 	:hasError="this.v$.enterModelValueHere.$error"
 	:errorMessage="this.v$.enterModelValueHere.$errors[0]?.$message"
 	:hasWhiteBackground="false"
 	:disabled="this.pageLoading"
 	@update:modelValue="enterModelValueHere = $event"
 	@update:is-error="this.v$.enterModelValueHere.$reset()"
 	@update:validate="this.v$.enterModelValueHere.$touch()"
 />
-- On white background
<SAInputText
 	:model-value="enterModelValueHere"
 	label="enterLabelHere"
 	fieldID="enterFieldIDHere"
 	:type="text"
 	:hasError="this.v$.enterModelValueHere.$error"
 	:errorMessage="this.v$.enterModelValueHere.$errors[0]?.$message"
 	:hasWhiteBackground="true"
 	:disabled="this.pageLoading"
 	@update:modelValue="enterModelValueHere = $event"
 	@update:is-error="this.v$.enterModelValueHere.$reset()"
 	@update:validate="this.v$.enterModelValueHere.$touch()"
 />
*/

export default {
  // Name of the component.
  name: 'SAInputText',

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
      theErrorMessage: ''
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
    helpText: { type: String, default: '' },
    floatTheLabel: { type: Boolean, default: true },
    inputType: { type: String, default: null },
    /**
     * The following props come directly from the InputText component in PrimeVue.
     */
    ariaLabel: { type: [String, null], default: null },
    ariaLabelledby: { type: [String, null], default: null },
    autofocus: { type: Boolean, default: null },
    disabled: { type: Boolean, default: false },
    fluid: { type: [Boolean, null], default: null },
    inputmode: { type: String, default: null },
    max: { type: [Number, null], default: null },
    maxlength: { type: [Number, null], default: null },
    min: { type: [Number, null], default: null },
    minlength: { type: [Number, null], default: null },
    modelValue: { type: [null, String], default: null },
    pattern: { type: [String, null], default: null },
    placeholder: { type: String, default: null },
    pt: { type: [null, Object], default: null },
    ptOptions: { type: [null, Object], default: null },
    readonly: { type: Boolean, default: false },
    required: { type: [Boolean, null], default: null },
    size: { type: null, default: 'base' }, // can be 'small', 'base', 'large'
    step: { type: [Number, null], default: 1 },
    unstyled: { type: Boolean, default: false },
    variant: { type: String, default: 'filled' } // can be 'outlined' or 'filled'
  },

  /* Emits */
  emits: ['update:is-error', 'update:model-value', 'update:validate'],

  /* Directives */
  directives: {},

  /* Components */
  components: {
    SAHelpText,
    FloatLabel,
    InputText
  },

  /* Methods */
  methods: {
    /**
     * Returns the classes for the InputText.
     * @returns {string}
     */
    getInputTextClasses() {
      let classes = ''
      if (this.fluid) classes += ' max_width'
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
    /**
     * Returns the classes for the non-float label.
     * @returns {string}
     */
    getNonFloatLabelClasses() {
      let classes = 'mb-0'
      if (this.hasWhiteBackground) {
        classes += ' not-floating-label'
      } else {
        classes += ' not-floating-label-dark'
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
     * Watches for the changes in the hasError prop.
     * @param newValue The new value.
     */
    hasError(newValue) {
      this.isError = newValue
      this.theErrorMessage = this.$props.errorMessage
    }
  }
}
</script>

<template>
  <template v-if="floatTheLabel">
    <FloatLabel :class="this.getFloatLabelClasses()">
      <InputText
        :id="theFieldID"
        v-model="theValue"
        :class="this.getInputTextClasses()"
        :autofocus="autofocus"
        :disabled="disabled"
        :fluid="fluid"
        :inputmode="inputmode"
        :invalid="isError"
        :max="max"
        :maxlength="maxlength"
        :min="min"
        :minlength="minlength"
        :pattern="pattern"
        :placeholder="placeholder"
        :pt="pt"
        :ptOptions="ptOptions"
        :readonly="readonly"
        :required="required"
        :size="size"
        :step="step"
        :type="inputType"
        :unstyled="unstyled"
        :variant="variant"
        :aria-label="ariaLabel"
        :aria-labelledby="ariaLabelledby"
        @blur="this.$emit('update:validate', $event.target.value)"
        @focus="this.resetError()"
        @update:modelValue="this.$emit('update:model-value', $event)"
      />
      <label :for="theFieldID">
        <span v-if="required" class="required">*</span>
        {{ ' ' + theLabel }}
      </label>
    </FloatLabel>
    <SAHelpText :hasWhiteBackground="hasWhiteBackground" :helpText="helpText" />
  </template>
  <template v-else>
    <label :for="theFieldID" :class="this.getNonFloatLabelClasses()">
      <span v-if="required" class="required">*</span>
      {{ ' ' + theLabel }}
    </label>
    <InputText
      :id="theFieldID"
      v-model="theValue"
      :class="this.getInputTextClasses()"
      :disabled="disabled"
      :fluid="fluid"
      :inputmode="inputmode"
      :invalid="isError"
      :max="max"
      :maxlength="maxlength"
      :min="min"
      :minlength="minlength"
      :pattern="pattern"
      :placeholder="placeholder"
      :pt="pt"
      :ptOptions="ptOptions"
      :readonly="readonly"
      :required="required"
      :size="size"
      :step="step"
      :type="inputType"
      :unstyled="unstyled"
      :variant="variant"
      :aria-label="ariaLabel"
      :aria-labelledby="ariaLabelledby"
      @blur="this.$emit('update:validate', $event.target.value)"
      @focus="this.resetError()"
      @update:model-value="this.$emit('update:model-value', $event)"
    />
    <SAHelpText :hasWhiteBackground="hasWhiteBackground" :helpText="helpText" />
  </template>
  <small v-if="isError" class="p-error" :class="helpText !== '' ? 'mt-2' : ''">
    {{ theErrorMessage }}
  </small>
</template>

<style scoped>
/*noinspection CssUnusedSymbol*/
.max_width {
  width: 100%;
}

.floatlabel_white_background.p-floatlabel input ~ label {
  color: #fff;
}

.floatlabel_white_background.p-floatlabel input.p-filled ~ label,
.floatlabel_white_background.p-floatlabel input:focus ~ label {
  color: #000;
}

/*noinspection CssUnusedSymbol*/
.floatlabel_white_background .p-inputtext::placeholder {
  color: transparent;
}

/*noinspection CssUnusedSymbol*/
.floatlabel_white_background .p-inputtext.p-filled::placeholder,
.floatlabel_white_background .p-inputtext:focus-within::placeholder {
  color: var(--p-inputtext-placeholder-color);
}

/***** Dark background styles *****/

.floatlabel_dark_background.p-floatlabel input ~ label,
.floatlabel_dark_background.p-floatlabel input.p-filled ~ label,
.floatlabel_dark_background.p-floatlabel input:focus ~ label {
  color: #fff !important;
}

/*noinspection CssUnusedSymbol*/
.floatlabel_dark_background .p-inputtext::placeholder {
  color: transparent;
}

/*noinspection CssUnusedSymbol*/
.floatlabel_dark_background .p-inputtext.p-filled::placeholder,
.floatlabel_dark_background .p-inputtext:focus-within::placeholder {
  color: var(--p-inputtext-placeholder-color) !important;
}

/*noinspection CssUnusedSymbol*/
.not-floating-label {
  color: #000;
}

/*noinspection CssUnusedSymbol*/
.not-floating-label-dark {
  color: var(--vt-white);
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
