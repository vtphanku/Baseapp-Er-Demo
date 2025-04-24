// Provides the SAButton View. // @version 2.0.0_303_a1fac3c_2025-04-24_14:54:32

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
      selectedOnWhiteBackground: false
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
      // noinspection VueMissingComponentImportInspection
      this.code = `<SAButton `
      this.code += `\n\t buttonType="${this.selectedButtonType}"`
      this.code += `\n\t severity="${this.selectedSeverity}"`
      this.code += `\n\t :fullWidth="${this.selectedFullWidth}"`
      this.code += `\n\t :hasWhiteBackground="${this.selectedOnWhiteBackground}"`
      this.code += `\n\t :onClick="console.log('Button clicked!')"`
      this.code += `\n\t :ariaLabel="''"`
      this.code += `\n\t />`
    },
    /**
     * Handles the click event for the primary button.
     * @param {boolean} isOnWhiteBackground - Indicates if the button is on a white background.
     * @returns {void}
     */
    handlePrimaryClick(isOnWhiteBackground) {
      this.selectedOnWhiteBackground = isOnWhiteBackground
      this.selectedSeverity = 'primary'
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
    <div class="row">
      <div class="col-12 white-background p-4">
        <div class="row">
          <div class="col-12 col-md-6 col-lg-3">
            <SAButton
              text="Primary color"
              buttonType="button"
              :hasWhiteBackground="true"
              :onClick="() => handlePrimaryClick(true)"
            />
          </div>
          <div class="col-12 col-md-6 col-lg-3 mt-4 mt-md-0">
            <SAButton
              text="Secondary color"
              buttonType="button"
              severity="secondary"
              :hasWhiteBackground="true"
              :fullWidth="true"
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
              text="Primary color"
              buttonType="button"
              :onClick="() => handlePrimaryClick(false)"
            />
          </div>
          <div class="col-12 col-md-6 col-lg-3 mt-4 mt-md-0">
            <SAButton
              text="Secondary color"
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
</style>
