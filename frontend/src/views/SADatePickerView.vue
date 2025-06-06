// Provides the SADatePicker View. // @version 2.1.3_484_41fe276_2025-06-06_13:03:54

<script>
import PageTitleManager from '@/composables/PageTitleManager'
import Fluid from 'primevue/fluid'
import SADatePicker from '@/components/standard/SADatePicker.vue'
import PVSelect from 'primevue/select'
import Toast from 'primevue/toast'
import { toastError } from '@/composables/ToastHandlers.js'
import { between, required } from '@vuelidate/validators'
import Card from 'primevue/card'
import SACheckbox from '@/components/standard/SACheckbox.vue'
import SATextarea from '@/components/standard/SATextarea.vue'
import { useVuelidate } from '@vuelidate/core'

export default {
  // Name of the component.
  name: 'SADatePickerView',

  /** Setup **/
  setup() {
    // Informing Vue that vuelidate is going to be used.
    const v$ = useVuelidate()
    return { v$ }
  },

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
      selectedDate1: null,
      selectedDate2: null,
      selectedDate3: null,
      minDate: new Date(),
      selectedOnWhiteBackground: false,
      hasError: false,
      errorMessage: 'Something went wrong',
      showIcon: true,
      showHelpText: false,
      floatTheLabel: true,
      helpText:
        'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.',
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
  // Configurations for Vuelidate.
  // @see https://vuelidate-next.netlify.app/guide.html#lazy-validations
  validationConfig: {
    $autoDirty: true,
    $lazy: true
  },
  /**
   * Provides the validation rules for Vuelidate for the create user form.
   */
  validations() {
    // @see https://vuelidate-next.netlify.app/
    // Returning the validation rules for Vuelidate
    return {
      selectedDate1: {
        required,
        // must be within a week from today
        between: between(new Date(), new Date(new Date().getTime() + 7 * 24 * 60 * 60 * 1000))
      },
      selectedDate2: {
        required,
        // at least two weeks ago till today
        between: between(new Date(new Date().getTime() - 14 * 24 * 60 * 60 * 1000), new Date())
      },
      selectedDate3: {
        required
      }
    }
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
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:hasError="this.v$.someModelValueHere.$error"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}label="enterLabelHere"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:hasWhiteBackground="${this.selectedOnWhiteBackground}"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:errorMessage="${this.errorMessage}"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}fieldID="enterFieldIDHere"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:showIcon="${this.showIcon}"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:helpText="${this.showHelpText ? this.helpText : ''}"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:floatTheLabel="${this.floatTheLabel}"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}@update:isError="this.v$.someModelValueHere.$reset()"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}@update:modelValue="someModelValueHere = $event"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}@update:validate="this.v$.someModelValueHere.$touch()"`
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
          // console.log('Code copied to clipboard')
        })
        .catch(() => {
          // console.error('Error copying code: ', err)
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
          // console.log('Code copied to clipboard')
        })
        .catch(() => {
          // console.error('Error copying code: ', err)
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
      <div class="col-12 col-md-6 col-lg-3">
        <div class="d-flex custom-width">
          <SACheckbox
            :modelValue="floatTheLabel"
            label="Float the label?"
            :hasWhiteBackground="true"
            :binary="true"
            fieldID="floatTheLabel"
            name="floatTheLabel"
            @update:modelValue="floatTheLabel = $event"
          />
        </div>
      </div>
      <div class="col-12 col-md-6 col-lg-3">
        <div class="d-flex custom-width">
          <SACheckbox
            :modelValue="showHelpText"
            label="Show Help Text?"
            :hasWhiteBackground="true"
            :binary="true"
            fieldID="showHelpText"
            name="showHelpText"
            @update:modelValue="showHelpText = $event"
          />
        </div>
      </div>
      <div class="col-12 col-md-6 col-lg-3">
        <div class="d-flex custom-width">
          <SACheckbox
            :modelValue="showIcon"
            label="Show Icon?"
            :hasWhiteBackground="true"
            :binary="true"
            fieldID="showIcon"
            name="showIcon"
            @update:modelValue="showIcon = $event"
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
      <div class="col-12 white-background p-4 position-relative">
        <div class="row mt-4 mb-4">
          <div class="col-12 col-md-6 col-lg-3">
            <SADatePicker
              :model-value="selectedDate1"
              dateFormat="mm/dd/yy"
              :minDate="minDate"
              label="Date of birth 1"
              :hasWhiteBackground="true"
              :hasError="this.v$.selectedDate1.$error || this.hasError"
              :errorMessage="this.v$.selectedDate1.$errors[0]?.$message || 'An error occurred'"
              fieldID="first_datepicker"
              :showIcon="showIcon"
              :helpText="showHelpText ? this.helpText : ''"
              :floatTheLabel="floatTheLabel"
              @update:modelValue="selectedDate1 = $event"
              @update:is-error="this.v$.selectedDate1.$reset()"
              @update:validate="this.v$.selectedDate1.$touch()"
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
              label="Date of birth 2"
              :hasWhiteBackground="false"
              :hasError="this.v$.selectedDate2.$error || this.hasError"
              :errorMessage="this.v$.selectedDate2.$errors[0]?.$message || 'An error occurred'"
              fieldID="second_datepicker"
              :showIcon="showIcon"
              :helpText="showHelpText ? this.helpText : ''"
              :floatTheLabel="floatTheLabel"
              @update:modelValue="selectedDate2 = $event"
              @update:is-error="this.v$.selectedDate2.$reset()"
              @update:validate="this.v$.selectedDate2.$touch()"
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
        <Card class="p-4">
          <template #content>
            <SADatePicker
              :model-value="selectedDate3"
              dateFormat="mm/dd/yy"
              :minDate="minDate"
              label="Date of birth 3"
              :hasWhiteBackground="false"
              fieldID="third_datepicker"
              :hasError="this.v$.selectedDate3.$error || this.hasError"
              :errorMessage="this.v$.selectedDate3.$errors[0]?.$message || 'An error occurred'"
              :showIcon="showIcon"
              :helpText="showHelpText ? this.helpText : ''"
              :floatTheLabel="floatTheLabel"
              @update:modelValue="selectedDate3 = $event"
              @update:is-error="this.v$.selectedDate3.$reset()"
              @update:validate="this.v$.selectedDate3.$touch()"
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
