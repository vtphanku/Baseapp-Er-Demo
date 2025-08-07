// Provides the SACheckbox View. // @version 2.2.2_567_59206ac_2025-08-07_12:39:47

<script>
import PageTitleManager from '@/composables/PageTitleManager'
import Fluid from 'primevue/fluid'
import Toast from 'primevue/toast'
import { toastError } from '@/composables/ToastHandlers.js'
import SACheckbox from '@/components/standard/SACheckbox.vue'
import SASelect from '@/components/standard/SASelect.vue'
import SATextarea from '@/components/standard/SATextarea.vue'
import SAButton from '@/components/standard/SAButton.vue'

export default {
  // Name of the component.
  name: 'SACheckboxView',

  /** Setup **/
  setup() {},

  /** Created **/
  created() {
    this.pageTitleManager = new PageTitleManager(this.pageTitle)
    this.toastError = toastError.bind(this)
  },

  /** Mounted **/
  async mounted() {},

  /** Data **/
  data() {
    return {
      pageTitle: 'SA Checkbox View',
      code: '',
      selectedOnWhiteBackground: false,
      selectedLabelPosition: 'left',
      hasError: false,
      labelPositionOptions: [
        { name: 'Top', id: 'top' },
        { name: 'Left', id: 'left' },
        { name: 'Right', id: 'right' },
        { name: 'Bottom', id: 'bottom' }
      ],
      firstDateOfBirthValue: false,
      secondDateOfBirthValue: false,
      thirdDateOfBirthValue: false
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
    SAButton,
    SATextarea,
    SASelect,
    SACheckbox,
    Toast,
    Fluid
  },

  /* Methods */
  methods: {
    /** @inheritDoc **/
    toastError,
    /**
     * Generates the code for the button component to display in the textarea.
     * @returns {void}
     */
    buildCode() {
      let codeString = ''
      // noinspection VueMissingComponentImportInspection
      // start with the checkbox component
      codeString = `<SACheckbox `
      let numTabsToUse = 1
      codeString += `\n${'\t'.repeat(numTabsToUse)}:modelValue="someModelValue"`
      codeString += `\n${'\t'.repeat(numTabsToUse)}:hasError="${this.hasError}"`
      codeString += `\n${'\t'.repeat(numTabsToUse)}label="provideLabelValueHere"`
      codeString += `\n${'\t'.repeat(numTabsToUse)}:hasWhiteBackground="${this.selectedOnWhiteBackground}"`
      codeString += `\n${'\t'.repeat(numTabsToUse)}errorMessage="provideErrorMessageHere"`
      codeString += `\n${'\t'.repeat(numTabsToUse)}:binary="true"`
      codeString += `\n${'\t'.repeat(numTabsToUse)}fieldID="someFieldIDHere"`
      codeString += `\n${'\t'.repeat(numTabsToUse)}name="provideNameHere"`
      codeString += `\n${'\t'.repeat(numTabsToUse)}label-position="${this.selectedLabelPosition}"`
      codeString += `\n${'\t'.repeat(numTabsToUse)}@update:modelValue="someModelValue = $event"`
      codeString += `\n />`
      this.code = codeString
    },
    /**
     * Handles the click event for the DatePicker component.
     * @param {boolean} isOnWhiteBackground - Indicates if the button is on a white background.
     * @param {boolean} event - The event object.
     * @returns {void}
     */
    handleClick(isOnWhiteBackground = false, event) {
      console.log(event)
      this.selectedOnWhiteBackground = isOnWhiteBackground
      this.firstDateOfBirthValue = event
      this.buildCode()
    },
    /**
     * Handles the click event for the copy button.
     * @param {boolean} isOnWhiteBackground - Indicates if the button is on a white background.
     * @returns {void}
     */
    handleCopyToClipboard(isOnWhiteBackground = false) {
      this.selectedOnWhiteBackground = isOnWhiteBackground
      this.buildCode()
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
     * Copies the code to the clipboard.
     * @returns {void}
     */
    copyCode() {
      if (!this.code) {
        this.toastError(`Please click on the clipboard icons to generate code for that checkbox.`)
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
    },
    /**
     * Updates the label position.
     * @param {string} newValue - The new value.
     * @returns {void}
     */
    updateLabelPosition(newValue) {
      this.selectedLabelPosition = newValue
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
        <h2>PrimeVue Checkbox component</h2>
      </div>
    </div>
    <div class="=row mt-4">
      <div class="col-12 col-md-6 col-lg-4">
        <SASelect
          :model-value="selectedLabelPosition"
          label="Label Position"
          fieldID="label-position-options"
          :hasError="false"
          :hasWhiteBackground="true"
          :options="labelPositionOptions"
          option-label="name"
          placeholder="Select label position"
          @update:modelValue="updateLabelPosition"
        />
      </div>
      <div class="col-12 col-md-6 col-lg-4 mt-4">
        <div class="d-flex custom-width">
          <SACheckbox
            :model-value="hasError"
            :hasError="false"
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
      <div class="col-12 white-background p-4 position-relative">
        <div class="row mt-4 mb-4">
          <div class="col-12 col-md-6 col-lg-3">
            <SACheckbox
              :model-value="firstDateOfBirthValue"
              :hasError="hasError"
              errorMessage="firstDateOfBirthValue is incorrect"
              label="Date of birth"
              :hasWhiteBackground="true"
              :binary="true"
              fieldID="firstDateOfBirthValue"
              name="firstDateOfBirthValue"
              :label-position="selectedLabelPosition"
              @update:modelValue="firstDateOfBirthValue = $event"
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
            <SACheckbox
              :model-value="secondDateOfBirthValue"
              :hasError="hasError"
              errorMessage="secondDateOfBirthValue is incorrect"
              label="2nd Date of birth"
              :hasWhiteBackground="false"
              :binary="true"
              fieldID="secondDateOfBirthValue"
              name="secondDateOfBirthValue"
              :label-position="selectedLabelPosition"
              @update:modelValue="secondDateOfBirthValue = $event"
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
        <SAButton
          label="Copy code"
          fieldID="copy-code-button"
          buttonType="button"
          severity="secondary"
          :fullWidth="false"
          :hasWhiteBackground="true"
          @click="copyCode"
        />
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
