// Provides example of file upload and download.
// @version 2.0.0_376_03d8669_2025-05-15_12:16:47

<script>
import ConfirmPopup from 'primevue/confirmpopup'
import Toast from 'primevue/toast'
import FileUpload from 'primevue/fileupload'
import FileUploadService from '@/services/FileUploadService'
import DataTable from 'primevue/datatable'
import { FilterMatchMode } from '@primevue/core/api'
import Column from 'primevue/column'
import { convertBytes } from '@/composables/BytesConverter'
import { formatCI4Timestamps } from '@/composables/CI4Converters'
import FileDownloadService from '@/services/FileDownloadService'
import InputText from 'primevue/inputtext'
import PageTitleManager from '@/composables/PageTitleManager'
import SALoadingOverlay from '@/components/SALoadingOverlay.vue'

export default {
  /** The name of this component. */
  name: 'FileUploadExample',
  /** Registers the other components used within this component. */
  components: {
    SALoadingOverlay,
    Toast,
    FileUpload,
    DataTable,
    Column,
    ConfirmPopup,
    InputText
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
        global: { value: null, matchMode: FilterMatchMode.CONTAINS }
      }
    }
  },
  /**
   * The created method is automatically executed when this component is initialized.
   */
  created() {
    this.fileUploadService = new FileUploadService()
    this.fileDownloadService = new FileDownloadService()
    this.pageTitleManager = new PageTitleManager(this.pageTitle)
  },
  /**
   * The mounted method is automatically executed when this component is mounted in the DOM.
   */
  mounted() {
    this.fileUploadService.readFiles().then((response) => {
      this.files = response.data
    })
  },
  methods: {
    async downloadFile(event) {
      // Setting a temporary constant to reference the user ID upon confirmation.
      const id = event.currentTarget.getAttribute('data-id')
      this.fileDownloadService.read(id).then((response) => {
        // The file download process has to be completed in two steps.
        // The first is to contact the server to identify if the resource/file exists and if the user
        // should be allowed access to the file.
        // The second step is, if the user is allowed, to embed a link in the DOM for the file download
        // and then simulate the user clicking on the link and then removing the link from the DOM after.

        // Checking to see if the user is allowed to download the requested file.

        let fileURL = window.URL.createObjectURL(new Blob([response.data]))
        let fURL = document.createElement('a')

        fURL.href = fileURL
        fURL.setAttribute('download', response.headers['x-filename'])
        document.body.appendChild(fURL)

        fURL.click()
        URL.revokeObjectURL(fURL.href)
      })

      // console.log(event)
    },
    /**
     * Handles converting file sizes in bytes to human-readable size.
     * @param num The size in bytes.
     * @returns {string} The human-readable size.
     */
    bytes(num) {
      return convertBytes(num)
    },
    /**
     * Handles converting CI4 datetime timestamp objects into human-readable timestamps.
     * @param timestamp The CI4 datetime timestamp.
     * @returns {string} The human-readable timestamp.
     */
    formatTimestamp(timestamp) {
      return formatCI4Timestamps(timestamp)
    },
    /**
     * Handles the delete a file event.
     * @param event The event.
     * @returns {Promise<void>}
     */
    async fileDeleteConfirm(event) {
      // Setting a temporary constant to reference the user ID upon confirmation.
      const id = event.currentTarget.getAttribute('data-id')
      this.$confirm.require({
        target: event.currentTarget,
        message: 'Are you sure you want to delete this file?',
        icon: 'pi pi-exclamation-triangle',
        accept: () => {
          // Displaying the loading overlay.
          // This prevents the user from submitting the form more than once.
          this.isLoading = true

          // Executing the delete request to the server.
          this.fileUploadService
            .delete(id)
            .then(() => {
              // The server responded with a successful response.
              // Filtering out the recently deleted user to update the user interface.
              this.files = this.files.filter((file) => {
                return file.id !== id
              })

              // Displaying toaster message.
              this.$toast.add({
                severity: 'success',
                summary: 'Success',
                detail: 'The file has been deleted.',
                life: 3000
              })
            })
            .catch((error) => {
              // Displaying the errors to the user via toaster.
              for (const property in error.error.response.data.messages) {
                this.$toast.add({
                  severity: 'error',
                  summary: 'Error!',
                  detail: error.error.response.data.messages[property],
                  life: 3000
                })
              }
            })
            .finally(() => {
              // Disabling the loading overlay.
              this.isLoading = false
            })
        }
      })
    },
    /**
     * Handles the upload file event trigger by the user.
     * @param event The event.
     */
    async uploader(event) {
      // Activating the loading overlay.
      this.isLoading = true
      this.dataTableLoading = true

      // Creating the form data object that will be sent to the server.
      let formData = new FormData()

      // Iterating through the files provided by the event and appending the data to the outgoing form data object.
      for (let file of event.files) {
        formData.append('file[]', file, file.name)
      }

      this.fileUploadService
        .create(formData)
        .then((response) => {
          // Showing the toaster message.
          this.$toast.add({
            severity: 'success',
            summary: 'Success',
            detail: 'The file has been uploaded.',
            life: 3000
          })

          // Pushing the new record(s) into the list of files.
          this.files = [...this.files, ...response.data]
        })
        .catch((error) => {
          for (const property in error.error.response.data.messages) {
            // The server should only respond with an error message on the PID if the PID is invalid.

            this.$toast.add({
              severity: 'error',
              summary: 'Error!',
              detail: error.error.response.data.messages[property],
              life: 3000
            })
          }
        })
        .finally(() => {
          // Turning off the loading overlay.
          this.isLoading = false
          this.dataTableLoading = false
        })
    }
  }
}
</script>

