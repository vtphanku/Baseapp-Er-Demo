// Provides a Card component. // * @version 2.3.1_631_84280f4_2025-08-21_12:31:27
<script>
import Card from 'primevue/card'

/*
Usage:

<SACard
	style="width: 25rem;"
	id="enter_card_id_here_if_needed" >
	<template #header>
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
  </template>
</SACard>
*/

export default {
  // Name of the component.
  name: 'SACard',

  /** Setup **/
  setup() {},

  /** Created **/
  created() {},

  /** Mounted **/
  mounted() {},

  /** Data **/
  data() {
    return {}
  },

  /* Props */
  props: {
    /**
     * The props below are used for error messages and labels mainly
     * but also for styling outlines and float labels on both white
     * and dark background.
     */
    id: { type: String, default: '' },
    customClass: { type: String, default: '' }, // Custom CSS class for the component.
    customStyle: { type: Object, default: () => ({}) }, // Custom inline styles for the component.
    /**
     * The following props come directly from the DatePicker component in PrimeVue.
     */
    dt: { type: null, default: null }, // DateTime configuration for the component.
    pt: { type: null, default: null }, // Pass-through attributes for DOM elements.
    ptOptions: { type: null, default: null }, // Configuration for pass-through options.
    unstyled: { type: Boolean, default: false }, // Removes component-related styles.
    /**
     * Accessibility props.
     */
    role: { type: String, default: '' } // ARIA role for the component.
  },

  /* Emits */
  emits: [],

  /* Directives */
  directives: {},

  /* Components */
  components: {
    Card
  },

  /* Methods */
  methods: {},

  /** Watch **/
  watch: {}
}
</script>

<template>
  <Card
    :dt="dt"
    :pt="pt"
    :id="id"
    :pt-options="ptOptions"
    :unstyled="unstyled"
    v-bind="role ? { role } : {}"
    :class="customClass"
    :style="customStyle"
  >
    <template #header>
      <slot name="header" />
    </template>
    <template #title>
      <slot name="title" />
    </template>
    <template #subtitle>
      <slot name="subtitle" />
    </template>
    <template #content>
      <slot name="content" />
    </template>
    <template #footer>
      <slot name="footer" />
    </template>
  </Card>
</template>

<style scoped></style>
