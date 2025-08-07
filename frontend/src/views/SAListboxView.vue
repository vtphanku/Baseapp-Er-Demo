// Provides the SAListbox View. // @version 2.2.2_572_4768fae_2025-08-07_14:49:48
<script>
import PageTitleManager from '@/composables/PageTitleManager'
import Fluid from 'primevue/fluid'
import SAListbox from '@/components/standard/SAListbox.vue'
import Toast from 'primevue/toast'
import { toastError } from '@/composables/ToastHandlers.js'
import SATextarea from '@/components/standard/SATextarea.vue'
import SACheckbox from '@/components/standard/SACheckbox.vue'
import SAButton from '@/components/standard/SAButton.vue'
import CopyToClipBoardIconButton from '@/components/CopyToClipBoardIconButton.vue'
import CodeOutputSection from '@/components/CodeOutputSection.vue'

export default {
  // Name of the component.
  name: 'SAListboxView',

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
      pageTitle: 'SA Listbox',
      code: '',
      selectedOnWhiteBackground: false,
      hasError: false,
      selectedCity1: null,
      selectedCity2: null,
      selectedCity3: null,
      cities: [
        { name: 'New York', id: 'NY' },
        { name: 'Rome', id: 'RM' },
        { name: 'London', id: 'LDN' },
        { name: 'Istanbul', id: 'IST' },
        { name: 'Paris', id: 'PRS' }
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
    CodeOutputSection,
    CopyToClipBoardIconButton,
    SAButton,
    SACheckbox,
    SATextarea,
    Toast,
    Fluid,
    SAListbox
  },
  // Configurations for Vuelidate.
  // @see https://vuelidate-next.netlify.app/guide.html#lazy-validations
  validationConfig: {
    $autoDirty: true,
    $lazy: true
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
      codeString = `<SAListbox `
      let numTabsToUse = 1
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:modelValue="enterModelValueHere"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:options="options"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}optionLabel="optionLabelHere"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}optionValue="optionValueHere"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:fieldID="someFieldIdHere"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:hasWhiteBackground="${this.selectedOnWhiteBackground}"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:hasError="${this.hasError}"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}@update:modelValue="enterModelValueHere = $event"`
      codeString += `\n />`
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
     * Copies the code to the clipboard.
     * @returns {void}
     */
    copyCode() {
      if (!this.code) {
        this.toastError(`Please click on the clipboard icons to generate code for that Listbox.`)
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
        <h2>Listbox component</h2>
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
      <div class="col-12 white-background p-4 position-relative">
        <div class="row mt-4 mb-4">
          <div class="col-12 col-md-6 col-lg-3">
            <SAListbox
              :model-value="selectedCity1"
              :options="cities"
              option-label="name"
              option-value="id"
              data-key="id"
              name="city"
              :hasError="hasError"
              :hasWhiteBackground="true"
              @update:model-value="selectedCity1 = $event"
            >
              <template #option="slotProps">
                {{ slotProps.option.name + ' ' + '(' + slotProps.option.id + ')' }}
              </template>
            </SAListbox>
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
        <div class="row mt-4 mb-4">
          <div class="col-12 col-md-6 col-lg-3">
            <SAListbox
              :model-value="selectedCity2"
              :options="cities"
              option-label="name"
              option-value="id"
              data-key="id"
              name="city"
              :hasError="hasError"
              :hasWhiteBackground="false"
              @update:modelValue="selectedCity2 = $event"
              @update:isError="this.v$.selectedCity2.$reset()"
            />
          </div>
        </div>
        <CopyToClipBoardIconButton
          fieldID="copy-to-clipboard-dark-button"
          :hasWhiteBackground="false"
          @click="() => handleCopyToClipboard(false)"
        />
      </div>
    </div>
    <CodeOutputSection :code="code" @click="copyCode" />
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

/*noinspection CssUnusedSymbol*/
.p-floatlabel:has(.p-textarea:focus) label {
  top: -1.5em !important;
}
</style>
