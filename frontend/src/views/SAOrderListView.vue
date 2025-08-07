// Provides the SAOrderList View. // @version 2.2.2_566_13f8c8c_2025-08-06_16:49:12
<script>
import PageTitleManager from '@/composables/PageTitleManager'
import Fluid from 'primevue/fluid'
import SAOrderList from '@/components/standard/SAOrderList.vue'
import Checkbox from 'primevue/checkbox'
import Toast from 'primevue/toast'
import { toastError } from '@/composables/ToastHandlers.js'
import SATextarea from '@/components/standard/SATextarea.vue'
import SAButton from '@/components/standard/SAButton.vue'

export default {
  // Name of the component.
  name: 'SAOrderListView',

  /** Setup **/
  setup() {},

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
      pageTitle: 'SA OrderList',
      code: '',
      selectedOnWhiteBackground: false,
      selectedCity: null,
      cities: [
        { name: 'New York', id: 'NY' },
        { name: 'Rome', id: 'RM' },
        { name: 'London', id: 'LDN' },
        { name: 'Istanbul', id: 'IST' },
        { name: 'Paris', id: 'PRS' },
        { name: 'Tokyo', id: 'TKY' },
        { name: 'Berlin', id: 'BER' },
        { name: 'Madrid', id: 'MAD' },
        { name: 'Lisbon', id: 'LIS' },
        { name: 'Amsterdam', id: 'AMS' },
        { name: 'Brussels', id: 'BRU' }
      ],
      withSecondaryColors: false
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
    SAOrderList,
    Checkbox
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
      codeString = `<SAOrderList `
      let numTabsToUse = 1
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:modelValue="enterModelValueHere"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:dataKey="id"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:hasWhiteBackground="${this.selectedOnWhiteBackground}"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:hasError="${this.hasError}"`
      codeString += `\n />`
      this.code = codeString
    },
    /**
     * Handles the click event for the primary button.
     * @param {boolean} isOnWhiteBackground - Indicates if the button is on a white background.
     * @returns {void}
     */
    handleClick(isOnWhiteBackground = false) {
      this.selectedOnWhiteBackground = isOnWhiteBackground
      this.buildCode()
    },
    /**
     * Handles the click event for the copy button.
     * @param {boolean} whiteBackground - Indicates if the button is on a white background.
     * @returns {void}
     */
    handleCopyToClipboard(whiteBackground = false) {
      this.selectedOnWhiteBackground = whiteBackground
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
     * Copies the code to the clipboard.
     * @returns {void}
     */
    copyCode() {
      if (!this.code) {
        this.toastError(`Please click on the clipboard icons to generate code for that InputText.`)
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
        <h2>OrderList component</h2>
      </div>
    </div>
    <div class="row mt-4">
      <div class="col-12 col-md-6 col-lg-3">
        <div class="d-flex custom-width">
          <label for="withSecondaryColors" class="mr-2"> With Secondary Colors? </label>
          <Checkbox v-model="withSecondaryColors" binary inputId="withSecondaryColors" />
        </div>
      </div>
    </div>
    <div class="row mt-4">
      <div class="col-12 white-background p-4 position-relative">
        <div class="row mt-4 mb-4">
          <div class="col-12 col-md-6 col-lg-3">
            <SAOrderList
              :model-value="cities"
              data-key="id"
              :hasWhiteBackground="true"
              @update:model-value="() => handleClick(true)"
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
            <SAOrderList
              :model-value="cities"
              data-key="id"
              :hasWhiteBackground="false"
              :with-secondary-colors="true"
              @update:modelValue="() => handleClick(false)"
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