<template>
  <SALoadingOverlay v-show="isLoading"></SALoadingOverlay>
  <div class="container-fluid">
    <div class="row">
      <div class="col-12">
        <h1>File Upload Example</h1>
        <FileUpload
          ref="fileUpload"
          name="file[]"
          :customUpload="true"
          @uploader="uploader"
          :multiple="true"
          accept="image/*"
          :maxFileSize="1000000"
        >
          <template #empty>
            <p>Drag and drop files to here to upload.</p>
          </template>
        </FileUpload>
      </div>
    </div>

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
          class="editable-cells-table"
          showGridlines
          v-model:filters="dataTablesFilters"
          :loading="dataTableLoading"
          stripedRows
          paginatorTemplate="FirstPageLink PrevPageLink PageLinks NextPageLink LastPageLink"
        >
          <template #empty> No files found. </template>
          <template #loading> Loading files. Please wait. </template>
          <template #header>
            <div class="table-header flex flex-column md:flex-row justify-content-between flex">
              <span class="p-input-icon-left flex justify-content-end">
                <span class="p-input-icon-left">
                  <i class="pi pi-search" />
                  <InputText
                    v-model="dataTablesFilters['global'].value"
                    placeholder="Keyword Search"
                  />
                </span>
              </span>
            </div>
          </template>
          <column header="" :sortable="false" class="file_delete_container">
            <template #body="slotProps">
              <button
                label="Delete"
                class="p-row-editor-init"
                variant="link"
                type="button"
                @click="fileDeleteConfirm($event)"
                :data-id="slotProps.data.id"
              >
                <i class="pi pi-trash"></i>
              </button>
            </template>
          </column>
          <column header="" :sortable="false" class="file_download_container">
            <template #body="slotProps">
              <button
                label="Download"
                class="p-row-editor-init"
                variant="link"
                type="button"
                @click="downloadFile($event)"
                :data-id="slotProps.data.id"
              >
                <i class="pi pi-download"></i>
              </button>
            </template>
          </column>
          <Column field="id" header="ID" :sortable="true"></Column>
          <Column field="originalName" header="Original Filename" :sortable="true"></Column>
          <Column field="name" header="Filename" :sortable="true"></Column>
          <Column field="originalMimeType" header="MIME" :sortable="true"></Column>
          <Column field="size" header="Size" :sortable="true">
            <template #body="slotProps">
              {{ bytes(slotProps.data.size) }}
            </template>
          </Column>
          <Column field="pathName" header="Path" :sortable="true"></Column>
          <Column field="created_at" header="Created" :sortable="true">
            <!--suppress JSUnresolvedVariable -->
            <template #body="slotProps">
              {{ formatTimestamp(slotProps.data.created_at) }}
            </template>
          </Column>
          <Column field="created_by" header="Created By" :sortable="true"></Column>
        </DataTable>
      </div>
    </div>
  </div>

  <ConfirmPopup></ConfirmPopup>
  <Toast position="top-left" />
</template>

<!-- Add "scoped" attribute to limit CSS to this component only -->
<style scoped>
@import 'primeicons/primeicons.css';
</style>
