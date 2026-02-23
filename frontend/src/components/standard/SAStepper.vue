// Provides a Stepper component. // * @version 2.4.0_861_23b1e7b_2026-02-23_15:00:54
<script>
import Stepper from 'primevue/stepper';
import StepList from 'primevue/steplist';
import StepPanels from 'primevue/steppanels';
import Step from 'primevue/step';
import StepPanel from 'primevue/steppanel';

/*
Usage:

<SAStepper
  :steps="[
    { value: '1', label: 'Step One' },
    { value: '2', label: 'Step Two' },
    { value: '3', label: 'Step Three' }
  ]"
  :activeStep="currentStep"
  :linear="true"
  :hasWhiteBackground="false"
  @update:activeStep="currentStep = $event"
>
  <template #step-1>
    <p>Content for Step One</p>
  </template>
  <template #step-2>
    <p>Content for Step Two</p>
  </template>
  <template #step-3>
    <p>Content for Step Three</p>
  </template>
</SAStepper>
*/

export default {
  // Name of the component.
  name: 'SAStepper',

  /** Setup **/
  setup() {},

  /** Created **/
  created() {
    if (this.activeStep !== undefined) {
      this.theActiveStep = this.activeStep;
    } else if (this.steps && this.steps.length > 0) {
      this.theActiveStep = this.steps[0].value;
    }
  },

  /** Mounted **/
  mounted() {},

  /** Data **/
  data() {
    return {
      theActiveStep: '1'
    };
  },

  /* Props */
  props: {
    /**
     * Array of step objects. Each step requires a `value` (string) and `label` (string).
     * Optionally include `disabled` (boolean).
     * Example: [{ value: '1', label: 'Step One', disabled: false }]
     */
    steps: {
      type: Array,
      default: () => []
    },
    /**
     * The currently active step value.
     */
    activeStep: {
      type: String,
      default: null
    },
    /**
     * When true, steps must be completed in order.
     */
    linear: {
      type: Boolean,
      default: false
    },
    /**
     * Applies white or dark background styling.
     */
    hasWhiteBackground: {
      type: Boolean,
      default: false
    },
    /**
     * Choose primary or secondary color scheme for the stepper. Primary is the default.
      * Options: 'primary', 'secondary'
     */
    colorScheme: {
      type: String,
      default: 'primary',
      validator: value => ['primary', 'secondary'].includes(value)
    },
    /**
     * Pass-through options for PrimeVue Stepper.
     */
    pt: {
      type: [null, Object],
      default: null
    },
    /**
     * Pass-through options configuration.
     */
    ptOptions: {
      type: [null, Object],
      default: null
    },
    /**
     * Removes component styling when true.
     */
    unstyled: {
      type: Boolean,
      default: false
    }
  },

  /* Emits */
  emits: ['update:active-step'],

  /* Computed */
  computed: {
    /**
     * Computes the pass-through options for the Stepper component.
     * @returns {Object}
     */
    computedPt() {
      return {
        ...this.pt,
        root: {
          ...this.pt?.root,
          class: [this.getStepperClasses(), this.pt?.root?.class]
        }
      };
    }
  },

  /* Directives */
  directives: {},

  /* Components */
  components: {
    Stepper,
    StepList,
    StepPanels,
    Step,
    StepPanel
  },

  /* Methods */
  methods: {
    /**
     * Returns the classes for the Stepper wrapper.
     * @returns {string}
     */
    getStepperClasses() {
      let classes = 'sa-stepper';
      if (!this.hasWhiteBackground) {
        classes += ' dark';
      }
      if (this.colorScheme) {
        classes += ` ${this.colorScheme}`;
      }
      return classes;
    },
    /**
     * Handles the step change event and emits the new active step.
     * @param {string} newStep The new step value.
     */
    onStepChange(newStep) {
      this.theActiveStep = newStep;
      this.$emit('update:active-step', newStep);
    }
  },

  /** Watch **/
  watch: {
    /**
     * Watches for updates to the activeStep prop.
     * @param {string} newValue The new step value.
     */
    activeStep(newValue) {
      this.theActiveStep = newValue;
    }
  }
};
</script>

<template>
  <Stepper
    :value="theActiveStep"
    :linear="linear"
    :pt="computedPt"
    :ptOptions="ptOptions"
    :unstyled="unstyled"
    @update:value="onStepChange">
    <StepList>
      <Step
        v-for="step in steps"
        :key="step.value"
        :value="step.value"
        :disabled="step.disabled ?? false">
        {{ step.label }}
      </Step>
    </StepList>
    <StepPanels>
      <StepPanel
        v-for="step in steps"
        :key="step.value"
        :value="step.value">
        <slot :name="`step-${step.value}`" />
      </StepPanel>
    </StepPanels>
  </Stepper>
</template>

<style scoped></style>
