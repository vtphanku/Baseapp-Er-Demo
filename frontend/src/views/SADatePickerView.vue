// Provides the SADatePicker View. // @version 2.0.0_289_1bf6d6d_2025-04-15_17:51:15

<script>
import PageTitleManager from '@/composables/PageTitleManager'
import Fluid from 'primevue/fluid'
import SADatePicker from '@/components/new/SADatePicker.vue'
import SATextarea from 'primevue/textarea'
import PVSelect from 'primevue/select'
import Toast from 'primevue/toast'
import { toastError } from '@/composables/ToastHandlers.js'
import Checkbox from 'primevue/checkbox'
import SACalendar from '@/components/standard/SACalendar.vue'

export default {
  // Name of the component.
  name: 'SADatePickerView',

  /** Setup **/
  setup() {},

  /** Created **/
  created() {
    this.pageTitleManager = new PageTitleManager(this.pageTitle)
    this.toastError = toastError.bind(this)
    this.setMinDate()
  },

  /** Mounted **/
  async mounted() {},

  /** Data **/
  data() {
    return {
      pageTitle: 'SA Date Picker View',
      code: '',
      selectedDateFormat: 'mm/dd/yy',
      dateFormatArray: [
        'mm/dd/yy', // Default format
        'dd-mm-yy',
        'yy/mm/dd',
        'd M, yy',
        'DD, MM d, yy',
        'o', // Day of the year (no leading zeros)
        'oo', // Day of the year (three digits)
        '@', // Unix timestamp
        '!', // Windows ticks
        "'Today is' DD", // Literal text with long day name
        "''dd''", // Single quotes around the day
        'MM/dd/yyyy'
      ],
      minDate: new Date(),
      selectedOnWhiteBackground: false,
      hasError: false
    }
  },

  /* Props */
  props: {},

  /* Emits */
  emits: [],

  /* Directives */
  directives: {},

  /* Components */
  components: {
    SACalendar,
    Checkbox,
    Toast,
    Fluid,
    SADatePicker,
    SATextarea,
    PVSelect
  },

  /* Methods */
  methods: {
    /** @inheritDoc **/
    toastError,
    /**
     * Generates the code for the button component to display in the textarea.
     * @returns {void}
     */
    codeBuilder() {
      // noinspection VueMissingComponentImportInspection
      this.code = `<SADatePicker `
      if (this.selectedDateFormat === '') {
        this.selectedDateFormat = 'mm/dd/yy'
      }
      this.code += `\n dateFormat="${this.selectedDateFormat}"`
      this.code += `\n :minDate="${this.minDate}"` // minDate is a Date object
      this.code += `\n :onWhiteBackground="${this.selectedOnWhiteBackground}"`
      this.code += `\n :onDateSelect="console.log('Button clicked!')"`
      this.code += `\n :hasError="false"`
      this.code += `\n />`
    },
    /**
     * Handles the click event for the DatePicker component.
     * @param {boolean} isOnWhiteBackground - Indicates if the button is on a white background.
     * @returns {void}
     */
    handleClick(isOnWhiteBackground = false) {
      this.selectedOnWhiteBackground = isOnWhiteBackground
      this.codeBuilder()
    },
    /**
     * Sets the min date for the date picker.
     */
    setMinDate() {
      // set the min date to today
      const today = new Date()
      this.minDate = new Date(today.getFullYear(), today.getMonth(), today.getDate())
      if (this.code !== '') {
        this.codeBuilder()
      }
    },
    /**
     * Copies the code to the clipboard.
     * @returns {void}
     */
    copyCode() {
      this.codeBuilder()
      navigator.clipboard
        .writeText(this.code)
        .then(() => {
          console.log('Code copied to clipboard')
        })
        .catch((err) => {
          console.error('Error copying code: ', err)
        })
    }
  },

  /** Watch **/
  watch: {}
}
</script>

<template>
  <Fluid>
    <div class="row">
      <div class="col-12 mt-2">
        <h2>PrimeVue DatePicker component</h2>
      </div>
    </div>

    <div class="row mt-4">
      <div class="col-12 white-background p-4">
        <div class="row">
          <div class="col-12 col-md-6 col-lg-3">
            <SADatePicker
              dateFormat="mm/dd/yy"
              :minDate="minDate"
              :hasError="hasError"
              label="Date of birth"
              :onWhiteBackground="true"
              :onDateSelect="() => handleClick(true)"
            />
          </div>
          <div class="col-12 col-md-6 col-lg-3 mt-4 mt-md-0">
            <SACalendar
              dateFormat="mm/dd/yy"
              :minDate="minDate"
              :hasError="hasError"
              label="Date of birth"
              :onWhiteBackground="true"
              :onDateSelect="() => handleClick(true)"
            />
          </div>
        </div>
      </div>
    </div>
    <div class="row mt-4">
      <div class="col-12 dark-background p-4">
        <div class="row">
          <div class="col-12 col-md-6 col-lg-3">
            <SADatePicker
              dateFormat="mm/dd/yy"
              :minDate="minDate"
              :hasError="hasError"
              label="Date of birth"
              :onWhiteBackground="false"
              :onDateSelect="() => handleClick(false)"
            />
          </div>
          <div class="col-12 col-md-6 col-lg-3 mt-4 mt-md-0">
            <SADatePicker
              dateFormat="mm/dd/yy"
              :minDate="minDate"
              :hasError="hasError"
              label="Date of birth"
              :onWhiteBackground="false"
              :onDateSelect="() => handleClick(false)"
            />
          </div>
        </div>
      </div>
    </div>
    <div class="row mt-4">
      <div class="col-12 col-md-6 col-lg-3">
        <div class="d-flex custom-width">
          <label for="hasErrorCheckbox" class="mr-2"> Has Error? </label>
          <Checkbox v-model="hasError" binary inputId="hasErrorCheckbox" />
        </div>
      </div>
    </div>
    <div class="row mt-4">
      <div class="col-12 col-md-6 col-lg-4">
        <PVSelect
          v-model="selectedDateFormat"
          :options="dateFormatArray"
          placeholder="Select a Date Format"
        />
      </div>
    </div>
    <div class="row mt-4">
      <div class="col-12">
        <h2>Usage</h2>
      </div>
    </div>
    <div class="row">
      <div class="col-12">
        <SATextarea v-model="code" label="Preferred name" />
      </div>
    </div>
    <div class="row">
      <div class="col">
        <button class="btn btn-secondary" type="button" @click="copyCode">Copy Code</button>
      </div>
    </div>
  </Fluid>
  <Toast position="top-left" />
</template>

<!-- Add "scoped" attribute to limit CSS to this component only -->
<style scoped>
.white-background {
  background-color: white;
  box-shadow: 0 0 4px 3px rgba(0, 0, 0, 0.1);
}

.dark-background {
  background-color: var(--card-bg);
}
.custom-width {
  width: fit-content;
  padding: 0.5rem;
}
</style>
