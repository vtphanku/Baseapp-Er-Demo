// Provides the SAFileUpload View. // @version 2.3.1_601_22b1a4b_2025-08-12_16:41:29

<script>
import PageTitleManager from '@/composables/PageTitleManager'
import Fluid from 'primevue/fluid'
import SAFileUpload from '@/components/standard/SAFileUpload.vue'
import SACheckbox from '@/components/standard/SACheckbox.vue'
import Toast from 'primevue/toast'
import {toastError} from '@/composables/ToastHandlers.js'
import {useVuelidate} from '@vuelidate/core'
import CodeOutputSection from '@/components/CodeOutputSection.vue'
import CopyToClipBoardIconButton from '@/components/CopyToClipBoardIconButton.vue'

export default {
  // Name of the component.
  name: 'SAFileUploadView',

  /** Setup **/
  setup() {
    // Informing Vue that vuelidate is going to be used.
    const v$ = useVuelidate()
    return {v$}
  },

  /** Created **/
  created() {
    this.pageTitleManager = new PageTitleManager(this.pageTitle)
    this.toastError = toastError.bind(this)
  },

  /** Mounted **/
  async mounted() {
  },

  /** Data **/
  data() {
    return {
      pageTitle: 'SA FileUpload View',
      code: '',
      selectedOnWhiteBackground: false,
      includeInstructionsAtTop: true,
      includeInstructionsAtBottom: true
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
    CopyToClipBoardIconButton,
    CodeOutputSection,
    Toast,
    Fluid,
    SAFileUpload,
    SACheckbox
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
    return {}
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
      codeString = `<SAFileUpload `
      let numTabsToUse = 1
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:hasWhiteBackground="${this.selectedOnWhiteBackground}"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:includeInstructionsAtTop="${this.includeInstructionsAtTop}"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:includeInstructionsAtBottom="${this.includeInstructionsAtBottom}"`
      codeString += `\n />`
      this.code = codeString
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
        this.toastError(`Please click on the clipboard icons to generate code for that FileUpload.`)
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
              :modelValue="selectedOnWhiteBackground"
              label="On White Background?"
              :hasWhiteBackground="true"
              :binary="true"
              fieldID="selectedOnWhiteBackground"
              name="selectedOnWhiteBackground"
              @update:modelValue="selectedOnWhiteBackground = $event"
          />
        </div>
        <div class="d-flex custom-width">
          <SACheckbox
              :modelValue="includeInstructionsAtTop"
              label="Include the Instructions at the top?"
              :hasWhiteBackground="true"
              :binary="true"
              fieldID="includeInstructionsAtTop"
              name="includeInstructionsAtTop"
              @update:modelValue="includeInstructionsAtTop = $event"/>
        </div>
      </div>
      <div class="col-12 col-md-6">
        <div class="d-flex custom-width">
          <SACheckbox :modelValue="includeInstructionsAtBottom"
                      label="Include the Instructions at the bottom?"
                      :hasWhiteBackground="true"
                      :binary="true"
                      fieldID="includeInstructionsAtBottom"
                      name="includeInstructionsAtBottom"
                      @update:modelValue="includeInstructionsAtBottom = $event"/>
        </div>
      </div>
    </div>
    <div class="row mt-4">
      <div
          :class="`col-12 p-4 position-relative ${selectedOnWhiteBackground ? 'white-background' : 'dark-background'}`">
        <div class="row mt-4 mb-4">
          <div class="col-12">
            <SAFileUpload :hasWhiteBackground="selectedOnWhiteBackground"
                          :includeInstructionsAtTop="includeInstructionsAtTop"
                          :includeInstructionsAtBottom="includeInstructionsAtBottom"/>
          </div>
        </div>
        <CopyToClipBoardIconButton :fieldID="`copy-to-clipboard-${selectedOnWhiteBackground ? 'white' : 'dark'}-button`"
                                   :hasWhiteBackground="false"
                                   @click="handleCopyToClipboard"/>
      </div>
    </div>
    <CodeOutputSection :code="code"
                       @click="copyCode"/>
  </Fluid>
  <Toast position="top-left"/>
</template>

<!-- Add "scoped" attribute to limit CSS to this component only -->
<style scoped>
/*noinspection CssUnusedSymbol*/
.white-background {
  background-color: white;
  box-shadow: 0 0 4px 3px rgba(0, 0, 0, 0.1);
}

/*noinspection CssUnusedSymbol*/
.dark-background {
  background-color: var(--card-bg);
}

.custom-width {
  width: fit-content;
  padding: 0.5rem;
}

/*noinspection CssUnusedSymbol*/
.p-floatlabel:has(.p-textarea:focus) label {
  top: -1.5em !important;
}
</style>
