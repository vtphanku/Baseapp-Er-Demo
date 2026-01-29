// Provides a Masked Input field. // * @version 2.4.0_851_ac43f0e_2026-01-29_11:22:53
<script>
import {getUID} from '@/composables/CI4Converters.js';
import FloatLabel from 'primevue/floatlabel';
import InputMask from 'primevue/inputmask';
import SAHelpText from '@/components/standard/SAHelpText.vue';

/*
Usage:

<SAInputMask
 	:modelValue="enterModelValueHere"
 	label="enterLabelHere"
 	:fieldID="enterFieldIDHere"
 	mask="999999999"
 	placeholder="999999999"
 	:hasError="this.v$.enterModelValueHere.$error"
 	:errorMessage="this.v$.enterModelValueHere.$errors[0]?.$message"
 	:hasWhiteBackground="false"
 	:disabled="this.pageLoading"
 	:floatTheLabel="true"
 	@update:modelValue="enterModelValueHere = $event"
 	@update:isError="this.v$.enterModelValueHere.$reset()"
 	@update:validate="this.v$.enterModelValueHere.$touch()"
 	:aria-label="enter aria label here"
 	:aria-labelledby="enter aria labelledby here"
/>
*/

export default {
  // Name of the component.
  name: 'SAInputMask',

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
  mounted() {
    this.errorId = this.theFieldID + '-error';
  },

  /** Data **/
  data() {
    return {
      theFieldID: '',
      theLabel: '',
      theValue: '',
      isError: false,
      theErrorMessage: '',
      errorId: ''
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
     * The following props come directly from the InputMask component in PrimeVue.
     */
    ariaLabel: {type: [String, null], default: null},
    ariaLabelledby: {type: [String, null], default: null},
    autoClear: {type: Boolean, default: true},
    class: {type: [String, Object, null], default: null},
    defaultValue: {type: [Number, String, null], default: null},
    disabled: {type: Boolean, default: false},
    fluid: {type: [Boolean, null], default: null},
    id: {type: [String, null], default: null},
    invalid: {type: Boolean, default: false},
    mask: {type: [String, null], default: null},
    modelValue: {type: [Number, String, null], default: null},
    name: {type: [String, null], default: null},
    placeholder: {type: [String, null], default: null},
    pt: {type: [null, Object], default: null},
    ptOptions: {type: [null, Object], default: null},
    readonly: {type: Boolean, default: false},
    size: {type: [String, null], default: null},
    slotChar: {type: String, default: '_'},
    unmask: {type: Boolean, default: false},
    unstyled: {type: Boolean, default: false},
    variant: {type: [String, null], default: null}
  },

  /* Emits */
  emits: ['update:is-error', 'update:model-value', 'update:validate'],

  /* Directives */
  directives: {},

  /* Components */
  components: {
    SAHelpText,
    FloatLabel,
    InputMask
  },

  /* Methods */
  methods: {
    /**
     * Returns the classes for the button.
     * @returns {string}
     */
    getClasses() {
      let classes = '';
      if (!this.hasWhiteBackground) {
        classes += ' dark';
      }
      if (this.hasError) classes += ' p-invalid';
      return classes;
    },
    /**
     * Returns the classes for the float label.
     * @returns {string}
     */
    getFloatLabelClasses() {
      let classes = ' ';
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
      <InputMask
        :id="theFieldID"
        v-model="theValue"
        :aria-label="ariaLabel"
        :aria-labelledby="ariaLabelledby"
        :aria-invalid="isError ? 'true' : undefined"
        :aria-describedby="isError ? errorId : undefined"
        :autoClear="autoClear"
        :class="this.getClasses()"
        :disabled="disabled"
        :fluid="fluid"
        :invalid="isError"
        :mask="mask"
        :name="name"
        :placeholder="placeholder"
        :pt="pt"
        :ptOptions="ptOptions"
        :readonly="readonly"
        :size="size"
        :slotChar="slotChar"
        :unmask="unmask"
        :variant="variant"
        @blur="this.$emit('update:validate', $event.target.value)"
        @focus="this.resetError()"
        @update:model-value="this.$emit('update:model-value', $event)" />
      <label
        :for="theFieldID"
        class="min_width">
        <span
          v-if="required"
          class="required">
          *
        </span>
        {{ ' ' + theLabel }}
      </label>
    </FloatLabel>
    <SAHelpText
      v-if="helpText !== ''"
      :hasWhiteBackground="hasWhiteBackground"
      :helpText="helpText" />
  </template>
  <template v-else>
    <label
      :for="theFieldID"
      :class="this.getNonFloatLabelClasses()">
      <span
        v-if="required"
        class="required">
        *
      </span>
      {{ ' ' + theLabel }}
    </label>
    <InputMask
      :id="theFieldID"
      v-model="theValue"
      :aria-label="ariaLabel"
      :aria-labelledby="ariaLabelledby"
      :aria-invalid="isError ? 'true' : undefined"
      :aria-describedby="isError ? errorId : undefined"
      :autoClear="autoClear"
      :class="this.getClasses()"
      :disabled="disabled"
      :fluid="fluid"
      :invalid="isError"
      :mask="mask"
      :name="name"
      :placeholder="placeholder"
      :pt="pt"
      :ptOptions="ptOptions"
      :readonly="readonly"
      :size="size"
      :slotChar="slotChar"
      :unmask="unmask"
      :variant="variant"
      @blur="this.$emit('update:validate', $event.target.value)"
      @focus="this.resetError()"
      @update:model-value="this.$emit('update:model-value', $event)" />
    <SAHelpText
      v-if="helpText !== ''"
      :hasWhiteBackground="hasWhiteBackground"
      :helpText="helpText" />
  </template>
  <small
    v-if="isError"
    class="p-error"
    :id="errorId"
    :class="helpText !== '' ? 'mt-2' : ''">
    {{ theErrorMessage }}
  </small>
</template>
<style scoped>
/*noinspection CssUnusedSymbol*/
.max_width {
  width: 100%;
}
/*noinspection CssUnusedSymbol*/
.not-floating-label {
  color: #000;
}
/*noinspection CssUnusedSymbol*/
.not-floating-label-dark {
  color: var(--vt-white);
}
.floatlabel_white_background .p-inputmask ~ label {
  color: #fff;
  background-color: var(--p-inputtext-background);
  min-width: 50%;
  top: 1.5rem;
  transition: background-color 0s linear;
}
/*noinspection CssUnusedSymbol*/
.floatlabel_white_background .p-inputmask::placeholder {
  color: transparent;
}
.floatlabel_white_background .p-inputmask.p-filled ~ label,
.floatlabel_white_background .p-inputmask:focus-within ~ label {
  color: #000;
  background-color: transparent;
  top: -1.4rem;
}

/*noinspection CssUnusedSymbol*/
.floatlabel_white_background .p-inputmask.p-filled::placeholder,
.floatlabel_white_background .p-inputmask:focus-within::placeholder {
  color: var(--p-inputtext-placeholder-color);
}

/***** Dark background styles *****/

.floatlabel_dark_background .p-inputmask ~ label {
  color: #fff;
  background-color: var(--p-inputtext-background);
  min-width: 50%;
  top: 1.5rem;
  transition: background-color 0s linear;
}
/*noinspection CssUnusedSymbol*/
.floatlabel_dark_background .p-inputmask::placeholder {
  color: transparent;
}

/*noinspection CssUnusedSymbol*/
.floatlabel_dark_background .p-inputmask.p-filled ~ label,
.floatlabel_dark_background .p-inputmask:focus-within ~ label {
  color: #fff !important;
  background-color: var(--card-bg) !important;
  top: -1.4rem;
}
/*noinspection CssUnusedSymbol*/
.floatlabel_dark_background .p-inputmask.p-filled::placeholder,
.floatlabel_dark_background .p-inputmask:focus-within::placeholder {
  color: var(--p-inputtext-placeholder-color) !important;
}
</style>
