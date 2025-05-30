// Provides the SACheckbox View. // @version 2.0.0_362_18a56e9_2025-05-12_17:00:03

<script>
import PageTitleManager from '@/composables/PageTitleManager'
import Fluid from 'primevue/fluid'
import PVTextarea from 'primevue/textarea'
import FloatLabel from 'primevue/floatlabel'
import Toast from 'primevue/toast'
import { toastError } from '@/composables/ToastHandlers.js'
import Card from 'primevue/card'
import SACheckbox from '@/components/new/SACheckbox.vue'
import SASelect from '@/components/new/SASelect.vue'
import SATextarea from '@/components/new/SATextarea.vue'

export default {
  // Name of the component.
  name: 'SACheckBoxView',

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
    SATextarea,
    SASelect,
    SACheckbox,
    Toast,
    Fluid,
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
        codeString += `\n\t\t<SACheckbox `
      } else {
        // start with the checkbox component
        codeString = `<SACheckbox `
      }
      let numTabsToUse = withCard ? 3 : 1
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
     * Copies the code to the clipboard.
     * @returns {void}
     */
    copyCode() {
      if (!this.code) {
        this.toastError(`Pleaseclick on the clipboard icons to generate code for that checkbox.`)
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
      this.selectedLabelPosition = newValue.id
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
      <div class="col">
        <h3>Inside a Card component</h3>
      </div>
    </div>
    <div class="row mt-4">
      <div class="col-12 position-relative pl-0 pr-0">
        <Card>
          <template #content>
            <div class="row mt-4 mb-4">
              <div class="col-12 col-md-6 col-lg-3">
                <SACheckbox
                  :model-value="thirdDateOfBirthValue"
                  :hasError="hasError"
                  errorMessage="thirdDateOfBirthValue is incorrect"
                  label="3rd Date of birth"
                  :hasWhiteBackground="false"
                  :binary="true"
                  fieldID="thirdDateOfBirthValue"
                  name="thirdDateOfBirthValue"
                  :label-position="selectedLabelPosition"
                  @update:modelValue="thirdDateOfBirthValue = $event"
                />
              </div>
            </div>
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
