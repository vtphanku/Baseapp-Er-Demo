// Provides the SAInputMask View. // @version 2.1.3_484_41fe276_2025-06-06_13:03:54

<script>
import PageTitleManager from '@/composables/PageTitleManager'
import Fluid from 'primevue/fluid'
import SAUSPhoneNumber from '@/components/standard/SAUSPhoneNumber.vue'
import Toast from 'primevue/toast'
import { toastError } from '@/composables/ToastHandlers.js'
import { useVuelidate } from '@vuelidate/core'
import SACheckbox from '@/components/standard/SACheckbox.vue'
import SATextarea from '@/components/standard/SATextarea.vue'
import { requiredWithFieldName } from '@/composables/ValidationHelpers.js'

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
      ariaLabel: 'Phone Number',
      ariaLabelledby: 'phone_number',
      phoneNumber1: '',
      phoneNumber2: '',
      errorMessage: "Phone number is required.",
      phoneMask: "(999) 999-9999",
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
    SAUSPhoneNumber,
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
        requiredWithFieldName: requiredWithFieldName("Phone Number 1"),
      },
      phoneNumber2: {
        requiredWithFieldName: requiredWithFieldName("Phone Number 2"),
      },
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
      let numTabsToUse = 1;
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:modelValue="enterModelValueHere"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:fieldID="enterFieldIDHere"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}mask="(999) 999-9999"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}placeholder="(999) 999-9999"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}label="Phone Number"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:hasError="this.v$.enterModelValueHere.$error"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:errorMessage="this.v$.enterModelValueHere.$errors[0]?.$message"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:hasWhiteBackground="${this.selectedOnWhiteBackground}"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:disabled="this.pageLoading"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}@update:modelValue="enterModelValueHere = $event"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}@update:isError="this.v$.enterModelValueHere.$reset()"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}@update:validate="this.v$.enterModelValueHere.$touch()"`
      codeString += `\n />`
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
        this.toastError(`Please click on the clipboard icons to generate code for that InputMask.`)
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
              @update:modelValue="phoneNumber1 = $event"
              @update:is-error="this.v$.phoneNumber1.$reset()"
              @update:validate="this.v$.phoneNumber1.$touch()"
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
            <SAUSPhoneNumber
              :modelValue="phoneNumber2"
              :fieldID="this.fieldID + '2'"
              :mask="phoneMask"
              :placeholder="phoneMask"
              :label="this.label"
              :hasError="this.v$.phoneNumber2.$error || this.hasError"
              :errorMessage="this.v$.phoneNumber2.$errors[0]?.$message || 'An error occurred'"
              :hasWhiteBackground="false"
              @update:modelValue="phoneNumber2 = $event"
              @update:is-error="this.v$.phoneNumber2.$reset()"
              @update:validate="this.v$.phoneNumber2.$touch()"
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
