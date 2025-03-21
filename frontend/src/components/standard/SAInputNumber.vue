// Provides a input field for numbers
// * @version 1.7.1_222_a7be0bf_2024-07-25_14:50:15
<script>

import {getUID} from "@/composables/CI4Converters.js";
import FloatLabel from 'primevue/floatlabel';
import InputNumber from 'primevue/inputnumber';

/*
Usage:

-- On dark background
<SAInputNumber v-model="this.attendance.gcInputFileIDColumn"
               :disabled="this.loading"
               :hasError="this.v$.attendance.gcInputFileIDColumn.$error"
               errorMessage="Please provide a column number."
               :useGrouping="false"
               label="What column number is the Hokie ID represented in the file?"
               @update:isError="this.v$.attendance.gcInputFileIDColumn.$reset();"/>

-- On white background
<SAInputNumber v-model="this.attendance.gcInputFileIDColumn"
               :disabled="this.loading"
               :hasError="this.v$.attendance.gcInputFileIDColumn.$error"
               errorMessage="Please provide a column number."
               :useGrouping="false"
               label="What column number is the Hokie ID represented in the file?"
               :onWhiteBackground="true"
               @update:isError="this.v$.attendance.gcInputFileIDColumn.$reset();"/>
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
      theInputID: null,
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
    currency: {type: [null, String], default: 'USD'},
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
                 :invalid="isError"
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
                 @update:modelValue="this.$emit('update:modelValue', $event)"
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
