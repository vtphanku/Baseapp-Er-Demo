// Provides the DatePicker element. // @version 2.1.3_483_e5e57ea_2025-06-06_13:02:49
<script>
import DatePicker from 'primevue/datepicker'
import { getUID } from '@/composables/CI4Converters.js'
import FloatLabel from 'primevue/floatlabel'
import SAHelpText from '@/components/standard/SAHelpText.vue'
/*
Usage:

-- On dark background
<SADatePicker v-model="this.newEmployee.preferred_name"
             :hasError="this.v$.newEmployee.preferred_name.$error"
             :disabled="this.pageLoading"
             label="Preferred name"
             @update:isError="this.v$.newEmployee.preferred_name.$reset()"/>

-- On white background
<SADatePicker v-model="this.newEmployee.preferred_name"
             :hasError="this.v$.newEmployee.preferred_name.$error"
             :disabled="this.pageLoading"
             label="Preferred name"
             :hasWhiteBackground="true"
             @update:isError="this.v$.newEmployee.preferred_name.$reset()"/>
*/
export default {
  // Name of the component.
  name: 'SADatePicker',

  /** Setup **/
  setup() {},

  /** Created **/
  created() {
    this.theFieldID = this.fieldID ? this.fieldID : getUID()
    if (this.label !== undefined) this.theLabel = this.label
    if (this.errorMessage) this.theErrorMessage = this.errorMessage
    if (this.modelValue) this.theValue = this.modelValue
    this.isError = this.hasError
  },

  /** Mounted **/
  mounted() {},

  /** Data **/
  data() {
    return {
      theFieldID: this.fieldID || '',
      theLabel: 'Text Label',
      theValue: '',
      isError: false,
      theErrorMessage: 'required'
    }
  },

  /* Props */
  props: {
    /**
     * The props below are used for error messages and labels mainly
     * but also for styling outlines and float labels on both white
     * and dark background.
     */
    errorMessage: { type: String, default: 'An error occurred' },
    fieldID: { type: String, default: '' },
    hasError: { type: Boolean, default: false },
    hasWhiteBackground: { type: Boolean, default: false },
    label: { type: String, default: '' },
    helpText: { type: String, default: '' },
    floatTheLabel: { type: Boolean, default: true },
    required: { type: [Boolean, null], default: null },
    /**
     * The following props come directly from the DatePicker component in PrimeVue.
     */
    appendTo: { type: [HTMLElement, String], default: 'body' },
    ariaLabel: { type: String, default: null },
    ariaLabelledby: { type: String, default: null },
    breakpoint: { type: String, default: '769px' },
    clearButtonProps: { type: Object, default: null },
    dateFormat: { type: String, default: null },
    disabled: { type: Boolean, default: false },
    disabledDates: { type: Array, default: null },
    disabledDays: { type: Array, default: null },
    dt: { type: [Object, null], default: null },
    fluid: { type: Boolean, default: null },
    formControl: { type: Object, default: null },
    hideOnDateTimeSelect: { type: Boolean, default: false },
    hideOnRangeSelection: { type: Boolean, default: false },
    hourFormat: { type: String, default: '24' },
    icon: { type: String, default: null },
    iconDisplay: { type: String, default: 'button' },
    inline: { type: Boolean, default: false },
    inputClass: { type: [String, Object], default: null },
    inputId: { type: String, default: null },
    inputStyle: { type: Object, default: null },
    invalid: { type: Boolean, default: false },
    manualInput: { type: Boolean, default: true },
    maxDate: { type: Date, default: null },
    maxDateCount: { type: Number, default: null },
    minDate: { type: Date, default: null },
    modelValue: { type: [null, Date, Array], default: null },
    name: { type: String, default: null },
    navigatorButtonProps: { type: Object, default: null },
    numberOfMonths: { type: Number, default: 1 },
    panelClass: { type: [String, Object], default: null },
    panelStyle: { type: Object, default: null },
    placeholder: { type: String, default: null },
    pt: { type: Object, default: null },
    ptOptions: { type: [Object, null], default: null },
    readonly: { type: Boolean, default: false },
    responsiveOptions: { type: Array, default: null },
    selectOtherMonths: { type: Boolean, default: false },
    selectionMode: { type: String, default: 'single' },
    shortYearCutoff: { type: String, default: '+10' },
    showButtonBar: { type: Boolean, default: false },
    showIcon: { type: Boolean, default: false },
    showOnFocus: { type: Boolean, default: true },
    showOtherMonths: { type: Boolean, default: false },
    showSeconds: { type: Boolean, default: false },
    showTime: { type: Boolean, default: false },
    showWeek: { type: Boolean, default: false },
    size: { type: String, default: null },
    stepHour: { type: Number, default: 1 },
    stepMinute: { type: Number, default: 1 },
    stepSecond: { type: Number, default: 1 },
    timeOnly: { type: Boolean, default: false },
    timeSeparator: { type: String, default: ':' },
    timepickerButtonProps: { type: Object, default: null },
    todayButtonProps: { type: Object, default: null },
    unstyled: { type: Boolean, default: false },
    variant: { type: [null, String], default: null },
    view: { type: String, default: 'date' }
  },

  /* Emits */
  emits: ['update:is-error', 'update:model-value', 'update:validate'],

  /* Directives */
  directives: {},

  /* Components */
  components: {
    SAHelpText,
    FloatLabel,
    DatePicker
  },

  /* Methods */
  methods: {
    /**
     * Returns the classes for the DatePicker.
     * @returns {string}
     */
    getClasses() {
      let classes = ''
      if (this.hasWhiteBackground) {
        classes += ' outline-color'
      } else {
        classes += ' outline-color-for-dark'
      }
      if (this.hasError) {
        classes += ' p-invalid'
      }
      return classes
    },
    /**
     * Returns the classes for the input.
     * @returns {string}
     */
    getInputClasses() {
      let classes = ''
      if (!this.hasWhiteBackground) {
        classes += ' dark'
      }
      if (this.hasError) {
        classes += ' p-invalid'
      }
      return classes
    },
    /**
     * Returns the classes for the float label.
     * @returns {string}
     */
    getFloatLabelClasses() {
      let classes = ''
      if (this.hasWhiteBackground) {
        classes += ' floatlabel_white_background'
      } else {
        classes += ' floatlabel_dark_background'
      }
      return classes
    },
    /**
     * Returns the classes for the non-float label.
     * @returns {string}
     */
    getNonFloatLabelClasses() {
      let classes = 'mb-0'
      if (this.hasWhiteBackground) {
        classes += ' not-floating-label'
      } else {
        classes += ' not-floating-label-dark'
      }
      return classes
    },
    /**
     * Resets the error state.
     */
    resetError() {
      this.isError = false
      this.$emit('update:is-error')
    }
  },

  /** Watch **/
  watch: {
    /**
     * Watches for updates to the model value prop.
     * @param newValue The new value.
     */
    modelValue(newValue) {
      this.theValue = newValue
    },

    /**
     * Watches for the changes in the has error prop.
     * @param newValue The new value.
     */
    hasError(newValue) {
      this.isError = newValue
      this.theErrorMessage = this.$props.errorMessage
    }
  }
}
</script>

