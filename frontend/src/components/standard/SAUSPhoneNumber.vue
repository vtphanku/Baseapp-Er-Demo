// Provides a input field for accepting US phone numbers.
// * @version 1.7.1_206_f7d385a_2024-05-16_15:45:58
<script>

import {getUID} from "@/composables/CI4Converters.js";
import FloatLabel from 'primevue/floatlabel';
import InputMask from "primevue/inputmask";

/*
Usage:

-- On dark background
<SAUSPhoneNumber v-model="this.newEmployee.phone_number"
               :hasError="this.v$.newEmployee.phone_number.$error"
               :is-loading="this.pageLoading"
               label="Employee phone number"
               @update:isError="this.v$.newEmployee.phone_number.$reset()"/>

-- On white background
<SAUSPhoneNumber v-model="this.newEmployee.phone_number"
               :hasError="this.v$.newEmployee.phone_number.$error"
               :is-loading="this.pageLoading"
               :onWhiteBackground="true"
               label="Employee phone number"
               @update:isError="this.v$.newEmployee.phone_number.$reset()"/>
*/

export default {
  // Name of the component.
  name: 'SAUSPhoneNumber',

  /** Setup **/
  setup() {
  },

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
  },

  /** Data **/
  data() {
    return {
      theFieldID: '',
      theLabel: 'Phone number',
      phoneMask: "(999) 999-9999",
      theValue: '',
      isError: false,
      theErrorMessage: "Phone number is required.",
    }
  },

  /* Props */
  props: {
    hasError: Boolean,
    errorMessage: String,
    modelValue: String,
    disabled: Boolean,
    fieldID: String,
    label: String,
    // Defines if the float label will turn dark when the element has focus.
    onWhiteBackground: Boolean,
    // Determines if the control will take the full width of the container.
    maxWidth: {
      type: Boolean,
      default: true
    }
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
    InputMask,
  },

  /* Methods */
  methods: {},

  /** Watch **/
  watch: {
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
    <InputMask :id="theFieldID"
               v-model="theValue"
               :class="{'p-invalid': isError, 'max_width': maxWidth}"
               :disabled="disabled"
               :mask="phoneMask"
               :unmask="true"
               @focus="this.isError = false; this.$emit('update:isError')"
               @blur="this.$emit('update:modelValue', $event.target.value)"
    />
    <label :for="theFieldID">{{ theLabel }}</label>
  </FloatLabel>
  <small v-if="isError" class="p-error">{{ theErrorMessage }}</small>
</template>

<style scoped>
.max_width {
  width: 100%;
}

.p-float-label>label {
  color: #fff;
}

.float_label_white_background.p-float-label input.p-filled~label,
.float_label_white_background.p-float-label input:focus~label {
  color: #000;
  font-size: 12px;
}
</style>
