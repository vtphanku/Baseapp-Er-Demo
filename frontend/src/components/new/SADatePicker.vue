// Provides the DatePicker element. // @version 2.0.0_289_1bf6d6d_2025-04-15_17:51:15

<script>
import DatePicker from 'primevue/datepicker'
import { getUID } from '@/composables/CI4Converters.js'
import FloatLabel from 'primevue/floatlabel'

export default {
  // Name of the component.
  name: 'SADatePicker',

  /** Setup **/
  setup() {},

  /** Created **/
  created() {
    this.theFieldID = this.fieldID ? this.fieldID : getUID()
    if (this.modelValue) this.theModelValue = this.modelValue
    if (this.defaultValue) this.theDefaultValue = this.defaultValue
    if (this.name) this.theName = this.name
    if (this.selectionMode) this.theSelectionMode = this.selectionMode
    if (this.dateFormat) this.theDateFormat = this.dateFormat
    if (this.inline) this.theInline = this.inline
    if (this.showOtherMonths) this.theShowOtherMonths = this.showOtherMonths
    if (this.selectOtherMonths) this.theSelectOtherMonths = this.selectOtherMonths
    if (this.showIcon) this.theShowIcon = this.showIcon
    if (this.iconDisplay) this.theIconDisplay = this.iconDisplay
    if (this.icon) this.theIcon = this.icon
    if (this.prevIcon) this.thePrevIcon = this.prevIcon
    if (this.nextIcon) this.theNextIcon = this.nextIcon
    if (this.incrementIcon) this.theIncrementIcon = this.incrementIcon
    if (this.decrementIcon) this.theDecrementIcon = this.decrementIcon
    if (this.numberOfMonths) this.theNumberOfMonths = this.numberOfMonths
    if (this.responsiveOptions) this.theResponsiveOptions = this.responsiveOptions
    if (this.breakpoint) this.theBreakpoint = this.breakpoint
    if (this.view) this.theView = this.view
    if (this.minDate) this.theMinDate = this.minDate
    if (this.maxDate) this.theMaxDate = this.maxDate
    if (this.disabledDates) this.theDisabledDates = this.disabledDates
    if (this.disabledDays) this.theDisabledDays = this.disabledDays
    if (this.maxDateCount) this.theMaxDateCount = this.maxDateCount
    if (this.showOnFocus) this.theShowOnFocus = this.showOnFocus
    if (this.autoZIndex) this.theAutoZIndex = this.autoZIndex
    if (this.baseZIndex) this.theBaseZIndex = this.baseZIndex
    if (this.showButtonBar) this.theShowButtonBar = this.showButtonBar
    if (this.shortYearCutoff) this.theShortYearCutoff = this.shortYearCutoff
    if (this.showTime) this.theShowTime = this.showTime
    if (this.timeOnly) this.theTimeOnly = this.timeOnly
    if (this.hourFormat) this.theHourFormat = this.hourFormat
    if (this.stepHour) this.theStepHour = this.stepHour
    if (this.stepMinute) this.theStepMinute = this.stepMinute
    if (this.stepSecond) this.theStepSecond = this.stepSecond
    if (this.showSeconds) this.theShowSeconds = this.showSeconds
    if (this.hideOnDateTimeSelect) this.theHideOnDateTimeSelect = this.hideOnDateTimeSelect
    if (this.hideOnRangeSelection) this.theHideOnRangeSelection = this.hideOnRangeSelection
    if (this.timeSeparator) this.theTimeSeparator = this.timeSeparator
    if (this.showWeek) this.theShowWeek = this.showWeek
    if (this.manualInput) this.theManualInput = this.manualInput
    if (this.size) this.theSize = this.size
    if (this.invalid) this.theInvalid = this.invalid
    if (this.disabled) this.theDisabled = this.disabled
    if (this.variant) this.theVariant = this.variant
    if (this.readonly) this.theReadonly = this.readonly
    if (this.placeholder) this.thePlaceholder = this.placeholder
    if (this.appendTo) this.theAppendTo = this.appendTo
    if (this.inputId) this.theInputId = this.inputId
    if (this.inputStyle) this.theInputStyle = this.inputStyle
    if (this.inputClass) this.theInputClass = this.inputClass
    if (this.panelStyle) this.thePanelStyle = this.panelStyle
    if (this.panelClass) this.thePanelClass = this.panelClass
    if (this.todayButtonProps) this.theTodayButtonProps = this.todayButtonProps
    if (this.clearButtonProps) this.theClearButtonProps = this.clearButtonProps
    if (this.navigatorButtonProps) this.theNavigatorButtonProps = this.navigatorButtonProps
    if (this.timepickerButtonProps) this.theTimepickerButtonProps = this.timepickerButtonProps
    if (this.fluid) this.theFluid = this.fluid
    if (this.ariaLabelledby) this.theAriaLabelledby = this.ariaLabelledby
    if (this.ariaLabel) this.theAriaLabel = this.ariaLabel
    if (this.formControl) this.theFormControl = this.formControl
    if (this.dt) this.theDt = this.dt
    if (this.pt) this.thePt = this.pt
    if (this.ptOptions) this.thePtOptions = this.ptOptions
    if (this.unstyled) this.theUnstyled = this.unstyled
  },

  /** Mounted **/
  mounted() {},

  /** Data **/
  data() {
    return {
      theFieldID: this.fieldID || '',
      theModelValue: this.modelValue || null,
      theDefaultValue: this.defaultValue || null,
      theName: this.name || null,
      theSelectionMode: this.selectionMode || 'single',
      theDateFormat: this.dateFormat || 'mm/dd/yy',
      theInline: this.inline || false,
      theShowOtherMonths: this.showOtherMonths || true,
      theSelectOtherMonths: this.selectOtherMonths || false,
      theShowIcon: this.showIcon || true,
      theIconDisplay: this.iconDisplay || 'button',
      theIcon: this.icon || null,
      thePrevIcon: this.prevIcon || null,
      theNextIcon: this.nextIcon || null,
      theIncrementIcon: this.incrementIcon || null,
      theDecrementIcon: this.decrementIcon || null,
      theNumberOfMonths: this.numberOfMonths || 1,
      theResponsiveOptions: this.responsiveOptions || null,
      theBreakpoint: this.breakpoint || '769px',
      theView: this.view || 'date',
      theMinDate: this.minDate || null,
      theMaxDate: this.maxDate || null,
      theDisabledDates: this.disabledDates || null,
      theDisabledDays: this.disabledDays || null,
      theMaxDateCount: this.maxDateCount || null,
      theShowOnFocus: this.showOnFocus || true,
      theAutoZIndex: this.autoZIndex || true,
      theBaseZIndex: this.baseZIndex || 0,
      theShowButtonBar: this.showButtonBar || false,
      theShortYearCutoff: this.shortYearCutoff || '+10',
      theShowTime: this.showTime || false,
      theTimeOnly: this.timeOnly || false,
      theHourFormat: this.hourFormat || '24',
      theStepHour: this.stepHour || 1,
      theStepMinute: this.stepMinute || 1,
      theStepSecond: this.stepSecond || 1,
      theShowSeconds: this.showSeconds || false,
      theHideOnDateTimeSelect: this.hideOnDateTimeSelect || false,
      theHideOnRangeSelection: this.hideOnRangeSelection || false,
      theTimeSeparator: this.timeSeparator || ':',
      theShowWeek: this.showWeek || false,
      theManualInput: this.manualInput || true,
      theSize: this.size || null,
      theInvalid: this.invalid || false,
      theDisabled: this.disabled || false,
      theVariant: this.variant || null,
      theReadonly: this.readonly || false,
      thePlaceholder: this.placeholder || null,
      theAppendTo: this.appendTo || 'body',
      theInputId: this.inputId || null,
      theInputStyle: this.inputStyle || null,
      theInputClass: this.inputClass || null,
      thePanelStyle: this.panelStyle || null,
      thePanelClass: this.panelClass || null,
      theTodayButtonProps: this.todayButtonProps || null,
      theClearButtonProps: this.clearButtonProps || null,
      theNavigatorButtonProps: this.navigatorButtonProps || null,
      theTimepickerButtonProps: this.timepickerButtonProps || null,
      theFluid: this.fluid || null,
      theAriaLabelledby: this.ariaLabelledby || null,
      theAriaLabel: this.ariaLabel || null,
      theFormControl: this.formControl || null,
      theDt: this.dt || null,
      thePt: this.pt || null,
      thePtOptions: this.ptOptions || null,
      theUnstyled: this.unstyled || false,
    }
  },

  /* Props */
  props: {
    /**
     * Unique identifier of the component.
     */
    fieldID: {
      type: String,
      default: ''
    },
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
      if (this.maxWidth) classes += ' max_width'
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
      :class="this.getClasses()"
      :id="theFieldID"
      :model-value="theModelValue"
      :default-value="theDefaultValue"
      :name="theName"
      :selection-mode="theSelectionMode"
      :date-format="theDateFormat"
      :inline="theInline"
      :show-other-months="theShowOtherMonths"
      :select-other-months="theSelectOtherMonths"
      :show-icon="theShowIcon"
      :icon-display="theIconDisplay"
      :icon="theIcon"
      :prev-icon="thePrevIcon"
      :next-icon="theNextIcon"
      :increment-icon="theIncrementIcon"
      :decrement-icon="theDecrementIcon"
      :number-of-months="theNumberOfMonths"
      :responsive-options="theResponsiveOptions"
      :breakpoint="theBreakpoint"
      :view="theView"
      :min-date="theMinDate"
      :max-date="theMaxDate"
      :disabled-dates="theDisabledDates"
      :disabled-days="theDisabledDays"
      :max-date-count="theMaxDateCount"
      :show-on-focus="theShowOnFocus"
      :auto-z-index="theAutoZIndex"
      :base-z-index="theBaseZIndex"
      :show-button-bar="theShowButtonBar"
      :short-year-cutoff="theShortYearCutoff"
      :show-time="theShowTime"
      :time-only="theTimeOnly"
      :hour-format="theHourFormat"
      :step-hour="theStepHour"
      :step-minute="theStepMinute"
      :step-second="theStepSecond"
      :show-seconds="theShowSeconds"
      :hide-on-date-time-select="theHideOnDateTimeSelect"
      :hide-on-range-selection="theHideOnRangeSelection"
      :time-separator="theTimeSeparator"
      :show-week="theShowWeek"
      :manual-input="theManualInput"
      :size="theSize"
      :invalid="theInvalid"
      :disabled="theDisabled"
      :variant="theVariant"
      :readonly="theReadonly"
      :placeholder="thePlaceholder"
      :append-to="theAppendTo"
      :input-id="theInputId"
      :input-style="theInputStyle"
      :input-class="theInputClass"
      :panel-style="thePanelStyle"
      :panel-class="thePanelClass"
      :today-button-props="theTodayButtonProps"
      :clear-button-props="theClearButtonProps"
      :navigator-button-props="theNavigatorButtonProps"
      :timepicker-button-props="theTimepickerButtonProps"
      :fluid="theFluid"
      :aria-labelledby="theAriaLabelledby"
      :aria-label="theAriaLabel"
      :form-control="theFormControl"
      :dt="theDt"
      :pt="thePt"
      :pt-options="thePtOptions"
      :unstyled="theUnstyled"
      @dateSelect="onDateSelect"
    />
    <label :for="theInputID">{{ theLabel }}</label>
  </FloatLabel>
  <small v-if="isError" class="p-error">{{ theErrorMessage }}</small>
</template>

<!-- Add "scoped" attribute to limit CSS to this component only -->
<style scoped>
/*noinspection CssUnusedSymbol*/
.max_width {
  width: 100%;
}



.floatlabel_white_background.p-floatlabel input ~ label{
  color: #fff;
}
.floatlabel_white_background.p-floatlabel input.p-filled ~ label,
.floatlabel_white_background.p-floatlabel input:focus ~ label {
  color: #000;
}

.floatlabel_dark_background.p-floatlabel input ~ label,
.floatlabel_dark_background.p-floatlabel input.p-filled ~ label,
.floatlabel_dark_background.p-floatlabel input:focus ~ label {
  color: #fff!important;
}
/*noinspection CssUnusedSymbol*/
.outline-color:not(.p-disabled):focus-within .p-datepicker-input {
  outline: 2px dashed var(--vt-impactOrange-9s);
  outline-offset: 3px;
}
/*noinspection CssUnusedSymbol*/
.outline-color:not(.p-disabled) .p-datepicker-input {
  outline: 2px dashed var(--vt-impactOrange-9s);
  outline-offset: 0;
}

/*noinspection CssUnusedSymbol*/
.outline-color .p-datepicker-input {
  outline: 1px solid var(--vt-impactOrange-9s);
  outline-offset: 0;
}
/*noinspection CssUnusedSymbol*/
.outline-color-for-dark:not(.p-disabled):focus-within .p-datepicker-input {
  outline: 2px dashed var(--vt-impactOrange-9s);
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

/*noinspection CssUnusedSymbol*/
.outline-color.p-invalid,
.outline-color-for-dark.p-invalid {
  outline: 3px dotted red;
  outline-offset: 3px;
  margin-bottom: 0.8rem;
}
</style>
