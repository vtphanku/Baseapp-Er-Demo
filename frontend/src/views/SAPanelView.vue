// Provides the SAPanel View. // @version 2.1.3_484_41fe276_2025-06-06_13:03:54

<script>
import PageTitleManager from '@/composables/PageTitleManager'
import Fluid from 'primevue/fluid'
import SAPanel from '@/components/standard/SAPanel.vue'
import SATextarea from '@/components/standard/SATextarea.vue'
import Toast from 'primevue/toast'
import { toastError } from '@/composables/ToastHandlers.js'
import { useVuelidate } from '@vuelidate/core'
import { minLength, required } from '@vuelidate/validators'

export default {
  // Name of the component.
  name: 'SAPanelView',

  /** Setup **/
  setup() {
    // Informing Vue that vuelidate is going to be used.
    const v$ = useVuelidate()
    return { v$ }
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
      pageTitle: 'SA Panel View',
      code: '',
      selectedOnWhiteBackground: false,
      header: 'Hello',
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
    SAPanel,
    SATextarea,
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
      inputTextValue1: {
        required,
        minLength: minLength(3)
      },
      inputTextValue2: {
        required,
        minLength: minLength(3)
      },
      inputTextValue3: {
        required,
        minLength: minLength(3)
      }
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
        codeString += `\n\t\t<SAPanel `
      } else {
        // start with the input text component
        codeString = `<SAPanel `
      }
      let numTabsToUse = withCard ? 3 : 1
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:header="enterHeaderValueHere"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:toggleable="true"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:collapsed="false`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}>"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}<p>`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}\tlorem ipsum dolor sit amet, consectetur adipiscing elit. Donec a diam lectus. Sed`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}\tsit amet ipsum mauris.`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}</p>`

      if (withCard) {
        codeString += `\n\t\t </SAPanel>`
        codeString += `\n\t </template>`
        codeString += `\n </Card>`
      } else {
        codeString += `\n </SAPanel>`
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
        this.toastError(`Please click on the clipboard icons to generate code for that Panel.`)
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
        <h2>Panel component</h2>
      </div>
    </div>
    <div class="row mt-4">
      <div class="col-12 white-background p-4 position-relative">
        <div class="row mt-4 mb-4">
          <div class="col-12 col-md-6 col-lg-3">
            <SAPanel :header="this.header" :toggleable="true" :collapsed="false">
                <p>
                  lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec a diam lectus. Sed
                  sit amet ipsum mauris.
                </p>
                <p>
                  Maecenas congue ligula ac quam viverra nec consectetur ante hendrerit. Donec et
                  mollis dolor.
                </p>
            </SAPanel>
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
            <SAPanel :header="this.header" :toggleable="true" :collapsed="true">
                <p>
                  lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec a diam lectus. Sed
                  sit amet ipsum mauris.
                </p>
                <p>
                  Maecenas congue ligula ac quam viverra nec consectetur ante hendrerit. Donec et
                  mollis dolor.
                </p>
            </SAPanel>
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
