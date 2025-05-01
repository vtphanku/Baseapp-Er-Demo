// Provides the SAConfirDialog View. // @version 2.0.0_330_610ea19_2025-05-01_16:12:44

<script>
import PageTitleManager from '@/composables/PageTitleManager'
import Fluid from 'primevue/fluid'
import PVTextarea from 'primevue/textarea'
import FloatLabel from 'primevue/floatlabel'
import Toast from 'primevue/toast'
import { toastMessage } from '@/composables/ToastHandlers.js'
import SAConfirmDialog from '@/components/new/SAConfirmDialog.vue'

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
        severity: 'success',
      },
      rejectProps: {
        label: 'No',
        icon: 'pi pi-times',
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
    Toast,
    Fluid,
    PVTextarea,
    FloatLabel,
    SAConfirmDialog
  },

  /* Methods */
  methods: {
    /** @inheritDoc **/
    toastMessage,
    /**
     * Generates the code for the button component to display in the textarea.
     * @returns {void}
     */
    buildCode() {
      let codeString = ''

      // Show a comment saying import the component
      codeString += `import { toastMessage } from '@/composables/ToastHandlers.js'`
      codeString += `\n`
      codeString += `methods: {`
      codeString += `\n\t  /** @inheritDoc **/`
      codeString += `\n\t  toastMessage,`
      codeString += `\n\t ... rest of your code`
      codeString += `\n},`
      // show a button component's code with onClick event
      codeString += `\n`
      codeString += `\n <SAButton `
      codeString += `\n\t :hasWhiteBackground="${this.selectedOnWhiteBackground}"`

      codeString += `\n />`
      this.code = codeString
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
            <SAConfirmDialog
              :message="this.message"
              :header="this.header"
              :icon="this.icon"
              :rejectProps="this.rejectProps"
              :acceptProps="this.acceptProps"
              :acceptCallbackFn="
                () => {
                  this.toastMessage('success', 'Confirmed', 'Action Confirmed')
                }
              "
              :rejectCallbackFn="
                () => {
                  this.toastMessage('error', 'Cancelled', 'Action Cancelled')
                }
              "
            />
          </div>
        </div>
      </div>
    </div>
    <div class="row mt-4">
      <div class="col-12 dark-background position-relative p-4">
        <div class="row mt-4 mb-4">
          <div class="col-12 col-md-6 col-lg-3">
            <SAConfirmDialog
              :SAButtonProps="{
                severity: 'primary',
                hasWhiteBackground: false,
                text: 'Save'
              }"
              message="Are you sure you want to save?"
              :header="this.header"
              :icon="this.icon"
              :rejectProps="this.rejectProps"
              :acceptProps="{
                label: 'Yes',
                icon: 'pi pi-save',
              }"
              :acceptCallbackFn="
                () => {
                  this.toastMessage('success', 'Save', 'Your progress was saved successfully!')
                }
              "
              :rejectCallbackFn="
                () => {
                  this.toastMessage('error', 'Cancelled', 'Action Cancelled')
                }
              "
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
        <FloatLabel>
          <PVTextarea v-model="code" id="code_output" rows="10" cols="30" />
          <label for="code_output">Code Output</label>
        </FloatLabel>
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

/*noinspection CssUnusedSymbol*/
.p-floatlabel:has(.p-textarea:focus) label {
  top: -1.5em !important;
}

textarea {
  min-height: 400px;
}
</style>
