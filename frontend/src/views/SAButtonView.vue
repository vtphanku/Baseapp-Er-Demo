// Provides the SAButton View. // @version 2.2.1_519_18ea4e4_2025-06-24_17:07:08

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
    codeBuilder() {
      let codeString = ''
      // noinspection VueMissingComponentImportInspection
      codeString = `<SAButton `
      if (this.hasLabel) {
        codeString += `\n\t label="enter button text here"`
      }
      codeString += `\n\t fieldID="enterFieldIDHere"`
      codeString += `\n\t buttonType="${this.selectedButtonType}"`
      codeString += `\n\t severity="${this.selectedSeverity}"`
      codeString += `\n\t :fullWidth="${this.selectedFullWidth}"`
      codeString += `\n\t :hasWhiteBackground="${this.selectedOnWhiteBackground}"`
      if (this.hasOutline) {
        codeString += `\n\t :outlined="true"`
      }
      codeString += `\n\t @click="console.log('Button clicked!')"`
      if (!this.hasLabel) {
        codeString += `\n\t ariaLabel="enter aria label here"`
      } else {
        codeString += `\n\t :ariaLabel="''"`
      }
      if (this.hasIcon) {
        codeString += `\n\t icon="pi pi-send"`
        if (this.iconPosition && this.iconPosition.id) {
          codeString += `\n\t iconPos="${this.iconPosition.id}"`
        } else {
          codeString += `\n\t iconPos="left"`
        }
      }
      codeString += `\n\t:customStyle=""`
      codeString += `\n/>`
      this.code = codeString
    },
    /**
     * Handles the click event for the primary button.
     * @param {boolean} isOnWhiteBackground - Indicates if the button is on a white background.
     * @returns {void}
     */
    handlePrimaryClick(isOnWhiteBackground) {
      this.selectedOnWhiteBackground = isOnWhiteBackground
      this.selectedSeverity = 'primary'
      this.hasOutline = false
      this.hasLabel = true
      this.hasIcon = false
      this.codeBuilder()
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
      this.codeBuilder()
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
      this.codeBuilder()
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
      this.codeBuilder()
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
      this.codeBuilder()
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
      <div class="col-12 col-sm-6 col-md-4">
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
      <div class="col-12 col-sm-6 col-md-4">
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
      <div class="col-12 col-sm-6 col-md-4">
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
    </div>
    <div class="row mt-4">
      <div class="col-12 white-background p-4">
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
                  :iconPos="hasIcon ? (iconPosition?.id || 'left') : ''"
                  @click="() => handleSecondaryClick(true)"
                />
              </template>
            </template>
          </div>
        </div>
      </div>
    </div>
    <div class="row mt-4">
      <div class="col-12 dark-background p-4">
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
                  :iconPos="hasIcon ? (iconPosition?.id || 'left') : ''"
                  @click="() => handleSecondaryClick(false)"
                />
              </template>
            </template>
          </div>
        </div>
      </div>
    </div>
    <div class="row mt-4">
      <div class="col-12 white-background p-4">
        <div class="row">
          <div class="col-12">
            <h3 class="no-after">Outlined buttons</h3>
          </div>
        </div>
        <div class="row mt-4">
          <div class="col-12 d-flex flex-wrap" style="gap: 1rem">
            <SAButton
              label="Outlined primary"
              buttonType="button"
              :hasWhiteBackground="true"
              :outlined="true"
              @click="() => handleOutlinedButtonClick(true)"
            />
            <SAButton
              label="Outlined secondary"
              buttonType="button"
              severity="secondary"
              :hasWhiteBackground="true"
              :outlined="true"
              :fullWidth="false"
              @click="() => handleSecondaryClick(true)"
            />
            <SAButton
              label="Outlined success"
              buttonType="button"
              severity="success"
              :hasWhiteBackground="true"
              :outlined="true"
              :fullWidth="false"
              @click="() => handleSecondaryClick(true)"
            />
            <SAButton
              label="Outlined info"
              buttonType="button"
              severity="info"
              :hasWhiteBackground="true"
              :outlined="true"
              :fullWidth="false"
              @click="() => handleSecondaryClick(true)"
            />
          </div>
        </div>
        <div class="row mt-4">
          <div class="col-12 d-flex flex-wrap dark-background p-4" style="gap: 1rem">
            <SAButton
              label="Outlined warn"
              buttonType="button"
              severity="warn"
              :hasWhiteBackground="false"
              :outlined="true"
              :fullWidth="false"
              @click="() => handleSecondaryClick(true)"
            />
            <SAButton
              label="Outlined help"
              buttonType="button"
              severity="help"
              :hasWhiteBackground="false"
              :outlined="true"
              :fullWidth="false"
              @click="() => handleSecondaryClick(true)"
            />
            <SAButton
              label="Outlined danger"
              buttonType="button"
              severity="danger"
              :hasWhiteBackground="false"
              :outlined="true"
              :fullWidth="false"
              @click="() => handleSecondaryClick(true)"
            />
            <SAButton
              label="Outlined contrast"
              buttonType="button"
              severity="contrast"
              :hasWhiteBackground="false"
              :outlined="true"
              :fullWidth="false"
              @click="() => handleSecondaryClick(true)"
            />
          </div>
        </div>
      </div>
    </div>
    <div class="row mt-4">
      <div class="col-12 dark-background p-4">
        <div class="row">
          <div class="col-12 col-md-6">
            <h3 class="no-after text-white">"Icon only" or "with icon" buttons</h3>
          </div>
          <div class="col-12 col-md-6 mt-4 mt-md-0" v-if="hasIcon">
            <SASelect
              :model-value="iconPosition"
              :options="iconPositionOptions"
              optionLabel="name"
              optionValue="id"
              label="Select icon position"
              :hasWhiteBackground="false"
              :hasError="false"
              @update:modelValue="iconPosition = $event"
              @update:is-error="this.v$.iconPosition.$reset()"
              @update:validate="this.v$.iconPosition.$touch()"
            />
          </div>
        </div>
        <div class="row mt-4">
          <div class="col-12 col-md-6 col-lg-3 d-flex flex-wrap" style="gap: 1rem">
            <SAButton
              icon="pi pi-send"
              :iconPos="iconPosition?.id || 'left'"
              buttonType="button"
              aria-label="Send"
              @click="() => handleIconOnlyButtonClick(false)"
            />
            <SAButton
              icon="pi pi-send"
              :iconPos="iconPosition?.id || 'left'"
              label="Send it"
              buttonType="button"
              severity="success"
              customStyle="width: 150px;"
              aria-label="Send"
              @click="() => handleIconWithTextButtonClick(false)"
            />
          </div>
          <div class="col-12 col-md-6 col-lg-3 mt-4 mt-md-0">
            <SAButton
              icon="pi pi-send"
              :iconPos="iconPosition?.id || 'left'"
              label="Send it"
              buttonType="button"
              severity="secondary"
              :fullWidth="false"
              customStyle="width: 150px;"
              aria-label="Send"
              @click="() => handleIconWithTextButtonClick(false)"
            />
          </div>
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
h3 {
  text-decoration: underline;
  text-underline-offset: 0.5rem;
}
.no-after::after {
  display: none;
}
</style>
