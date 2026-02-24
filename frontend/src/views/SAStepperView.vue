// Provides the SAStepper View. // @version 2.4.0_862_c0a3628_2026-02-24_10:41:25

<script>
import PageTitleManager from '@/composables/PageTitleManager';
import Fluid from 'primevue/fluid';
import SAStepper from '@/components/standard/SAStepper.vue';
import SACheckbox from '@/components/standard/SACheckbox.vue';
import Toast from 'primevue/toast';
import {toastError} from '@/composables/ToastHandlers.js';
import CodeOutputSection from '@/components/CodeOutputSection.vue';
import BackgroundContainer from '@/components/BackgroundContainer.vue';

export default {
  // Name of the component.
  name: 'SAStepperView',

  /** Setup **/
  setup() {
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
      pageTitle: 'SA Stepper View',
      code: '',
      selectedOnWhiteBackground: false,
      isLinear: false,
      isSecondary: false,
      activeStep1: '1',
      activeStep2: '1',
      activeStep3: '1',
      activeStep4: '1',
      steps: [
        {value: '1', label: 'Step One'},
        {value: '2', label: 'Step Two'},
        {value: '3', label: 'Step Three'}
      ]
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
    BackgroundContainer,
    CodeOutputSection,
    Toast,
    Fluid,
    SAStepper,
    SACheckbox
  },

  /* Methods */
  methods: {
    /** @inheritDoc **/
    toastError,
    /**
     * Generates the code for the SAStepper component to display in the textarea.
     * @returns {void}
     */
    buildCode() {
      let codeString = '';
      // noinspection VueMissingComponentInspection

      codeString = `<SAStepper`;
      codeString += `\n\t:steps="[\n\t  { value: '1', label: 'Step One' },\n\t  { value: '2', label: 'Step Two' },\n\t  { value: '3', label: 'Step Three' }\n\t]"`;
      codeString += `\n\t:activeStep="currentStep"`;
      codeString += `\n\t:linear="${this.isLinear}"`;
      codeString += `\n\t:hasWhiteBackground="${this.selectedOnWhiteBackground}"`;
      codeString += `\n\t:colorScheme="${this.isSecondary ? 'secondary' : 'primary'}"`;
      codeString += `\n\t@update:activeStep="currentStep = $event">`;
      codeString += `\n\t<template #step-1>`;
      codeString += `\n\t\t<p>Content for Step One</p>`;
      codeString += `\n\t</template>`;
      codeString += `\n\t<template #step-2>`;
      codeString += `\n\t\t<p>Content for Step Two</p>`;
      codeString += `\n\t</template>`;
      codeString += `\n\t<template #step-3>`;
      codeString += `\n\t\t<p>Content for Step Three</p>`;
      codeString += `\n\t</template>`;
      codeString += `\n</SAStepper>`;

      this.code = codeString;
    },
    /**
     * Handles the click event for the copy button.
     * @param {boolean} isOnWhiteBackground - Indicates if the stepper is on a white background.
     * @returns {void}
     */
    handleCopyToClipboard(isOnWhiteBackground = false) {
      this.selectedOnWhiteBackground = isOnWhiteBackground;
      this.buildCode();
      navigator.clipboard
        .writeText(this.code)
        .then(() => {
          // console.log('Code copied to clipboard')
        })
        .catch(() => {
          // console.error('Error copying code: ', err)
        });
    },
    /**
     * Copies the code to the clipboard.
     * @returns {void}
     */
    copyCode() {
      if (!this.code) {
        this.toastError(`Please click on the clipboard icons to generate code for that Stepper.`);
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
  watch: {
    /**
     * Watches for changes in isLinear to rebuild the code.
     */
    isLinear() {
      this.buildCode();
    },
    /**
     * Watches for changes in isSecondary to rebuild the code.
     */
    isSecondary() {
      this.buildCode();
    }
  }
};
</script>

<template>
  <Fluid>
    <div class="row">
      <div class="col-12 mt-2">
        <h2>Stepper component</h2>
      </div>
    </div>
    <div class="row mt-4">
      <div class="col-12">
        <div class="d-flex custom-width">
          <SACheckbox
            :modelValue="isLinear"
            label="Linear Mode?"
            :hasWhiteBackground="true"
            :binary="true"
            fieldID="isLinearCheckbox"
            name="isLinearCheckbox"
            @update:modelValue="isLinear = $event" />
          <SACheckbox
            :modelValue="isSecondary"
            label="Use Secondary Color?"
            :hasWhiteBackground="true"
            :binary="true"
            fieldID="colorSchemeCheckbox"
            name="colorSchemeCheckbox"
            @update:modelValue="isSecondary = $event" />
        </div>
      </div>
    </div>
    <BackgroundContainer
      :hasWhiteBackground="true"
      @click="handleCopyToClipboard(true)"
      innerContainerClasses="col-12">
      <SAStepper
        :key="`white-${isLinear}-${isSecondary}`"
        :steps="steps"
        :activeStep="activeStep1"
        :linear="isLinear"
        :hasWhiteBackground="true"
        :colorScheme="isSecondary ? 'secondary' : 'primary'"
        @update:active-step="activeStep1 = $event">
        <template #step-1>
          <div class="p-3">
            <h5>Step One Content</h5>
            <p>
              Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor
              incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud
              exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.
            </p>
          </div>
        </template>
        <template #step-2>
          <div class="p-3">
            <h5>Step Two Content</h5>
            <p>
              Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu
              fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa
              qui officia deserunt mollit anim id est laborum.
            </p>
          </div>
        </template>
        <template #step-3>
          <div class="p-3">
            <h5>Step Three Content</h5>
            <p>
              Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque
              laudantium, totam rem aperiam, eaque ipsa quae ab illo inventore veritatis et quasi
              architecto beatae vitae dicta sunt explicabo.
            </p>
          </div>
        </template>
      </SAStepper>
    </BackgroundContainer>
    <BackgroundContainer
      :hasWhiteBackground="false"
      @click="handleCopyToClipboard(false)"
      innerContainerClasses="col-12">
      <SAStepper
        :key="`dark-${isLinear}-${isSecondary}`"
        :steps="steps"
        :activeStep="activeStep2"
        :linear="isLinear"
        :hasWhiteBackground="false"
        :colorScheme="isSecondary ? 'secondary' : 'primary'"
        @update:active-step="activeStep2 = $event">
        <template #step-1>
          <div class="p-3">
            <h5>Step One Content</h5>
            <p>
              Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor
              incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud
              exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.
            </p>
          </div>
        </template>
        <template #step-2>
          <div class="p-3">
            <h5>Step Two Content</h5>
            <p>
              Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu
              fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa
              qui officia deserunt mollit anim id est laborum.
            </p>
          </div>
        </template>
        <template #step-3>
          <div class="p-3">
            <h5>Step Three Content</h5>
            <p>
              Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque
              laudantium, totam rem aperiam, eaque ipsa quae ab illo inventore veritatis et quasi
              architecto beatae vitae dicta sunt explicabo.
            </p>
          </div>
        </template>
      </SAStepper>
    </BackgroundContainer>
    <div class="row mt-4">
      <div class="col-12">
        <h3>Vertical Stepper</h3>
      </div>
    </div>
    <BackgroundContainer
      :hasWhiteBackground="true"
      @click="handleCopyToClipboard(true)"
      innerContainerClasses="col-12">
      <SAStepper
        :key="`white-vertical-${isLinear}-${isSecondary}`"
        :steps="steps"
        :activeStep="activeStep3"
        :linear="isLinear"
        :hasWhiteBackground="true"
        :colorScheme="isSecondary ? 'secondary' : 'primary'"
        orientation="vertical"
        @update:active-step="activeStep3 = $event">
        <template #step-1>
          <div class="p-3">
            <h5>Step One Content</h5>
            <p>
              Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor
              incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud
              exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.
            </p>
          </div>
        </template>
        <template #step-2>
          <div class="p-3">
            <h5>Step Two Content</h5>
            <p>
              Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu
              fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa
              qui officia deserunt mollit anim id est laborum.
            </p>
          </div>
        </template>
        <template #step-3>
          <div class="p-3">
            <h5>Step Three Content</h5>
            <p>
              Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque
              laudantium, totam rem aperiam, eaque ipsa quae ab illo inventore veritatis et quasi
              architecto beatae vitae dicta sunt explicabo.
            </p>
          </div>
        </template>
      </SAStepper>
    </BackgroundContainer>
    <BackgroundContainer
      :hasWhiteBackground="false"
      @click="handleCopyToClipboard(false)"
      innerContainerClasses="col-12">
      <SAStepper
        :key="`dark-vertical-${isLinear}-${isSecondary}`"
        :steps="steps"
        :activeStep="activeStep4"
        :linear="isLinear"
        :hasWhiteBackground="false"
        :colorScheme="isSecondary ? 'secondary' : 'primary'"
        orientation="vertical"
        @update:active-step="activeStep4 = $event">
        <template #step-1>
          <div class="p-3">
            <h5>Step One Content</h5>
            <p>
              Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor
              incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud
              exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.
            </p>
          </div>
        </template>
        <template #step-2>
          <div class="p-3">
            <h5>Step Two Content</h5>
            <p>
              Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu
              fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa
              qui officia deserunt mollit anim id est laborum.
            </p>
          </div>
        </template>
        <template #step-3>
          <div class="p-3">
            <h5>Step Three Content</h5>
            <p>
              Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque
              laudantium, totam rem aperiam, eaque ipsa quae ab illo inventore veritatis et quasi
              architecto beatae vitae dicta sunt explicabo.
            </p>
          </div>
        </template>
      </SAStepper>
    </BackgroundContainer>
    <CodeOutputSection
      :code="code"
      @click="copyCode" />
  </Fluid>
  <Toast position="top-left" />
</template>

<!-- Add "scoped" attribute to limit CSS to this component only -->
<style scoped>
.custom-width {
  width: fit-content;
  padding: 0.5rem;
  gap: 1rem;
}
</style>
