// Provides the SADataTable View. // @version 2.0.0_353_6f376f2_2025-05-09_15:05:03

<script>
import PageTitleManager from '@/composables/PageTitleManager'
import Fluid from 'primevue/fluid'
import SADataTableExample from '@/components/new/SADataTableExample.vue'
import PVTextarea from 'primevue/textarea'
import FloatLabel from 'primevue/floatlabel'
import SACheckbox from '@/components/new/SACheckbox.vue'

export default {
  // Name of the component.
  name: 'SADataTableView',

  /** Setup **/
  setup() {},

  /** Created **/
  created() {
    this.pageTitleManager = new PageTitleManager(this.pageTitle)
    this.setMinDate()
  },

  /** Mounted **/
  async mounted() {},

  /** Data **/
  data() {
    return {
      pageTitle: 'SA DateTable View',
      code: '',
      selectedOnWhiteBackground: false,
      showJumpToPageInput: false,
      paginatorTemplate: {
        '576px': 'PrevPageLink PageLinks NextPageLink RowsPerPageDropdown',
        '768px':
          'FirstPageLink PrevPageLink PageLinks NextPageLink LastPageLink RowsPerPageDropdown',
        '992px':
          'FirstPageLink PrevPageLink PageLinks NextPageLink LastPageLink RowsPerPageDropdown',
        default:
          'FirstPageLink PrevPageLink PageLinks NextPageLink LastPageLink RowsPerPageDropdown'
      },
      paginatorTemplateWithJumpToPageInput: {
        '576px': 'PrevPageLink PageLinks NextPageLink RowsPerPageDropdown JumpToPageInput',
        '768px':
          'FirstPageLink PrevPageLink PageLinks NextPageLink LastPageLink RowsPerPageDropdown JumpToPageInput',
        '992px':
          'FirstPageLink PrevPageLink PageLinks NextPageLink LastPageLink RowsPerPageDropdown JumpToPageInput',
        default:
          'FirstPageLink PrevPageLink PageLinks NextPageLink LastPageLink RowsPerPageDropdown JumpToPageInput'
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
    Fluid,
    SADataTableExample,
    PVTextarea,
    FloatLabel,
    SACheckbox
  },

  /* Methods */
  methods: {
    /**
     * Generates the code for the button component to display in the textarea.
     * @returns {void}
     */
    buildCode() {
      let codeString = ''
      codeString += `\ndata() {`
      codeString += `\n  return {`
      if(!this.showJumpToPageInput) {
        codeString += `\npaginatorTemplate: {
          '576px': 'PrevPageLink PageLinks NextPageLink RowsPerPageDropdown',
          '768px':
            'FirstPageLink PrevPageLink PageLinks NextPageLink LastPageLink RowsPerPageDropdown',
          '992px':
            'FirstPageLink PrevPageLink PageLinks NextPageLink LastPageLink RowsPerPageDropdown',
          default:
            'FirstPageLink PrevPageLink PageLinks NextPageLink LastPageLink RowsPerPageDropdown'
        }`
      } else {
        codeString += `\npaginatorTemplate: {
          '576px': 'PrevPageLink PageLinks NextPageLink RowsPerPageDropdown JumpToPageInput',
          '768px':
            'FirstPageLink PrevPageLink PageLinks NextPageLink LastPageLink RowsPerPageDropdown JumpToPageInput',
          '992px':
            'FirstPageLink PrevPageLink PageLinks NextPageLink LastPageLink RowsPerPageDropdown JumpToPageInput',
          default:
            'FirstPageLink PrevPageLink PageLinks NextPageLink LastPageLink RowsPerPageDropdown JumpToPageInput'
        }`
      }
      codeString += `\n  }`
      // noinspection VueMissingComponentImportInspection
      codeString += `\n<DataTable
      :value="users"
      v-model:filters="filters"
      v-model:selection="selectedUser"
      :paginator="true"
      :rowsPerPageOptions="[5, 10, 20]"`

      codeString += `\n\t:paginatorTemplate="paginatorTemplate"`
      codeString += `
      data-key="id"
      selection-mode="single"
      :rows="10"
      :row-hover="true"
      :pt="pcPaginatorOptions"
    >
      <template #header>
        <div class="row d-flex justify-content-between align-items-center">
          <div class="col-12 col-md-6 d-flex justify-content-start">
            <SAButton
              :modelValue="showDialog"
              :loading="loading"
              label="Open Dialog"
              fieldID="open_dialog_button"
              buttonType="button"
              severity="secondary"
              icon="pi pi-plus"
              icon-pos="left"
              @click="openTheDialog"
              custom-style="max-width: 200px"
            />
          </div>
          <div class="col-12 col-md-6 mt-4 mt-md-0">
            <SAIconField
              v-model="filters['global'].value"
              placeholder="Keyword Search"
              label="Keyword Search"
              fieldId="datatable_search_field_1"
              :hasWhiteBackground="false"
              :maxWidth="true"
            />
          </div>
        </div>
      </template>
      <template #empty> No users found.</template>
      <Column field="id" header="ID" :sortable="true"></Column>
      <Column field="name" header="Name" :sortable="true"></Column>
      <Column field="email" header="Email" :sortable="true"></Column>
      <Column field="status" header="Status" :sortable="true"></Column>
    </DataTable>`

      this.code = codeString
    },
    /**
     * Sets the min date for the date picker.
     */
    setMinDate() {
      // set the min date to today
      const today = new Date()
      this.minDate = new Date(today.getFullYear(), today.getMonth(), today.getDate())
    },
    /**
     * Handles the click event for the DatePicker component.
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
        this.toastError(`Please select a date or click on the clipboard icons to generate code for
        that DatePicker.`)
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
        <h2>DateTable component</h2>
      </div>
    </div>
    <div class="row">
      <div class="col-12">
        <p>Due to the variety of options available for a DataTable, a standardized component is not
        available, however a good working example is provided below.</p>
      </div>
    </div>
    <div class="row">
      <div class="col-12">
        <SACheckbox
          :modelValue="showJumpToPageInput"
          :hasError="false"
          label="Show Jump To Page Input"
          :hasWhiteBackground="true"
          errorMessage=""
          :binary="true"
          fieldID="showJumpToPageInput"
          name="showJumpToPageInput"
          label-position="left"
          @update:modelValue="showJumpToPageInput = $event"
        />
      </div>
    </div>
    <div class="row mt-4">
      <div class="col-12 white-background p-4 position-relative">
        <div class="row mt-4 mb-4">
          <div class="col-12">
            <SADataTableExample :showJumpToPageInput="showJumpToPageInput" />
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

.p-floatlabel:has(.p-textarea:focus) label {
  top: -1.5em !important;
}
</style>
