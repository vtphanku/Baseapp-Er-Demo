// Provides the SAAccordion View. // @version 2.0.0_381_29a088b_2025-05-15_17:27:22

<script>
import PageTitleManager from '@/composables/PageTitleManager'
import Fluid from 'primevue/fluid'
import SAAccordion from '@/components/new/SAAccordion.vue'
import SATextarea from '@/components/new/SATextarea.vue'
import Card from 'primevue/card'
import Toast from 'primevue/toast'
import { toastError } from '@/composables/ToastHandlers.js'
import { useVuelidate } from '@vuelidate/core'

export default {
  // Name of the component.
  name: 'SAAccordionView',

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
      pageTitle: 'SA Accordion View',
      code: '',
      selectedOnWhiteBackground: false,
      panels: [
        {
          header: 'Home Panel',
          hasTextOnly: false,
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
          hasTextOnly: false,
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
          hasTextOnly: false,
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
    Toast,
    Fluid,
    SAAccordion,
    SATextarea,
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
      let dataString = `// Add the following to the data() method
      panels: [
        {
          header: 'Home Panel',
          hasTextOnly: false,
          hasHTML: true,
          content: \`
            <p>Welcome to the SA Accordion component!</p>
            <p>This is a simple example of how to use the SA Accordion component.</p>
            <p>Click on the headers to expand or collapse the panels.</p>
          \`,
          value: '0'
        },
        {
          header: 'About Panel',
          hasTextOnly: false,
          hasHTML: true,
          content: \`
            <p>This is the About panel.</p>
            <p>It contains some information about the SA Accordion component.</p>
            <p>Feel free to customize the content as per your requirements.</p>
          \`,
          value: '1'
        },
      ]`

      let codeString = '// Add the following to the template'
      // noinspection VueMissingComponentImportInspection
      if (withCard) {
        // start with the card component
        codeString += `\n<Card>`
        codeString += `\n\t <template #content>`
        codeString += `\n\t\t<SAAccordion `
      } else {
        // start with the input text component
        codeString += `\n<SAAccordion `
      }
      let numTabsToUse = withCard ? 3 : 1
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:panels="this.panels"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:hasWhiteBackground="${this.selectedOnWhiteBackground}"`
      if (withCard) {
        codeString += `\n\t\t />`
        codeString += `\n\t </template>`
        codeString += `\n </Card>`
      } else {
        codeString += `\n />`
      }
      this.code = `${dataString}\n\n${codeString}`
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
        this
          .toastError(`Please click on the clipboard icons to generate code for that Accordion.`)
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
    <div class="row mt-4">
      <div class="col-12 white-background p-4 position-relative">
        <div class="row mt-4 mb-4">
          <div class="col-12 col-md-6 col-lg-3">
            <SAAccordion
              :panels="panels"
              :hasWhiteBackground="true"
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
            <SAAccordion
              :panels="panels"
              :hasWhiteBackground="false"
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
    <div class="row">
      <div class="col-12 position-relative pl-0 pr-0">
        <Card>
          <template #content>
            <SAAccordion
              :panels="panels"
              :hasWhiteBackground="false"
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
