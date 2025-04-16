// Provides the DatePicker element. // @version 2.0.0_293_63302a0_2025-04-16_15:55:11

<script>
import DatePicker from 'primevue/datepicker'
import { getUID } from '@/composables/CI4Converters.js'
import FloatLabel from 'primevue/floatlabel'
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
             :onWhiteBackground="true"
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
  },

  /** Mounted **/
  mounted() {},

  /** Data **/
  data() {
    return {
      theFieldID: this.fieldID || '',
    }
  },

  /* Props */
  props: {
      /**
       * The value of the component, as a Date object or an array of Date objects.
       */
      modelValue: {
        type: [null, Date, Array],
        default: null
      },
      /**
       * The value of the component, as a Date object or an array of Date objects when not controlled by modelValue.
       */
      defaultValue: {
        type: [null, Date, Array],
        default: null
      },
      /**
       * The name attribute for the element (used when submitting the form).
       */
      name: {
        type: String,
        default: null
      },
      /**
       * Determines whether the DatePicker allows selecting a single date, multiple dates, or a range of dates.
       */
      selectionMode: {
        type: String,
        default: 'single'
      },
      /**
       * The format of the date (defaults to PrimeVue Locale configuration).
       */
      dateFormat: {
        type: String,
        default: null
      },
      /**
       * Displays the DatePicker as inline instead of an overlay.
       */
      inline: {
        type: Boolean,
        default: false
      },
      /**
       * Whether to show days in other months.
       */
      showOtherMonths: {
        type: Boolean,
        default: false
      },
      /**
       * Whether days in other months shown before or after the current month are selectable.
       */
      selectOtherMonths: {
        type: Boolean,
        default: false
      },
      /**
       * When enabled, displays a button with an icon next to the input.
       */
      showIcon: {
        type: Boolean,
        default: false
      },
      /**
       * Icon position of the component. This only applies if the showIcon option is set to true.
       */
      iconDisplay: {
        type: String,
        default: 'button'
      },
      /**
       * Icon of the datepicker button.
       */
      icon: {
        type: String,
        default: null
      },
      /**
       * Icon to show in the previous button.
       */
      prevIcon: {
        type: String,
        default: null
      },
      /**
       * Icon to show in the next button.
       */
      nextIcon: {
        type: String,
        default: null
      },

      /**
       * Icon to show in each of the increment buttons.
       */
      incrementIcon: {
        type: String,
        default: null
      },
      /**
       * Icon to show in each of the decrement buttons.
       */
      decrementIcon: {
        type: String,
        default: null
      },
      /**
       * Number of months to display.
       */
      numberOfMonths: {
        type: Number,
        default: 1
      },
      /**
       * An array of options for responsive design.
       */
      responsiveOptions: {
        type: Array,
        default: null
      },
      /**
       * The breakpoint to define the maximum width boundary for the datepicker panel.
       */
      breakpoint: {
        type: String,
        default: '769px'
      },
      /**
       * Type of view to display.
       */
      view: {
        type: String,
        default: 'date'
      },
      /**
       * The minimum selectable date.
       */
      minDate: {
        type: Date,
        default: null
      },
      /**
       * The maximum selectable date.
       */
      maxDate: {
        type: Date,
        default: null
      },
      /**
       * Array with dates to disable.
       */
      disabledDates: {
        type: Array,
        default: null
      },
      /**
       * Array with disabled weekday numbers.
       */
      disabledDays: {
        type: Array,
        default: null
      },
      /**
       * Maximum number of selectable dates in multiple mode.
       */
      maxDateCount: {
        type: Number,
        default: null
      },
      /**
       * When disabled, the datepicker will not be visible with input focus.
       */
      showOnFocus: {
        type: Boolean,
        default: true
      },
      /**
       * Whether to automatically manage layering.
       */
      autoZIndex: {
        type: Boolean,
        default: true
      },
      /**
       * Base zIndex value to use in layering.
       */
      baseZIndex: {
        type: Number,
        default: 0
      },
      /**
       * Whether to display today and clear buttons at the footer.
       */
      showButtonBar: {
        type: Boolean,
        default: false
      },
      /**
       * The cutoff year for determining the century for a date.
       */
      shortYearCutoff: {
        type: String,
        default: '+10'
      },
      /**
       * Whether to display the timepicker.
       */
      showTime: {
        type: Boolean,
        default: false
      },
      /**
       * Whether to display the timepicker only.
       */
      timeOnly: {
        type: Boolean,
        default: false
      },
      /**
       * Specifies the hour format.
       */
      hourFormat: {
        type: String,
        default: '24'
      },
      /**
       * Hours to change per step.
       */
      stepHour: {
        type: Number,
        default: 1
      },
      /**
       * Minutes to change per step.
       */
      stepMinute: {
        type: Number,
        default: 1
      },
      /**
       * Seconds to change per step.
       */
      stepSecond: {
        type: Number,
        default: 1
      },
      /**
       * Whether to show the seconds in the time picker.
       */
      showSeconds: {
        type: Boolean,
        default: false
      },
      /**
       * Whether to hide the overlay on date selection when showTime is enabled.
       */
      hideOnDateTimeSelect: {
        type: Boolean,
        default: false
      },
      /**
       * Whether to hide the overlay on date selection when selectionMode is range.
       */
      hideOnRangeSelection: {
        type: Boolean,
        default: false
      },
      /**
       * Separator of the time selector.
       */
      timeSeparator: {
        type: String,
        default: ':'
      },
      /**
       * When enabled, the datepicker will show week numbers.
       */
      showWeek: {
        type: Boolean,
        default: false
      },
      /**
       * Whether to allow entering the date manually via typing.
       */
      manualInput: {
        type: Boolean,
        default: true
      },
      /**
       * Defines the size of the component.
       */
      size: {
        type: String,
        default: null
      },
      /**
       * When present, it specifies that the component should have an invalid state style.
       */
      invalid: {
        type: Boolean,
        default: false
      },
      /**
       * When present, it specifies that the component should be disabled.
       */
      disabled: {
        type: Boolean,
        default: false
      },
      /**
       * Specifies the input variant of the component.
       */
      variant: {
        type: [null, String],
        default: null
      },
      /**
       * When present, it specifies that an input field is read-only.
       */
      readonly: {
        type: Boolean,
        default: false
      },
      /**
       * Placeholder text for the input.
       */
      placeholder: {
        type: String,
        default: null
      },
      /**
       * A valid query selector or an HTMLElement to specify where the overlay gets attached.
       */
      appendTo: {
        type: [HTMLElement, String],
        default: 'body'
      },
      /**
       * Identifier of the underlying input element.
       */
      inputId: {
        type: String,
        default: null
      },
      /**
       * Inline style of the input field.
       */
      inputStyle: {
        type: Object,
        default: null
      },
      /**
       * Style class of the input field.
       */
      inputClass: {
        type: [String, Object],
        default: null
      },
      /**
       * Inline style of the overlay panel.
       */
      panelStyle: {
        type: Object,
        default: null
      },
      /**
       * Style class of the overlay panel.
       */
      panelClass: {
        type: [String, Object],
        default: null
      },
      /**
       * Used to pass all properties of the ButtonProps to the today button component.
       */
      todayButtonProps: {
        type: Object,
        default: null
      },
      /**
       * Used to pass all properties of the ButtonProps to the clear button component.
       */
      clearButtonProps: {
        type: Object,
        default: null
      },
      /**
       * Used to pass all properties of the ButtonProps to the navigator button component.
       */
      navigatorButtonProps: {
        type: Object,
        default: null
      },
      /**
       * Used to pass all properties of the ButtonProps to the timepicker button component.
       */
      timepickerButtonProps: {
        type: Object,
        default: null
      },
      /**
       * Spans 100% width of the container when enabled.
       */
      fluid: {
        type: Boolean,
        default: null
      },
      /**
       * Establishes relationships between the component and label(s) where its value should be one or more element IDs.
       */
      ariaLabelledby: {
        type: String,
        default: null
      },
      /**
       * Establishes a string value that labels the component.
       */
      ariaLabel: {
        type: String,
        default: null
      },
      /**
       * Form control object, typically used for handling validation and form state.
       */
      formControl: {
        type: Object,
        default: null
      },
      /**
       * It generates scoped CSS variables using design tokens for the component.
       */
      dt: {
        type: [Object, null],
        default: null
      },
      /**
       * Used to pass attributes to DOM elements inside the component.
       */
      pt: {
        type: Object,
        default: null
      },
      /**
       * Used to configure passthrough(pt) options of the component.
       */
      ptOptions: {
        type: [Object, null],
        default: null
      },
      /**
       * When enabled, it removes component-related styles in the core.
       */
      unstyled: {
        type: Boolean,
        default: false
      },
    /**
     * Unique identifier of the component.
     */
    fieldID: {
      type: String,
      default: ''
    },
    /**
     * When enabled, it specifies that the component is on a dark background.
     */
    onWhiteBackground: {
      type: Boolean,
      default: false
    },
    /**
     * The function to call when the date is selected.
     */
    onDateSelect: {
      type: Function,
      default: () => {}
    },
    /**
     * The label for the input field.
     */
    label: {
      type: String,
      default: ''
    },
    /**
     * Whether the component has an error.
     */
    hasError: {
      type: Boolean,
      default: false
    },
    /**
     * The error message to display.
     */
    errorMessage: {
      type: String,
      default: 'An error occurred'
    }
  },

  /* Emits */
  emits: ['dateSelect'],

  /* Directives */
  directives: {},

  /* Components */
  components: {
    FloatLabel,
    DatePicker
  },

  /* Methods */
  methods: {
    /**
     * Returns the classes for the button.
     * @returns {string}
     */
    getClasses() {
      let classes = ''
      if (this.onWhiteBackground) {
        classes += ' outline-color'
      } else {
        classes += ' outline-color-for-dark'
      }
      if (this.hasError) classes += ' p-invalid'
      return classes
    },
    /**
     * Returns the classes for the float label.
     * @returns {string}
     */
    getFloatLabelClasses() {
      let classes = ''
      if (this.onWhiteBackground) {
        classes += ' floatlabel_white_background'
      } else {
        classes += ' floatlabel_dark_background'
      }
      return classes
    }
  },

  /** Watch **/
  watch: {}
}
</script>

<template>
  <!--suppress JSValidateTypes -->
  <FloatLabel :class="this.getFloatLabelClasses()">
    <DatePicker
      v-bind="{ ...this.$props }"
      v-model="this.$props.modelValue"
      :input-class="this.getClasses()"
      :id="theFieldID"
      @dateSelect="onDateSelect"
    />
    <label :for="this.$props.inputId">{{ label }}</label>
  </FloatLabel>
  <small v-if="hasError" class="p-error">{{ errorMessage }}</small>
</template>

<!-- Add "scoped" attribute to limit CSS to this component only -->
<style scoped>
.floatlabel_white_background.p-floatlabel span ~ label{
  color: #fff!important;
}

.floatlabel_white_background.p-floatlabel span.p-filled ~ label,
.floatlabel_white_background.p-floatlabel span:focus-within ~ label,
.floatlabel_white_background.p-floatlabel span:focus ~ label {
  color: #000!important;
}

.floatlabel_dark_background.p-floatlabel span ~ label,
.floatlabel_dark_background.p-floatlabel span.p-filled ~ label,
.floatlabel_dark_background.p-floatlabel span:focus ~ label {
  color: #fff!important;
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
