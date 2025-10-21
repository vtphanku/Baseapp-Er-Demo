// Provides a Textarea field. // * @version 2.3.1_645_c1de734_2025-08-25_16:15:04
<script>
import {getUID} from '@/composables/CI4Converters.js';
import FloatLabel from 'primevue/floatlabel';
import PVTextarea from 'primevue/textarea';
import SAHelpText from '@/components/standard/SAHelpText.vue';

/*
Usage:

<SATextarea
 	:modelValue="enterModelValueHere"
 	label="enterLabelHere"
 	fieldID="enterFieldIDHere"
 	:hasError="this.v$.enterModelValueHere.$error"
 	:errorMessage="this.v$.enterModelValueHere.$errors[0]?.$message"
 	:hasWhiteBackground="false"
 	:floatTheLabel="true"
 	@update:modelValue="enterModelValueHere = $event"
 	@update:isError="this.v$.enterModelValueHere.$reset()"
 	@update:validate="this.v$.enterModelValueHere.$touch()"
 />
*/

export default {
  // Name of the component.
  name: 'SATextarea',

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
      theLabel: 'Text Label',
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
    customClass: {type: String, default: ''},
    errorMessage: {type: String, default: 'An error occurred'},
    fieldID: {type: String, default: ''},
    hasError: {type: Boolean, default: false},
    hasWhiteBackground: {type: Boolean, default: false},
    label: {type: String, default: ''},
    helpText: {type: String, default: ''},
    floatTheLabel: {type: Boolean, default: true},
    /**
     * The following props come directly from the Textarea component in PrimeVue.
     */
    ariaLabel: {type: [String, null], default: null},
    ariaLabelledby: {type: [String, null], default: null},
    autoResize: {type: Boolean, default: false},
    cols: {type: Number, default: 30},
    disabled: Boolean,
    dt: {type: [null, Object], default: null},
    fluid: {type: [Boolean, null], default: null},
    maxLength: Number,
    minLength: Number,
    modelValue: {type: [null, String], default: null},
    name: {type: [null, String], default: null},
    placeholder: {type: [null, String], default: null},
    pt: {type: [null, Object], default: null},
    ptOptions: {type: [null, Object], default: null},
    readOnly: {type: Boolean, default: false},
    required: {type: Boolean, default: false},
    rows: {type: Number, default: 5},
    size: {type: null, default: null},
    style: {type: [null, String], default: null},
    unstyled: {type: Boolean, default: false},
    valueChange: {
      type: Function,
      default: () => {}
    },
    variant: {type: String, default: null}
  },

  /* Emits */
  emits: ['update:is-error', 'update:model-value', 'update:validate'],

  /* Directives */
  directives: {},

  /* Components */
  components: {
    SAHelpText,
    FloatLabel,
    PVTextarea
  },

  /* Methods */
  methods: {
    /**
     * Returns the classes for the button.
     * @returns {string}
     */
    getClasses() {
      let classes = '';
      if (!this.floatTheLabel) {
        classes += 'mt-2';
      }
      if (this.hasWhiteBackground) {
        classes += ' outline-color';
      } else {
        classes += ' outline-color-for-dark';
      }
      if (this.hasError) classes += ' p-invalid';
      if (this.customClass) classes += ' ' + this.customClass;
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
      <PVTextarea
        v-model="theValue"
        :aria-label="ariaLabel"
        :aria-labelledby="ariaLabelledby"
        :auto-resize="autoResize"
        :class="this.getClasses()"
        :cols="cols"
        :disabled="disabled"
        :fluid="fluid"
        :id="theFieldID"
        :invalid="isError"
        :name="name"
        :dt="dt"
        :maxlength="maxLength"
        :minlength="minLength"
        :placeholder="placeholder"
        :pt="pt"
        :ptOptions="ptOptions"
        :readonly="readOnly"
        :required="required"
        :rows="rows"
        :size="size"
        :style="style"
        :unstyled="unstyled"
        :variant="variant"
        @blur="this.$emit('update:validate', $event.target.value)"
        @focus="this.resetError()"
        @valueChange="this.$emit('update:model-value', $event)" />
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
    <SAHelpText
      :hasWhiteBackground="hasWhiteBackground"
      :helpText="helpText" />
    <PVTextarea
      v-model="theValue"
      :aria-label="ariaLabel"
      :aria-labelledby="ariaLabelledby"
      :auto-resize="autoResize"
      :class="this.getClasses()"
      :cols="cols"
      :disabled="disabled"
      :fluid="fluid"
      :id="theFieldID"
      :invalid="isError"
      :name="name"
      :dt="dt"
      :maxlength="maxLength"
      :minlength="minLength"
      :placeholder="placeholder"
      :pt="pt"
      :ptOptions="ptOptions"
      :readonly="readOnly"
      :required="required"
      :rows="rows"
      :size="size"
      :style="style"
      :unstyled="unstyled"
      :variant="variant"
      @blur="this.$emit('update:validate', $event.target.value)"
      @focus="this.resetError()"
      @update:valueChange="this.$emit('update:model-value', $event)" />
  </template>
  <small
    v-if="isError"
    class="p-error"
    :class="helpText !== '' && floatTheLabel ? 'mt-2' : ''">
    {{ theErrorMessage }}
  </small>
</template>

<style scoped>
.floatlabel_white_background.p-floatlabel textarea ~ label {
  color: #fff;
}

.floatlabel_white_background.p-floatlabel textarea.p-filled ~ label,
.floatlabel_white_background.p-floatlabel textarea:focus ~ label {
  color: #000;
}

.floatlabel_dark_background.p-floatlabel textarea ~ label,
.floatlabel_dark_background.p-floatlabel textarea.p-filled ~ label,
.floatlabel_dark_background.p-floatlabel textarea:focus ~ label {
  color: #fff !important;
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
