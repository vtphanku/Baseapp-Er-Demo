// Provides the blank component view. // @version 1.7.2_255_4277cce_2025-02-28_13:46:03

<script>
import PageTitleManager from '@/composables/PageTitleManager.js'
import Toast from 'primevue/toast'
import InputText from 'primevue/inputtext'
import Fluid from 'primevue/fluid'
import FloatLabel from 'primevue/floatlabel'
import Card from 'primevue/card'
import Checkbox from 'primevue/checkbox'
import useVuelidate from '@vuelidate/core'
import { requiredWithFieldName } from '@/composables/ValidationHelpers.js'
import { toastSuccess, toastError, toastUserError } from '@/composables/ToastHandlers';

export default {
  // Name of the component.
  name: 'FormExample',

  /**
   * Called automatically when the Vue component is setting up.
   * @see https://vuejs.org/api/composition-api-setup.html
   */
  setup() {
    // Informing Vue that vuelidate is going to be used.
    return { v$: useVuelidate() }
  },

  /** Created **/
  created() {
    this.pageTitleManager = new PageTitleManager(this.pageTitle)
  },

  /** Mounted **/
  async mounted() {},

  /** Data **/
  data() {
    return {
      pageTitle: 'Form Example',
      showDialog: false,
      loading: false,
      email: '',
      emailErrorMessages: [],
      password: '',
      read: false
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
      email: {
        requiredWithFieldName: requiredWithFieldName('Email')
      },
      readOrNot: {}
    }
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
      const isFormValid = await this.v$.$validate()
      if (!isFormValid) {
        // Displaying errors in toast.
        this.toastUserError('Please fix the errors in the form.')
        return
      }
      this.loading = true

      try {
        // api call here
        this.toastSuccess('Form submitted successfully.')
      } catch (error) {
        // Displaying errors in toast.
        this.toastError(error)
      } finally {
        this.loading = false
      }
    }
  },

  /** Watch **/
  watch: {
    /**
     * Watches the email input and updates the error messages accordingly.
     */
    email() {
      this.v$.email.$touch()
      this.emailErrorMessages = [] // Clear the error messages array
      if (this.v$.email.requiredWithFieldName.$invalid) {
        this.emailErrorMessages.push(this.v$.email.requiredWithFieldName.$message)
      }
    }
  }
}
</script>

<template>
  <Card class="p-2 p-md-4 py-5 flex justify-center">
    <template #content>
      <div class="row">
        <div class="col">
          <Fluid>
            <FloatLabel>
              <InputText
                id="email"
                v-model="email"
                placeholder=""
                @focus="emailErrorMessages = []"
                @blur="this.v$.email.$touch()"
              />
              <label for="email">Email</label>
            </FloatLabel>
          </Fluid>
        </div>
      </div>
      <div class="row mt-4">
        <div class="col">
          <div class="d-flex align-items-center" style="gap: 1rem">
            <Checkbox v-model="read" binary inputId="readOrNot" />
            <label for="readOrNot" class="mb-0"> I have read it. </label>
          </div>
        </div>
      </div>
      <div class="row mt-4">
        <div class="col">
          <button :disabled="loading"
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
