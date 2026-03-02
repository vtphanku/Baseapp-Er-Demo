// Provides a file upload field. // * @version 2.4.0_865_cf840c7_2026-03-02_09:37:25
<script>
import FileUpload from 'primevue/fileupload';
import useVuelidate from '@vuelidate/core';
import FileUploadService from '@/services/FileUploadService.js';
import {minLength, required} from '@vuelidate/validators';

/*
Usage:

<SAFileUpload
 	:hasWhiteBackground="true"
 	:includeInstructionsAtTop="true"
 	:includeInstructionsAtBottom="true"
 >
 		<template #top-instructions>
 			<!-- Your top instructions here -->
 		</template>
 		<template #bottom-instructions>
 			<!-- Your bottom instructions here -->
 		</template>
</SAFileUpload>
*/

export default {
  // Name of the component.
  name: 'SAFileUpload',

  /** Setup **/
  setup() {
    // Informing Vue that vuelidate is going to be used.
    const v$ = useVuelidate();
    return {v$};
  },

  /** Created **/
  created() {
    this.fileUploadService = new FileUploadService();
  },

  /** Mounted **/
  mounted() {},

  /** Data **/
  data() {},

  /* Props */
  props: {
    /**
     * The props below are used for error messages and labels mainly
     * but also for styling outlines and float labels on both white
     * and dark background.
     */
    hasWhiteBackground: {type: Boolean, default: false},
    includeInstructionsAtTop: {type: Boolean, default: false},
    includeInstructionsAtBottom: {type: Boolean, default: false},
    /**
     * The following props come directly from the FileUpload component in PrimeVue.
     */
    name: {type: String, default: null}, // Name of the request parameter to identify the files at backend
    url: {type: String, default: null}, // Remote URL to upload the files
    mode: {
      type: String,
      default: 'advanced',
      validator: (value) => ['advanced', 'basic'].includes(value)
    }, // UI mode
    multiple: {type: Boolean, default: false}, // Allow multiple file selection
    accept: {type: String, default: null}, // Restrict allowed file types
    disabled: {type: Boolean, default: false}, // Disable upload functionality
    auto: {type: Boolean, default: false}, // Auto-upload after selection
    maxFileSize: {type: Number, default: null}, // Maximum file size in bytes
    invalidFileSizeMessage: {
      type: String,
      default: 'Invalid file size, file size should be smaller than 1 MB.'
    }, // Invalid file size message
    invalidFileLimitMessage: {
      type: String,
      default: 'Maximum number of files to be uploaded is not set.'
    }, // Exceed file limit message
    invalidFileTypeMessage: {type: String, default: 'Invalid file type.'}, // Invalid file type message
    fileLimit: {type: Number, default: null}, // Maximum number of files allowed
    withCredentials: {type: Boolean, default: false}, // Cross-site requests with credentials
    previewWidth: {type: Number, default: 50}, // Thumbnail width in pixels
    chooseLabel: {type: String, default: null}, // Label for the choose button
    uploadLabel: {type: String, default: null}, // Label for the upload button
    cancelLabel: {type: String, default: 'Cancel'}, // Label for the cancel button
    customUpload: {type: Boolean, default: null}, // Use custom upload handler
    showUploadButton: {type: Boolean, default: true}, // Show upload button
    showCancelButton: {type: Boolean, default: true}, // Show cancel button
    chooseIcon: {type: String, default: null}, // Icon for the choose button
    uploadIcon: {type: String, default: null}, // Icon for the upload button
    cancelIcon: {type: String, default: null}, // Icon for the cancel button
    style: {type: [String, Object], default: null}, // Inline style
    classes: {type: [String, Object], default: null}, // Style class
    chooseButtonProps: {type: Object, default: null}, // Props for the choose button
    uploadButtonProps: {type: Object, default: null}, // Props for the upload button
    cancelButtonProps: {type: Object, default: null}, // Props for the cancel button
    dt: {type: [String, Object], default: null}, // Scoped CSS variables
    pt: {type: Object, default: null}, // Pass-through options for DOM elements
    ptOptions: {type: Object, default: null}, // Configuration for pass-through options
    unstyled: {type: Boolean, default: false} // Remove component-related styles
  },

  /* Emits */
  emits: ['uploaderFunction'],

  /* Directives */
  directives: {},

  /* Components */
  components: {
    FileUpload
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
    /**
     * Handles the upload file event trigger by the user.
     * @param event The event.
     */
    async uploader(event) {
      // Check again if the form is valid
      const isFormValid = await this.v$.$validate();
      if (!isFormValid) {
        // Displaying errors in toast.
        this.toastUserError('Please fix the errors in the form.');
        return;
      }
      // Activating the loading overlay.
      this.isLoading = true;
      this.dataTableLoading = true;

      // Creating the form data object that will be sent to the server.
      let formData = new FormData();

      // Iterating through the files provided by the event and appending the data to the outgoing form data object.
      for (let file of event.files) {
        formData.append(this.name, file, file.name);
      }

      try {
        // Executing the upload request to the server.
        const response = await this.fileUploadService.create(formData);
        // Upload file IDs to the trainings data

        // Pushing the new record(s) into the list of files along with the training
        this.files = [...this.files, ...response.data];

        // Showing the toast message.
        this.toastSuccess(`The file has been uploaded successfully.`);

        // Clear the file uploader so the uploaded files are removed from the UI.
        this.clear();

        await this.readFiles();
      } catch (error) {
        this.toastError(error);
      } finally {
        // Deactivating the loading overlay.
        this.isLoading = false;
        // scroll to the top of the page
        window.scrollTo(0, 0);
      }
    },
    /**
     * Wrapper for the uploader method to handle the event in case uploader is not null,
     * then emit the event to the parent component.
     * Otherwise, call the uploader method directly.
     * @param event The event.
     */
    uploaderWrapper(event) {
      if (this.customUpload !== null) {
        this.$emit('uploaderFunction', event);
      } else {
        this.uploader(event);
      }
    },
    /**
     * Clears the file uploader, removing all selected/uploaded files from the UI.
     */
    clear() {
      if (this.$refs.fileUploadRef) {
        this.$refs.fileUploadRef.clear();
      }
    },
    /**
     * Returns the classes for the component.
     * @returns {string}
     */
    getClasses() {
      let classes = '';
      if (this.hasWhiteBackground) {
        classes += ' text-body';
      } else {
        classes += ' text-white';
      }
      return classes;
    }
  },

  /** Watch **/
  watch: {}
};
</script>

