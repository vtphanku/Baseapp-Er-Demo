// Provides the SARadioButton View. // @version 2.1.3_484_41fe276_2025-06-06_13:03:54

<script>
import PageTitleManager from '@/composables/PageTitleManager'
import Fluid from 'primevue/fluid'
import SARadioButton from '@/components/standard/SARadioButton.vue'
import Card from 'primevue/card'
import Toast from 'primevue/toast'
import { toastError } from '@/composables/ToastHandlers.js'
import SACheckbox from '@/components/standard/SACheckbox.vue'
import SATextarea from '@/components/standard/SATextarea.vue'

export default {
  // Name of the component.
  name: 'SARadioButtonView',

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
      pageTitle: 'SA RadioButton View',
      code: '',
      selectedOnWhiteBackground: false,
      fieldID: 'radio_button',
      hasError: false,
      showRadioButtonsVertically: true,
      selectedIngredientForPizza: null,
      selectedIngredientForPizza2: null,
      selectedIngredientForPizza3: null,
      ingredient: null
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
    SACheckbox,
    Toast,
    Fluid,
    SARadioButton,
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
    buildCode(withCard = false) {
      let codeString = ''
      // noinspection VueMissingComponentImportInspection
      if (withCard) {
        // start with the card component
        codeString = `<Card>`
        codeString += `\n\t <template #content>`
        codeString += `\n\t\t<SARadioButton `
      } else {
        // start with the input text component
        codeString = `<SARadioButton `
      }
      let numTabsToUse = withCard ? 3 : 1
      codeString += `\n${'\t'.repeat(numTabsToUse)}:modelValue="enterModelValueHere"`
      codeString += `\n${'\t'.repeat(numTabsToUse)}:hasError="false"`
      codeString += `\n${'\t'.repeat(numTabsToUse)}:hasWhiteBackground="${this.selectedOnWhiteBackground}"`
      codeString += `\n${'\t'.repeat(numTabsToUse)}:showRadioButtonsVertically="${this.showRadioButtonsVertically}"`
      codeString += `\n${'\t'.repeat(numTabsToUse)}:radioOptions="[`
      codeString += `\n${'\t'.repeat(numTabsToUse + 1)}{ label: 'Cheese', value: 'Cheese', name: 'pizza', fieldID: 'enterFieldIDHere' },`
      codeString += `\n${'\t'.repeat(numTabsToUse + 1)}{ label: 'Mushroom', value: 'Mushroom', name: 'pizza', fieldID: 'enterFieldIDHere' },`
      codeString += `\n${'\t'.repeat(numTabsToUse + 1)}{ label: 'Pepper', value: 'Pepper', name: 'pizza', fieldID: 'enterFieldIDHere' },`
      codeString += `\n${'\t'.repeat(numTabsToUse + 1)}{ label: 'Onion', value: 'Onion', name: 'pizza', fieldID: 'enterFieldIDHere' },`
      codeString += `\n${'\t'.repeat(numTabsToUse)}]"`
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
        this
          .toastError(`Please type in an input text or click on the clipboard icons to generate code for that
        RadioButton.`)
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
        <h2>RadioButton component</h2>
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
      <div class="col-12 col-md-6 col-lg-3">
        <div class="d-flex custom-width">
          <SACheckbox
            :modelValue="showRadioButtonsVertically"
            label="Show RadioButtons Vertically?"
            :hasWhiteBackground="true"
            :binary="true"
            fieldID="showRadioButtonsVertically"
            name="showRadioButtonsVertically"
            @update:modelValue="showRadioButtonsVertically = $event"
          />
        </div>
      </div>
    </div>
    <div class="row mt-4">
      <div class="col-12 white-background p-4 position-relative">
        <div class="row mt-4 mb-4">
          <div class="col-12">
          <SARadioButton
            :modelValue="selectedIngredientForPizza"
            :hasError="hasError"
            :hasWhiteBackground="true"
            :showRadioButtonsVertically="showRadioButtonsVertically"
            :radioOptions="[
              { label: 'Cheese', value: 'Cheese', name: 'pizza', fieldID: 'Cheese' },
              { label: 'Mushroom', value: 'Mushroom', name: 'pizza', fieldID: 'Mushroom' },
              { label: 'Pepper', value: 'Pepper', name: 'pizza', fieldID: 'Pepper' },
              {
                label: 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.',
                value: 'Onion',
                name: 'pizza',
                fieldID: 'Onion'
              }
            ]"
            @update:modelValue="selectedIngredientForPizza = $event"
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
            <SARadioButton
              :modelValue="selectedIngredientForPizza2"
              :hasError="hasError"
              :hasWhiteBackground="false"
              :showRadioButtonsVertically="showRadioButtonsVertically"
              :radioOptions="[
                { label: 'Cheese', value: 'Cheese', name: 'pizza', fieldID: 'Cheese2' },
                { label: 'Mushroom', value: 'Mushroom', name: 'pizza', fieldID: 'Mushroom2' },
                { label: 'Pepper', value: 'Pepper', name: 'pizza', fieldID: 'Pepper2' },
                {
                  label: 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.',
                  value: 'Onion',
                  name: 'pizza',
                  fieldID: 'Onion2'
                }
              ]"
              @update:modelValue="selectedIngredientForPizza2 = $event"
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
    <div class="row">
      <div class="col-12 position-relative pl-0 pr-0">
        <Card class="p-4">
          <template #content>
              <SARadioButton
                :modelValue="selectedIngredientForPizza3"
                :hasError="hasError"
                :hasWhiteBackground="false"
              :showRadioButtonsVertically="showRadioButtonsVertically"
                :radioOptions="[
                  { label: 'Cheese', value: 'Cheese', name: 'pizza', fieldID: 'Cheese3' },
                  { label: 'Mushroom', value: 'Mushroom', name: 'pizza', fieldID: 'Mushroom3' },
                  { label: 'Pepper', value: 'Pepper', name: 'pizza', fieldID: 'Pepper3' },
                {
                  label: 'Works with longer labels',
                  value: 'Onion',
                  name: 'pizza',
                  fieldID: 'Onion3'
                }
                ]"
                @update:modelValue="selectedIngredientForPizza3 = $event"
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