<template>
  <template v-if="floatTheLabel">
  <!--suppress JSValidateTypes -->
  <FloatLabel :class="this.getFloatLabelClasses()">
    <DatePicker
        v-model="theValue"
      :append-to="appendTo"
      :aria-label="ariaLabel"
      :aria-labelledby="ariaLabelledby"
      :breakpoint="breakpoint"
      :class="this.getClasses()"
      :clear-button-props="clearButtonProps"
      :date-format="dateFormat"
      :disabled-dates="disabledDates"
      :disabled-days="disabledDays"
      :disabled="disabled"
      :dt="dt"
      :fluid="fluid"
      :form-control="formControl"
      :hide-on-date-time-select="hideOnDateTimeSelect"
      :hide-on-range-selection="hideOnRangeSelection"
      :hour-format="hourFormat"
      :icon-display="iconDisplay"
      :icon="icon"
      :inline="inline"
      :inputClass="this.getInputClasses()"
      :inputId="theFieldID"
      :input-style="inputStyle"
      :invalid="invalid"
      :manual-input="manualInput"
      :max-date-count="maxDateCount"
      :max-date="maxDate"
      :min-date="minDate"
      :name="name"
      :navigator-button-props="navigatorButtonProps"
      :number-of-months="numberOfMonths"
      :panel-class="panelClass"
      :panel-style="panelStyle"
      :placeholder="placeholder"
      :pt-options="ptOptions"
      :pt="pt"
      :readonly="readonly"
      :responsive-options="responsiveOptions"
      :select-other-months="selectOtherMonths"
      :selection-mode="selectionMode"
      :short-year-cutoff="shortYearCutoff"
      :show-button-bar="showButtonBar"
      :show-icon="showIcon"
      :show-on-focus="showOnFocus"
      :show-other-months="showOtherMonths"
      :show-seconds="showSeconds"
      :show-time="showTime"
      :show-week="showWeek"
      :size="size"
      :step-hour="stepHour"
      :step-minute="stepMinute"
      :step-second="stepSecond"
      :time-only="timeOnly"
      :time-separator="timeSeparator"
      :timepicker-button-props="timepickerButtonProps"
      :today-button-props="todayButtonProps"
      :unstyled="unstyled"
      :variant="variant"
      :view="view"
        @blur="this.$emit('update:validate', $event.value)"
      @focus="this.resetError()"
      @update:modelValue="this.$emit('update:model-value', $event)"
      />
    <label :for="theFieldID">
        <span v-if="required" class="required">*</span>
        {{ ' ' + theLabel }}
    </label>
  </FloatLabel>
    <SAHelpText :hasWhiteBackground="hasWhiteBackground" :helpText="helpText" />
  </template>
  <template v-else>
    <label :for="theFieldID" :class="this.getNonFloatLabelClasses()">
      <span v-if="required" class="required">*</span>
      {{ ' ' + theLabel }}
    </label>
    <DatePicker
      v-model="theValue"
      :append-to="appendTo"
      :aria-label="ariaLabel"
      :aria-labelledby="ariaLabelledby"
      :breakpoint="breakpoint"
      :class="this.getClasses()"
      :clear-button-props="clearButtonProps"
      :date-format="dateFormat"
      :disabled-dates="disabledDates"
      :disabled-days="disabledDays"
      :disabled="disabled"
      :dt="dt"
      :fluid="fluid"
      :form-control="formControl"
      :hide-on-date-time-select="hideOnDateTimeSelect"
      :hide-on-range-selection="hideOnRangeSelection"
      :hour-format="hourFormat"
      :icon-display="iconDisplay"
      :icon="icon"
      :inline="inline"
      :inputClass="this.getInputClasses()"
      :inputId="theFieldID"
      :input-style="inputStyle"
      :invalid="invalid"
      :manual-input="manualInput"
      :max-date-count="maxDateCount"
      :max-date="maxDate"
      :min-date="minDate"
      :name="name"
      :navigator-button-props="navigatorButtonProps"
      :number-of-months="numberOfMonths"
      :panel-class="panelClass"
      :panel-style="panelStyle"
      :placeholder="placeholder"
      :pt-options="ptOptions"
      :pt="pt"
      :readonly="readonly"
      :responsive-options="responsiveOptions"
      :select-other-months="selectOtherMonths"
      :selection-mode="selectionMode"
      :short-year-cutoff="shortYearCutoff"
      :show-button-bar="showButtonBar"
      :show-icon="showIcon"
      :show-on-focus="showOnFocus"
      :show-other-months="showOtherMonths"
      :show-seconds="showSeconds"
      :show-time="showTime"
      :show-week="showWeek"
      :size="size"
      :step-hour="stepHour"
      :step-minute="stepMinute"
      :step-second="stepSecond"
      :time-only="timeOnly"
      :time-separator="timeSeparator"
      :timepicker-button-props="timepickerButtonProps"
      :today-button-props="todayButtonProps"
      :unstyled="unstyled"
      :variant="variant"
      :view="view"
      @blur="this.$emit('update:validate', $event.value)"
      @focus="this.resetError()"
      @update:modelValue="this.$emit('update:model-value', $event)"
    />
    <SAHelpText :hasWhiteBackground="hasWhiteBackground" :helpText="helpText" />
  </template>
  <small v-if="isError" class="p-error" :class="helpText !== '' ? 'mt-2' : ''">
    {{ theErrorMessage }}
  </small>
