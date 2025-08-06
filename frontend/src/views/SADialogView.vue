// Provides the SADialog View. // @version 2.2.2_566_13f8c8c_2025-08-06_16:49:12

<script>
import PageTitleManager from '@/composables/PageTitleManager'
import Fluid from 'primevue/fluid'
import Toast from 'primevue/toast'
import { toastError, toastMessage } from '@/composables/ToastHandlers.js'
import SAButton from '@/components/standard/SAButton.vue'
import SADialog from '@/components/standard/SADialog.vue'
import SATextarea from '@/components/standard/SATextarea.vue'

export default {
  // Name of the component.
  name: 'SADialogView',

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
      pageTitle: 'SA Dialog View',
      code: '',
      selectedOnWhiteBackground: false,
      showDialog: false,
      showDialog2: false,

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
    SADialog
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
      codeString = `<SADialog`
      codeString += `\n\t:visible="showDialog"`
      codeString += `\n\t:fieldID="'enterUniqueIDHere'"`
      codeString += `\n\theader="enterHeaderHere"`
      codeString += `\n\t@update:visible="enterEventHandlerHere"`
      codeString += `\n>`
      codeString += `\n\t<div class="container-fluid text-white p-4">`
      codeString += `\n\t\t<div class="row">`
      codeString += `\n\t\t\t<div class="col-12">`
      codeString += `\n\t\t\t\t<h2>Dialog 1</h2>`
      codeString += `\n\t\t\t</div>`
      codeString += `\n\t\t</div>`
      codeString += `\n\t\t<div class="row">`
      codeString += `\n\t\t\t<div class="col-12">`
      codeString += `\n\t\t\t\t<p>`
      codeString += `\n\t\t\t\t\tThis is a sample dialog. You can add any content you want here.`
      codeString += `\n\t\t\t\t</p>`
      codeString += `\n\t\t\t</div>`
      codeString += `\n\t\t</div>`
      codeString += `\n\t\t<div class="row">`
      codeString += `\n\t\t\t<div class="col-12">`
      codeString += `\n\t\t\t\t<SAButton`
      codeString += `\n\t\t\t\t\tlabel="Yes"`
      codeString += `\n\t\t\t\t\tbuttonType="button"`
      codeString += `\n\t\t\t\t\tseverity="primary"`
      codeString += `\n\t\t\t\t\t:fullWidth="false"`
      codeString += `\n\t\t\t\t\t:hasWhiteBackground="false"`
      codeString += `\n\t\t\t\t\t:onClick="handleClickSuccess1"`
      codeString += `\n\t\t\t\t\tariaLabel="Yes"`
      codeString += `\n\t\t\t\t\tcustom-style="width: 150px;"`
      codeString += `\n\t\t\t\t/>`
      codeString += `\n\t\t\t</div>`
      codeString += `\n\t\t</div>`
      codeString += `\n\t</div>`
      codeString += `\n</SADialog>`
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
     * Handles the click event of the button.
     */
    handleClick1() {
      this.showDialog = true
    },
    /**
     * Handles the close event of the first dialog.
     */
    handleCloseDialog1(event) {
      this.showDialog = event
    },
    /**
     * Handles the click event of the button.
     */
    handleClickSuccess1() {
      this.showDialog = false
      this.toastMessage('success', 'Success', 'The action was successful.')
    },
    /**
     * Shows the second dialog.
     */
    handleClick2() {
      this.showDialog2 = true
    },
    /**
     * Handles the close event of the second dialog.
     */
    handleCloseDialog2(event) {
      this.showDialog2 = event
    },
    /**
     * Handles the click event of the button.
     */
    handleClickSuccess2() {
      this.showDialog2 = false
      this.toastMessage('success', 'Success', 'The action was successful.')
    },
    /**
     * Copies the code to the clipboard.
     * @returns {void}
     */
    copyCode() {
      if (!this.code) {
        this.toastError(`Please click on the clipboard icons to generate code for the Dialog.`)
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
        <h2>Dialog component</h2>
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
              :onClick="handleClick1"
              ariaLabel="Confirm Dialog button"
              customStyle="width: 150px;"
              :autofocus="false"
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
              :onClick="handleClick2"
              ariaLabel="Save"
              customStyle="width: 150px;"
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
  <SADialog
    :visible="showDialog"
    :fieldID="'dialog1'"
    header="This is Dialog 1"
    @update:visible="handleCloseDialog1"
  >
    <div class="container-fluid text-white p-4">
      <div class="row">
        <div class="col-12">
          <h2>Dialog 1</h2>
        </div>
      </div>
      <div class="row">
        <div class="col-12">
          <p>This is a sample dialog. You can add any content you want here.</p>
        </div>
      </div>
      <div class="row">
        <div class="col-12">
          <SAButton
            label="Yes"
            buttonType="button"
            severity="primary"
            :fullWidth="false"
            :hasWhiteBackground="false"
            :onClick="handleClickSuccess1"
            ariaLabel="Yes"
            custom-style="width: 150px;"
          />
        </div>
      </div>
    </div>
  </SADialog>
  <SADialog
    :visible="showDialog2"
    :fieldID="'dialog2'"
    header="This is Dialog 2"
    @update:visible="handleCloseDialog2"
  >
    <div class="container-fluid text-white p-4">
      <div class="row">
        <div class="col-12">
          <h2>Dialog 2</h2>
        </div>
      </div>
      <div class="row">
        <div class="col-12">
          <SAButton
            label="Save"
            buttonType="button"
            severity="primary"
            :fullWidth="false"
            :hasWhiteBackground="false"
            :onClick="handleClickSuccess2"
            ariaLabel="Save"
            custom-style="width: 150px;"
          />
        </div>
      </div>
    </div>
  </SADialog>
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
