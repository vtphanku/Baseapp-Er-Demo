// Provides the SAInputText View. // @version 2.0.0_297_9297576_2025-04-18_17:09:16

<script>
import PageTitleManager from '@/composables/PageTitleManager'
import Fluid from 'primevue/fluid'
import SASelectButton from '@/components/new/SASelectButton.vue'
import PVTextarea from 'primevue/textarea'
import FloatLabel from "primevue/floatlabel";
import Checkbox from 'primevue/checkbox'
import Card from 'primevue/card'
import Toast from 'primevue/toast'
import { toastError } from '@/composables/ToastHandlers.js'

export default {
  // Name of the component.
  name: 'SASelectButtonView',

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
      pageTitle: 'SA Select View',
      code: '',
      selectedOnWhiteBackground: false,
      fieldId: 'first_name',
      label: 'Please select a city',
      inputType: 'text',
      hasError: false,
      selectedCity: null,
      cities: [
        { name: 'New York', id: 'NY' },
        { name: 'Rome', id: 'RM' },
        { name: 'London', id: 'LDN' },
        { name: 'Istanbul', id: 'IST' },
        { name: 'Paris', id: 'PRS' }
      ]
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
    SASelectButton,
    PVTextarea,
    Checkbox,
    Card,
    FloatLabel,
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
    buildCode(withCard=false) {
      this.code = ''
      // noinspection VueMissingComponentImportInspection
      if(withCard) {
        // start with the card component
        this.code = `<Card>`
        this.code += `\n <template #content>`
        this.code += `<SASelectButton `
      } else {
        // start with the input text component
        this.code = `<SASelectButton `
      }
      this.code += `\n fieldID="${this.fieldId}"`
      this.code += `\n label="${this.label}"`
      this.code += `\n :options="cities"`
      this.code += `\n option-label="name"`
      this.code += `\n option-value="id"`
      this.code += `\n :hasWhiteBackground="${this.selectedOnWhiteBackground}"`
      this.code += `\n :hasError="${this.hasError}"`
      this.code += `\n />`
      if(withCard) {
        this.code += `\n </template>`
        this.code += `\n </Card>`
      }
    },
    /**
     * Handles the click event for the primary button.
     * @param {boolean} isOnWhiteBackground - Indicates if the button is on a white background.
     * @returns {void}
     */
    handleClick(isOnWhiteBackground = false) {
      this.selectedOnWhiteBackground = isOnWhiteBackground
      this.buildCode()
    },
    /**
     * Handles the click event for the copy button.
     * @param {boolean} whiteBackground - Indicates if the button is on a white background.
     * @param withCard {boolean} - Indicates if the button is inside a card.
     * @returns {void}
     */
    handleCopyToClipboard(whiteBackground = false, withCard = false) {
      this.selectedOnWhiteBackground = whiteBackground
      if(withCard) {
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
      if(!this.code) {
        this.toastError(`Please type in an input text or click on the clipboard icons to generate code for that
        inputtext.`)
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
        <h2>SelectButton component</h2>
      </div>
    </div>
    <div class="row mt-4">
      <div class="col-12">
        <div class="component-wrapper">
          <div class="col-12 white-background p-4">
            <div class="row mt-4 mb-4">
              <div class="col-12 col-md-6 col-lg-3">
                <SASelectButton
                  :label="this.label"
                  :fieldId="this.fieldId"
                  :hasError="hasError"
                  :hasWhiteBackground="true"
                  :options="cities"
                  option-label="name"
                  option-value="id"
                  @update:modelValue="() => handleClick(true)"
                />
              </div>
            </div>
          </div>
          <button class="copy-icon"
                  id="copy-to-clipboard-white-button"
                  title="Copy on white background"
                  @click="() => handleCopyToClipboard(true)">
            <i class="pi pi-clipboard"></i>
          </button>
        </div>
      </div>
    </div>
    <div class="row mt-4">
      <div class="col-12">
        <div class="component-wrapper">
          <div class="col-12 dark-background p-4">
            <div class="row mt-4 mb-4">
              <div class="col-12 col-md-6 col-lg-3">
                <SASelectButton
                  :label="this.label"
                  :fieldId="this.fieldId + '1'"
                  :type="this.inputType"
                  :hasError="hasError"
                  :options="cities"
                  :maxWidth="true"
                  option-label="name"
                  option-value="id"
                  @update:modelValue="() => handleClick(false)"
                />
              </div>
            </div>
          </div>
          <button class="copy-icon"
                  id="copy-to-clipboard-dark-button"
                  title="Copy on dark background"
                  @click="() => handleCopyToClipboard(false)">
            <i class="pi pi-clipboard"></i>
          </button>
        </div>
      </div>
    </div>
    <div class="row mt-4">
      <div class="col">
        <h3>Inside a Card component</h3>
      </div>
    </div>
    <div class="row">
      <div class="col-12">
        <div class="component-wrapper">
          <Card>
            <template #content>
              <SASelectButton
                :label="this.label"
                :fieldId="this.fieldId + '2'"
                :type="this.inputType"
                :hasError="hasError"
                :hasWhiteBackground="false"
                :options="cities"
                option-label="name"
                option-value="id"
                @update:modelValue="() => handleClick(false)"
              />
            </template>
          </Card>
          <button class="copy-icon"
                  id="copy-to-clipboard-card-button"
                  title="Copy with card"
                  @click="() => handleCopyToClipboard(false, true)">
            <i class="pi pi-clipboard"></i>
          </button>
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
      <div class="col-12">
        <h2>Usage</h2>
      </div>
    </div>
    <div class="row">
      <div class="col-12 pt-4 pb-4">
        <FloatLabel>
          <PVTextarea
            v-model="code"
            id="code_output"
            rows="10"
            cols="30"
          />
          <label for="code_output">Code Output</label>
        </FloatLabel>
      </div>
    </div>
    <div class="row">
      <div class="col">
        <button class="btn btn-secondary" type="button" id="copy-code-button" @click="copyCode">Copy Code</button>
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

.component-wrapper {
  position: relative;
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
.p-floatlabel:has(.p-textarea:focus) label {
  top: -1.5em!important;
}
</style>
