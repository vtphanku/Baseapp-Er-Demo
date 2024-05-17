// Provides a calendar web control
// * @version 1.7.1_207_4b0c951_2024-05-17_14:46:12
<script>

import {getUID} from "@/composables/CI4Converters.js";
import FloatLabel from 'primevue/floatlabel';
import Calendar from "primevue/calendar";

/*
Usage:

-- On dark background
<SACalendar v-model="this.date"
            :hasError="this.v$.date.$error"
            :disabled="this.dateDisabled"
            label="Date"
            @update:isError="this.v$.date.$reset()"/>

-- On white background
<SACalendar v-model="this.date"
            :hasError="this.v$.date.$error"
            :disabled="this.dateDisabled"
            label="Date"
            :onWhiteBackground="true"
            @update:isError="this.v$.date.$reset()"/>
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
      theInputID: '',
      theLabel: 'The label',
      theValue: '',
      isError: false,
      theErrorMessage: "Please select a date.",
    }
  },

  /* Props */
  props: {
    modelValue: {types: [null | Date | Array], default: null},
    selectionMode: {types: ['multiple' | 'range' | 'single'], default: 'single'},
    dateFormat: {type: String, default: 'yy-mm-dd'},
    inline: Boolean,
    showOtherMonths: {type: Boolean, default: true},
    iconDisplay: {types: ['input' | 'button'], default: 'button'},
    breakpoint: {type: String, default: '769px'},
    numberOfMonths: {type: Number, default: 1},
    minDate: {types: [null, Date], default: null},
    maxDate: {types: [null, Date], default: null},
    disabledDates: {types: [null, Array], default: null},
    disabledDays: {types: [null, Array], default: null},
    showTime: Boolean,
    timeOnly: Boolean,
    hourFormat: {types: ['12' | '14' | undefined], default: '24'},
    stepHour: {type: Number, default: 1},
    stepMinute: {type: Number, default: 1},
    manualInput: {type: Boolean, default: true},
    readOnly: Boolean,
    pt: {types: [null | Object], default: null},
    ptOptions: {types: [null | Object], default: null},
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
    Calendar,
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
    <Calendar :id="theFieldID"
              :inputId="theInputID"
              v-model="theValue"
              :invalid="isError"
              :breakpoint="breakpoint"
              :inputClass="{'p-invalid': isError, 'max_width': maxWidth}"
              :dateFormat="dateFormat"
              :disabled="disabled"
              :disabledDates="disabledDates"
              :disabledDays="disabledDays"
              :hourFormat="hourFormat"
              :iconDisplay="iconDisplay"
              :inline="inline"
              :manualInput="manualInput"
              :maxDate="maxDate"
              :minDate="minDate"
              :modelValue="modelValue"
              :numberOfMonths="numberOfMonths"
              :readOnly="readOnly"
              :selectionMode="selectionMode"
              :showOtherMonths="showOtherMonths"
              :showTime="showTime"
              :stepHour="stepHour"
              :stepMinute="stepMinute"
              :timeOnly="timeOnly"
              :pt="pt"
              :ptOptions="ptOptions"
              @update:modelValue="this.$emit('update:modelValue', $event)"
              @focus="this.isError = false; this.$emit('update:isError')"/>
    <label :for="theInputID">{{ theLabel }}</label>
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