<template>
  <div
    class="row"
    :class="getClasses()">
    <template v-if="includeInstructionsAtTop">
      <slot name="top-instructions" />
    </template>
    <div class="col-12 mt-4 mb-4">
      <FileUpload
        ref="fileUploadRef"
        :name="name"
        :url="url"
        :mode="mode"
        :multiple="multiple"
        :accept="accept"
        :disabled="disabled"
        :auto="auto"
        :maxFileSize="maxFileSize || 1000000"
        :invalidFileSizeMessage="invalidFileSizeMessage"
        :invalidFileLimitMessage="invalidFileLimitMessage"
        :invalidFileTypeMessage="invalidFileTypeMessage"
        :fileLimit="fileLimit"
        :withCredentials="withCredentials"
        :previewWidth="previewWidth"
        :chooseLabel="chooseLabel"
        :uploadLabel="uploadLabel"
        :cancelLabel="cancelLabel"
        :customUpload="customUpload"
        :showUploadButton="showUploadButton"
        :showCancelButton="showCancelButton"
        :chooseIcon="chooseIcon"
        :uploadIcon="uploadIcon"
        :cancelIcon="cancelIcon"
        :style="style"
        :class="classes"
        :chooseButtonProps="chooseButtonProps"
        :uploadButtonProps="uploadButtonProps"
        :cancelButtonProps="cancelButtonProps"
        :dt="dt"
        :pt="pt"
        :ptOptions="ptOptions"
        :unstyled="unstyled"
        @uploader="uploaderWrapper">
        <template #empty>
          <span>Drag and drop files to here to upload.</span>
        </template>
      </FileUpload>
    </div>
    <template v-if="includeInstructionsAtBottom">
      <slot name="bottom-instructions" />
    </template>
  </div>
</template>

<style scoped></style>
