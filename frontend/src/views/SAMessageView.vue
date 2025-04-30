// Provides the SAMessage View. // @version 2.0.0_321_ba1e56d_2025-04-30_13:28:16

<script>
import PageTitleManager from '@/composables/PageTitleManager'
import Fluid from 'primevue/fluid'
import PVTextarea from 'primevue/textarea'
import FloatLabel from 'primevue/floatlabel'
import Checkbox from 'primevue/checkbox'
import SAMessage from '@/components/new/SAMessage.vue'
import SAInputNumber from '@/components/new/SAInputNumber.vue'

export default {
  // Name of the component.
  name: 'SAMessageView',

  /** Setup **/
  setup() {},

  /** Created **/
  created() {
    this.pageTitleManager = new PageTitleManager(this.pageTitle)
  },

  /** Mounted **/
  async mounted() {},

  /** Data **/
  data() {
    return {
      pageTitle: 'SA Message View',
      code: '',
      fieldId: 'message',
      messageSeverity: 'success',
      messageSticky: false,
      messageLife: 3000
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
    SAMessage,
    Fluid,
    PVTextarea,
    Checkbox,
    FloatLabel,
    SAInputNumber
  },

  /* Methods */
  methods: {
    /**
     * Generates the code for the button component to display in the textarea.
     * @returns {void}
     */
    buildCode() {
      // show a button component's code with onClick event
      this.code += `\n <SAMessage `
      this.code += `\n\t fieldID="${this.fieldId}"`
      this.code += `\n\t message="${this.label}"`
      this.code += `\n\t severity="${this.messageSeverity}"`
      this.code += `\n\t sticky="${this.messageSticky}"`
      this.code += `\n\t life="${this.messageLife}"`
      this.code += `\n\t closable="true"`
      this.code += `\n />`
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
        <h2>Message component</h2>
      </div>
    </div>
    <div class="row mt-4">
      <div class="col-12 col-md-6 col-lg-3">
        <div class="d-flex custom-width">
          <label for="messageSticky" class="mr-2"> Message sticky? </label>
          <Checkbox v-model="messageSticky" binary inputId="messageSticky" />
        </div>
      </div>
      <div class="col-12 col-md-6 col-lg-3">
          <SAInputNumber
            v-model="messageLife"
            :min="0"
            :step="1000"
            label="Message life (duration)"
            :has-white-background="true"
            inputId="messageLife"
          />
      </div>
    </div>
    <div class="row mt-4">
      <div class="col-12 white-background p-4">
        <div class="row mt-4 mb-4">
          <div class="col-12">
            <SAMessage
              message="This is an example of a success message."
              severity="success"
              icon="pi pi-check"
            />
          </div>
          <div class="col-12">
            <SAMessage
              message="This is an example of a informational message."
              severity="info"
              icon="pi pi-info-circle"
            />
          </div>
          <div class="col-12">
            <SAMessage
              message="This is an example of a warning message."
              severity="warn"
              icon="pi pi-exclamation-triangle"
            />
          </div>
          <div class="col-12">
            <SAMessage
              message="This is an example of a error message."
              severity="error"
              icon="pi pi-times"
            />
            </div>
          <div class="col-12">
            <SAMessage
              message="This is an example of a secondary message."
              severity="secondary"
              icon="pi pi-info-circle"
            />
          </div>
          <div class="col-12">
            <SAMessage
              message="This is an example of a contrast message."
              severity="contrast"
              icon="pi pi-info-circle"
            />
          </div>
        </div>
      </div>
    </div>
    <div class="row mt-4">
      <div class="col-12 dark-background p-4">
        <div class="row mt-4 mb-4">
          <div class="col-12">
            <SAMessage
              message="This is an example of a success message."
              severity="success"
              icon="pi pi-check"
            />
          </div>
          <div class="col-12">
            <SAMessage
              message="This is an example of a informational message."
              severity="info"
              icon="pi pi-info-circle"
            />
          </div>
          <div class="col-12">
            <SAMessage
              message="This is an example of a warning message."
              severity="warn"
              icon="pi pi-exclamation-triangle"
            />
          </div>
          <div class="col-12">
            <SAMessage
              message="This is an example of a error message."
              severity="error"
              icon="pi pi-times"
            />
          </div>
          <div class="col-12">
            <SAMessage
              message="This is an example of a secondary message."
              severity="secondary"
              icon="pi pi-info-circle"
            />
          </div>
          <div class="col-12">
            <SAMessage
              message="This is an example of a contrast message."
              severity="contrast"
              icon="pi pi-info-circle"
            />
          </div>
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
textarea {
  min-height: 400px;
}
</style>
