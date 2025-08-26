// Provides the FormExample component. // @version 2.3.1_658_62c1292_2025-08-26_16:11:10
<script>
import PageTitleManager from '@/composables/PageTitleManager.js';
import Toast from 'primevue/toast';
import InputText from 'primevue/inputtext';
import Fluid from 'primevue/fluid';
import FloatLabel from 'primevue/floatlabel';
import Card from 'primevue/card';
import Checkbox from 'primevue/checkbox';
import useVuelidate from '@vuelidate/core';
import {requiredWithFieldName} from '@/composables/ValidationHelpers.js';
import {toastSuccess, toastError, toastUserError} from '@/composables/ToastHandlers';
import Password from 'primevue/password';
import SASelectButton from '@/components/standard/SASelectButton.vue';

export default {
  // Name of the component.
  name: 'FormExample',

  /**
   * Called automatically when the Vue component is setting up.
   * @see https://vuejs.org/api/composition-api-setup.html
   */
  setup() {
    // Informing Vue that vuelidate is going to be used.
    return {v$: useVuelidate()};
  },

  /** Created **/
  created() {
    this.pageTitleManager = new PageTitleManager(this.pageTitle);
  },

  /** Mounted **/
  async mounted() {},

  /** Data **/
  data() {
    return {
      pageTitle: 'Form Example',
      showDialog: false,
      loading: false,
      //
      selectedOption: null,
      selectButtonOptions: [
        {id: 1, label: 'Red', value: 'Red'},
        {id: 2, label: 'Green', value: 'Green'},
        {id: 3, label: 'Blue', value: 'Blue'}
      ],
      selectedOptionErrorMessages: [],
      email: '',
      emailErrorMessages: [],
      password: '',
      passwordErrorMessages: [],
      readOrNot: false,
      readOrNotErrorMessages: []
    };
  },

  /* Props */
  props: {},

  /* Emits */
  emits: [],

  /* Directives */
  directives: {},

  /* Components */
  components: {
    SASelectButton,
    Password,
    Toast,
    Fluid,
    InputText,
    FloatLabel,
    Card,
    Checkbox
  },
  // Configurations for Vuelidate.
  // @see https://vuelidate-next.netlify.app/guide.html#lazy-validations
  validationConfig: {
    $autoDirty: true
  },
  /**
   * Provides the validation rules for Vuelidate for the create user form.
   */
  validations() {
    // @see https://vuelidate-next.netlify.app/
    // Returning the validation rules for Vuelidate
    return {
      /**
       * Validation rules for the selectedOption input.
       */
      selectedOption: {
        requiredWithFieldName: requiredWithFieldName('Selecting an option')
      },
      /**
       * Validation rules for the email input.
       */
      email: {
        requiredWithFieldName: requiredWithFieldName('Email')
      },
      /**
       * Validation rules for the password input.
       */
      password: {
        requiredWithFieldName: requiredWithFieldName('Password')
      },
      /**
       * Validation rules for the readOrNot input.
       */
      readOrNot: {
        requiredWithFieldName: requiredWithFieldName('Reading the agreement')
      }
    };
  },

  /* Methods */
  methods: {
    /** @inheritDoc **/
    toastError,
    /** @inheritDoc **/
    toastSuccess,
    /** @inheritDoc **/
    toastUserError,
    /**
     * Submits the form.
     */
    async submitForm() {
      const isFormValid = await this.v$.$validate();
      if (!isFormValid) {
        // Displaying errors in toast.
        this.toastUserError('Please fix the errors in the form.');
        return;
      }
      this.loading = true;

      try {
        // api call here
        this.toastSuccess('Form submitted successfully.');
      } catch (error) {
        // Displaying errors in toast.
        this.toastError(error);
      } finally {
        this.loading = false;
      }
    }
  },

  /** Watch **/
  watch: {
    /**
     * Watches the selectedOption input and updates the error messages accordingly.
     */
    selectedOption() {
      this.v$.selectedOption.$touch();
      this.selectedOptionErrorMessages = []; // Clear the error messages array
      if (this.v$.selectedOption.requiredWithFieldName.$invalid) {
        this.selectedOptionErrorMessages.push(this.v$.selectedOption.requiredWithFieldName.$message);
      }
    },
    /**
     * Watches the email input and updates the error messages accordingly.
     */
    email() {
      this.v$.email.$touch();
      this.emailErrorMessages = []; // Clear the error messages array
      if (this.v$.email.requiredWithFieldName.$invalid) {
        this.emailErrorMessages.push(this.v$.email.requiredWithFieldName.$message);
      }
    },
    /**
     * Watches the password input and updates the error messages accordingly.
     */
    password() {
      this.v$.password.$touch();
      this.passwordErrorMessages = []; // Clear the error messages array
      if (this.v$.password.requiredWithFieldName.$invalid) {
        this.passwordErrorMessages.push(this.v$.password.requiredWithFieldName.$message);
      }
    },
    /**
     * Watches the readOrNot input and updates the error messages accordingly.
     */
    readOrNot() {
      this.v$.readOrNot.$touch();
      this.readOrNotErrorMessages = []; // Clear the error messages array
      if (this.v$.readOrNot.requiredWithFieldName.$invalid) {
        this.readOrNotErrorMessages.push(this.v$.readOrNot.requiredWithFieldName.$message);
      }
    }
  }
};
</script>

