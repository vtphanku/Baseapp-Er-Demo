// Provides the SADataTable View. // @version 2.3.1_602_223531b_2025-08-12_17:12:51

<script>
import PageTitleManager from '@/composables/PageTitleManager'
import Fluid from 'primevue/fluid'
import SADataTableExample from '@/components/standard/SADataTableExample.vue'
import SACheckbox from '@/components/standard/SACheckbox.vue'
import { toastError } from '@/composables/ToastHandlers.js'
import CopyToClipBoardIconButton from '@/components/CopyToClipBoardIconButton.vue'
import CodeOutputSection from '@/components/CodeOutputSection.vue'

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
    CodeOutputSection,
    CopyToClipBoardIconButton,
    Fluid,
    SADataTableExample,
    SACheckbox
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
      codeString += `\ndata() {`
      codeString += `\n  return {`
      if (!this.showJumpToPageInput) {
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
      codeString +=`
        pcPaginatorOptions: {
          pcPaginator: {
            root: {
              style:
                'background: var(--p-card-background); color: var(--vt-white); outline-color: var(--vt-white);'
            },
            firstIcon: {
              style: 'background: color: var(--vt-white); outline-color: var(--vt-white);'
            },
            lastIcon: {
              style: 'background: color: var(--vt-white); outline-color: var(--vt-white);'
            }
          },
          pageButton: {
            root: {
              style:
                'background: var(--p-card-background); color: var(--vt-white); outline-color: var(--vt-white);'
            }
          }
        },
      `
      codeString += `\n  }`
      // noinspection VueMissingComponentImportInspection
      codeString += `\n<DataTable
      :value="users"
      v-model:filters="filters"
      v-model:selection="selectedUser"
      :paginator="true"
      :rowsPerPageOptions="[5, 10, 20]"`

      codeString += `\n\t:paginatorTemplate="{ ...paginatorTemplate }"`

      // noinspection VueMissingComponentImportInspection,VueUnrecognizedSlot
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
              fieldID="datatable_search_field_1"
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
        this.toastError(`Please click on the clipboard icons to generate code for the DataTable.`)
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
        <h2>DateTable component</h2>
      </div>
    </div>
    <div class="row">
      <div class="col-12">
        <p>
          Due to the variety of options available for a DataTable, a standardized component is not
          available, however a good working example is provided below.
        </p>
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
        <CopyToClipBoardIconButton
          fieldID="copy-to-clipboard-white-button"
          :hasWhiteBackground="true"
          @click="() => handleCopyToClipboard(true)"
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

/*noinspection CssUnusedSymbol*/
.p-floatlabel:has(.p-textarea:focus) label {
  top: -1.5em !important;
}
</style>
