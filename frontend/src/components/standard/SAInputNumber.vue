// Provides a InputNumber field for numbers. // * @version 2.3.1_659_5ac6648_2025-08-26_16:17:45
<script>
import {getUID} from '@/composables/CI4Converters.js';
import FloatLabel from 'primevue/floatlabel';
import InputNumber from 'primevue/inputnumber';
import SAHelpText from '@/components/standard/SAHelpText.vue';

/*
Usage:

-- On dark background
<SAInputNumber
 	:model-value="enterModelValueHere"
 	label="enterLabelHere"
 	fieldID="enterFieldIDHere"
 	:hasError="this.v$.enterModelValueHere.$error"
 	:errorMessage="this.v$.enterModelValueHere.$errors[0]?.$message"
 	:hasWhiteBackground="false"
 	:disabled="this.pageLoading"
 	@update:modelValue="enterModelValueHere = $event"
 	@update:is-error="this.v$.enterModelValueHere.$reset()"
 	@update:validate="this.v$.enterModelValueHere.$touch()"
 />

-- On white background
<SAInputNumber
 	:model-value="enterModelValueHere"
 	label="enterLabelHere"
 	fieldID="enterFieldIDHere"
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
  name: 'SAInputNumber',

  /** Setup **/
  setup() {},

  /** Created **/
  created() {
    this.theFieldID = this.fieldID ? this.fieldID : getUID();
    if (this.label !== undefined) this.theLabel = this.label;
    if (this.errorMessage) this.theErrorMessage = this.errorMessage;
    if (this.modelValue) this.theValue = this.modelValue;
    this.isError = this.hasError;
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
      theErrorMessage: ''
    };
  },

  /* Props */
  props: {
    /**
     * The props below are used for error messages and labels mainly
     * but also for styling outlines and float labels on both white
     * and dark background.
     */
    errorMessage: {type: String, default: 'An error occurred'},
    fieldID: {type: String, default: ''},
    hasError: {type: Boolean, default: false},
    hasWhiteBackground: {type: Boolean, default: false},
    label: {type: String, default: ''},
    helpText: {type: String, default: ''},
    floatTheLabel: {type: Boolean, default: true},
    required: {type: [Boolean, null], default: null},
    /**
     * The following props come directly from the InputNumber component in PrimeVue.
     */
    ariaLabel: {type: [String, null], default: null},
    ariaLabelledby: {type: [String, null], default: null},
    buttonLayout: {type: String, default: 'stacked'},
    defaultValue: {type: [Number, null], default: null},
    disabled: {type: Boolean, default: false},
    fluid: {type: Boolean, default: true},
    format: {type: Boolean, default: true},
    invalid: {type: Boolean, default: false},
    locale: {type: [String, null], default: null},
    max: {type: [Number, null], default: null},
    min: {type: [Number, null], default: null},
    mode: {type: String, default: 'decimal'},
    modelValue: {type: [Number, null], default: null},
    name: {type: [String, null], default: null},
    placeholder: {type: String, default: null},
    pt: {type: [null, Object], default: null},
    ptOptions: {type: [null, Object], default: null},
    readonly: {type: Boolean, default: false},
    showButtons: {type: Boolean, default: false},
    size: {type: [String, null], default: null},
    step: {type: [Number, null], default: 1}
  },

  /* Emits */
  emits: ['update:is-error', 'update:model-value', 'update:validate'],

  /* Directives */
  directives: {},

  /* Components */
  components: {
    SAHelpText,
    FloatLabel,
    InputNumber
  },

  /* Methods */
  methods: {
    /**
     * Returns the classes for the button.
     * @returns {string}
     */
    getClasses() {
      let classes = '';
      if (this.hasWhiteBackground) {
        classes += ' outline-color';
      } else {
        classes += ' outline-color-for-dark';
      }
      if (this.hasError) classes += ' p-invalid';
      return classes;
    },
    /**
     * Returns the classes for the input.
     * @returns {string}
     */
    getInputClasses() {
      let classes = '';
      if (!this.hasWhiteBackground) {
        classes += ' dark';
      }
      if (this.hasError) {
        classes += ' p-invalid';
      }
      return classes;
    },
    /**
     * Returns the classes for the float label.
     * @returns {string}
     */
    getFloatLabelClasses() {
      let classes = '';
      if (this.hasWhiteBackground) {
        classes += ' floatlabel_white_background';
      } else {
        classes += ' floatlabel_dark_background';
      }
      return classes;
    },
    /**
     * Returns the classes for the non-float label.
     * @returns {string}
     */
    getNonFloatLabelClasses() {
      let classes = '';
      if (this.hasWhiteBackground) {
        classes += ' not-floating-label';
      } else {
        classes += ' not-floating-label-dark';
      }
      return classes;
    },
    /**
     * Resets the error state.
     */
    resetError() {
      this.isError = false;
      this.$emit('update:is-error');
    }
  },

  /** Watch **/
  watch: {
    /**
     * Watches for updates to the model value prop.
     * @param newValue The new value.
     */
    modelValue(newValue) {
      this.theValue = newValue;
    },
    /**
     * Watches for the changes in the hasError prop.
     * @param newValue The new value.
     */
    hasError(newValue) {
      this.isError = newValue;
      this.theErrorMessage = this.$props.errorMessage;
    }
  }
};
</script>

