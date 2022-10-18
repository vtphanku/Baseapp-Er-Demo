/**
* Provides an example of how to handle forms within Vue.
* @author Joseph Pahl - phanku@vt.edu
* @version 1.0.1_092_3bf93c5_2022-10-18_12:27:54
*/

<template>
  <section class="container-fluid">
    <div class="row">
      <div class="col-12">
        <h2>Steps</h2>
      </div>
    </div>
    <div class="row">
      <div class="col-12">
        <Card>
          <template #content>
            <Steps id="stepMenu" :model="items"></Steps>
          </template>
        </Card>
      </div>
    </div>
    <div class="row">
      <div class="col-12">
        <h3>Displaying Comp</h3>
        <router-view v-slot="{Component}" @nextPage="nextPage" @previousPage="previousPage">
          <keep-alive>
            <component :is="Component"></component>
          </keep-alive>
        </router-view>
      </div>
    </div>


  </section>
</template>

<script>

const StepOne = () => Promise.resolve(import('./StepOne'));
const StepTwo = () => Promise.resolve(import('./StepTwo'));
const StepThree = () => Promise.resolve(import('./StepThree'));
const StepsExample = () => Promise.resolve(import('./StepsExample'));

// @see https://www.primefaces.org/primevue/tooltip
import PageTitleManager from "@/composables/PageTitleManager";
import Steps from "primevue/steps";
import Card from "primevue/card";


export default {
  // Name of the component.
  name: 'StepsExample',

  // Registering the other components used in this component.
  components: {
    Steps,
    Card
  },

  /*
   * Registers any Vue directives needed.
   */
  directives: {},

  setup() {
  },

  async created() {

    this.$router.addRoute({
      path: '/StepsExample/:step?',
      name: 'StepsExample',
      component: StepsExample,
      children: [
        {
          path: '',
          name: 'StepOne',
          component: StepOne,
        },
        {
          path: 'StepTwo',
          name: 'StepTwo',
          component: StepTwo
        },
        {
          path: 'StepThree',
          name: 'StepThree',
          component: StepThree
        },

      ]
    });

    this.pageTitleManager = new PageTitleManager(this.pageTitle);
    this.$router.replace(this.$router.currentRoute.value.fullPath);
  },

  // Mounting actions.
  mounted() {
    this.activateStep(this.$route.params.step);
  },

  // Setting up data points for this component.
  data() {
    return {
      pageTitle: "Steps Example",
      // Determines if the loading overlay is showing.
      isLoading: false,
      currentStep: 0,
      items: [
        {
          key: StepOne,
          label: "Step One",
          to: {name: 'StepOne'},
          class: 'router-link-active router-link-active-exact',
        },
        {
          key: StepTwo,
          label: "Step Two",
          to: {name: 'StepTwo'},
          class: '',
        },
        {
          key: StepThree,
          label: "Step Three",
          to: {name: 'StepThree'},
          class: '',
        },
      ],

    };
  },

  /**
   * Handles the event of switching to another unit while this component is already active.
   * @param to The to route.
   * @returns {Promise<void>}
   */
  async beforeRouteUpdate(to) {
    this.activateStep(to.name);
  },

  computed: {
    maxStep() {
      return this.items.length;
    },
  },

  // Methods available in this component.
  methods: {

    activateStep(stepName) {
      let index = 0;
      this.items.forEach((item) => {
        item.class = '';
        if (item.to.name === stepName) {
          this.currentStep = index;
          item.class = 'router-link-active router-link-active-exact';
        }
        index++;
      });

      if (stepName.length === 0) {
        this.currentStep = 0;
        this.items[0].class = 'router-link-active router-link-active-exact';
      }
    },

    nextPage() {
      console.log(this.items);
      if (this.currentStep >= this.maxStep) {
        console.log("Nothing to display.");
        return;
      }

      this.$router.push(this.items[++this.currentStep].to);
    },

    previousPage() {
      if (this.currentStep === 0) {
        console.log("Nothing to display.");
        return;
      }

      this.$router.push(this.items[--this.currentStep].to);
    }
  },
  emits: {},
  watch: {
    items(n, o) {
      console.log(n);
      console.log(o);
    },
  }
}
</script>

<style lang="scss">

@import "../assets/scss/hr";

h1 {
  @extend %hr_bottom_1_black;
  margin-bottom: 10px;
}

#stepMenu .p-disabled {
  opacity: 1;
}

#stepMenu .p-menuitem-link .p-steps-number {
  background: #2a323d;
}

#stepMenu .router-link-active.router-link-active-exact .p-menuitem-link .p-steps-number {
  background: #861f41;
  color: #fff;
  font-weight: bold;
  border: 1px solid #fff;
}

#stepMenu .router-link-active.router-link-active-exact .p-menuitem-link .p-steps-title {
  color: #fff;
  font-weight: bold;
}

</style>
