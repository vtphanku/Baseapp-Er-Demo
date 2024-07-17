// Provides a input field for numbers
// * @version 1.7.1_214_b94d19e_2024-06-06_13:03:39
<script>

import {getUID} from "@/composables/CI4Converters.js";
import FloatLabel from 'primevue/floatlabel';
import InputNumber from 'primevue/inputnumber';

/*
Usage:

-- On dark background
<SATextInput v-model="this.newEmployee.preferred_name"
             :hasError="this.v$.newEmployee.preferred_name.$error"
             :disabled="this.pageLoading"
             label="Preferred name"
             @update:isError="this.v$.newEmployee.preferred_name.$reset()"/>

-- On white background
<SATextInput v-model="this.newEmployee.preferred_name"
             :hasError="this.v$.newEmployee.preferred_name.$error"
             :disabled="this.pageLoading"
             label="Preferred name"
             :onWhiteBackground="true"
             @update:isError="this.v$.newEmployee.preferred_name.$reset()"/>
*/

export default {
  // Name of the component.
  name: 'SAInputNumber',

  /** Setup **/
  setup() {
  },

  /** Created **/
  created() {
    this.theFieldID = this.fieldID ? this.fieldID : getUID();
    this.theInputID = getUID();
    if (this.label !== undefined) this.theLabel = this.label;
    if (this.errorMessage) this.theErrorMessage = this.errorMessage;
    if (this.modelValue) this.theValue = this.modelValue;
    this.isError = this.hasError;
  },

  /** Mounted **/
  mounted() {
  },

  /** Data **/
  data() {
    return {
      theFieldID: '',
      theLabel: 'Text Label',
      theValue: '',
      isError: false,
      theErrorMessage: "Phone number is required.",
    }
  },

  /* Props */
  props: {
    modelValue: {type: [null, Number], default: null},
    format: {type: Boolean, default: true},
    showButtons: Boolean,
    buttonLayout: {
      type: [String],
    },
    incrementButtonClass: {type: [null, String], default: null},
    decrementButtonClass: {type: [null, String], default: null},
    mode: {
      default: 'decimal'
    },
    prefix: {type: [null, String], default: null},
    suffix: {type: [null, String], default: null},
    currency: {type: [null, String], default: null},
    currencyDisplay: {type: String, default: 'symbol'},
    useGrouping: {type: Boolean, default: true},
    minFractionDigits: {type: [null, Number], default: null},
    maxFractionDigits: {type: [null, Number], default: null},
    min: {type: [null, Number], default: null},
    max: {type: [null, Number], default: null},
    step: {type: [null, Number], default: 1},
    allowEmpty: {type: Boolean, default: true},
    readOnly: Boolean,
    inputClass: {type: null, default: null},
    pt: {type: [null, Object], default: null},
    ptOptions: {type: [null, Object], default: null},
    hasError: Boolean,
    errorMessage: String,
    disabled: Boolean,
    fieldID: String,
    label: String,
    // Defines if the float label will turn dark when the element has focus.
    onWhiteBackground: Boolean,
    // Determines if the control will take the full width of the container.
    maxWidth: {type: Boolean, default: true}
  },

  /* Emits */
  emits: [
    'update:isError',
    'update:modelValue',
  ],

  /* Directives */
  directives: {},

  /* Components */
  components: {
    FloatLabel,
    InputNumber,
  },

  /* Methods */
  methods: {},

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
     * Watches for the changes in the has error prop.
     * @param newVal
     */
    'hasError': function (newVal) {
      this.isError = newVal;
    },
  }
}
</script>

<template>
  <FloatLabel :class="{'float_label_white_background': onWhiteBackground}">
    <InputNumber :id="theFieldID"
                 v-model="theValue"
                 :allowEmpty="allowEmpty"
                 :buttonLayout="buttonLayout"
                 :currency="currency"
                 :currencyDisplay="currencyDisplay"
                 :decrementButtonClass="decrementButtonClass"
                 :disabled="disabled"
                 :errorMessage="errorMessage"
                 :fieldID="fieldID"
                 :format="format"
                 :hasError="hasError"
                 :incrementButtonClass="incrementButtonClass"
                 :inputClass="inputClass"
                 :inputId="theInputID"
                 :label="label"
                 :max="max"
                 :maxFractionDigits="maxFractionDigits"
                 :maxWidth="maxWidth"
                 :min="min"
                 :minFractionDigits="minFractionDigits"
                 :mode="mode"
                 :onWhiteBackground="onWhiteBackground"
                 :prefix="prefix"
                 :pt="pt"
                 :ptOptions="ptOptions"
                 :readOnly="readOnly"
                 :showButtons="showButtons"
                 :step="step"
                 :suffix="suffix"
                 :useGrouping="useGrouping"
                 @blur="this.$emit('update:modelValue', $event.target.value)"
                 @focus="this.isError = false; this.$emit('update:isError')"
    />
    <label :for="theFieldID">{{ theLabel }}</label>
  </FloatLabel>
  <small v-if="isError" class="p-error">{{ theErrorMessage }}</small>
</template>

<style scoped>
.p-float-label > label {
  color: #fff;
}

.float_label_white_background.p-float-label input.p-filled ~ label,
.float_label_white_background.p-float-label input:focus ~ label {
  color: #000;
  font-size: 12px;
}
</style>
