// Provides the SACheckbox View. // @version 2.0.0_318_6d67e74_2025-04-30_10:27:49

<script>
import PageTitleManager from '@/composables/PageTitleManager'
import Fluid from 'primevue/fluid'
import PVTextarea from 'primevue/textarea'
import FloatLabel from 'primevue/floatlabel'
import Toast from 'primevue/toast'
import { toastError } from '@/composables/ToastHandlers.js'
import Card from 'primevue/card'
import SACheckbox from '@/components/new/SACheckbox.vue'
import SASelect from '@/components/new/SASelect.vue'

export default {
  // Name of the component.
  name: 'SACheckBoxView',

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
      pageTitle: 'SA Checkbox View',
      code: '',
      selectedOnWhiteBackground: false,
      selectedLabelPosition: 'left',
      hasError: false,
      labelPositionOptions: [
        { name: 'Top', id: 'top' },
        { name: 'Left', id: 'left' },
        { name: 'Right', id: 'right' },
        { name: 'Bottom', id: 'bottom' }
      ],
      firstDateOfBirthValue : false,
      secondDateOfBirthValue : false,
      thirdDateOfBirthValue : false,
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
    SASelect,
    SACheckbox,
    Toast,
    Fluid,
    PVTextarea,
    FloatLabel,
    Card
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
    buildCode(withCard=false) {
      // noinspection VueMissingComponentImportInspection
      if(withCard) {
        // start with the card component
        this.code = `<Card>`
        this.code += `\n\t <template #content>`
        this.code += `\n\t<SACheckbox `
      } else {
        // start with the checkbox component
        this.code = `<SACheckbox `
      }
      this.code += `\n\t :modelValue="someModelValue"`
      this.code += `\n\t :hasError="${this.hasError}"`
      this.code += `\n\t label="provideLabelValueHere"`
      this.code += `\n\t :hasWhiteBackground="${this.selectedOnWhiteBackground}"`
      this.code += `\n\t errorMessage="provideErrorMessageHere"`
      this.code += `\n\t :binary="true"`
      this.code += `\n\t fieldID="someFieldIDHere"`
      this.code += `\n\t name="provideNameHere"`
      this.code += `\n\t :label-position="${this.selectedLabelPosition}"`
      this.code += `\n\t @update:modelValue="someModelValue = $event"`
      if(withCard) {
        this.code += `\n\t />`
        this.code += `\n\t </template>`
        this.code += `\n </Card>`
      } else {
        this.code += `\n />`
      }
    },
    /**
     * Handles the click event for the DatePicker component.
     * @param {boolean} isOnWhiteBackground - Indicates if the button is on a white background.
     * @param {boolean} event - The event object.
     * @returns {void}
     */
    handleClick(isOnWhiteBackground = false, event) {
      console.log(event)
      this.selectedOnWhiteBackground = isOnWhiteBackground
      this.firstDateOfBirthValue = event
      this.buildCode()
    },
    /**
     * Handles the click event for the copy button.
     * @param {boolean} isOnWhiteBackground - Indicates if the button is on a white background.
     * @param withCard {boolean} - Indicates if the button is inside a card.
     * @returns {void}
     */
    handleCopyToClipboard(isOnWhiteBackground = false, withCard = false) {
      this.selectedOnWhiteBackground = isOnWhiteBackground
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
        this.toastError(`Pleaseclick on the clipboard icons to generate code for that checkbox.`)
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
    },
    /**
     * Updates the label position.
     * @param {string} newValue - The new value.
     * @returns {void}
     */
    updateLabelPosition(newValue) {
      this.selectedLabelPosition = newValue.id
    },
  },

  /** Watch **/
  watch: {}
}
</script>

<template>
  <Fluid>
    <div class="row">
      <div class="col-12 mt-2">
        <h2>PrimeVue Checkbox component</h2>
      </div>
    </div>
    <div class="=row mt-4">
      <div class="col-12 col-md-6 col-lg-4">
        <SASelect
          :model-value="selectedLabelPosition"
          label="Label Position"
          fieldID="label-position-options"
          :hasError="false"
          :hasWhiteBackground="true"
          :options="labelPositionOptions"
          option-label="name"
          placeholder="Select label position"
          @update:modelValue="updateLabelPosition"
        />
      </div>
    </div>
    <div class="row mt-4">
      <div class="col-12 white-background p-4 position-relative">
        <div class="row mt-4 mb-4">
          <div class="col-12 col-md-6 col-lg-3">
            <SACheckbox
              :model-value="firstDateOfBirthValue"
              :hasError="hasError"
              errorMessage="firstDateOfBirthValue is incorrect"
              label="Date of birth"
              :hasWhiteBackground="true"
              :binary="true"
              fieldID="firstDateOfBirthValue"
              name="firstDateOfBirthValue"
              :label-position="selectedLabelPosition"
              @update:modelValue="firstDateOfBirthValue = $event"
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
          <div class="col-12 col-md-6 col-lg-3">
            <SACheckbox
              :model-value="secondDateOfBirthValue"
              :hasError="hasError"
              errorMessage="secondDateOfBirthValue is incorrect"
              label="2nd Date of birth"
              :hasWhiteBackground="false"
              :binary="true"
              fieldID="secondDateOfBirthValue"
              name="secondDateOfBirthValue"
              :label-position="selectedLabelPosition"
              @update:modelValue="secondDateOfBirthValue = $event"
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
      <div class="col">
        <h3>Inside a Card component</h3>
      </div>
    </div>
    <div class="row mt-4">
      <div class="col-12 position-relative pl-0 pr-0">
        <Card>
          <template #content>
            <div class="row mt-4 mb-4">
              <div class="col-12 col-md-6 col-lg-3">
                <SACheckbox
                  :model-value="thirdDateOfBirthValue"
                  :hasError="hasError"
                  errorMessage="thirdDateOfBirthValue is incorrect"
                  label="3rd Date of birth"
                  :hasWhiteBackground="false"
                  :binary="true"
                  fieldID="thirdDateOfBirthValue"
                  name="thirdDateOfBirthValue"
                  :label-position="selectedLabelPosition"
                  @update:modelValue="thirdDateOfBirthValue = $event"
                />
              </div>
            </div>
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
      <div class="col-12 col-md-6 col-lg-3">
        <div class="d-flex custom-width">
          <SACheckbox
            :model-value="hasError"
            :hasError="false"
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
    <div class="row">
      <div class="col">
        <button class="btn btn-secondary" type="button" id="copy-code-button" @click="copyCode">
          Copy Code
        </button>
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