<template>
  <template v-if="floatTheLabel">
    <FloatLabel :class="this.getFloatLabelClasses()">
      <InputNumber
        :inputId="theFieldID"
        v-model="theValue"
        :default-value="defaultValue"
        :class="this.getClasses()"
        :input-class="this.getInputClasses()"
        :name="name"
        :format="format"
        :showButtons="showButtons"
        :buttonLayout="buttonLayout"
        :locale="locale || 'en-US'"
        :mode="mode"
        :min="min"
        :max="max"
        :step="step"
        :disabled="disabled"
        :fluid="fluid"
        :readonly="readonly"
        :placeholder="placeholder"
        :size="size"
        :invalid="isError"
        :aria-label="ariaLabel"
        :aria-labelledby="ariaLabelledby"
        :pt="pt"
        :ptOptions="ptOptions"
        @blur="this.$emit('update:validate', $event.value)"
        @focus="this.resetError()"
        @update:model-value="this.$emit('update:model-value', $event)" />
      <label :for="theFieldID">
        <span
          v-if="required"
          class="required"
          >*</span
        >
        {{ ' ' + theLabel }}
      </label>
    </FloatLabel>
    <SAHelpText
      :hasWhiteBackground="hasWhiteBackground"
      :helpText="helpText" />
  </template>
  <template v-else>
    <label
      :for="theFieldID"
      :class="this.getNonFloatLabelClasses()">
      <span
        v-if="required"
        class="required"
        >*</span
      >
      {{ ' ' + theLabel }}
    </label>
    <InputNumber
      :inputId="theFieldID"
      v-model="theValue"
      :default-value="defaultValue"
      :class="this.getClasses()"
      :input-class="this.getInputClasses()"
      :name="name"
      :format="format"
      :showButtons="showButtons"
      :buttonLayout="buttonLayout"
      :locale="locale || 'en-US'"
      :mode="mode"
      :min="min"
      :max="max"
      :step="step"
      :disabled="disabled"
      :fluid="fluid"
      :readonly="readonly"
      :placeholder="placeholder"
      :size="size"
      :invalid="isError"
      :aria-label="ariaLabel"
      :aria-labelledby="ariaLabelledby"
      :pt="pt"
      :ptOptions="ptOptions"
      @blur="this.$emit('update:validate', $event.value)"
      @focus="this.resetError()"
      @update:model-value="this.$emit('update:model-value', $event)" />
    <SAHelpText
      :hasWhiteBackground="hasWhiteBackground"
      :helpText="helpText" />
  </template>
  <small
    v-if="isError"
    class="p-error"
    :class="helpText !== '' ? 'mt-2' : ''">
    {{ theErrorMessage }}
  </small>
</template>

<style scoped>
.floatlabel_white_background.p-floatlabel span.p-inputnumber:has(input) ~ label {
  color: #fff;
  background-color: var(--card-bg);
}
.floatlabel_white_background.p-floatlabel span.p-inputnumber.p-inputwrapper-focus:has(input) ~ label {
  background-color: var(--card-bg);
}
.floatlabel_white_background.p-floatlabel span.p-inputnumber.p-inputwrapper-filled:has(input) ~ label,
.floatlabel_white_background.p-floatlabel span.p-inputnumber.p-inputwrapper-filled:has(input:focus) ~ label {
  background-color: #fff;
}

/*noinspection CssUnusedSymbol*/
.floatlabel_white_background.p-floatlabel
  span.p-inputnumber:has(input:not(.p-filled):not(.p-invalid):not(.p-disabled))
  input {
  color: red !important;
}

/*noinspection CssUnusedSymbol*/
.floatlabel_white_background.p-floatlabel span.p-inputnumber:has(input.p-filled) ~ label,
.floatlabel_white_background.p-floatlabel span.p-inputnumber:has(input:focus) ~ label {
  color: #000;
  background-color: #fff;
}

/*noinspection CssUnusedSymbol*/
.floatlabel_dark_background.p-floatlabel span.p-inputnumber:has(input) ~ label,
.floatlabel_dark_background.p-floatlabel span.p-inputnumber:has(input.p-filled) ~ label,
.floatlabel_dark_background.p-floatlabel span.p-inputnumber:has(input:focus) ~ label {
  color: #fff !important;
  background-color: var(--card-bg);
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
.outline-color:not(.p-disabled):focus-within span {
  outline: 2px dashed var(--vt-impactOrange-9s);
  outline-offset: 3px;
}
/*noinspection CssUnusedSymbol*/
.outline-color-for-dark:not(.p-disabled) span:has(.p-inputnumber:focus-within) {
  outline: 2px dashed var(--vt-white) !important;
  outline-offset: 3px;
}
/*noinspection CssUnusedSymbol*/
.outline-color.p-invalid span:has(.p-inputnumber:focus-within),
.outline-color-for-dark.p-invalid span:has(.p-inputnumber:focus-within) {
  outline: 3px dotted red;
  outline-offset: 3px;
  margin-bottom: 0.8rem;
}
</style>
