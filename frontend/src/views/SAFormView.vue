// Provides the SAForm View. // @version 2.1.3_484_41fe276_2025-06-06_13:03:54

<script>
import PageTitleManager from '@/composables/PageTitleManager'
import Fluid from 'primevue/fluid'
import Toast from 'primevue/toast'
import { toastError } from '@/composables/ToastHandlers.js'
import SAForm from '@/components/standard/SAForm.vue'

export default {
  // Name of the component.
  name: 'SAFormView',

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
      pageTitle: 'SA Form View',
      fieldID: 'first_name',
      label: 'Please enter your first name',
      inputType: 'text',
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
    SAForm,
    Toast,
    Fluid,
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
        codeString += `\n\t\t<SAForm `
      } else {
        // start with the input text component
        codeString = `<SAForm `
      }
      let numTabsToUse = withCard ? 3 : 1;
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:label="${this.label}"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:fieldID="${this.fieldID}"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:type="${this.inputType}"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:hasError="${this.hasError}"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:hasWhiteBackground="${this.selectedOnWhiteBackground}"`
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
  },

  /** Watch **/
  watch: {}
}
</script>

<template>
  <Fluid class="class-red">
    <div class="row">
      <div class="col-12 mt-2">
        <h2>SA Form component</h2>
      </div>
    </div>
    <div class="row mt-4">
      <div class="col-12 white-background p-4 position-relative">
        <div class="row mt-4 mb-4">
          <div class="col-12 col-md-6 col-lg-3">
            <SAForm
              :label="this.label"
              :fieldID="this.fieldID + '0'"
              :type="this.inputType"
              @update:modelValue="() => handleClick(true)"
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
  </Fluid>
  <Toast position="top-left" />
</template>

<!-- Add "scoped" attribute to limit CSS to this component only -->
<style scoped>
.white-background {
  background-color: white;
  box-shadow: 0 0 4px 3px rgba(0, 0, 0, 0.1);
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
</style>
