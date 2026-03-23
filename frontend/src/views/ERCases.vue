// Provides the ER Cases management view for creating, viewing, editing, and deleting ER cases.
// @version 2.4.0_875_ea79e3f_2026-03-23_13:38:58

<script>
import ERCasesService from '@/services/ERCasesService.js';
import EmployeesService from '@/services/EmployeesService.js';
import {AppState} from '@/state/AppState';
import useVuelidate from '@vuelidate/core';
import DataTable from 'primevue/datatable';
import Column from 'primevue/column';
import {FilterMatchMode} from '@primevue/core/api';
import Toast from 'primevue/toast';
import Fluid from 'primevue/fluid';
import SAButton from '@/components/standard/SAButton.vue';
import SADialog from '@/components/standard/SADialog.vue';
import SAInputText from '@/components/standard/SAInputText.vue';
import SASelect from '@/components/standard/SASelect.vue';
import SATextarea from '@/components/standard/SATextarea.vue';
import SADatePicker from '@/components/standard/SADatePicker.vue';
import SAIconField from '@/components/standard/SAIconField.vue';
import SAMessage from '@/components/standard/SAMessage.vue';
import SALoadingOverlay from '@/components/SALoadingOverlay.vue';
import UserGuide from '@/components/standard/UserGuide.vue';
import {toastError, toastSuccess} from '@/composables/ToastHandlers.js';
import {requiredWithFieldName} from '@/composables/ValidationHelpers.js';
import PageTitleManager from '@/composables/PageTitleManager.js';

