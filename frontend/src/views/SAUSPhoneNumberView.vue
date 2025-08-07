// Provides the SAInputMask View. // @version 2.3.0_580_631f305_2025-08-07_16:33:49

<script>
import PageTitleManager from '@/composables/PageTitleManager'
import Fluid from 'primevue/fluid'
import SAUSPhoneNumber from '@/components/standard/SAUSPhoneNumber.vue'
import SACheckbox from '@/components/standard/SACheckbox.vue'
import Toast from 'primevue/toast'
import { toastError } from '@/composables/ToastHandlers.js'
import { useVuelidate } from '@vuelidate/core'
import { requiredWithFieldName } from '@/composables/ValidationHelpers.js'
import CopyToClipBoardIconButton from '@/components/CopyToClipBoardIconButton.vue'
import CodeOutputSection from '@/components/CodeOutputSection.vue'

export default {
  // Name of the component.
  name: 'SAUSPhoneNumberView',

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
      pageTitle: 'SA US Phone Number View',
      code: '',
      selectedOnWhiteBackground: false,
      fieldID: 'phone_number',
      label: 'Phone Number',
      hasError: false,
      floatTheLabel: true,
      showHelpText: false,
      helpText:
        'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.',
      ariaLabel: 'Phone Number',
      ariaLabelledby: 'phone_number',
      phoneNumber1: '',
      phoneNumber2: '',
      errorMessage: 'Phone number is required.',
      phoneMask: '(999) 999-9999'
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
    CodeOutputSection,
    CopyToClipBoardIconButton,
    SACheckbox,
    Toast,
    Fluid,
    SAUSPhoneNumber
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
      phoneNumber1: {
        requiredWithFieldName: requiredWithFieldName('Phone Number 1')
      },
      phoneNumber2: {
        requiredWithFieldName: requiredWithFieldName('Phone Number 2')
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
      let codeString = '<SAUSPhoneNumber '
      let numTabsToUse = 1
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:modelValue="enterModelValueHere"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}label="Phone Number"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:fieldID="enterFieldIDHere"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}mask="(999) 999-9999"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}placeholder="(999) 999-9999"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:hasError="this.v$.enterModelValueHere.$error"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:errorMessage="this.v$.enterModelValueHere.$errors[0]?.$message"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:hasWhiteBackground="${this.selectedOnWhiteBackground}"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:disabled="this.pageLoading"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:floatTheLabel="${this.floatTheLabel}"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}@update:modelValue="enterModelValueHere = $event"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}@update:isError="this.v$.enterModelValueHere.$reset()"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}@update:validate="this.v$.enterModelValueHere.$touch()"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:aria-label="enter aria label here"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:aria-labelledby="enter aria labelledby here"`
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
        this.toastError(`Please click on the clipboard icons to generate code for that
        SAUSPhoneNumber component.`)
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
        <h2>US Phone Number component</h2>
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
            <SAUSPhoneNumber
              :modelValue="phoneNumber1"
              :fieldID="this.fieldID + '1'"
              :mask="phoneMask"
              :placeholder="phoneMask"
              :label="this.label"
              :hasError="this.v$.phoneNumber1.$error || this.hasError"
              :errorMessage="this.v$.phoneNumber1.$errors[0]?.$message || 'An error occurred'"
              :hasWhiteBackground="true"
              :helpText="showHelpText ? this.helpText : ''"
              :floatTheLabel="floatTheLabel"
              @update:modelValue="phoneNumber1 = $event"
              @update:is-error="this.v$.phoneNumber1.$reset()"
              @update:validate="this.v$.phoneNumber1.$touch()"
            />
          </div>
        </div>
        <CopyToClipBoardIconButton
          fieldID="copy-to-clipboard-white-button"
          :hasWhiteBackground="true"
          @click="() => handleCopyToClipboard(true)"
        />
      </div>
    </div>
    <div class="row mt-4">
      <div class="col-12 dark-background p-4 position-relative">
        <div class="row mt-4 mb-4">
          <div class="col-12 col-md-6 col-lg-3">
            <SAUSPhoneNumber
              :modelValue="phoneNumber2"
              :label="this.label"
              :fieldID="this.fieldID + '2'"
              :hasError="this.v$.phoneNumber2.$error || this.hasError"
              :errorMessage="this.v$.phoneNumber2.$errors[0]?.$message || 'An error occurred'"
              :hasWhiteBackground="false"
              :mask="phoneMask"
              :placeholder="phoneMask"
              :helpText="showHelpText ? this.helpText : ''"
              :floatTheLabel="floatTheLabel"
              @update:modelValue="phoneNumber2 = $event"
              @update:is-error="this.v$.phoneNumber2.$reset()"
              @update:validate="this.v$.phoneNumber2.$touch()"
            />
          </div>
        </div>
        <CopyToClipBoardIconButton
          fieldID="copy-to-clipboard-dark-button"
          :hasWhiteBackground="false"
          @click="() => handleCopyToClipboard(false)"
        />
      </div>
    </div>
    <CodeOutputSection :code="code" @click="copyCode" />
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

/*noinspection CssUnusedSymbol*/
.p-floatlabel:has(.p-textarea:focus) label {
  top: -1.5em !important;
}
</style>
