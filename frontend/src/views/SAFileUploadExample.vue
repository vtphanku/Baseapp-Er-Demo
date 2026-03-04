// Provides example of file upload and download. // @version 2.4.0_868_ca7198c_2026-03-04_10:44:49

<script>
import ConfirmPopup from 'primevue/confirmpopup';
import Toast from 'primevue/toast';
import DataTable from 'primevue/datatable';
import Column from 'primevue/column';
import Fluid from 'primevue/fluid';
import SAFileUpload from '@/components/standard/SAFileUpload.vue';
import SAIconField from '@/components/standard/SAIconField.vue';
import SALoadingOverlay from '@/components/SALoadingOverlay.vue';
import {FilterMatchMode} from '@primevue/core/api';
import {convertBytes} from '@/composables/BytesConverter';
import {formatCI4Timestamps} from '@/composables/CI4Converters';
import PageTitleManager from '@/composables/PageTitleManager';
import FileUploadService from '@/services/FileUploadService';
import FileDownloadService from '@/services/FileDownloadService';
import useVuelidate from '@vuelidate/core';
import SAButton from '@/components/standard/SAButton.vue';
import {minLength, required} from '@vuelidate/validators';
import {toastError, toastSuccess} from '@/composables/ToastHandlers.js';

export default {
  /** The name of this component. */
  name: 'SAFileUploadExample',

  /** Setup **/
  setup() {
    // Informing Vue that vuelidate is going to be used.
    const v$ = useVuelidate();
    return {v$};
  },

  /** Registers the other components used within this component. */
  components: {
    SAButton,
    SALoadingOverlay,
    Toast,
    SAFileUpload,
    DataTable,
    Column,
    ConfirmPopup,
    SAIconField,
    Fluid
  },
  /**
   * The data method executed automatically and is used for returning data that can be mutated to this component.
   * @returns Object
   */
  data() {
    return {
      pageTitle: 'File Upload',
      dataTableLoading: false,
      fileUploadService: null,
      fileDownloadService: null,
      files: [],
      isLoading: false,
      // Contains the datatables filters.
      dataTablesFilters: {
        global: {value: null, matchMode: FilterMatchMode.CONTAINS}
      },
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
            style: 'background: var(--p-card-background); color: var(--vt-white); outline-color: var(--vt-white);'
          }
        }
      }
    };
  },
  /**
   * The created method is automatically executed when this component is initialized.
   */
  created() {
    this.fileUploadService = new FileUploadService();
    this.fileDownloadService = new FileDownloadService();
    this.pageTitleManager = new PageTitleManager(this.pageTitle);
    this.toastError = toastError.bind(this);
    this.toastSuccess = toastSuccess.bind(this);
  },
  /**
   * The mounted method is automatically executed when this component is mounted in the DOM.
   */
  mounted() {
    this.fileUploadService
      .readFiles()
      .then((response) => {
        this.files = response.data;
      })
      .catch((error) => {
        // Displaying the error to the user.
        this.toastError(error);
      });
  },
  // Configurations for Vuelidate.
  // @see https://vuelidate-next.netlify.app/guide.html#lazy-validations
  validationConfig: {
    $autoDirty: true,
    $lazy: true
  },
  /**
   * Provides the validation rules for Vuelidate for the create user form.
   */
  validations() {
    // @see https://vuelidate-next.netlify.app/
    // Returning the validation rules for Vuelidate
    return {
      files: {
        required,
        minLength: minLength(1)
      }
    };
  },
  /* Methods */
  methods: {
    /** @inheritDoc **/
    toastError,
    /** @inheritDoc **/
    toastSuccess,
    /**
     * Handles converting file sizes in bytes to human-readable size.
     * @param num The size in bytes.
     * @returns {string} The human-readable size.
     */
    bytes(num) {
      return convertBytes(num);
    },
    /**
     * Handles converting CI4 datetime timestamp objects into human-readable timestamps.
     * @param timestamp The CI4 datetime timestamp.
     * @returns {string} The human-readable timestamp.
     */
    formatTimestamp(timestamp) {
      return formatCI4Timestamps(timestamp);
    },
    /**
     * Handles the download file event triggered by the user.
     * @param event The event.
     * @returns {Promise<void>}
     */
    async downloadFile(event) {
      // Setting a temporary constant to reference the user ID upon confirmation.
      const id = event.currentTarget.getAttribute('data-id');
      this.fileDownloadService.read(id).then((response) => {
        // The file download process has to be completed in two steps.
        // The first is to contact the server to identify if the resource/file exists and if the user
        // should be allowed access to the file.
        // The second step is, if the user is allowed, to embed a link in the DOM for the file download
        // and then simulate the user clicking on the link and then removing the link from the DOM after.

        // Checking to see if the user is allowed to download the requested file.

        let fileURL = window.URL.createObjectURL(new Blob([response.data]));
        let fURL = document.createElement('a');

        fURL.href = fileURL;
        fURL.setAttribute('download', response.headers['x-filename']);
        document.body.appendChild(fURL);

        fURL.click();
        URL.revokeObjectURL(fURL.href);
      });
    },
    /**
     * Handles the delete a file event.
     * @param event The event.
     * @returns {Promise<void>}
     */
    async fileDeleteConfirm(event) {
      // Setting a temporary constant to reference the user ID upon confirmation.
      const id = event.currentTarget.getAttribute('data-id');
      this.$confirm.require({
        target: event.currentTarget,
        message: 'Are you sure you want to delete this file?',
        icon: 'pi pi-exclamation-triangle',
        accept: () => {
          // Displaying the loading overlay.
          // This prevents the user from submitting the form more than once.
          this.isLoading = true;

          // Executing the delete request to the server.
          this.fileUploadService
            .delete(id)
            .then(() => {
              // The server responded with a successful response.
              // Filtering out the recently deleted user to update the user interface.
              this.files = this.files.filter((file) => {
                return file.id !== id;
              });

              // Displaying toaster message.
              this.toastSuccess('The file has been deleted.');
            })
            .catch((error) => {
              // Displaying the errors to the user via toaster.
              this.toastError(error);
            })
            .finally(() => {
              // Disabling the loading overlay.
              this.isLoading = false;
            });
        }
      });
    },
    /**
     * Handles the upload file event trigger by the user.
     * @param event The event.
     */
    async uploader(event) {
      // Activating the loading overlay.
      this.isLoading = true;
      this.dataTableLoading = true;

      // Creating the form data object that will be sent to the server.
      let formData = new FormData();

      // Iterating through the files provided by the event and appending the data to the outgoing form data object.
      for (let file of event.files) {
        formData.append('file[]', file, file.name);
      }

      this.fileUploadService
        .create(formData)
        .then((response) => {
          // Showing the toaster message.
          this.toastSuccess('The file has been uploaded.');

          // Pushing the new record(s) into the list of files.
          this.files = [...this.files, ...response.data];

          // Clear the file uploader so the uploaded files are removed from the UI.
          this.$refs.fileUpload.clear();
        })
        .catch((error) => {
          // The server should only respond with an error message on the PID if the PID is invalid.
          this.toastError(error);
        })
        .finally(() => {
          // Turning off the loading overlay.
          this.isLoading = false;
          this.dataTableLoading = false;
        });
    }
  }
};
</script>

