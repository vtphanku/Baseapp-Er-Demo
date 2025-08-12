// Provides the SAAccordion View. // @version 2.3.1_596_fbb162e_2025-08-12_13:20:51

<script>
import PageTitleManager from '@/composables/PageTitleManager'
import Fluid from 'primevue/fluid'
import SAAccordion from '@/components/standard/SAAccordion.vue'
import Toast from 'primevue/toast'
import {toastError} from '@/composables/ToastHandlers.js'
import {useVuelidate} from '@vuelidate/core'
import CodeOutputSection from '@/components/CodeOutputSection.vue'
import BackgroundContainer from '@/components/BackgroundContainer.vue'

export default {
  // Name of the component.
  name: 'SAAccordionView',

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
  async mounted() {},

  /** Data **/
  data() {
    return {
      pageTitle: 'SA Accordion View',
      code: '',
      selectedOnWhiteBackground: false,
      panels: [
        {
          header: 'Home Panel',
          hasHTML: true,
          content: `
            <p>Welcome to the SA Accordion component!</p>
            <p>This is a simple example of how to use the SA Accordion component.</p>
            <p>Click on the headers to expand or collapse the panels.</p>
          `,
          value: '0'
        },
        {
          header: 'About Panel',
          hasHTML: true,
          content: `
            <p>This is the About panel.</p>
            <p>It contains some information about the SA Accordion component.</p>
            <p>Feel free to customize the content as per your requirements.</p>
          `,
          value: '1'
        },
        {
          header: 'Panel Step 3',
          hasHTML: true,
          content: `
            <p>This is the third panel.</p>
            <p>You can add any content you like here.</p>
            <p>For example, you can add images, videos, or any other HTML elements.</p>
          `,
          value: '2'
        }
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
    BackgroundContainer,
    CodeOutputSection,
    Toast,
    Fluid,
    SAAccordion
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
      let codeString = '// If content has HTML, set hasHTML property of the panel to true.\n'
      // noinspection VueMissingComponentImportInspection
      // start with the input text component
      codeString += `<SAAccordion `
      let numTabsToUse = 1
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:panels="[`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}\t{ header: 'Home Panel',  hasHTML: true, content: \`<p>SAAccordion component!</p>\`, value: '0' },`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}\t{ header: 'About Panel',  hasHTML: true, content: \`<p>About content.</p>\`, value: '1' },`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}\t{ header: 'Contact Panel',  hasHTML: true, content: \`<p>Contact content.</p>\`, value: '2' }`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}]"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:hasWhiteBackground="${this.selectedOnWhiteBackground}"`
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
        this.toastError(`Please click on the clipboard icons to generate code for that Accordion.`)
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
        <h2>Accordion component</h2>
      </div>
    </div>
    <BackgroundContainer :hasWhiteBackground="true"
                         @click="() => handleCopyToClipboard(true)">
      <SAAccordion :panels="panels"
                   :hasWhiteBackground="true"/>
    </BackgroundContainer>
    <BackgroundContainer :hasWhiteBackground="false"
                         @click="() => handleCopyToClipboard(false)">
      <SAAccordion :panels="panels"
                   :hasWhiteBackground="false"/>
    </BackgroundContainer>
    <CodeOutputSection :code="code"
                       @click="copyCode"/>
  </Fluid>
  <Toast position="top-left"/>
</template>

<!-- Add "scoped" attribute to limit CSS to this component only -->
<style scoped>
/*noinspection CssUnusedSymbol*/
.p-floatlabel:has(.p-textarea:focus) label {
  top: -1.5em !important;
}
</style>
