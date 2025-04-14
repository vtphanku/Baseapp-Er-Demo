// Provides the SADatePicker View. // @version 2.0.0_284_9b35322_2025-04-14_15:23:47

<script>
import PageTitleManager from '@/composables/PageTitleManager'
import Fluid from 'primevue/fluid'
import SADatePicker from '@/components/new/SADatePicker.vue'
import SATextarea from 'primevue/textarea'
import PVSelect from 'primevue/select';
import Toast from 'primevue/toast'
import { toastError } from '@/composables/ToastHandlers.js'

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
      selectedDateFormat: '',
      dateFormatArray: [
        "mm/dd/yy", // Default format
        "dd-mm-yy",
        "yy/mm/dd",
        "d M, yy",
        "DD, MM d, yy",
        "o", // Day of the year (no leading zeros)
        "oo", // Day of the year (three digits)
        "@", // Unix timestamp
        "!", // Windows ticks
        "'Today is' DD", // Literal text with long day name
        "''dd''", // Single quotes around the day
        "MM/dd/yyyy"
      ],
      minDate: new Date(),
      selectedOnDarkBackground: false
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
      this.code += `\n dateFormat="${this.selectedDateFormat}"`
      this.code += `\n :minDate="${this.minDate}"` // minDate is a Date object
      this.code += `\n :onDarkBackground="${this.selectedOnDarkBackground}"`
      this.code += `\n :onDateSelect="console.log('Button clicked!')"`
      this.code += `\n />`
    },
    /**
     * Handles the click event for the primary button.
     * @returns {void}
     */
    handlePrimaryClick(isDark) {
      this.selectedOnDarkBackground = isDark
      this.selectedSeverity = 'primary'
      this.codeBuilder()
    },
    /**
     * Handles the click event for the secondary button.
     * @returns {void}
     */
    handleSecondaryClick(isDark) {
      this.selectedOnDarkBackground = isDark
      this.selectedSeverity = 'secondary'
      this.codeBuilder()
    },
    /**
     * Sets the min date for the date picker.
     */
    setMinDate() {
      // set the min date to today
      const today = new Date()
      this.minDate = new Date(today.getFullYear(), today.getMonth(), today.getDate())
    },
    /**
     * Copies the code to the clipboard.
     * @returns {void}
     */
    copyCode() {
      if (!this.code) {
        this.toastError('Please click a button to generate code')
        return
      }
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
    <div class="row">
      <div class="col-12 col-md-6 col-lg-4">
        <PVSelect v-model="selectedDateFormat" :options="dateFormatArray" placeholder="Select a Date Format" />
      </div>
    </div>
    <template v-if="selectedDateFormat !== ''">
      <div class="row mt-4">
        <div class="col-12 white-background p-4">
          <div class="row">
            <div class="col-12 col-md-6 col-lg-3">
              <SADatePicker
                  dateFormat="mm/dd/yy"
                  :minDate="minDate"
                  :onDateSelect="() => handlePrimaryClick(false)" />
            </div>
            <div class="col-12 col-md-6 col-lg-3 mt-4 mt-md-0">
              <SADatePicker
                  dateFormat="mm/dd/yy"
                  :minDate="minDate"
                  :onDateSelect="() => handleSecondaryClick(false)" />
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
                  :onDarkBackground="true"
                  :onDateSelect="() => handlePrimaryClick(true)" />
            </div>
            <div class="col-12 col-md-6 col-lg-3 mt-4 mt-md-0">
              <SADatePicker
                  dateFormat="mm/dd/yy"
                  :minDate="minDate"
                  :onDarkBackground="true"
                  :onDateSelect="() => handleSecondaryClick(true)" />
            </div>
          </div>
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
    </template>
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
</style>
