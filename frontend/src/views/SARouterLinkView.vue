// Provides the SARouterLink View. // @version 2.2.2_571_7eb7797_2025-08-07_14:26:34

<script>
import PageTitleManager from '@/composables/PageTitleManager'
import Fluid from 'primevue/fluid'
import SARouterLink from '@/components/standard/SARouterLink.vue'
import SATextarea from '@/components/standard/SATextarea.vue'
import Toast from 'primevue/toast'
import { toastError } from '@/composables/ToastHandlers.js'
import SASelect from '@/components/standard/SASelect.vue'
import { useVuelidate } from '@vuelidate/core'
import { required, requiredIf } from '@vuelidate/validators'
import SACheckbox from '@/components/standard/SACheckbox.vue'
import CopyToClipBoardIconButton from '@/components/CopyToClipBoardIconButton.vue'
import SAButton from '@/components/standard/SAButton.vue'

export default {
  // Name of the component.
  name: 'SARouterLinkView',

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
      pageTitle: 'SA Router Link View',
      code: '',
      selectedSeverity: 'primary',
      selectedOnWhiteBackground: false,
      hasLabel: true,
      hasIcon: true,
      openInNewTab: false,
      iconPosition: 'left',
      iconPositionOptions: [
        { name: 'Left', id: 'left' },
        { name: 'Right', id: 'right' },
        { name: 'Top', id: 'top' },
        { name: 'Bottom', id: 'bottom' }
      ],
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
    CopyToClipBoardIconButton,
    SACheckbox,
    SASelect,
    Toast,
    Fluid,
    SARouterLink,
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
      codeString = `<SARouterLink `
      if (this.hasLabel) {
        codeString += `\n\t label="enter button text/label here"`
      }
      codeString += `\n\t fieldID="enterIDHere"`
      codeString += `\n\t severity="${this.selectedSeverity}"`
      codeString += `\n\t :hasWhiteBackground="${this.selectedOnWhiteBackground}"`
      codeString += `\n\t :onClick="console.log('Button clicked!')"`
      if (this.hasIcon) {
        codeString += `\n\t icon="pi pi-send"`
        codeString += `\n\t iconPos="${this.iconPosition}"`
      }
      codeString += `\n\tto="/"`
      if (this.openInNewTab) {
        codeString += `\n\t :openInNewTab="true"`
      }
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
     * Handles the click event for a button.
     * @returns {void}
     */
    handleButtonClick() {
      if (!this.code) {
        this.toastError('Please click on the clipboard icon to generate code')
      }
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
        <h2>SA Router Link component</h2>
      </div>
    </div>
    <div class="row mt-4">
      <div class="col-12 d-flex flex-row flex-wrap justify-content-start" style="gap: 1rem">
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
            :modelValue="selectedOnWhiteBackground"
            label="On White Background?"
            :hasWhiteBackground="true"
            :binary="true"
            fieldID="selectedOnWhiteBackground"
            name="selectedOnWhiteBackground"
            @update:modelValue="selectedOnWhiteBackground = $event"
          />
        </div>
        <div class="d-flex custom-width">
          <SACheckbox
            :modelValue="openInNewTab"
            label="Open In New Tab?"
            :hasWhiteBackground="true"
            :binary="true"
            fieldID="openInNewTab"
            name="openInNewTab"
            @update:modelValue="openInNewTab = $event"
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
    <br />
    <div class="row mt-4">
      <div class="col-12 white-background p-4 position-relative">
        <div class="row">
          <div class="col-12 d-flex flex-wrap" style="gap: 1rem">
            <template v-for="severityOption in severityOptions" :key="severityOption.id">
              <template v-if="severity === severityOption.id">
                <SARouterLink
                  :label="hasLabel ? severityOption.name : ''"
                  :severity="severityOption.id"
                  :hasWhiteBackground="true"
                  :icon="hasIcon ? (openInNewTab ? 'pi pi-external-link' : 'pi pi-link') : ''"
                  :iconPos="iconPosition"
                  to="/SARouterLink"
                  :onClick="handleButtonClick"
                />
              </template>
            </template>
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
        <div class="row">
          <div class="col-12 d-flex flex-wrap" style="gap: 1rem">
            <template v-for="severityOption in severityOptions" :key="severityOption.id">
              <template v-if="severity === severityOption.id">
                <SARouterLink
                  :label="hasLabel ? severityOption.name : ''"
                  :severity="severityOption.id"
                  :hasWhiteBackground="false"
                  :icon="hasIcon ? (openInNewTab ? 'pi pi-external-link' : 'pi pi-link') : ''"
                  :iconPos="iconPosition"
                  to="/SARouterLink"
                  :onClick="handleButtonClick"
                />
              </template>
            </template>
          </div>
        </div>
        <CopyToClipBoardIconButton
          fieldID="copy-to-clipboard-dark-button"
          :hasWhiteBackground="false"
          @click="() => handleCopyToClipboard(false)"
        />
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
          label="Copy Code"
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
</style>
