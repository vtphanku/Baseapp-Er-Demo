// Provides a calendar web control
// * @version 1.7.1_206_f7d385a_2024-05-16_15:45:58
<script>

import {getUID} from "@/composables/CI4Converters.js";
import FloatLabel from 'primevue/floatlabel';
import Textarea from "primevue/textarea";

/*
Usage:

-- On dark background
<SATextArea v-model="this.newEmployee.preferred_name"
             :hasError="this.v$.newEmployee.preferred_name.$error"
             :disabled="this.pageLoading"
             label="Preferred name"
             @update:isError="this.v$.newEmployee.preferred_name.$reset()"/>

-- On white background
<SATextArea v-model="this.newEmployee.preferred_name"
             :hasError="this.v$.newEmployee.preferred_name.$error"
             :disabled="this.pageLoading"
             label="Preferred name"
             :onWhiteBackground="true"
             @update:isError="this.v$.newEmployee.preferred_name.$reset()"/>
*/

export default {
  // Name of the component.
  name: 'SACalendar',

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
      theLabel: 'The label',
      theValue: '',
      isError: false,
      theErrorMessage: "Please provide the requested information.",
    }
  },

  /* Props */
  props: {
    dateFormat: {type: String, default: 'yy-mm-dd'},
    selectionMode: {type: String, default: 'single'},
    numberOfMonths: {type: Number, default: 1},
    minDate: {type: [null, Date], default: null},
    maxDate: {type: [null, Date], default: null},
    disabledDays: {type: [null, Array], default: null,},

    showTime: Boolean,
    timeOnly: Boolean,
    hourFormat: {type: String, default: '24'},
    inline: Boolean,
    modelValue: String,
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
    Textarea,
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


  <Calendar id="DOE"
            v-model="newEmployee.date_of_employment"
            :class="{'p-invalid': v$.newEmployee.pid.$error, 'max_width': true}"
            :dateFormat="dateFormat"
            :disabled="loading"
            @focus="v$.newEmployee.pid.$reset();"
  />


  <FloatLabel :class="{'float_label_white_background': onWhiteBackground}">
    <Textarea v-model.trim="theValue"
              :class="{'p-invalid': isError, 'max_width': maxWidth}"
              :cols="cols"
              :disabled="disabled"
              :rows="rows"
              @blur="this.$emit('update:modelValue', $event.target.value)"
              @focus="this.isError = false; this.$emit('update:isError')"
    />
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
