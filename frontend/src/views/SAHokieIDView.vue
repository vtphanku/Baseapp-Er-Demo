// Provides the SAHokieID View. // @version 2.2.2_568_6908b1f_2025-08-07_12:43:02

<script>
import PageTitleManager from '@/composables/PageTitleManager'
import Fluid from 'primevue/fluid'
import SAInputMask from '@/components/standard/SAInputMask.vue'
import SACheckbox from '@/components/standard/SACheckbox.vue'
import Toast from 'primevue/toast'
import { toastError } from '@/composables/ToastHandlers.js'
import { useVuelidate } from '@vuelidate/core'
import { minValue } from '@vuelidate/validators'
import SATextarea from '@/components/standard/SATextarea.vue'
import SAButton from '@/components/standard/SAButton.vue'
import { requiredWithFieldName } from '@/composables/ValidationHelpers.js'

export default {
  // Name of the component.
  name: 'SAHokieIDView',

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
      pageTitle: 'SA Hokie ID View',
      code: '',
      selectedOnWhiteBackground: false,
      fieldID: 'hokieID',
      label: 'Hokie ID',
      hasError: false,
      floatTheLabel: true,
      showHelpText: false,
      helpText:
          'Please provide your Hokie ID number, aka "90" number.',
      ariaLabel: 'Hokie ID',
      ariaLabelledby: 'hokieID',
      hokieID1: '',
      hokieID2: ''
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
    SAButton,
    SATextarea,
    Toast,
    Fluid,
    SAInputMask,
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
    return {
      hokieID1: {
        required: requiredWithFieldName('Hokie ID'),
        minValue: minValue(0)
      },
      hokieID2: {
        required: requiredWithFieldName('Hokie ID'),
        minValue: minValue(0)
      }
    }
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
      // noinspection VueMissingComponentImportInspection
      // start with the input text component
      codeString = `<SAInputMask `
      let numTabsToUse = 1
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:modelValue="hokieID"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}label="hokieID"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:fieldID="hokieID"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}mask="999999999"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}placeholder="999999999"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:hasError="this.v$.hokieID.$error"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:errorMessage="this.v$.hokieID.$errors[0]?.$message"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:hasWhiteBackground="${this.selectedOnWhiteBackground}"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:disabled="this.pageLoading"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:floatTheLabel="${this.floatTheLabel}"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}@update:modelValue="hokieID = $event"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}@update:isError="this.v$.hokieID.$reset()"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}@update:validate="this.v$.hokieID.$touch()"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:aria-label="hokieID"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:aria-labelledby="hokieID"`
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
        this.toastError(`Please click on the clipboard icons to generate code for that Hokie ID.`)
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
        <h2>HokieID component</h2>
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
    </div>
    <div class="row mt-4">
      <div class="col-12 white-background p-4 position-relative">
        <div class="row mt-4 mb-4">
          <div class="col-12 col-md-6 col-lg-3">
            <SAInputMask
                :model-value="hokieID1"
                :fieldID="this.fieldID + '1'"
                mask="999999999"
                placeholder="999999999"
                :label="this.label"
                :hasError="this.v$.hokieID1.$error || this.hasError"
                :errorMessage="this.v$.hokieID1.$errors[0]?.$message || 'An error occurred'"
                :hasWhiteBackground="true"
                :helpText="showHelpText ? this.helpText : ''"
                :floatTheLabel="floatTheLabel"
                @update:modelValue="hokieID1 = $event"
                @update:is-error="this.v$.hokieID1.$reset()"
                @update:validate="this.v$.hokieID1.$touch()"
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
            <SAInputMask
                :model-value="hokieID2"
                :label="this.label"
                :fieldID="this.fieldID + '2'"
                :hasError="this.v$.hokieID2.$error || this.hasError"
                :errorMessage="this.v$.hokieID2.$errors[0]?.$message || 'An error occurred'"
                :hasWhiteBackground="false"
                mask="999999999"
                placeholder="999999999"
                :helpText="showHelpText ? this.helpText : ''"
                :floatTheLabel="floatTheLabel"
                @update:modelValue="hokieID2 = $event"
                @update:is-error="this.v$.hokieID2.$reset()"
                @update:validate="this.v$.hokieID2.$touch()"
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
        <SAButton
            label="Copy code"
            fieldID="copy-code-button"
            buttonType="button"
            severity="secondary"
            :fullWidth="false"
            :hasWhiteBackground="true"
            @click="copyCode"
        />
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