export default {
  name: 'ERCases',

  erCasesService: null,
  employeesService: null,
  pageTitleManager: null,

  components: {
    DataTable,
    Column,
    Toast,
    Fluid,
    SAButton,
    SADialog,
    SAInputText,
    SASelect,
    SATextarea,
    SADatePicker,
    SAIconField,
    SAMessage,
    SALoadingOverlay,
    UserGuide
  },

  setup() {
    return {v$: useVuelidate()};
  },

  validationConfig: {
    $autoDirty: true
  },

  created() {
    this.pageTitleManager = new PageTitleManager(this.pageTitle);
    this.erCasesService = new ERCasesService();
    this.employeesService = new EmployeesService();
  },

  async mounted() {
    this.isLoading = true;
    await Promise.all([this.loadCases(), this.loadEmployees()]);
    this.isLoading = false;
  },

  data() {
    return {
      pageTitle: 'ER Cases',
      AppState,
      // List of ER cases from the API.
      cases: [],
      // List of employees for the dropdown.
      employees: [],
      // Determines if the loading overlay is showing.
      isLoading: false,
      // Determines if a form submission is in progress.
      isSubmitting: false,
      // Determines if the create/edit dialog is visible.
      showDialog: false,
      // Determines if the dialog is in edit mode.
      isEditMode: false,
      // The case currently being edited (null = new case).
      selectedCase: null,
      // Datatable filter configuration.
      dataTablesFilters: {
        global: {value: null, matchMode: FilterMatchMode.CONTAINS}
      },
      // Datatable loading state.
      dataTableLoading: true,
      // Dialog breakpoints.
      dialogBreakpoints: {
        '7680px': '50vw',
        '1920px': '75vw',
        '768px': '95vw'
      },
      // Paginator template.
      paginatorTemplate: {
        '576px': 'PrevPageLink PageLinks NextPageLink RowsPerPageDropdown',
        '768px': 'FirstPageLink PrevPageLink PageLinks NextPageLink LastPageLink RowsPerPageDropdown',
        '992px': 'FirstPageLink PrevPageLink PageLinks NextPageLink LastPageLink RowsPerPageDropdown',
        default: 'FirstPageLink PrevPageLink PageLinks NextPageLink LastPageLink RowsPerPageDropdown'
      },
      pcPaginatorOptions: {
        pcPaginator: {
          root: {
            style: 'background: var(--p-card-background); color: var(--vt-white); outline-color: var(--vt-white);'
          }
        },
        pageButton: {
          root: {
            style: 'background: var(--p-card-background); color: var(--vt-white); outline-color: var(--vt-white);'
          }
        }
      },
      // Form model for create / edit.
      form: {
        case_number: '',
        employee_id: null,
        case_type: '',
        status: 'Open',
        description: '',
        assigned_to: '',
        opened_date: null,
        closed_date: null
      },
      // Available case types.
      caseTypeOptions: [
        {label: 'Disciplinary', value: 'Disciplinary'},
        {label: 'Grievance', value: 'Grievance'},
        {label: 'Performance', value: 'Performance'},
        {label: 'Leave of Absence', value: 'Leave of Absence'},
        {label: 'Policy Violation', value: 'Policy Violation'},
        {label: 'Other', value: 'Other'}
      ],
      // Available status options.
      statusOptions: [
        {label: 'Open', value: 'Open'},
        {label: 'In Progress', value: 'In Progress'},
        {label: 'Pending Review', value: 'Pending Review'},
        {label: 'Closed', value: 'Closed'}
      ]
    };
  },

  validations() {
    return {
      form: {
        case_number: {required: requiredWithFieldName('Case Number')},
        employee_id: {required: requiredWithFieldName('Employee')},
        case_type: {required: requiredWithFieldName('Case Type')},
        status: {required: requiredWithFieldName('Status')},
        description: {required: requiredWithFieldName('Description')},
        assigned_to: {required: requiredWithFieldName('Assigned To')},
        opened_date: {required: requiredWithFieldName('Opened Date')}
      }
    };
  },

  computed: {
    /**
     * Returns the employee list formatted for the SASelect component.
     * @returns {Array}
     */
    employeeOptions() {
      return this.employees.map((e) => ({
        label: `${e.first_name} ${e.last_name} (${e.pid})`,
        value: e.id
      }));
    },

    /**
     * Returns the dialog header based on edit mode.
     * @returns {string}
     */
    dialogHeader() {
      return this.isEditMode ? 'Edit ER Case' : 'New ER Case';
    },

    /**
     * Returns the user guide title.
     * @returns {string}
     */
    userGuideTitle() {
      return `<i class="pi pi-info-circle mr-2"></i>View the <em style="font-weight: bold">ER Cases</em> page user guide.`;
    },

    /**
     * Returns the user guide content.
     * @returns {string}
     */
    userGuideContent() {
      return `
        <div style="margin-top: 0.8em;">
          <p class="mb-3">This page allows HR staff to manage Employee Relations cases. You can create, view, edit, and close cases.</p>
          <p style="margin-bottom: 1em;"><strong>How to use this page:</strong></p>
          <ul style="margin-left: 1.5rem; list-style-type: disc;">
            <li style="margin-bottom: 0.5em; margin-left: 1em;"><strong>Creating a Case:</strong> Click "New Case" to open the form, fill in all required fields, and click "Save".</li>
            <li style="margin-bottom: 0.5em; margin-left: 1em;"><strong>Editing a Case:</strong> Click the pencil icon next to a case to open it in edit mode.</li>
            <li style="margin-bottom: 0.5em; margin-left: 1em;"><strong>Closing a Case:</strong> Set the status to "Closed" and provide a closed date when editing.</li>
            <li style="margin-bottom: 0.5em; margin-left: 1em;"><strong>Deleting a Case:</strong> Click the trash icon next to a case. This action cannot be undone.</li>
            <li style="margin-bottom: 0.5em; margin-left: 1em;"><strong>Searching:</strong> Use the search bar to filter cases by any field.</li>
          </ul>
        </div>
      `;
    }
  },

  methods: {
    /** @inheritDoc **/
    toastError,
    /** @inheritDoc **/
    toastSuccess,

    /**
     * Loads all ER cases from the API.
     * @returns {Promise<void>}
     */
    async loadCases() {
      this.dataTableLoading = true;
      return this.erCasesService
        .read()
        .then((response) => {
          this.cases = response.data;
        })
        .catch((error) => {
          this.toastError(error);
        })
        .finally(() => {
          this.dataTableLoading = false;
        });
    },

    /**
     * Loads all employees from the API for use in the form dropdown.
     * @returns {Promise<void>}
     */
    async loadEmployees() {
      return this.employeesService
        .read()
        .then((response) => {
          this.employees = response.data;
        })
        .catch((error) => {
          this.toastError(error);
        });
    },

    /**
     * Opens the dialog to create a new ER case.
     * @returns {void}
     */
    openNewCaseDialog() {
      this.isEditMode = false;
      this.selectedCase = null;
      this.resetForm();
      this.v$.$reset();
      this.showDialog = true;
    },

    /**
     * Opens the dialog to edit an existing ER case.
     * @param erCase The ER case object to edit.
     * @returns {void}
     */
    openEditCaseDialog(erCase) {
      this.isEditMode = true;
      this.selectedCase = erCase;
      this.form = {
        case_number: erCase.case_number,
        employee_id: erCase.employee_id,
        case_type: erCase.case_type,
        status: erCase.status,
        description: erCase.description,
        assigned_to: erCase.assigned_to,
        opened_date: erCase.opened_date ? new Date(erCase.opened_date) : null,
        closed_date: erCase.closed_date ? new Date(erCase.closed_date) : null
      };
      this.v$.$reset();
      this.showDialog = true;
    },

    /**
     * Closes the case dialog and resets state.
     * @returns {void}
     */
    closeDialog() {
      this.showDialog = false;
      this.isEditMode = false;
      this.selectedCase = null;
      this.resetForm();
      this.v$.$reset();
    },

    /**
     * Resets the form to its default state.
     * @returns {void}
     */
    resetForm() {
      this.form = {
        case_number: '',
        employee_id: null,
        case_type: '',
        status: 'Open',
        description: '',
        assigned_to: '',
        opened_date: null,
        closed_date: null
      };
    },

    /**
     * Handles saving a case (create or update).
     * @returns {Promise<void>}
     */
    async saveCase() {
      const isValid = await this.v$.$validate();
      if (!isValid) return;

      this.isSubmitting = true;

      const payload = {
        case_number: this.form.case_number,
        employee_id: this.form.employee_id,
        case_type: this.form.case_type,
        status: this.form.status,
        description: this.form.description,
        assigned_to: this.form.assigned_to,
        opened_date: this.formatDateForApi(this.form.opened_date),
        closed_date: this.form.closed_date ? this.formatDateForApi(this.form.closed_date) : null
      };

      if (this.isEditMode) {
        this.erCasesService
          .update(this.selectedCase.id, payload)
          .then(() => {
            this.toastSuccess('ER case updated successfully.');
            this.closeDialog();
            this.loadCases();
          })
          .catch((error) => {
            this.toastError(error);
          })
          .finally(() => {
            this.isSubmitting = false;
          });
      } else {
        this.erCasesService
          .create(payload)
          .then(() => {
            this.toastSuccess('ER case created successfully.');
            this.closeDialog();
            this.loadCases();
          })
          .catch((error) => {
            this.toastError(error);
          })
          .finally(() => {
            this.isSubmitting = false;
          });
      }
    },

    /**
     * Deletes an ER case after a confirmation prompt.
     * @param erCase The ER case to delete.
     * @returns {void}
     */
    deleteCase(erCase) {
      if (!confirm(`Are you sure you want to delete case "${erCase.case_number}"? This cannot be undone.`)) {
        return;
      }

      this.erCasesService
        .delete(erCase.id)
        .then(() => {
          this.toastSuccess('ER case deleted successfully.');
          this.loadCases();
        })
        .catch((error) => {
          this.toastError(error);
        });
    },

    /**
     * Formats a Date object to a YYYY-MM-DD string for the API.
     * @param date The Date object.
     * @returns {string|null}
     */
    formatDateForApi(date) {
      if (!date) return null;
      const d = new Date(date);
      const year = d.getFullYear();
      const month = String(d.getMonth() + 1).padStart(2, '0');
      const day = String(d.getDate()).padStart(2, '0');
      return `${year}-${month}-${day}`;
    },

    /**
     * Formats a date value from the API into a readable YYYY-MM-DD string.
     * Handles plain date strings, ISO strings, and null/undefined gracefully.
     * @param value The date value from the API.
     * @returns {string}
     */
    formatDate(value) {
      if (!value) return '—';
      // If it's already a plain date string like "2026-03-23" or "2026-03-23 00:00:00"
      if (typeof value === 'string') return value.substring(0, 10);
      // If it's a Date object or ISO object
      try {
        return new Date(value).toISOString().substring(0, 10);
      } catch {
        return '—';
      }
    },

    /**
     * Returns a CSS severity class based on case status.
     * @param status The case status.
     * @returns {string}
     */
    statusSeverity(status) {
      const map = {
        Open: 'danger',
        'In Progress': 'warn',
        'Pending Review': 'info',
        Closed: 'success'
      };
      return map[status] ?? 'secondary';
    }
  },

  watch: {}
};
</script>

