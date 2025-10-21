// Provides the Card View. // @version 2.3.1_652_2c9dd7e_2025-08-26_10:31:42

<script>
import PageTitleManager from '@/composables/PageTitleManager';
import Fluid from 'primevue/fluid';
import Toast from 'primevue/toast';
import {toastError} from '@/composables/ToastHandlers.js';
import SACard from '@/components/standard/SACard.vue';
import SAButton from '@/components/standard/SAButton.vue';
import CopyToClipBoardIconButton from '@/components/CopyToClipBoardIconButton.vue';
import CodeOutputSection from '@/components/CodeOutputSection.vue';

export default {
  // Name of the component.
  name: 'SACardView',

  /** Setup **/
  setup() {
    // Informing Vue that vuelidate is going to be used.
    return {};
  },

  /** Created **/
  created() {
    this.pageTitleManager = new PageTitleManager(this.pageTitle);
    this.toastError = toastError.bind(this);
  },

  /** Mounted **/
  async mounted() {},

  /** Data **/
  data() {
    return {
      pageTitle: 'Card component',
      code: '',
      id: 'card_'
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
    CodeOutputSection,
    CopyToClipBoardIconButton,
    SAButton,
    SACard,
    Toast,
    Fluid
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
      let codeString = '<SACard ';
      codeString += `\n\tstyle="width: 25rem;" `;
      codeString += `\n\tid="enter_card_id_here_if_needed" >`;
      codeString += `\n\t<template #header>
                <div class="image-container">
                  <img alt="HokieBird"
                       src="../assets/HokieBird.gif"
                       width="200"
                       height="300"
                  />
                </div>
              </template>
              <template #title>Advanced Card</template>
              <template #subtitle>Card subtitle</template>
              <template #content>
                <p class="m-0">
                  Lorem ipsum dolor sit amet, consectetur adipisicing elit. Inventore sed
                  consequuntur error repudiandae numquam deserunt quisquam repellat libero
                  asperiores earum nam nobis, culpa ratione quam perferendis esse, cupiditate neque
                  quas!
                </p>
              </template>
              <template #footer>
                <div class="d-flex flex-row justify-content-between flex-wrap" style="gap: 0.5rem;">
                  <SAButton label="Cancel"
                            severity="secondary"
                            outlined
                            customStyle="width: 45%;"
                  />
                  <SAButton label="Save"
                            severity="secondary"
                            outlined
                            customStyle="width: 45%;"
                  />
                </div>
              </template>`;
      codeString += `\n</SACard>`;

      this.code = codeString;
    },
    /**
     * Handles the click event for the copy button.
     * @returns {void}
     */
    handleCopyToClipboard() {
      this.buildCode();
      navigator.clipboard
        .writeText(this.code)
        .then(() => {
          //console.log('Code copied to clipboard')
        })
        .catch(() => {
          //console.error('Error copying code: ', err)
        });
    },
    /**
     * Copies the code to the clipboard.
     * @returns {void}
     */
    copyCode() {
      if (!this.code) {
        this.toastError(`Please click on the clipboard icons to generate code for a Card.`);
        return;
      }
      navigator.clipboard
        .writeText(this.code)
        .then(() => {
          // console.log('Code copied to clipboard')
        })
        .catch(() => {
          // console.error('Error copying code: ', err)
        });
    }
  },

  /** Watch **/
  watch: {}
};
</script>

<template>
  <Fluid>
    <div class="row">
      <div class="col-12 mt-2">
        <h2>Card component</h2>
      </div>
    </div>
    <div class="row mt-4">
      <div class="col-12 white-background p-4 position-relative">
        <div class="row mt-4 mb-4">
          <div class="col-12">
            <SACard
              :id="this.id + '1'"
              customStyle="width: 25rem;">
              <template #header>
                <div class="image-container">
                  <img
                    alt="HokieBird"
                    src="../assets/HokieBird.gif"
                    width="200"
                    height="300" />
                </div>
              </template>
              <template #title>Advanced Card</template>
              <template #subtitle>Card subtitle</template>
              <template #content>
                <p class="m-0">
                  Lorem ipsum dolor sit amet, consectetur adipisicing elit. Inventore sed consequuntur error repudiandae
                  numquam deserunt quisquam repellat libero asperiores earum nam nobis, culpa ratione quam perferendis
                  esse, cupiditate neque quas!
                </p>
              </template>
              <template #footer>
                <div
                  class="d-flex flex-row justify-content-between flex-wrap"
                  style="gap: 0.5rem">
                  <SAButton
                    label="Cancel"
                    severity="secondary"
                    outlined
                    customStyle="width: 45%;" />
                  <SAButton
                    label="Save"
                    severity="secondary"
                    outlined
                    customStyle="width: 45%;" />
                </div>
              </template>
            </SACard>
          </div>
        </div>
        <CopyToClipBoardIconButton
          fieldID="copy-to-clipboard-white-button"
          :hasWhiteBackground="true"
          @click="handleCopyToClipboard(true)" />
      </div>
    </div>
    <CodeOutputSection
      :code="code"
      @click="copyCode" />
  </Fluid>
  <Toast position="top-left" />
</template>

<!-- Add "scoped" attribute to limit CSS to this component only -->
<style scoped>
.white-background {
  background-color: white;
  box-shadow: 0 0 4px 3px rgba(0, 0, 0, 0.1);
}
.image-container {
  display: flex;
  justify-content: center;
  align-items: center;
  /* Add padding, background, or other styles as needed */
}
</style>
