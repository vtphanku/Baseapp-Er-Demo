// Provides the ConfirmDialog View. // @version 2.2.2_567_59206ac_2025-08-07_12:39:47

<script>
import PageTitleManager from '@/composables/PageTitleManager'
import Fluid from 'primevue/fluid'
import Toast from 'primevue/toast'
import { toastError, toastMessage } from '@/composables/ToastHandlers.js'
import SAButton from '@/components/standard/SAButton.vue'
import ConfirmDialog from 'primevue/confirmdialog'
import SATextarea from '@/components/standard/SATextarea.vue'

export default {
  // Name of the component.
  name: 'SAConfirmDialogView',

  /** Setup **/
  setup() {},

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
      pageTitle: 'SA ConfirmDialog View',
      code: '',
      selectedOnWhiteBackground: false,
      message: 'Are you sure you want to proceed?',
      header: 'Confirmation',
      icon: 'pi pi-exclamation-triangle',
      acceptProps: {
        label: 'Yes',
        icon: 'pi pi-check',
        severity: 'success'
      },
      rejectProps: {
        label: 'No',
        icon: 'pi pi-times',
        severity: 'danger'
      }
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
    SAButton,
    Toast,
    Fluid,
    ConfirmDialog
  },

  /* Methods */
  methods: {
    /** @inheritDoc **/
    toastError,
    /** @inheritDoc **/
    toastMessage,
    /**
     * Generates the code for the button component to display in the textarea.
     * @returns {void}
     */
    buildCode() {
      let codeString = ''

      // Show a comment saying import the component
      codeString = `import ConfirmDialog from 'primevue/confirmdialog'`
      codeString += `\n`
      codeString += `methods: {`
      codeString += `\n\thandleClick() {`
      codeString += `\n\t\tthis.$confirm.require({`
      codeString += `\n\t\t\tmessage: this.message,`
      codeString += `\n\t\t\theader: this.header,`
      codeString += `\n\t\t\ticon: this.icon,`
      codeString += `\n\t\t\trejectProps: {,`
      codeString += `\n\t\t\t\tlabel: 'No',`
      codeString += `\n\t\t\t\ticon: 'pi pi-times',`
      codeString += `\n\t\t\t\tseverity: 'danger'`
      codeString += `\n\t\t\t},`
      codeString += `\n\t\t\tacceptProps: {,`
      codeString += `\n\t\t\t\tlabel: 'Yes',`
      codeString += `\n\t\t\t\ticon: 'pi pi-check',`
      codeString += `\n\t\t\t\tseverity: 'success'`
      codeString += `\n\t\t\t},`
      codeString += `\n\t\t\taccept: () => {`
      codeString += `\n\t\t\t\tthis.toastMessage('success', 'Success', 'The action was successful.')`
      codeString += `\n\t\t\t},`
      codeString += `\n\t\t\treject: () => {`
      codeString += `\n\t\t\t\tthis.toastMessage('error', 'Cancelled', 'The action was cancelled.')`
      codeString += `\n\t\t\t}`
      codeString += `\n\t\t})`
      codeString += `\n\t}`
      codeString += `\n},`
      codeString += `\n`
      codeString += `\n<SAButton `
      codeString += `\n\t label="enterYourLabelHere"` // label is not used in the component
      codeString += `\n\t buttonType="button"` // buttonType is not used in the component
      codeString += `\n\t severity="secondary"` // severity is not used in the component
      codeString += `\n\t :fullWidth="false"` // fullWidth is not used in the component
      codeString += `\n\t :hasWhiteBackground="${this.selectedOnWhiteBackground}"`
      codeString += `\n\t :onClick="handleClick"` // onClick is not used in the component
      codeString += `\n\t ariaLabel="Confirm Dialog button"` // ariaLabel is not used in the component
      codeString += `\n\t custom-style="width: 150px;"` // custom-style is not used in the component
      codeString += `\n/>`
      codeString += `\n`
      codeString += `\n<ConfirmDialog />`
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
          console.log('Code copied to clipboard')
        })
        .catch((err) => {
          console.error('Error copying code: ', err)
        })
    },
    /**
     * Handles the click event of the button.
     */
    handleClick() {
      this.$confirm.require({
        message: this.message,
        header: this.header,
        icon: this.icon,
        rejectProps: this.rejectProps,
        acceptProps: this.acceptProps,

        accept: () => {
          this.toastMessage('success', 'Success', 'The action was successful.')
        },
        reject: () => {
          this.toastMessage('error', 'Cancelled', 'The action was cancelled.')
        }
      })
    },
    /**
     * Shows the dialog with the given options.
     */
    showDialog2() {
      this.$confirm.require({
        message: 'Are you sure you want to save?',
        header: 'One last question.',
        icon: this.icon,
        rejectProps: this.rejectProps,
        acceptProps: {
          label: 'Save',
          icon: 'pi pi-save'
        },

        accept: () => {
          this.toastMessage('success', 'Success', 'The action was successful.')
        },
        reject: () => {
          this.toastMessage('error', 'Cancelled', 'The action was cancelled.')
        }
      })
    },
    /**
     * Copies the code to the clipboard.
     * @returns {void}
     */
    copyCode() {
      if (!this.code) {
        this.toastError(`Please click on the clipboard icons to generate code for a ConfirmDialog component.`)
        return
      }
      navigator.clipboard
        .writeText(this.code)
        .then(() => {
          console.log('Code copied to clipboard')
        })
        .catch((err) => {
          console.error('Error copying code: ', err)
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
        <h2>ConfirmDialog component</h2>
      </div>
    </div>
    <div class="row mt-4">
      <div class="col-12 white-background position-relative p-4">
        <div class="row mt-4 mb-4">
          <div class="col-12 col-md-6 col-lg-3">
            <SAButton
              label="Confirm"
              buttonType="button"
              severity="secondary"
              :fullWidth="false"
              :hasWhiteBackground="true"
              :onClick="handleClick"
              ariaLabel="Confirm Dialog button"
              custom-style="width: 150px;"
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
      <div class="col-12 dark-background position-relative p-4">
        <div class="row mt-4 mb-4">
          <div class="col-12 col-md-6 col-lg-3">
            <SAButton
              label="Save"
              buttonType="button"
              severity="primary"
              :fullWidth="false"
              :hasWhiteBackground="false"
              :onClick="showDialog2"
              ariaLabel="Confirm Dialog button"
              custom-style="width: 150px;"
            />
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
  <ConfirmDialog />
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

textarea {
  min-height: 600px;
}
</style>
