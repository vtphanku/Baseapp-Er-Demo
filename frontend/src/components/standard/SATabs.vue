// For creating views that contain tabs. // * @version 2.3.1_802_f1ed596_2025-12-09_13:03:15
<script>
import Tabs from 'primevue/tabs';

/*
Usage:

<SATabs
	:hasWhiteBackground="false"
	:value="0"
	:tabId="enterIDHere"
	:scrollable="true"
	:show-navigators="showNavigators"
	@update:value="youCanEnterAFunctionHereIfDesired">
	<TabList>
      <Tab value="0">Header I</Tab>
      <Tab value="1">Header II</Tab>
      <Tab value="2">Header III</Tab>
    </TabList>
    <TabPanels>
      <TabPanel value="0">
        <p>
          rem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has
          been the industry's standard dummy text ever since the 1500s, when an unknown printer took
          a galley of type and scrambled it to make a type specimen book. It has survived not only
          five centuries, but also the leap into electronic typesetting, remaining essentially
          unchanged. It was popularised in the 1960s with the release of Letraset sheets containing
          Lorem Ipsum passages, and more recently with desktop publishing software like Aldus
          PageMaker including versions of Lorem Ipsum
        </p>
      </TabPanel>
      <TabPanel value="1" header="About">
        <p>
          Nam eget dui finibus, tristique quam a, dictum odio. Vivamus nec interdum dolor. Proin
          vitae dolor mollis urna accumsan molestie sed vitae erat. Nunc ac lectus dui. Integer
          elementum rhoncus varius. Mauris magna metus, tincidunt ac viverra id, mattis at elit.
          Nulla pretium eu mi a porta. Aenean molestie tortor a lorem blandit aliquet. Vestibulum
          non ante eget sem pulvinar porttitor. Pellentesque a tortor gravida nibh maximus egestas.
          Maecenas egestas eros at nisi viverra, at posuere sem mattis. In hac habitasse platea
          dictumst. Aliquam finibus erat ligula, nec vehicula arcu mollis id. Suspendisse quam
          lorem, molestie et justo eu, elementum tempus ex.
        </p>
      </TabPanel>
      <TabPanel value="2" header="Profile">
        <p>
          Integer ut finibus tellus. Donec lobortis dignissim velit non pretium. Phasellus sit amet
          blandit sem. Cras et tellus in justo efficitur fringilla nec sit amet ex. Aenean tempus
          neque tellus, nec suscipit sapien maximus ac. Morbi congue eros ut feugiat aliquet.
          Quisque quis porttitor metus, quis interdum arcu. Donec eget mauris rhoncus ligula blandit
          vestibulum ac eget felis. Vivamus efficitur eget sem vitae pellentesque. Ut eu odio
          tortor. Vivamus eu varius purus. Aenean vitae sapien tristique, maximus libero in,
          placerat elit. Integer eu semper mi, sed maximus augue.
        </p>
      </TabPanel>
    </TabPanels>
</SATabs>
*/

export default {
  // Name of the component.
  name: 'SATabs',

  /** Setup **/
  setup() {},

  /** Created **/
  created() {
    if (this.value) this.theValue = this.value;
  },

  /** Mounted **/
  mounted() {},

  /** Data **/
  data() {
    return {
      theValue: ''
    };
  },

  /* Props */
  props: {
    hasWhiteBackground: {type: Boolean, default: false},
    tabId: {type: String, default: ''},
    /**
     * The following props come directly from the Tabs component in PrimeVue.
     */
    value: {type: [null, String], default: null},
    scrollable: {type: Boolean, default: true},
    lazy: {type: Boolean, default: false},
    showNavigators: {type: Boolean, default: true},
    tabindex: {type: Number, default: 0},
    selectOnFocus: {type: Boolean, default: false},
    dt: {type: [String, Object], default: null}, // Scoped CSS variables
    pt: {type: [null, Object], default: null},
    ptOptions: {type: [null, Object], default: null},
    unstyled: {type: Boolean, default: false} // Whether to apply default styles
  },

  /* Emits */
  emits: [],

  /* Directives */
  directives: {},

  /* Components */
  components: {
    Tabs
  },

  /* Methods */
  methods: {
    /**
     * Returns the classes for the component based on the props.
     * @returns {string} The classes to be applied to the component.
     */
    getClasses() {
      let classes = [];
      if (this.hasWhiteBackground) {
        classes.push('tabs_on_white_background');
      } else {
        classes.push('tabs_on_dark_background');
      }
      return classes.join(' ');
    }
  },

  /** Watch **/
  watch: {
    /**
     * Watches for updates to the value prop.
     * @param newValue The new value.
     */
    value(newValue) {
      this.theValue = newValue;
    }
  }
};
</script>

<template>
  <Tabs
    v-model:value="theValue"
    :scrollable="scrollable"
    :lazy="lazy"
    :show-navigators="showNavigators"
    :tabindex="tabindex"
    :select-on-focus="selectOnFocus"
    :dt="dt"
    :pt="pt"
    :ptOptions="ptOptions"
    :unstyled="unstyled"
    :class="getClasses()"
    :id="tabId"
    @update:value="this.$emit('value')">
    <slot></slot>
  </Tabs>
</template>

<style scoped>
/*noinspection CssUnusedSymbol*/
.tabs_on_white_background {
  background-color: var(--card-bg);
}
/*noinspection CssUnusedSymbol*/
.tabs_on_dark_background {
  background-color: var(--card-bg);
}
/*noinspection CssUnusedSymbol*/
:deep(.p-tablist-tab-list) {
  border-bottom: 1px solid #3f4b5b !important;
}
/*noinspection CssUnusedSymbol*/
:deep(.p-tab) {
  border: none;
}
/*noinspection CssUnusedSymbol*/
:deep(.p-tab-active) {
  border-bottom: 1px solid #fff;
}
</style>
