// Provides the SAIconField View. // @version 2.2.2_528_920c3a4_2025-06-25_14:21:32

<script>
import PageTitleManager from '@/composables/PageTitleManager'
import Fluid from 'primevue/fluid'
import SAIconField from '@/components/standard/SAIconField.vue'
import Card from 'primevue/card'
import Toast from 'primevue/toast'
import { toastError } from '@/composables/ToastHandlers.js'
import SACheckbox from '@/components/standard/SACheckbox.vue'
import SATextarea from '@/components/standard/SATextarea.vue'
import { minLength, required } from '@vuelidate/validators'
import useVuelidate from '@vuelidate/core'

export default {
  // Name of the component.
  name: 'SAIconFieldView',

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
      pageTitle: 'SA IconField View',
      code: '',
      selectedOnWhiteBackground: false,
      fieldID: 'first_name',
      label: 'Please enter your first name',
      inputType: 'text',
      hasError: false,
      floatTheLabel: true,
      showHelpText: false,
      helpText:
        'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.',
      inputTextValue1: '',
      inputTextValue2: '',
      inputTextValue3: '',
      showPlaceholder: true,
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
    SACheckbox,
    Toast,
    Fluid,
    SAIconField,
    Card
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
        codeString += `\n\t<template #content>`
        codeString += `\n\t\t<SAIconField `
      } else {
        // start with the input text component
        codeString = `<SAIconField `
      }
      let numTabsToUse = withCard ? 3 : 1
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:model-value="enterModelValueHere"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}label="enterLabelHere"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}fieldID="enterFieldIDHere"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}type="${this.inputType}"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:hasError="this.v$.enterModelValueHere.$error"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:errorMessage="this.v$.enterModelValueHere.$errors[0]?.$message"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:hasWhiteBackground="${this.selectedOnWhiteBackground}"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:disabled="this.pageLoading"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:floatTheLabel="${this.floatTheLabel}"`
      codeString += `\n${'\t'.repeat(numTabsToUse)}icon="pi pi-search"`
      if (this.showHelpText) {
        codeString += `\n ${'\t'.repeat(numTabsToUse)}helpText="Add some help text here"`
      }
      if (this.showPlaceholder) {
        codeString += `\n ${'\t'.repeat(numTabsToUse)}placeholder="Hello"`
      }
      codeString += `\n ${'\t'.repeat(numTabsToUse)}@update:modelValue="enterModelValueHere = $event"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}@update:isError="this.v$.enterModelValueHere.$reset()"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}@update:validate="this.v$.enterModelValueHere.$touch()"`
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
        this.toastError(`Please click on the clipboard icons to generate code for that InputText.`)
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
        <h2>IconField component</h2>
      </div>
    </div>
    <div class="row mt-4">
      <div class="col-12 col-md-6 col-lg-3">
        <div class="d-flex custom-width">
          <SACheckbox
            :modelValue="hasError"
            label="Has Error?"
            :hasWhiteBackground="true"
            :binary="true"
            fieldID="hasErrorCheckbox"
            name="hasErrorCheckbox"
            @update:modelValue="hasError = $event"
          />
        </div>
      </div>
      <div class="col-12 col-md-6 col-lg-3">
        <div class="d-flex custom-width">
          <SACheckbox
            :modelValue="floatTheLabel"
            label="Float the label?"
            :hasWhiteBackground="true"
            :binary="true"
            fieldID="floatTheLabel"
            name="floatTheLabel"
            @update:modelValue="floatTheLabel = $event"
          />
        </div>
      </div>
      <div class="col-12 col-md-6 col-lg-3">
        <div class="d-flex custom-width">
          <SACheckbox
            :modelValue="showHelpText"
            label="Show Help Text?"
            :hasWhiteBackground="true"
            :binary="true"
            fieldID="showHelpText"
            name="showHelpText"
            @update:modelValue="showHelpText = $event"
          />
        </div>
      </div>
      <div class="col-12 col-md-6 col-lg-3">
        <div class="d-flex custom-width">
          <SACheckbox
            :modelValue="showPlaceholder"
            label="Show Placeholder?"
            :hasWhiteBackground="true"
            :binary="true"
            fieldID="showPlaceholder"
            name="showPlaceholder"
            @update:modelValue="showPlaceholder = $event"
          />
        </div>
      </div>
    </div>
    <div class="row mt-4">
      <div class="col-12 white-background p-4 position-relative">
        <div class="row mt-4 mb-4">
          <div class="col-12 col-md-6 col-lg-3">
            <SAIconField
              :modelValue="inputTextValue1"
              :label="this.label"
              :fieldID="this.fieldID + '1'"
              :inputType="this.inputType"
              :hasError="this.v$.inputTextValue1.$error || this.hasError"
              :errorMessage="this.v$.inputTextValue1.$errors[0]?.$message || 'An error occurred'"
              :hasWhiteBackground="true"
              :helpText="showHelpText ? this.helpText : ''"
              :floatTheLabel="floatTheLabel"
              :placeholder="showPlaceholder ? 'Search' : ''"
              @update:modelValue="inputTextValue1 = $event"
              @update:isError="this.v$.inputTextValue1.$reset()"
              @update:validate="this.v$.inputTextValue1.$touch()"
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
            <SAIconField
              :modelValue="inputTextValue2"
              label="Short Label Awesome!"
              :fieldID="this.fieldID + '2'"
              :inputType="this.inputType"
              :hasError="this.v$.inputTextValue2.$error || this.hasError"
              :errorMessage="this.v$.inputTextValue2.$errors[0]?.$message || 'An error occurred'"
              :hasWhiteBackground="false"
              :helpText="showHelpText ? this.helpText : ''"
              :floatTheLabel="floatTheLabel"
              :placeholder="showPlaceholder ? 'Username' : ''"
              icon="pi pi-user"
              @update:modelValue="inputTextValue2 = $event"
              @update:isError="this.v$.inputTextValue2.$reset()"
              @update:validate="this.v$.inputTextValue2.$touch()"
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
        <Card class="p-4">
          <template #content>
            <SAIconField
              :modelValue="inputTextValue3"
              :label="this.label"
              :fieldID="this.fieldID + '3'"
              :inputType="this.inputType"
              :hasError="this.v$.inputTextValue3.$error || this.hasError"
              :errorMessage="this.v$.inputTextValue3.$errors[0]?.$message || 'An error occurred'"
              :hasWhiteBackground="false"
              :helpText="showHelpText ? this.helpText : ''"
              :floatTheLabel="floatTheLabel"
              icon="pi pi-search"
              :placeholder="showPlaceholder ? 'Hello' : ''"
              @update:modelValue="inputTextValue3 = $event"
              @update:isError="this.v$.inputTextValue3.$reset()"
              @update:validate="this.v$.inputTextValue3.$touch()"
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
          :modelValue="code"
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