</template>

<!-- Add "scoped" attribute to limit CSS to this component only -->
<style scoped>
.floatlabel_white_background.p-floatlabel span ~ label {
  color: #fff !important;
}
/*noinspection CssUnusedSymbol*/
.floatlabel_white_background.p-floatlabel span:has(.p-filled) ~ label {
  color: #000 !important;
}
.floatlabel_white_background.p-floatlabel span.p-filled ~ label,
.floatlabel_white_background.p-floatlabel span:focus-within ~ label,
.floatlabel_white_background.p-floatlabel span:focus ~ label {
  color: #000 !important;
}
.floatlabel_dark_background.p-floatlabel span ~ label,
.floatlabel_dark_background.p-floatlabel span.p-filled ~ label,
.floatlabel_dark_background.p-floatlabel span:focus ~ label {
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
.outline-color:not(.p-disabled):focus-within > .p-datepicker-input {
  outline: 2px dashed var(--vt-impactOrange-9s);
  outline-offset: 3px;
}
/*noinspection CssUnusedSymbol*/
.outline-color:not(.p-disabled) > .p-datepicker-input {
  outline: 2px dashed var(--vt-impactOrange-9s);
  outline-offset: 0;
}
/*noinspection CssUnusedSymbol*/
.outline-color .p-datepicker-input {
  outline: 1px solid var(--vt-impactOrange-9s);
  outline-offset: 3px;
}
/*noinspection CssUnusedSymbol*/
.outline-color-for-dark:not(.p-disabled):focus-within .p-datepicker-input {
  outline: 2px dashed var(--vt-white);
  outline-offset: 3px;
}
/*noinspection CssUnusedSymbol*/
.outline-color-for-dark:not(.p-disabled) .p-datepicker-input {
  outline: 2px dashed var(--vt-white);
  outline-offset: 0;
}
/*noinspection CssUnusedSymbol*/
.outline-color-for-dark .p-datepicker .p-datepicker-input {
  outline: 1px solid var(--vt-white);
  outline-offset: 0;
}
</style>
