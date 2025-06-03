// Provides a calendar web control
// * @version 2.0.0_287_6ebb6c3_2025-04-15_10:12:09
<script>

import {getUID} from "@/composables/CI4Converters.js";
import FloatLabel from 'primevue/floatlabel';
import DatePicker from "primevue/datepicker";
import Tooltip from "primevue/tooltip";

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
    modelValue: {type: [null, Date, Array], default: null},
    selectionMode: {type: null, default: 'single'},
    dateFormat: {type: String, default: 'yy-mm-dd'},
    inline: Boolean,
    showOtherMonths: {type: Boolean, default: true},
    iconDisplay: {type: null, default: 'button'},
    breakpoint: {type: String, default: '769px'},
    numberOfMonths: {type: Number, default: 1},
    minDate: {type: [null, Date], default: null},
    maxDate: {type: [null, Date], default: null},
    disabledDates: {type: [null, Array], default: null},
    disabledDays: {type: [null, Array], default: null},
    showTime: Boolean,
    timeOnly: Boolean,
    hourFormat: {type: null, default: '24'},
    stepHour: {type: Number, default: 1},
    stepMinute: {type: Number, default: 1},
    manualInput: {type: Boolean, default: true},
    readOnly: Boolean,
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
  directives: {
    'tooltip': Tooltip,
  },

  /* Components */
  components: {
    FloatLabel,
    DatePicker,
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
    <DatePicker v-tooltip="'Click on the month or year for quick change.'"
        :id="theFieldID"
              v-model="theValue"
              :breakpoint="breakpoint"
              :dateFormat="dateFormat"
              :disabled="disabled"
              :disabledDates="disabledDates"
              :disabledDays="disabledDays"
              :hourFormat="hourFormat"
              :iconDisplay="iconDisplay"
              :inline="inline"
              :inputClass="{'p-invalid': isError, 'max_width': maxWidth}"
              :inputId="theInputID"
              :invalid="isError"
              :manualInput="manualInput"
              :maxDate="maxDate"
              :minDate="minDate"
              :modelValue="modelValue"
              :numberOfMonths="numberOfMonths"
              :pt="pt"
              :ptOptions="ptOptions"
              :readOnly="readOnly"
              :selectionMode="selectionMode"
              :showOtherMonths="showOtherMonths"
              :showTime="showTime"
              :stepHour="stepHour"
              :stepMinute="stepMinute"
              :timeOnly="timeOnly"
              @focus="this.isError = false; this.$emit('update:isError')"
              @update:modelValue="this.$emit('update:modelValue', $event)"/>
    <label :for="theInputID">{{ theLabel }}</label>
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
