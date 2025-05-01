// Provides the SAButton View. // @version 2.0.0_332_a2a0549_2025-05-01_16:21:14

<script>
import PageTitleManager from '@/composables/PageTitleManager'
import Fluid from 'primevue/fluid'
import SAButton from '@/components/new/SAButton.vue'
import SATextarea from 'primevue/textarea'
import Toast from 'primevue/toast'
import { toastError } from '@/composables/ToastHandlers.js'

export default {
  // Name of the component.
  name: 'SAButtonView',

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
      pageTitle: 'SA Button View',
      code: '',
      selectedButtonType: 'button',
      selectedSeverity: 'primary',
      selectedFullWidth: false,
      selectedOnWhiteBackground: false,
      hasOutline: false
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
    SAButton,
    SATextarea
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
      let codeString = ''
      // noinspection VueMissingComponentImportInspection
      codeString = `<SAButton `
      codeString += `\n\t label="enter button text here"`
      codeString += `\n\t fieldID="enterFieldIDHere"`
      codeString += `\n\t buttonType="${this.selectedButtonType}"`
      codeString += `\n\t severity="${this.selectedSeverity}"`
      codeString += `\n\t :fullWidth="${this.selectedFullWidth}"`
      codeString += `\n\t :hasWhiteBackground="${this.selectedOnWhiteBackground}"`
      if(this.hasOutline) {
        codeString += `\n\t :outlined="true"`
      }
      codeString += `\n\t :onClick="console.log('Button clicked!')"`
      codeString += `\n\t :ariaLabel="''"`
      codeString += `\n\t :customStyle="''"`
      codeString += `\n />`
      this.code = codeString
    },
    /**
     * Handles the click event for the primary button.
     * @param {boolean} isOnWhiteBackground - Indicates if the button is on a white background.
     * @returns {void}
     */
    handlePrimaryClick(isOnWhiteBackground) {
      this.selectedOnWhiteBackground = isOnWhiteBackground
      this.selectedSeverity = 'primary'
      this.hasOutline = false
      this.codeBuilder()
    },
    /**
     * Handles the click event for the secondary button.
     * @param {boolean} isOnWhiteBackground - Indicates if the button is on a dark background.
     * @returns {void}
     */
    handleSecondaryClick(isOnWhiteBackground) {
      this.selectedOnWhiteBackground = isOnWhiteBackground
      this.selectedSeverity = 'secondary'
      this.hasOutline = false
      this.codeBuilder()
    },
    /**
     * Handles the click event for the secondary button.
     * @param {boolean} isOnWhiteBackground - Indicates if the button is on a dark background.
     * @returns {void}
     */
    handleOutlinedButtonClick(isOnWhiteBackground) {
      this.selectedOnWhiteBackground = isOnWhiteBackground
      this.selectedSeverity = 'secondary'
      this.hasOutline = true
      this.codeBuilder()
    },
    /**
     * Copies the code to the clipboard.
     * @returns {void}
     */
    copyCode() {
      if(!this.code) {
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
        <h2>PrimeVue Button component</h2>
      </div>
    </div>
    <div class="row mt-4">
      <div class="col-12 white-background p-4">
        <div class="row">
          <div class="col-12 d-flex flex-wrap" style="gap: 1rem;">
            <SAButton
              label="Primary color"
              buttonType="button"
              :hasWhiteBackground="true"
              :onClick="() => handlePrimaryClick(true)"
            />
            <SAButton
              label="Secondary color"
              buttonType="button"
              severity="secondary"
              :hasWhiteBackground="true"
              :fullWidth="true"
              :onClick="() => handleSecondaryClick(true)"
            />
            <SAButton
              label="Severity success"
              buttonType="button"
              severity="success"
              :hasWhiteBackground="true"
              :fullWidth="false"
              :onClick="() => handleSecondaryClick(true)"
            />
            <SAButton
              label="Severity info"
              buttonType="button"
              severity="info"
              :hasWhiteBackground="true"
              :fullWidth="false"
              :onClick="() => handleSecondaryClick(true)"
            />
            <SAButton
              label="Severity warn"
              buttonType="button"
              severity="warn"
              :hasWhiteBackground="true"
              :fullWidth="false"
              :onClick="() => handleSecondaryClick(true)"
            />
            <SAButton
              label="Severity help"
              buttonType="button"
              severity="help"
              :hasWhiteBackground="true"
              :fullWidth="false"
              :onClick="() => handleSecondaryClick(true)"
            />
            <SAButton
              label="Severity danger"
              buttonType="button"
              severity="danger"
              :hasWhiteBackground="true"
              :fullWidth="false"
              :onClick="() => handleSecondaryClick(true)"
            />
            <SAButton
              label="Severity contrast"
              buttonType="button"
              severity="contrast"
              :hasWhiteBackground="true"
              :fullWidth="false"
              :onClick="() => handleSecondaryClick(true)"
            />
          </div>
        </div>
      </div>
    </div>
    <div class="row mt-4">
      <div class="col-12 dark-background p-4">
        <div class="row">
          <div class="col-12 col-md-6 col-lg-3">
            <SAButton
              label="Primary color"
              buttonType="button"
              :onClick="() => handlePrimaryClick(false)"
            />
          </div>
          <div class="col-12 col-md-6 col-lg-3 mt-4 mt-md-0">
            <SAButton
              label="Secondary color"
              buttonType="button"
              severity="secondary"
              :fullWidth="true"
              :onClick="() => handleSecondaryClick(false)"
            />
          </div>
        </div>
      </div>
    </div>
    <div class="row mt-4">
      <div class="col-12 white-background p-4">
        <div class="row">
          <div class="col-12">
            <h3 class="no-after">Outlined buttons</h3>
          </div>
        </div>
        <div class="row mt-4">
          <div class="col-12 d-flex flex-wrap" style="gap: 1rem;">
            <SAButton
              label="Outlined primary"
              buttonType="button"
              :hasWhiteBackground="true"
              :outlined="true"
              :onClick="() => handleOutlinedButtonClick(true)"
            />
            <SAButton
              label="Outlined secondary"
              buttonType="button"
              severity="secondary"
              :hasWhiteBackground="true"
              :outlined="true"
              :fullWidth="false"
              :onClick="() => handleSecondaryClick(true)"
            />
            <SAButton
              label="Outlined success"
              buttonType="button"
              severity="success"
              :hasWhiteBackground="true"
              :outlined="true"
              :fullWidth="false"
              :onClick="() => handleSecondaryClick(true)"
            />
            <SAButton
              label="Outlined info"
              buttonType="button"
              severity="info"
              :hasWhiteBackground="true"
              :outlined="true"
              :fullWidth="false"
              :onClick="() => handleSecondaryClick(true)"
            />
          </div>
        </div>
        <div class="row mt-4">
          <div class="col-12 d-flex flex-wrap dark-background p-4" style="gap: 1rem;">
            <SAButton
              label="Outlined warn"
              buttonType="button"
              severity="warn"
              :hasWhiteBackground="false"
              :outlined="true"
              :fullWidth="false"
              :onClick="() => handleSecondaryClick(true)"
            />
            <SAButton
              label="Outlined help"
              buttonType="button"
              severity="help"
              :hasWhiteBackground="false"
              :outlined="true"
              :fullWidth="false"
              :onClick="() => handleSecondaryClick(true)"
            />
            <SAButton
              label="Outlined danger"
              buttonType="button"
              severity="danger"
              :hasWhiteBackground="false"
              :outlined="true"
              :fullWidth="false"
              :onClick="() => handleSecondaryClick(true)"
            />
            <SAButton
              label="Outlined contrast"
              buttonType="button"
              severity="contrast"
              :hasWhiteBackground="false"
              :outlined="true"
              :fullWidth="false"
              :onClick="() => handleSecondaryClick(true)"
            />
          </div>
        </div>
      </div>
    </div>
    <div class="row mt-4">
      <div class="col-12 dark-background p-4">
        <div class="row">
          <div class="col-12">
            <h3 class="no-after text-white">"Icon only" or "with icon" buttons</h3>
          </div>
        </div>
        <div class="row mt-4">
          <div class="col-12 col-md-6 col-lg-3 d-flex flex-wrap" style="gap: 1rem;">
            <SAButton
              icon="pi pi-send"
              buttonType="button"
              aria-label="Send"
              :onClick="() => handlePrimaryClick(false)"
            />
            <SAButton
              icon="pi pi-send"
              label="Send it"
              buttonType="button"
              severity="success"
              iconPos="right"
              customStyle="width: 150px;"
              aria-label="Send"
              :onClick="() => handlePrimaryClick(false)"
            />
          </div>
          <div class="col-12 col-md-6 col-lg-3 mt-4 mt-md-0">
            <SAButton
              icon="pi pi-send"
              label="Send it"
              buttonType="button"
              severity="secondary"
              :fullWidth="false"
              customStyle="width: 150px;"
              aria-label="Send"
              :onClick="() => handleSecondaryClick(false)"
            />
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
h3 {
  text-decoration: underline;
  text-underline-offset: 0.5rem;
}
.no-after::after {
  display: none;
}
</style>
