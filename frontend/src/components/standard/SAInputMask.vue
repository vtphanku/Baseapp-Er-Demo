// Provides a input mask field.
// * @version 0.1.0_209_2bd2f31_2024-05-21_15:41:55
<script>

import {getUID} from "@/composables/CI4Converters.js";
import FloatLabel from 'primevue/floatlabel';
import InputMask from "primevue/inputmask";

/*
Usage:

-- On dark background
<SAInputMask v-model="this.newEmployee.phone_number"
               :hasError="this.v$.newEmployee.phone_number.$error"
               :is-loading="this.pageLoading"
               mask="999999999"
               label="Employee phone number"
               @update:isError="this.v$.newEmployee.phone_number.$reset()"/>

-- On white background
<SAInputMask v-model="this.newEmployee.phone_number"
               :hasError="this.v$.newEmployee.phone_number.$error"
               :is-loading="this.pageLoading"
               mask="999999999"
               :onWhiteBackground="true"
               label="Employee phone number"
               @update:isError="this.v$.newEmployee.phone_number.$reset()"/>
*/

export default {
  // Name of the component.
  name: 'SAInputMask',

  /** Setup **/
  setup() {
  },

  /** Created **/
  created() {
    this.theFieldID = this.fieldID ? this.fieldID : getUID();
    if (this.label !== undefined) this.theLabel = this.label;
    if (this.errorMessage) this.theErrorMessage = this.errorMessage;
    if (this.modelValue) this.theValue = this.modelValue;
    if (this.mask) this.theMask = this.mask;
    this.isError = this.hasError;
  },

  /** Mounted **/
  mounted() {
  },

  /** Data **/
  data() {
    return {
      theFieldID: '',
      theLabel: 'Input Mask',
      theMask: '',
      theValue: '',
      isError: false,
      theErrorMessage: "required",
    }
  },

  /* Props */
  props: {
    modelValue: {type: [null, String], default: null},
    slotChar: {type: String, default: '_'},
    mask: {type: [null, String], default: null},
    autoClear: {type: Boolean, default: true},
    unmask: Boolean,
    readonly: Boolean,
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
    InputMask,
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
    <InputMask :id="theFieldID"
               v-model="theValue"
               :class="{'p-invalid': isError, 'max_width': maxWidth}"
               :disabled="disabled"
               :invalid="isError"
               :mask="theMask"
               :pt="pt"
               :ptOptions="ptOptions"
               :unmask="true"
               @blur="this.$emit('update:modelValue', $event.target.value)"
               @focus="this.isError = false; this.$emit('update:isError')"/>
    <label :for="theFieldID">{{ theLabel }}</label>
  </FloatLabel>
  <small v-if="isError" class="p-error">{{ theErrorMessage }}</small>
</template>

<style scoped>
.max_width {
  width: 100%;
}

.p-float-label > label {
  color: #fff;
}

.float_label_white_background.p-float-label input.p-filled ~ label,
.float_label_white_background.p-float-label input:focus ~ label {
  color: #000;
  font-size: 12px;
}
</style>
