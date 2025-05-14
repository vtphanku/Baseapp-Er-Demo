// Provides the SAFileUpload View. // @version 2.0.0_369_e1e8aa3_2025-05-14_13:09:51

<script>
import PageTitleManager from '@/composables/PageTitleManager'
import Fluid from 'primevue/fluid'
import SAFileUpload from '@/components/new/SAFileUpload.vue'
import SATextarea from '@/components/new/SATextarea.vue'
import SACheckbox from '@/components/new/SACheckbox.vue'
import Card from 'primevue/card'
import Toast from 'primevue/toast'
import { toastError } from '@/composables/ToastHandlers.js'
import { useVuelidate } from '@vuelidate/core'

export default {
  // Name of the component.
  name: 'SAFileUploadView',

  /** Setup **/
  setup() {
    // Informing Vue that vuelidate is going to be used.
    const v$ = useVuelidate();
    return { v$ };
  },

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
      pageTitle: 'SA FileUpload View',
      code: '',
      selectedOnWhiteBackground: false,
      includeInstructionsAtTop: true,
      includeInstructionsAtBottom: true,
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
    SAFileUpload,
    SATextarea,
    SACheckbox,
    Card,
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
        codeString += `\n\t\t<SAFileUpload `
      } else {
        // start with the input text component
        codeString = `<SAFileUpload `
      }
      let numTabsToUse = withCard ? 3 : 1
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:hasError="this.v$.enterModelValueHere.$error"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:errorMessage="this.v$.enterModelValueHere.$errors[0]?.$message"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:hasWhiteBackground="${this.selectedOnWhiteBackground}"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:includeInstructionsAtTop="${this.includeInstructionsAtTop}"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:includeInstructionsAtBottom="${this.includeInstructionsAtBottom}"`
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
     * Copies the code to the clipboard.
     * @returns {void}
     */
    copyCode() {
      if (!this.code) {
        this
          .toastError(`Please click on the clipboard icons to generate code for that FileUpload.`)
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
        <h2>FileUpload component</h2>
      </div>
    </div>
    <div class="row mt-4">
      <div class="col-12 col-md-6">
        <div class="d-flex custom-width">
          <SACheckbox
            :modelValue="includeInstructionsAtTop"
            label="Include the Instructions at the top?"
            :hasWhiteBackground="true"
            :binary="true"
            fieldID="includeInstructionsAtTop"
            name="includeInstructionsAtTop"
            @update:modelValue="includeInstructionsAtTop = $event"
          />
        </div>
      </div>
      <div class="col-12 col-md-6">
        <div class="d-flex custom-width">
          <SACheckbox
            :modelValue="includeInstructionsAtBottom"
            label="Include the Instructions at the bottom?"
            :hasWhiteBackground="true"
            :binary="true"
            fieldID="includeInstructionsAtBottom"
            name="includeInstructionsAtBottom"
            @update:modelValue="includeInstructionsAtBottom = $event"
          />
        </div>
      </div>
    </div>
    <div class="row mt-4">
      <div class="col-12 white-background p-4 position-relative">
        <div class="row mt-4 mb-4">
          <div class="col-12">
            <SAFileUpload
              :hasWhiteBackground="true"
              :includeInstructionsAtTop="includeInstructionsAtTop"
              :includeInstructionsAtBottom="includeInstructionsAtBottom"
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
      <div class="col">
        <h3>Inside a Card component</h3>
      </div>
    </div>
    <div class="row pb-4">
      <div class="col-12 position-relative pl-0 pr-0">
        <Card class="pb-4">
          <template #content>
            <SAFileUpload
              :hasWhiteBackground="false"
              :includeInstructionsAtTop="includeInstructionsAtTop"
              :includeInstructionsAtBottom="includeInstructionsAtBottom"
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
