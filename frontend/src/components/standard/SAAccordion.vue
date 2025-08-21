// Provides an Accordion. // * @version 2.3.1_631_84280f4_2025-08-21_12:31:27
<script>
import { getUID } from '@/composables/CI4Converters.js'
import Accordion from 'primevue/accordion'
import AccordionPanel from 'primevue/accordionpanel'
import AccordionHeader from 'primevue/accordionheader'
import AccordionContent from 'primevue/accordioncontent'

/*
Usage:
import SAAccordion from '@/components/standard/SAAccordion.vue'

// If content has HTML, set hasHTML property of the panel to true.
<SAAccordion
 	:panels="[
 		{ header: 'Home Panel',  hasHTML: true, content: `<p>SAAccordion component!</p>`, value: '0' },
 		{ header: 'About Panel',  hasHTML: true, content: `<p>About content.</p>`, value: '1' },
 		{ header: 'Contact Panel',  hasHTML: true, content: `<p>Contact content.</p>`, value: '2' }
 	]"
 	:hasWhiteBackground="false" />
*/

export default {
  // Name of the component.
  name: 'SAAccordion',

  /** Setup **/
  setup() {},

  /** Created **/
  created() {
  },

  /** Mounted **/
  mounted() {},

  /** Data **/
  data() {
    return {
    }
  },

  /* Props */
  props: {
    /**
     * The following props are used in the component.
     */
    panels: { type: Array, default: () => [] }, // Array of objects containing the header and content for each panel.
    hasWhiteBackground: { type: Boolean, default: false },
    /**
     * The following props come directly from the Accordion component in PrimeVue.
     */
    value: { type: [String, Number, Array, null], default: null }, // Value of the active panel or an array of values in multiple mode.
    multiple: { type: Boolean, default: false }, // When enabled, multiple tabs can be activated at the same time.
    activeIndex: { type: [Number, Array, null], default: null }, // Index of the active tab or an array of indexes in multiple mode.
    lazy: { type: Boolean, default: false }, // When enabled, hidden tabs are not rendered at all.
    expandIcon: { type: String, default: null }, // Icon of a collapsed tab.
    collapseIcon: { type: String, default: null }, // Icon of an expanded tab.
    tabindex: { type: Number, default: 0 }, // Index of the element in tabbing order.
    selectOnFocus: { type: Boolean, default: false }, // When enabled, the focused tab is activated.
    dt: { type: null, default: null }, // Generates scoped CSS variables using design tokens for the component.
    pt: { type: Object, default: null }, // Used to pass attributes to DOM elements inside the component.
    ptOptions: { type: null, default: null }, // Used to configure passthrough(pt) options of the component.
    unstyled: { type: Boolean, default: false } // When enabled, it removes component-related styles in the core.
  },

  /* Emits */
  emits: [],

  /* Directives */
  directives: {},

  /* Components */
  components: {
    Accordion,
    AccordionPanel,
    AccordionHeader,
    AccordionContent
  },

  /* Methods */
  methods: {
    getUID,
    /**
     * Returns the classes for the button.
     * @returns {string}
     */
    getClasses() {
      let classes = ''
      // We use dark class regardless of the hasWhiteBackground prop
      classes += 'dark'
      return classes
    },
  },

  /** Watch **/
  watch: {
  }
}
</script>

<template>
  <Accordion :class="getClasses()">
    <AccordionPanel v-for="(panel, index) in panels" :key="index" :value="panel.value ? panel.value : getUID()">
      <AccordionHeader>
        {{ panel.header }}
      </AccordionHeader>
      <AccordionContent v-if="!panel.hasHTML">
        {{ panel.content }}
      </AccordionContent>
      <AccordionContent v-if="panel.hasHTML" >
        <div v-html="panel.content"></div>
      </AccordionContent>
    </AccordionPanel>
  </Accordion>
</template>

<style scoped>
</style>
