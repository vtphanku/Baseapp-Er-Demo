// Provides the SAInputText View. // @version 2.0.0_288_97d87bd_2025-04-15_12:41:39

<script>
import PageTitleManager from '@/composables/PageTitleManager'
import Fluid from 'primevue/fluid'
import SAInputText from '@/components/new/SAInputText.vue'
import SATextarea from 'primevue/textarea'
import Checkbox from 'primevue/checkbox';
import Toast from 'primevue/toast'
import { toastError } from '@/composables/ToastHandlers.js'

export default {
  // Name of the component.
  name: 'SAInputTextView',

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
      pageTitle: 'SA InputText View',
      code: '',
      selectedOnDarkBackground: false,
      fieldId: 'first_name',
      label: 'Please enter your first name',
      inputType: 'text',
      hasError: false,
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
    SAInputText,
    SATextarea,
    Checkbox,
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
      // noinspection VueMissingComponentImportInspection
      this.code = `<SAInputText `
      this.code += `\n fieldId="${this.fieldId}"`
      this.code += `\n label="${this.label}"`
      this.code += `\n type="${this.inputType}"`
      this.code += `\n hasError="${this.hasError}"`
      this.code += `\n onWhiteBackground="${this.selectedOnDarkBackground}"`
      this.code += `\n />`
    },
    /**
     * Handles the click event for the primary button.
     * @returns {void}
     */
    handleClick(isDark) {
      console.log('handleClick')
      this.selectedOnDarkBackground = isDark
      this.codeBuilder()
    },
    /**
     * Copies the code to the clipboard.
     * @returns {void}
     */
    copyCode() {
      this.codeBuilder()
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
        <h2>PrimeVue InputText component</h2>
      </div>
    </div>
    <div class="row mt-4">
      <div class="col-12 white-background p-4">
        <div class="row mt-4 mb-4">
          <div class="col-12 col-md-6 col-lg-3">
            <SAInputText
              :label="this.label"
              :fieldId="this.fieldId"
              :type="this.inputType"
              :hasError="hasError"
              :onWhiteBackground="true"
              @update:modelValue="() => handleClick(true)"
            />
          </div>
        </div>
      </div>
    </div>
    <div class="row mt-4">
      <div class="col-12 dark-background p-4">
        <div class="row mt-4 mb-4">
          <div class="col-12 col-md-6 col-lg-3">
            <SAInputText
                :label="this.label"
                :fieldId="this.fieldId"
                :type="this.inputType"
                :hasError="hasError"
                :onWhiteBackground="false"
                @update:modelValue="() => handleClick(true)"
            />
          </div>
        </div>
      </div>
    </div>
    <div class="row mt-4">
      <div class="col-12 col-md-6 col-lg-3">
        <div class="d-flex custom-width">
          <label for="hasErrorCheckbox" class="mr-2"> Has Error? </label>
          <Checkbox v-model="hasError" binary inputId="hasErrorCheckbox" />
        </div>
      </div>
    </div>
    <div class="row mt-4">
      <div class="col-12">
        <h2>Usage</h2>
      </div>
    </div>
    <div class="row">
      <div class="col-12">
        <SATextarea v-model="code" label="Preferred name" />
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
</style>