<template>
  <Card class="p-2 p-md-4 py-5 flex justify-center">
    <template #content>
      <div class="row mt-4">
        <div class="col-6">
          <SASelectButton
            v-model="this.selectedOption"
            :disabled="this.loading"
            :hasError="selectedOptionErrorMessages.length > 0"
            :options="selectButtonOptions"
            dataKey="id"
            optionLabel="label"
            optionValue="value"
            label="Please select a color"
            :on-white-background="false"
            :max-width="false"
            :allow-empty="true"
            @update:isError="this.v$.selectedOption.$reset()" />
        </div>
      </div>
      <div class="row mt-4">
        <div class="col">
          <Fluid>
            <FloatLabel>
              <InputText
                id="email"
                v-model="email"
                placeholder=""
                @focus="emailErrorMessages = []"
                @blur="this.v$.email.$touch()" />
              <label for="email">Email</label>
            </FloatLabel>
            <template v-if="emailErrorMessages.length > 0">
              <small
                v-for="(errorMessage, index) in emailErrorMessages"
                :key="index"
                class="p-error d-block mt-2 mb-2"
                >{{ errorMessage }}</small
              >
            </template>
          </Fluid>
        </div>
      </div>
      <div class="row mt-4">
        <div class="col">
          <FloatLabel>
            <Password
              :feedback="false"
              fluid
              name="password"
              toggleMask
              :v-model="password" />
            <label for="password">Password</label>
          </FloatLabel>
          <template v-if="passwordErrorMessages.length > 0">
            <small
              v-for="(errorMessage, index) in passwordErrorMessages"
              :key="index"
              class="p-error d-block mt-2 mb-2"
              >{{ errorMessage }}</small
            >
          </template>
        </div>
      </div>
      <div class="row mt-4">
        <div class="col-12">
          <div
            class="d-flex align-items-center"
            style="gap: 1rem">
            <Checkbox
              v-model="readOrNot"
              binary
              inputId="readOrNot"
              :required="true" />
            <label
              for="readOrNot"
              class="mb-0">
              I have read it.
            </label>
          </div>
        </div>
        <div class="col-12">
          <template v-if="readOrNotErrorMessages.length > 0">
            <small
              v-for="(errorMessage, index) in readOrNotErrorMessages"
              :key="index"
              class="p-error d-block mt-2 mb-2"
              >{{ errorMessage }}</small
            >
          </template>
        </div>
      </div>
      <div class="row mt-4">
        <div class="col">
          <button
            :disabled="loading"
            type="button"
            class="btn btn-secondary"
            @click="submitForm">
            <i class="pi pi-plus mr-2" /> Submit
          </button>
        </div>
      </div>
    </template>
  </Card>
  <Toast position="top-left" />
</template>

<!-- Add "scoped" attribute to limit CSS to this component only -->
<style scoped></style>