<template>
  <SALoadingOverlay v-show="isLoading"></SALoadingOverlay>
  <Fluid>
    <div class="row">
      <div class="col-12">
        <h1>File Upload Example</h1>
      </div>
    </div>
    <SAFileUpload
      ref="fileUpload"
      name="file[]"
      :customUpload="true"
      @uploaderFunction="uploader"
      :multiple="true"
      accept="image/*,text/*,application/pdf"
      :maxFileSize="1000000">
    </SAFileUpload>
    <div class="row">
      <div class="col-12">
        <h2>Current files</h2>
        <DataTable
          ref="dt"
          :value="files"
          responsiveLayout="scroll"
          dataKey="id"
          :paginator="true"
          :rows="50"
          :rowsPerPageOptions="[5, 10, 20]"
          :paginatorTemplate="{...paginatorTemplate}"
          class="editable-cells-table"
          showGridlines
          v-model:filters="dataTablesFilters"
          :loading="dataTableLoading"
          stripedRows
          :pt="pcPaginatorOptions">
          <template #empty> No files found.</template>
          <template #loading> Loading files. Please wait.</template>
          <template #header>
            <div class="table-header d-flex flex-column flex-md-row justify-content-between">
              <SAIconField
                :modelValue="dataTablesFilters['global'].value"
                label="Keyword Search"
                fieldID="keyword_search"
                type="text"
                :hasWhiteBackground="false"
                :disabled="this.dataTableLoading"
                :floatTheLabel="false"
                :showLabel="false"
                icon="pi pi-search"
                placeholder="Keyword Search"
                @update:modelValue="dataTablesFilters['global'].value = $event" />
            </div>
          </template>
          <Column
            header=""
            :sortable="false"
            class="file_delete_container">
            <template #body="slotProps">
              <SAButton
                buttonType="button"
                severity="secondary"
                :fullWidth="false"
                :hasWhiteBackground="false"
                @click="fileDeleteConfirm($event)"
                icon="pi pi-trash"
                iconPos="left"
                customStyle="background-color: transparent; color: white; border: none;"
                :data-id="slotProps.data.id"
                variant="outlined" />
            </template>
          </Column>
          <Column
            header=""
            :sortable="false"
            class="file_download_container">
            <template #body="slotProps">
              <SAButton
                buttonType="button"
                severity="secondary"
                :fullWidth="false"
                :hasWhiteBackground="false"
                @click="downloadFile($event)"
                icon="pi pi-download"
                iconPos="left"
                customStyle="background-color: transparent; color: white; border: none;"
                :data-id="slotProps.data.id"
                variant="outlined" />
            </template>
          </Column>
          <Column
            field="id"
            header="ID"
            :sortable="true"></Column>
          <Column
            field="originalName"
            header="Original Filename"
            :sortable="true"></Column>
          <Column
            field="name"
            header="Filename"
            :sortable="true"></Column>
          <Column
            field="originalMimeType"
            header="MIME"
            :sortable="true"></Column>
          <Column
            field="size"
            header="Size"
            :sortable="true">
            <template #body="slotProps">
              {{ bytes(slotProps.data.size) }}
            </template>
          </Column>
          <Column
            field="pathName"
            header="Path"
            :sortable="true"></Column>
          <Column
            field="created_at"
            header="Created"
            :sortable="true">
            <!--suppress JSUnresolvedVariable -->
            <template #body="slotProps">
              {{ formatTimestamp(slotProps.data.created_at) }}
            </template>
          </Column>
          <Column
            field="created_by"
            header="Created By"
            :sortable="true"></Column>
        </DataTable>
      </div>
    </div>
  </Fluid>

  <ConfirmPopup></ConfirmPopup>
  <Toast position="top-left" />
</template>

<!-- Add "scoped" attribute to limit CSS to this component only -->
<style scoped>
@import 'primeicons/primeicons.css';
</style>
