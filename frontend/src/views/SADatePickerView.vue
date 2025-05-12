// Provides the SADatePicker View. // @version 2.0.0_361_e875f6e_2025-05-12_12:46:05

<script>
import PageTitleManager from '@/composables/PageTitleManager'
import Fluid from 'primevue/fluid'
import SADatePicker from '@/components/new/SADatePicker.vue'
import PVSelect from 'primevue/select'
import Toast from 'primevue/toast'
import { toastError } from '@/composables/ToastHandlers.js'
import Card from 'primevue/card'
import SACheckbox from '@/components/new/SACheckbox.vue'
import SATextarea from '@/components/new/SATextarea.vue'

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
      selectedDate1: new Date(),
      selectedDate2: new Date(),
      selectedDate3: new Date(),
      minDate: new Date(),
      selectedOnWhiteBackground: false,
      hasError: false,
      errorMessage: 'Something went wrong'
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
    SATextarea,
    SACheckbox,
    Toast,
    Fluid,
    SADatePicker,
    PVSelect,
    Card
  },

  /* Methods */
  methods: {
    /** @inheritDoc **/
    toastError,
    /**
     * Generates the code for the button component to display in the textarea.
     * @param {boolean} withCard - Indicates if the button is inside a card.
     * @returns {void}
     */
    buildCode(withCard = false) {
      let codeString = ''
      // noinspection VueMissingComponentImportInspection
      if (withCard) {
        // start with the card component
        codeString = `<Card>`
        codeString += `\n\t <template #content>`
        codeString += `\n\t\t<SADatePicker `
      } else {
        // start with the DatePicker component
        codeString = `<SADatePicker `
      }
      if (this.selectedDateFormat === '') {
        this.selectedDateFormat = 'mm/dd/yy'
      }
      let numTabsToUse = withCard ? 3 : 1
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:modelValue="someModelValueHere"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}dateFormat="${this.selectedDateFormat}"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:minDate="enterDateHere"` // minDate is a Date object
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:hasError="${this.hasError}"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}label="enterLabelHere"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:hasWhiteBackground="${this.selectedOnWhiteBackground}"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:errorMessage="${this.errorMessage}"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}fieldID="enterFieldIDHere"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:showIcon="false"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}@update:isError="handleError"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}@update:modelValue="someModelValueHere = $event"`
      if (withCard) {
        codeString += `\n\t\t />`
        codeString += `\n\t </template>`
        codeString += `\n </Card>`
      } else {
        codeString += `\n />`
      }
      this.code = codeString
    },
    /**
     * Handles the click event for the DatePicker component.
     * @param {boolean} isOnWhiteBackground - Indicates if the button is on a white background.
     * @returns {void}
     */
    handleClick(isOnWhiteBackground = false) {
      this.selectedOnWhiteBackground = isOnWhiteBackground
      this.buildCode()
    },
    /**
     * Handles the error state of the DatePicker component.
     */
    handleError(event) {
      console.log('Error state changed:', event)
    },
    /**
     * Handles the click event for the copy button.
     * @param {boolean} isOnWhiteBackground - Indicates if the button is on a white background.
     * @param withCard {boolean} - Indicates if the button is inside a card.
     * @returns {void}
     */
    handleCopyToClipboard(isOnWhiteBackground = false, withCard = false) {
      this.selectedOnWhiteBackground = isOnWhiteBackground
      if (withCard) {
        this.buildCode(true)
      } else {
        this.buildCode()
      }
      navigator.clipboard
        .writeText(this.code)
        .then(() => {
          console.log('Code copied to clipboard')
        })
        .catch((err) => {
          console.error('Error copying code: ', err)
        })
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
        this.toastError(`Please select a date or click on the clipboard icons to generate code for
        that DatePicker.`)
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
        <h2>DatePicker component</h2>
      </div>
    </div>
    <div class="row mt-4">
      <div class="col-12 white-background p-4 position-relative">
        <div class="row mt-4 mb-4">
          <div class="col-12 col-md-6 col-lg-3">
            <SADatePicker
              :model-value="selectedDate1"
              dateFormat="mm/dd/yy"
              :minDate="minDate"
              :hasError="hasError"
              label="Date of birth"
              :hasWhiteBackground="true"
              :errorMessage="errorMessage"
              fieldID="firstCalendar"
              :showIcon="false"
              @update:isError="handleError"
              @update:modelValue="selectedDate1 = $event"
            />
          </div>
        </div>
        <button
          class="copy-icon"
          id="copy-to-clipboard-white-button"
          title="Copy on white background"
          @click="() => handleCopyToClipboard(true)"
        >
          <i class="pi pi-clipboard"></i>
        </button>
      </div>
    </div>
    <div class="row mt-4">
      <div class="col-12 dark-background p-4 position-relative">
        <div class="row mt-4 mb-4">
          <div class="col-12 col-md-6 col-lg-3">
            <SADatePicker
              :model-value="selectedDate2"
              dateFormat="mm/dd/yy"
              :minDate="minDate"
              :hasError="hasError"
              label="Date of birth"
              :hasWhiteBackground="false"
              :errorMessage="errorMessage"
              fieldID="2ndCalendar"
              :showIcon="true"
              @update:isError="handleError"
              @update:modelValue="selectedDate2 = $event"
            />
          </div>
        </div>
        <button
          class="copy-icon"
          id="copy-to-clipboard-dark-button"
          title="Copy on dark background"
          @click="() => handleCopyToClipboard(false)"
        >
          <i class="pi pi-clipboard"></i>
        </button>
      </div>
    </div>
    <div class="row mt-4">
      <div class="col">
        <h3>Inside a Card component</h3>
      </div>
    </div>
    <div class="row mt-4">
      <div class="col-12 position-relative pl-0 pr-0">
        <Card>
          <template #content>
            <SADatePicker
              :model-value="selectedDate3"
              dateFormat="mm/dd/yy"
              :minDate="minDate"
              :hasError="hasError"
              label="Date of birth"
              :hasWhiteBackground="false"
              fieldID="cardCalendar"
              :errorMessage="errorMessage"
              @update:isError="handleError"
              @update:modelValue="selectedDate3 = $event"
            />
          </template>
        </Card>
        <button
          class="copy-icon"
          id="copy-to-clipboard-card-button"
          title="Copy with card"
          @click="() => handleCopyToClipboard(false, true)"
        >
          <i class="pi pi-clipboard"></i>
        </button>
      </div>
    </div>
    <div class="row mt-4">
      <div class="col-12 col-md-6 col-lg-3">
        <div class="d-flex custom-width">
          <SACheckbox
            :modelValue="hasError"
            label="Has Error?"
            :hasWhiteBackground="true"
            :binary="true"
            fieldID="hasErrorCheckbox"
            name="hasErrorCheckbox"
            @update:modelValue="hasError = $event"
          />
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
      <div class="col-12 pt-4 pb-4">
        <SATextarea
          :model-value="code"
          label="Code Output"
          fieldID="code_output"
          :hasWhiteBackground="true"
        />
      </div>
    </div>
    <div class="row">
      <div class="col">
        <button class="btn btn-secondary" type="button" id="copy-code-button" @click="copyCode">
          Copy Code
        </button>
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

.copy-icon {
  position: absolute;
  top: 0;
  right: 0;
  background: var(--secondary);
  border: none;
  cursor: pointer;
  font-size: 1.2rem;
  color: var(--vt-white);
}

/*noinspection CssUnusedSymbol*/
.p-floatlabel:has(.p-textarea:focus) label {
  top: -1.5em !important;
}
</style>