<template>
  <SALoadingOverlay v-show="isLoading" />

  <Fluid>
    <div class="row">
      <div class="col-12">
        <h1>{{ pageTitle }}</h1>
      </div>
    </div>

    <div class="row mb-3">
      <div class="col-12">
        <UserGuide :title="userGuideTitle" :content="userGuideContent" />
      </div>
    </div>

    <div class="row">
      <div class="col-12">
        <DataTable
          :value="cases"
          v-model:filters="dataTablesFilters"
          :paginator="true"
          :rows="10"
          :rowsPerPageOptions="[5, 10, 20, 50]"
          :paginatorTemplate="{ ...paginatorTemplate }"
          :pt="pcPaginatorOptions"
          :loading="dataTableLoading"
          :row-hover="true"
          data-key="id"
          filter-display="menu"
        >
          <template #header>
            <div class="row d-flex justify-content-between align-items-center">
              <div class="col-12 col-md-6 d-flex justify-content-start mb-2 mb-md-0">
                <SAButton
                  label="New Case"
                  fieldID="new_case_button"
                  buttonType="button"
                  severity="secondary"
                  icon="pi pi-plus"
                  icon-pos="left"
                  @click="openNewCaseDialog"
                />
              </div>
              <div class="col-12 col-md-6 d-flex justify-content-end">
                <SAIconField
                  :modelValue="dataTablesFilters.global.value"
                  label="Search Cases"
                  fieldID="search_cases"
                  type="text"
                  :floatTheLabel="true"
                  icon="pi pi-search"
                  @update:modelValue="dataTablesFilters.global.value = $event"
                />
              </div>
            </div>
          </template>

          <template #empty>
            <SAMessage severity="info" message="No ER cases found." />
          </template>

          <Column field="case_number" header="Case #" sortable />
          <Column field="employee_name" header="Employee" sortable />
          <Column field="case_type" header="Type" sortable />
          <Column field="status" header="Status" sortable>
            <template #body="{ data }">
              <span :class="`p-tag p-tag-${statusSeverity(data.status)}`">{{ data.status }}</span>
            </template>
          </Column>
          <Column field="assigned_to" header="Assigned To" sortable />
          <Column field="opened_date" header="Opened" sortable>
            <template #body="{ data }">
              {{ formatDate(data.opened_date) }}
            </template>
          </Column>
          <Column field="closed_date" header="Closed" sortable>
            <template #body="{ data }">
              {{ formatDate(data.closed_date) }}
            </template>
          </Column>
          <Column header="Actions" style="width: 8rem; text-align: center;">
            <template #body="{ data }">
              <SAButton
                icon="pi pi-pencil"
                buttonType="button"
                severity="secondary"
                :text="true"
                fieldID="edit_case_btn"
                @click="openEditCaseDialog(data)"
                class="me-1"
              />
              <SAButton
                icon="pi pi-trash"
                buttonType="button"
                severity="danger"
                :text="true"
                fieldID="delete_case_btn"
                @click="deleteCase(data)"
              />
            </template>
          </Column>
        </DataTable>
      </div>
    </div>
  </Fluid>

  <!-- Create / Edit Dialog -->
  <SADialog
    :visible="showDialog"
    @update:visible="closeDialog"
    :header="dialogHeader"
    :modal="true"
    :breakpoints="dialogBreakpoints">

    <template #default>
      <div class="row mt-2">
        <div class="col-12 col-md-6 mb-4">
          <SAInputText
            :modelValue="form.case_number"
            label="Case Number"
            fieldID="case_number"
            type="text"
            :floatTheLabel="false"
            :hasError="v$.form.case_number.$error"
            :errorMessage="v$.form.case_number.$errors[0]?.$message"
            :disabled="isEditMode"
            @update:modelValue="form.case_number = $event"
            @update:isError="v$.form.case_number.$reset()"
            @update:validate="v$.form.case_number.$touch()"
          />
        </div>

        <div class="col-12 col-md-6 mb-4">
          <SASelect
            :modelValue="form.employee_id"
            :options="employeeOptions"
            optionLabel="label"
            optionValue="value"
            label="Employee"
            fieldID="employee_id"
            :floatTheLabel="false"
            :hasError="v$.form.employee_id.$error"
            @update:modelValue="form.employee_id = $event"
            @update:isError="v$.form.employee_id.$reset()"
            @update:validate="v$.form.employee_id.$touch()"
          />
        </div>

        <div class="col-12 col-md-6 mb-4">
          <SASelect
            :modelValue="form.case_type"
            :options="caseTypeOptions"
            optionLabel="label"
            optionValue="value"
            label="Case Type"
            fieldID="case_type"
            :floatTheLabel="false"
            :hasError="v$.form.case_type.$error"
            @update:modelValue="form.case_type = $event"
            @update:isError="v$.form.case_type.$reset()"
            @update:validate="v$.form.case_type.$touch()"
          />
        </div>

        <div class="col-12 col-md-6 mb-4">
          <SASelect
            :modelValue="form.status"
            :options="statusOptions"
            optionLabel="label"
            optionValue="value"
            label="Status"
            fieldID="status"
            :floatTheLabel="false"
            :hasError="v$.form.status.$error"
            @update:modelValue="form.status = $event"
            @update:isError="v$.form.status.$reset()"
            @update:validate="v$.form.status.$touch()"
          />
        </div>

        <div class="col-12 col-md-6 mb-4">
          <SAInputText
            :modelValue="form.assigned_to"
            label="Assigned To (PID)"
            fieldID="assigned_to"
            type="text"
            :floatTheLabel="false"
            :hasError="v$.form.assigned_to.$error"
            :errorMessage="v$.form.assigned_to.$errors[0]?.$message"
            @update:modelValue="form.assigned_to = $event"
            @update:isError="v$.form.assigned_to.$reset()"
            @update:validate="v$.form.assigned_to.$touch()"
          />
        </div>

        <div class="col-12 col-md-3 mb-4">
          <SADatePicker
            :modelValue="form.opened_date"
            label="Opened Date"
            fieldID="opened_date"
            :floatTheLabel="false"
            :hasError="v$.form.opened_date.$error"
            @update:modelValue="form.opened_date = $event"
            @update:isError="v$.form.opened_date.$reset()"
            @update:validate="v$.form.opened_date.$touch()"
          />
        </div>

        <div class="col-12 col-md-3 mb-4">
          <SADatePicker
            :modelValue="form.closed_date"
            label="Closed Date"
            fieldID="closed_date"
            :floatTheLabel="false"
            :hasError="false"
            @update:modelValue="form.closed_date = $event"
          />
        </div>

        <div class="col-12 mb-4">
          <SATextarea
            :modelValue="form.description"
            label="Description"
            fieldID="description"
            :floatTheLabel="false"
            :hasError="v$.form.description.$error"
            :errorMessage="v$.form.description.$errors[0]?.$message"
            @update:modelValue="form.description = $event"
            @update:isError="v$.form.description.$reset()"
            @update:validate="v$.form.description.$touch()"
          />
        </div>
      </div>
    </template>

    <template #footer>
      <div class="d-flex justify-content-end gap-2">
        <SAButton
          label="Cancel"
          fieldID="cancel_btn"
          buttonType="button"
          severity="secondary"
          :text="true"
          @click="closeDialog"
        />
        <SAButton
          :label="isEditMode ? 'Update Case' : 'Create Case'"
          fieldID="save_btn"
          buttonType="button"
          severity="secondary"
          :loading="isSubmitting"
          icon="pi pi-check"
          icon-pos="left"
          @click="saveCase"
        />
      </div>
    </template>
  </SADialog>

  <Toast position="top-left" />
</template>

<!-- Add "scoped" attribute to limit CSS to this component only -->
<style scoped></style>



