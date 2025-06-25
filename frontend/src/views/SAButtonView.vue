// Provides the SAButton View. // @version 2.2.1_521_e8f5c33_2025-06-25_09:50:48

<script>
import PageTitleManager from '@/composables/PageTitleManager'
import Fluid from 'primevue/fluid'
import SAButton from '@/components/standard/SAButton.vue'
import SATextarea from '@/components/standard/SATextarea.vue'
import Toast from 'primevue/toast'
import { toastError } from '@/composables/ToastHandlers.js'
import SASelect from '@/components/standard/SASelect.vue'
import { useVuelidate } from '@vuelidate/core'
import { required, requiredIf } from '@vuelidate/validators'
import SACheckbox from '@/components/standard/SACheckbox.vue'

export default {
  // Name of the component.
  name: 'SAButtonView',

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
      pageTitle: 'SA Button View',
      code: '',
      selectedButtonType: 'button',
      selectedSeverity: 'primary',
      selectedFullWidth: false,
      selectedOnWhiteBackground: false,
      hasOutline: false,
      hasLabel: true,
      hasIcon: true,
      iconPosition: 'left',
      iconPositionOptions: [
        { name: 'Left', id: 'left' },
        { name: 'Right', id: 'right' },
        { name: 'Top', id: 'top' },
        { name: 'Bottom', id: 'bottom' }
      ],
      variant: null,
      variantOptions: [
        { name: 'Outlined', id: 'outlined' },
        { name: 'Text', id: 'text' },
        { name: 'Link', id: 'link' },
      ],
      asChild: false,
      severity: 'primary',
      severityOptions: [
        { name: 'Primary', id: 'primary' },
        { name: 'Secondary', id: 'secondary' },
        { name: 'Success', id: 'success' },
        { name: 'Info', id: 'info' },
        { name: 'Warn', id: 'warn' },
        { name: 'Help', id: 'help' },
        { name: 'Danger', id: 'danger' },
        { name: 'Contrast', id: 'contrast' }
      ],
      buttonType: 'button',
      buttonTypeOptions: [
        { name: 'Button', id: 'button' },
        { name: 'Submit', id: 'submit' },
        { name: 'Reset', id: 'reset' }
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
    SACheckbox,
    SASelect,
    Toast,
    Fluid,
    SAButton,
    SATextarea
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
      iconPosition: {
        requiredIf: requiredIf(this.hasIcon)
      },
      severity: {
        required
      },
      buttonType: {
        required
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
      let codeString = ''
      // noinspection VueMissingComponentImportInspection
      codeString = `<SAButton `
      if (this.hasLabel) {
        codeString += `\n\t label="enter button text/label here"`
      }
      codeString += `\n\t fieldID="enterIDHere"`
      codeString += `\n\t buttonType="${this.selectedButtonType}"`
      codeString += `\n\t severity="${this.selectedSeverity}"`
      if (this.variant) {
        codeString += `\n\t variant="${this.variant}"`
      }
      if(this.asChild) {
        codeString += `\n\t asChild="${this.asChild}"`
      }
      codeString += `\n\t :fullWidth="${this.selectedFullWidth}"`
      codeString += `\n\t :hasWhiteBackground="${this.selectedOnWhiteBackground}"`
      if (this.hasOutline) {
        codeString += `\n\t :outlined="true"`
      }
      codeString += `\n\t @click="console.log('Button clicked!')"`
      if (this.hasIcon) {
        codeString += `\n\t icon="pi pi-send"`
        codeString += `\n\t iconPos="${this.iconPosition}"`
      }
      codeString += `\n\tcustomStyle=""`
      codeString += `\n/>`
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
     * Handles the click event for the secondary button.
     * @param {boolean} isOnWhiteBackground - Indicates if the button is on a dark background.
     * @returns {void}
     */
    handleSecondaryClick(isOnWhiteBackground) {
      this.selectedOnWhiteBackground = isOnWhiteBackground
      this.selectedSeverity = 'secondary'
      this.hasOutline = false
      this.hasLabel = true
      this.hasIcon = false
      this.buildCode()
    },
    /**
     * Handles the click event for the secondary button.
     * @param {boolean} isOnWhiteBackground - Indicates if the button is on a dark background.
     * @returns {void}
     */
    handleOutlinedButtonClick(isOnWhiteBackground) {
      this.selectedOnWhiteBackground = isOnWhiteBackground
      this.selectedSeverity = 'secondary'
      this.hasOutline = true
      this.hasLabel = true
      this.hasIcon = false
      this.buildCode()
    },
    /**
     * Handles the click event for the button.
     * @param {boolean} isOnWhiteBackground - Indicates if the button is on a white background.
     * @returns {void}
     */
    handleIconOnlyButtonClick(isOnWhiteBackground) {
      this.selectedOnWhiteBackground = isOnWhiteBackground
      this.selectedSeverity = 'primary'
      this.hasOutline = false
      this.hasLabel = false
      this.hasIcon = true
      this.buildCode()
    },
    /**
     * Handles the click event for the button.
     * @param {boolean} isOnWhiteBackground - Indicates if the button is on a white background.
     * @returns {void}
     */
    handleIconWithTextButtonClick(isOnWhiteBackground) {
      this.selectedOnWhiteBackground = isOnWhiteBackground
      this.selectedSeverity = 'primary'
      this.hasOutline = false
      this.hasLabel = true
      this.hasIcon = true
      this.buildCode()
    },
    /**
     * Copies the code to the clipboard.
     * @returns {void}
     */
    copyCode() {
      if (!this.code) {
        this.toastError('Please click a button to generate code')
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
        <h2>PrimeVue Button component</h2>
      </div>
    </div>
    <div class="row mt-4">
      <div class="col-12 d-flex flex-row flex-wrap justify-content-between" style="gap: 1rem">
        <div class="d-flex custom-width">
          <SACheckbox
            :modelValue="hasOutline"
            label="Outlined button?"
            :hasWhiteBackground="true"
            :binary="true"
            fieldID="hasOutline"
            name="hasOutline"
            @update:modelValue="hasOutline = $event"
          />
        </div>
        <div class="d-flex custom-width">
          <SACheckbox
            :modelValue="hasIcon"
            label="Has icon?"
            :hasWhiteBackground="true"
            :binary="true"
            fieldID="hasIcon"
            name="hasIcon"
            @update:modelValue="hasIcon = $event"
          />
        </div>
        <div class="d-flex custom-width">
          <SACheckbox
            :modelValue="hasLabel"
            label="Has label?"
            :hasWhiteBackground="true"
            :binary="true"
            fieldID="hasLabel"
            name="hasLabel"
            @update:modelValue="hasLabel = $event"
          />
        </div>
        <div class="d-flex custom-width">
          <SACheckbox
            :modelValue="asChild"
            label="Show As Child?"
            :hasWhiteBackground="true"
            :binary="true"
            fieldID="asChild"
            name="asChild"
            @update:modelValue="asChild = $event"
          />
        </div>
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
      </div>
    </div>
    <br />
    <div class="row mt-4">
      <div class="col-12 col-sm-6 col-md-4 col-lg-3 mt-4">
        <SASelect
          :model-value="severity"
          :options="severityOptions"
          optionLabel="name"
          optionValue="id"
          label="Select a severity"
          :hasWhiteBackground="true"
          :hasError="this.v$.severity.$error"
          @update:modelValue="severity = $event"
          @update:is-error="this.v$.severity.$reset()"
          @update:validate="this.v$.severity.$touch()"
        />
      </div>
      <div class="col-12 col-sm-6 col-md-4 col-lg-3 mt-4">
        <SASelect
          :model-value="buttonType"
          :options="buttonTypeOptions"
          optionLabel="name"
          optionValue="id"
          label="Select button type"
          :hasWhiteBackground="true"
          :hasError="this.v$.buttonType.$error"
          @update:modelValue="buttonType = $event"
          @update:is-error="this.v$.buttonType.$reset()"
          @update:validate="this.v$.buttonType.$touch()"
        />
      </div>
      <div class="col-12 col-sm-6 col-md-4 col-lg-3 mt-4">
        <SASelect
          :model-value="variant"
          :options="variantOptions"
          optionLabel="name"
          optionValue="id"
          label="Select a variant (optional)"
          :hasWhiteBackground="true"
          :hasError="false"
          :showClear="true"
          @update:modelValue="variant = $event"
        />
      </div>
      <div class="col-12 col-sm-6 col-md-4 col-lg-3 mt-4" v-if="hasIcon">
        <SASelect
          :model-value="iconPosition"
          :options="iconPositionOptions"
          optionLabel="name"
          optionValue="id"
          label="Select icon position"
          :hasWhiteBackground="true"
          :hasError="false"
          @update:modelValue="iconPosition = $event"
          @update:is-error="this.v$.iconPosition.$reset()"
          @update:validate="this.v$.iconPosition.$touch()"
        />
      </div>
    </div>
    <br/>
    <div class="row mt-4">
      <div class="col-12 white-background p-4 position-relative">
        <div class="row">
          <div class="col-12 d-flex flex-wrap" style="gap: 1rem">
            <template v-for="severityOption in severityOptions" :key="severityOption.id">
              <template v-if="severity === severityOption.id">
                <SAButton
                  :label="hasLabel ? severityOption.name : ''"
                  :buttonType="buttonType"
                  :severity="severityOption.id"
                  :hasWhiteBackground="true"
                  :outlined="hasOutline"
                  :asChild="asChild"
                  :variant="variant"
                  :icon="hasIcon ? 'pi pi-send' : ''"
                  :iconPos="iconPosition"
                />
              </template>
            </template>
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
        <div class="row">
          <div class="col-12 d-flex flex-wrap" style="gap: 1rem">
            <template v-for="severityOption in severityOptions" :key="severityOption.id">
              <template v-if="severity === severityOption.id">
                <SAButton
                  :label="hasLabel ? severityOption.name : ''"
                  :buttonType="buttonType"
                  :severity="severityOption.id"
                  :hasWhiteBackground="false"
                  :outlined="hasOutline"
                  :asChild="asChild"
                  :variant="variant"
                  :icon="hasIcon ? 'pi pi-send' : ''"
                  :iconPos="iconPosition"
                />
              </template>
            </template>
          </div>
        </div>
        <button
          class="copy-icon"
          id="copy-to-clipboard-white-button"
          title="Copy on white background"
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
        <button class="btn btn-secondary" type="button" @click="copyCode">Copy Code</button>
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
h3 {
  text-decoration: underline;
  text-underline-offset: 0.5rem;
}
.no-after::after {
  display: none;
}
</style>
