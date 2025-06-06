// Provides the SAMessage View. // @version 2.1.3_484_41fe276_2025-06-06_13:03:54

<script>
import PageTitleManager from '@/composables/PageTitleManager'
import Fluid from 'primevue/fluid'
import Checkbox from 'primevue/checkbox'
import SAMessage from '@/components/standard/SAMessage.vue'
import SAInputNumber from '@/components/standard/SAInputNumber.vue'
import SATextarea from '@/components/standard/SATextarea.vue'
import SARadioButton from '@/components/standard/SARadioButton.vue'
import SAButton from '@/components/standard/SAButton.vue'
import { useVuelidate } from '@vuelidate/core'
import { required } from '@vuelidate/validators'
import { toastMessage } from '@/composables/ToastHandlers.js'
import Toast from 'primevue/toast'

export default {
  // Name of the component.
  name: 'SAMessageView',

  /** Setup **/
  setup() {
    // Informing Vue that vuelidate is going to be used.
    const v$ = useVuelidate()
    return { v$ }
  },

  /** Created **/
  created() {
    this.pageTitleManager = new PageTitleManager(this.pageTitle)
    this.toastMessage = toastMessage.bind(this)
  },

  /** Mounted **/
  async mounted() {},

  /** Data **/
  data() {
    return {
      pageTitle: 'SA Message View',
      code: '',
      fieldID: 'message',
      messageSeverity: null,
      messageSticky: false,
      messageLife: 3000,
      messageSeverityOptions: [
        { label: 'Success', value: 'success', name: 'success', fieldID: 'success' },
        { label: 'Info', value: 'info', name: 'info', fieldID: 'info' },
        { label: 'Warn', value: 'warn', name: 'warn', fieldID: 'warn' },
        { label: 'Error', value: 'error', name: 'error', fieldID: 'error' },
        { label: 'Secondary', value: 'secondary', name: 'secondary', fieldID: 'secondary' },
        { label: 'Contrast', value: 'contrast', name: 'contrast', fieldID: 'contrast' }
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
    SAButton,
    SARadioButton,
    SATextarea,
    SAMessage,
    Fluid,
    Checkbox,
    SAInputNumber,
    Toast
  },
  // Configurations for Vuelidate.
  // @see https://vuelidate-next.netlify.app/guide.html#lazy-validations
  validationConfig: {
    $autoDirty: true
  },

  /**
   * Provides the validation rules for Vuelidate for the create user form.
   */
  validations() {
    // @see https://vuelidate-next.netlify.app/
    // Returning the validation rules for Vuelidate
    return {
      messageSeverity: {
        required
      }
    }
  },

  /* Methods */
  methods: {
    /** Inherit doc */
    toastMessage,
    /**
     * Generates the code for the button component to display in the textarea.
     * @returns {void}
     */
    buildCode() {
      let codeString = ''
      // show a button component's code with onClick event
      codeString += `<SAMessage `
      codeString += `\n\t fieldID="${this.fieldID}"`
      codeString += `\n\t message="${this.label}"`
      codeString += `\n\t severity="${this.messageSeverity}"`
      codeString += `\n\t :sticky="${this.messageSticky}"`
      codeString += `\n\t :life="${this.messageLife}"`
      codeString += `\n\t :closable="true"`
      codeString += `\n\t icon="pi pi-info-circle"`
      codeString += `\n />`
      this.code = codeString
    },
    /**
     * Handles the click event for the copy button.
     * @param {boolean} isOnWhiteBackground - Indicates if the button is on a white background.
     * @returns {void}
     */
    async handleCopyToClipboard(isOnWhiteBackground = false) {
      const isFormValid = await this.v$.$validate()
      if (!isFormValid) {
        this.toastMessage('error', 'Missing fields', `Please select message severity.`)
        return
      }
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
        this.toastMessage('error', 'Missing fields', `Please click on the
        clipboard icons to generate code for the Message component`)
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
        <h2>Message component</h2>
      </div>
    </div>
    <div class="row mt-4">
      <div class="col-12 col-md-6 col-lg-3">
        <div class="d-flex custom-width">
          <label for="messageSticky" class="mr-2"> Message sticky? </label>
          <Checkbox v-model="messageSticky" binary inputId="messageSticky" />
        </div>
      </div>
      <div class="col-12 col-md-6 col-lg-3">
        <SAInputNumber
          v-model="messageLife"
          :min="0"
          :step="1000"
          label="Message life (duration)"
          :has-white-background="true"
          inputId="messageLife"
        />
      </div>
    </div>
    <div class="row">
      <div class="col-12 mb-2">
        <span><b>Select message severity:</b></span>
      </div>
      <div class="col-12 d-flex">
        <SARadioButton
          :modelValue="messageSeverity"
          :hasError="false"
          :hasWhiteBackground="true"
          :radioOptions="messageSeverityOptions"
          @update:modelValue="messageSeverity = $event"
          @update:isError="this.v$.messageSeverity.$reset()"
          @update:validate="this.v$.messageSeverity.$touch()"
        />
      </div>
    </div>
    <div class="row mt-4">
      <div class="col-12 white-background p-4 position-relative">
        <div class="row mt-4 mb-4">
          <div class="col-12">
            <SAMessage
              message="This is an example of a success message."
              severity="success"
              icon="pi pi-check"
            />
          </div>
          <div class="col-12">
            <SAMessage
              message="This is an example of a informational message."
              severity="info"
              icon="pi pi-info-circle"
            />
          </div>
          <div class="col-12">
            <SAMessage
              message="This is an example of a warning message."
              severity="warn"
              icon="pi pi-exclamation-triangle"
            />
          </div>
          <div class="col-12">
            <SAMessage
              message="This is an example of a error message."
              severity="error"
              icon="pi pi-times"
            />
          </div>
          <div class="col-12">
            <SAMessage
              message="This is an example of a secondary message."
              severity="secondary"
              icon="pi pi-info-circle"
            />
          </div>
          <div class="col-12">
            <SAMessage
              message="This is an example of a contrast message."
              severity="contrast"
              icon="pi pi-info-circle"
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
          <div class="col-12">
            <SAMessage
              message="This is an example of a success message."
              severity="success"
              icon="pi pi-check"
            />
          </div>
          <div class="col-12">
            <SAMessage
              message="This is an example of a informational message."
              severity="info"
              icon="pi pi-info-circle"
            />
          </div>
          <div class="col-12">
            <SAMessage
              message="This is an example of a warning message."
              severity="warn"
              icon="pi pi-exclamation-triangle"
            />
          </div>
          <div class="col-12">
            <SAMessage
              message="This is an example of a error message."
              severity="error"
              icon="pi pi-times"
            />
          </div>
          <div class="col-12">
            <SAMessage
              message="This is an example of a secondary message."
              severity="secondary"
              icon="pi pi-info-circle"
            />
          </div>
          <div class="col-12">
            <SAMessage
              message="This is an example of a contrast message."
              severity="contrast"
              icon="pi pi-info-circle"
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
        <SAButton
          label="Copy Code"
          fieldID="copy-code-button"
          buttonType="button"
          severity="secondary"
          :fullWidth="false"
          :hasWhiteBackground="true"
          @click="copyCode"
          icon="pi pi-send"
          iconPos="left"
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

.custom-width {
  width: fit-content;
  padding: 0.5rem;
}

textarea {
  min-height: 400px;
}
</style>
