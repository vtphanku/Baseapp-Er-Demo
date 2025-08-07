// Provides the SASelectButton View. // @version 2.2.2_571_7eb7797_2025-08-07_14:26:34

<script>
import PageTitleManager from '@/composables/PageTitleManager'
import Fluid from 'primevue/fluid'
import SAYesNoSelectButton from '@/components/standard/SAYesNoSelectButton.vue'
import Card from 'primevue/card'
import Toast from 'primevue/toast'
import { toastError } from '@/composables/ToastHandlers.js'
import SACheckbox from '@/components/standard/SACheckbox.vue'
import SATextarea from '@/components/standard/SATextarea.vue'
import SAButton from '@/components/standard/SAButton.vue'
import CopyToClipBoardIconButton from '@/components/CopyToClipBoardIconButton.vue'

export default {
  // Name of the component.
  name: 'SAYesNoSelectButtonView',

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
      pageTitle: 'SA Yes/No SelectButton View',
      code: '',
      selectedOnWhiteBackground: false,
      fieldID: 'first_name',
      label: 'Did you finish the project?',
      inputType: 'text',
      hasError: false,
      selectedCity: null,
      allowVerticalLayout: false,
      allowHorizontalScroll: false,
      fullWidthLabel: false,
      yesNoOptions: [
        { name: 'Yes', id: 1 },
        { name: 'No', id: 0 },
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
    CopyToClipBoardIconButton,
    SAButton,
    SATextarea,
    SACheckbox,
    Toast,
    Fluid,
    SAYesNoSelectButton,
    Card,
  },

  /* Methods */
  methods: {
    /** @inheritDoc **/
    toastError,
    /**
     * Generates the code for the button component to display in the textarea.
     * @param {boolean} withCard - Indicates if the button is inside a card.
     * @returns {void}
     */
    buildCode(withCard = false) {
      let codeString = ''
      // noinspection VueMissingComponentImportInspection
      if (withCard) {
        // start with the Card component
        codeString = `<Card>`
        codeString += `\n\t <template #content>`
        codeString += `\n\t\t<SAYesNoSelectButton `
      } else {
        // start with the SelectButton component
        codeString = `<SAYesNoSelectButton `
      }
      let numTabsToUse = withCard ? 3 : 1
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:modelValue="enterModelValueHere"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}label="enterLabelHere"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:options="yesNoOptions"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}optionLabel="name"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}optionValue="id"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}fieldID="enterFieldIDHere"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:hasError="this.v$.enterModelValueHere.$error"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:errorMessage="this.v$.enterModelValueHere.$errors[0]?.$message"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:hasWhiteBackground="${this.selectedOnWhiteBackground}"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:fullWidthLabel="${this.fullWidthLabel}"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:allowVerticalLayout="${this.allowVerticalLayout}"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:allowHorizontalScroll="${this.allowHorizontalScroll}"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:disabled="this.pageLoading"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}@update:modelValue="enterModelValueHere = $event"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}@update:isError="this.v$.enterModelValueHere.$reset()"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}@update:validate="this.v$.enterModelValueHere.$touch()"`
      if (withCard) {
        codeString += `\n\t\t />`
        codeString += `\n\t </template>`
        codeString += `\n </Card>`
      } else {
        codeString += `\n />`
      }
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
     * @param withCard {boolean} - Indicates if the button is inside a card.
     * @returns {void}
     */
    handleCopyToClipboard(whiteBackground = false, withCard = false) {
      this.selectedOnWhiteBackground = whiteBackground
      if (withCard) {
        this.buildCode(true)
      } else {
        this.buildCode()
      }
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
        this
          .toastError(`Please type in an input text or click on the clipboard icons to generate code for that
        inputtext.`)
        return
      }
      navigator.clipboard
        .writeText(this.code)
        .then(() => {
          //console.log('Code copied to clipboard')
        })
        .catch((err) => {
          //console.error('Error copying code: ', err)
        })
    },
    /**
     * Handles selecting the vertical layout option.
     * @param {boolean} value - The value of the checkbox.
     */
    handleSelectingVerticalLayout(value) {
      this.allowVerticalLayout = value
      if (value) {
        this.allowHorizontalScroll = false
      }
    },
    /**
     * Handles selecting the horizontal scroll option.
     * @param {boolean} value - The value of the checkbox.
     */
    handleSelectingHorizontalScroll(value) {
      this.allowHorizontalScroll = value
      if (value) {
        this.allowVerticalLayout = false
      }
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
        <h2>Yes/No SelectButton component</h2>
      </div>
    </div>
    <div class="row">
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
            :modelValue="fullWidthLabel"
            label="Full Width Label?"
            :hasWhiteBackground="true"
            :binary="true"
            fieldID="fullWidthLabel"
            name="fullWidthLabel"
            @update:modelValue="fullWidthLabel = $event"
          />
        </div>
      </div>
    </div>
    <div class="row mt-4">
      <div class="col-12">
        <p class="mb-2"><b>Select one of two options below for responsiveness but NOT both (or keep
          both options unchecked):</b></p>
      </div>
      <div class="col-12">
        <div class="d-flex custom-width">
          <SACheckbox
            :modelValue="allowVerticalLayout"
            label="1) Allow Vertical Layout on Small Screens?"
            :hasWhiteBackground="true"
            :binary="true"
            fieldID="allowVerticalLayout"
            name="allowVerticalLayout"
            @update:modelValue="handleSelectingVerticalLayout($event)"
          />
        </div>
      </div>
      <div class="col-12">
        <div class="d-flex custom-width">
          <SACheckbox
            :modelValue="allowHorizontalScroll"
            label="2) Allow Scrolling on Small Screens?"
            :hasWhiteBackground="true"
            :binary="true"
            fieldID="allowHorizontalScroll"
            name="allowHorizontalScroll"
            @update:modelValue="handleSelectingHorizontalScroll($event)"
          />
        </div>
      </div>
    </div>
    <div class="row mt-4">
      <div class="col-12 white-background p-4 position-relative">
        <div class="row mt-4 mb-4">
          <div class="col-12 col-md-6">
            <SAYesNoSelectButton
              :label="this.label"
              :fieldID="this.fieldID"
              :hasError="hasError"
              :hasWhiteBackground="true"
              :fullWidthLabel="fullWidthLabel"
              :options="yesNoOptions"
              :allowVerticalLayout="allowVerticalLayout"
              :allowHorizontalScroll="allowHorizontalScroll"
              option-label="name"
              option-value="id"
              @update:modelValue="() => handleClick(true)"
            />
          </div>
        </div>
        <CopyToClipBoardIconButton
          fieldID="copy-to-clipboard-white-button"
          :hasWhiteBackground="true"
          @click="() => handleCopyToClipboard(true)" />
      </div>
    </div>
    <div class="row mt-4">
      <div class="col-12 dark-background p-4 position-relative">
        <div class="row mt-4 mb-4">
          <div class="col-12 col-md-6">
            <SAYesNoSelectButton
              :label="this.label"
              :fieldID="this.fieldID + '1'"
              :hasError="hasError"
              :fullWidthLabel="fullWidthLabel"
              :options="yesNoOptions"
              :maxWidth="true"
              :allowVerticalLayout="allowVerticalLayout"
              :allowHorizontalScroll="allowHorizontalScroll"
              option-label="name"
              option-value="id"
              @update:modelValue="() => handleClick(false)"
            />
          </div>
          <div class="col-12 col-md-6 mt-4 mt-md-0">
            <SAYesNoSelectButton
              :label="this.label"
              :fieldID="this.fieldID + '4'"
              :hasError="hasError"
              :fullWidthLabel="fullWidthLabel"
              :options="yesNoOptions"
              :maxWidth="true"
              :allowVerticalLayout="allowVerticalLayout"
              :allowHorizontalScroll="allowHorizontalScroll"
              option-label="name"
              option-value="id"
              @update:modelValue="() => handleClick(false)"
            />
          </div>
        </div>
        <CopyToClipBoardIconButton
            fieldID="copy-to-clipboard-dark-button"
            :hasWhiteBackground="false"
            @click="() => handleCopyToClipboard(false)" />
      </div>
    </div>
    <div class="row mt-4">
      <div class="col">
        <h3>Inside a Card component</h3>
      </div>
    </div>
    <div class="row">
      <div class="col-12 position-relative pl-0 pr-0">
        <Card class="pl-4">
          <template #content>
            <SAYesNoSelectButton
              :label="this.label"
              :fieldID="this.fieldID + '2'"
              :hasError="hasError"
              :fullWidthLabel="fullWidthLabel"
              :hasWhiteBackground="false"
              :allowVerticalLayout="allowVerticalLayout"
              :allowHorizontalScroll="allowHorizontalScroll"
              :options="yesNoOptions"
              option-label="name"
              option-value="id"
              @update:modelValue="() => handleClick(false)"
            />
          </template>
        </Card>
        <button
          class="copy-icon"
          id="copy-to-clipboard-card-button"
          title="Copy with card"
          @click="() => handleCopyToClipboard(false, true)"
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
