// Provides the Tabs View. // @version 2.2.2_540_a025842_2025-06-30_12:26:44

<script>
import PageTitleManager from '@/composables/PageTitleManager'
import Fluid from 'primevue/fluid'
import Toast from 'primevue/toast'
import { toastError } from '@/composables/ToastHandlers.js'
import SATextarea from '@/components/standard/SATextarea.vue'
import SATabs from '@/components/standard/SATabs.vue'
import TabList from 'primevue/tablist'
import Tab from 'primevue/tab'
import TabPanels from 'primevue/tabpanels'
import TabPanel from 'primevue/tabpanel'
import SACheckbox from '@/components/standard/SACheckbox.vue'

export default {
  // Name of the component.
  name: 'SATabsView',

  /** Setup **/
  setup() {
    // Informing Vue that vuelidate is going to be used.
    return {}
  },

  /** Created **/
  created() {
    this.pageTitleManager = new PageTitleManager(this.pageTitle)
    this.toastError = toastError.bind(this)
  },

  /** Mounted **/
  async mounted() {},

  /** Data **/
  data() {
    return {
      pageTitle: 'Tabs component',
      code: '',
      id: 'tabs_',
      selectedOnWhiteBackground: false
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
    SACheckbox,
    SATabs,
    SATextarea,
    Toast,
    Fluid,
    TabList,
    Tab,
    TabPanels,
    TabPanel
  },

  /* Methods */
  methods: {
    /** @inheritDoc **/
    toastError,
    /**
     * Generates the code for the button component to display in the textarea.
     * @param {boolean} onWhiteBackground - Whether to generate code for white background tabs.
     * @returns {void}
     */
    buildCode(onWhiteBackground) {
      let codeString = `<SATabs `
      codeString += `\n\t:hasWhiteBackground="${onWhiteBackground}"`
      codeString += `\n\t:modelValue="0"`
      codeString += `\n\t:scrollable="true"`
      codeString += `\n\t:lazy="lazy"`
      codeString += `\n\t:show-navigators="showNavigators"`
      codeString += `\n\t:tabindex="tabindex"`
      codeString += `\n\t:select-on-focus="selectOnFocus"`
      codeString += `\n\t:dt="dt"`
      codeString += `\n\t:pt="pt"`
      codeString += `\n\t:pt-options="ptOptions"`
      codeString += `\n\t:unstyled="unstyled"`
      codeString += `\n\t@update:value="this.$emit('value')">`
      codeString += `\n\t<TabList>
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
    </TabPanels>`
      codeString += `\n</SATabs>`
      this.code = codeString
    },
    /**
     * Handles the click event for the copy button.
     * @param {boolean} onWhiteBackground - Whether to generate code for white background tabs.
     * @returns {void}
     */
    handleCopyToClipboard(onWhiteBackground = false) {
      this.buildCode(onWhiteBackground)
      navigator.clipboard
        .writeText(this.code)
        .then(() => {
          // console.log('Code copied to clipboard')
        })
        .catch(() => {
          // console.error('Error copying code: ', err)
        })
    },
    /**
     * Copies the code to the clipboard.
     * @returns {void}
     */
    copyCode() {
      if (!this.code) {
        this.toastError(
          `Please click on the clipboard icons to generate code for that type of tabviews.`
        )
        return
      }
      navigator.clipboard
        .writeText(this.code)
        .then(() => {
          // console.log('Code copied to clipboard')
        })
        .catch(() => {
          // console.error('Error copying code: ', err)
        })
    }
  },

  /** Watch **/
  watch: {}
}
</script>

<template>
  <Fluid>
    <div class="row">
      <div class="col-12 mt-2">
        <h2>Tabs component</h2>
      </div>
    </div>
    <div class="row mt-4">
      <div class="col-12">
        <div class="d-flex custom-width">
          <SACheckbox
            :modelValue="selectedOnWhiteBackground"
            label="On White Background?"
            :hasWhiteBackground="true"
            :binary="true"
            fieldID="selectedOnWhiteBackground"
            name="selectedOnWhiteBackground"
            @update:modelValue="selectedOnWhiteBackground = $event"
          />
        </div>
      </div>
    </div>
    <div class="row mt-4">
      <div class="col-12 white-background p-4 position-relative">
        <div class="row mt-4 mb-4">
          <div class="col-12">
            <SATabs :tabId="this.id + '1'" modelValue="0" :hasWhiteBackground="true">
              <TabList>
                <Tab value="0">Header I</Tab>
                <Tab value="1">Header II</Tab>
                <Tab value="2">Header III</Tab>
              </TabList>
              <TabPanels>
                <TabPanel value="0">
                  <p>
                    rem Ipsum is simply dummy text of the printing and typesetting industry. Lorem
                    Ipsum has been the industry's standard dummy text ever since the 1500s, when an
                    unknown printer took a galley of type and scrambled it to make a type specimen
                    book. It has survived not only five centuries, but also the leap into electronic
                    typesetting, remaining essentially unchanged. It was popularised in the 1960s
                    with the release of Letraset sheets containing Lorem Ipsum passages, and more
                    recently with desktop publishing software like Aldus PageMaker including
                    versions of Lorem Ipsum
                  </p>
                </TabPanel>
                <TabPanel value="1" header="About">
                  <p>
                    Nam eget dui finibus, tristique quam a, dictum odio. Vivamus nec interdum dolor.
                    Proin vitae dolor mollis urna accumsan molestie sed vitae erat. Nunc ac lectus
                    dui. Integer elementum rhoncus varius. Mauris magna metus, tincidunt ac viverra
                    id, mattis at elit. Nulla pretium eu mi a porta. Aenean molestie tortor a lorem
                    blandit aliquet. Vestibulum non ante eget sem pulvinar porttitor. Pellentesque a
                    tortor gravida nibh maximus egestas. Maecenas egestas eros at nisi viverra, at
                    posuere sem mattis. In hac habitasse platea dictumst. Aliquam finibus erat
                    ligula, nec vehicula arcu mollis id. Suspendisse quam lorem, molestie et justo
                    eu, elementum tempus ex.
                  </p>
                </TabPanel>
                <TabPanel value="2" header="Profile">
                  <p>
                    Integer ut finibus tellus. Donec lobortis dignissim velit non pretium. Phasellus
                    sit amet blandit sem. Cras et tellus in justo efficitur fringilla nec sit amet
                    ex. Aenean tempus neque tellus, nec suscipit sapien maximus ac. Morbi congue
                    eros ut feugiat aliquet. Quisque quis porttitor metus, quis interdum arcu. Donec
                    eget mauris rhoncus ligula blandit vestibulum ac eget felis. Vivamus efficitur
                    eget sem vitae pellentesque. Ut eu odio tortor. Vivamus eu varius purus. Aenean
                    vitae sapien tristique, maximus libero in, placerat elit. Integer eu semper mi,
                    sed maximus augue.
                  </p>
                </TabPanel>
              </TabPanels>
            </SATabs>
          </div>
        </div>
        <button
          class="copy-icon"
          id="copy-to-clipboard-white-button"
          title="Copy on white background"
          @click="() => handleCopyToClipboard(true)"
        >
          <i class="pi pi-clipboard"></i>
        </button>
      </div>
    </div>
    <div class="row mt-4">
      <div class="col-12 dark-background p-4 position-relative">
        <div class="row mt-4 mb-4">
          <div class="col-12">
            <SATabs :tabId="this.id + '2'" :hasWhiteBackground="false" modelValue="0">
              <TabList>
                <Tab value="0">Header I</Tab>
                <Tab value="1">Header II</Tab>
                <Tab value="2">Header III</Tab>
              </TabList>
              <TabPanels>
                <TabPanel value="0">
                  <p>
                    rem Ipsum is simply dummy text of the printing and typesetting industry. Lorem
                    Ipsum has been the industry's standard dummy text ever since the 1500s, when an
                    unknown printer took a galley of type and scrambled it to make a type specimen
                    book. It has survived not only five centuries, but also the leap into electronic
                    typesetting, remaining essentially unchanged. It was popularised in the 1960s
                    with the release of Letraset sheets containing Lorem Ipsum passages, and more
                    recently with desktop publishing software like Aldus PageMaker including
                    versions of Lorem Ipsum
                  </p>
                </TabPanel>
                <TabPanel value="1" header="About">
                  <p>
                    Nam eget dui finibus, tristique quam a, dictum odio. Vivamus nec interdum dolor.
                    Proin vitae dolor mollis urna accumsan molestie sed vitae erat. Nunc ac lectus
                    dui. Integer elementum rhoncus varius. Mauris magna metus, tincidunt ac viverra
                    id, mattis at elit. Nulla pretium eu mi a porta. Aenean molestie tortor a lorem
                    blandit aliquet. Vestibulum non ante eget sem pulvinar porttitor. Pellentesque a
                    tortor gravida nibh maximus egestas. Maecenas egestas eros at nisi viverra, at
                    posuere sem mattis. In hac habitasse platea dictumst. Aliquam finibus erat
                    ligula, nec vehicula arcu mollis id. Suspendisse quam lorem, molestie et justo
                    eu, elementum tempus ex.
                  </p>
                </TabPanel>
                <TabPanel value="2" header="Profile">
                  <p>
                    Integer ut finibus tellus. Donec lobortis dignissim velit non pretium. Phasellus
                    sit amet blandit sem. Cras et tellus in justo efficitur fringilla nec sit amet
                    ex. Aenean tempus neque tellus, nec suscipit sapien maximus ac. Morbi congue
                    eros ut feugiat aliquet. Quisque quis porttitor metus, quis interdum arcu. Donec
                    eget mauris rhoncus ligula blandit vestibulum ac eget felis. Vivamus efficitur
                    eget sem vitae pellentesque. Ut eu odio tortor. Vivamus eu varius purus. Aenean
                    vitae sapien tristique, maximus libero in, placerat elit. Integer eu semper mi,
                    sed maximus augue.
                  </p>
                </TabPanel>
              </TabPanels>
            </SATabs>
          </div>
        </div>
        <button
          class="copy-icon"
          id="copy-to-clipboard-white-button"
          title="Copy on white background"
          @click="() => handleCopyToClipboard(false)"
        >
          <i class="pi pi-clipboard"></i>
        </button>
      </div>
    </div>
    <div class="row mt-4">
      <div class="col-12">
        <h2>Usage</h2>
      </div>
    </div>
    <div class="row">
      <div class="col-12 pt-4 pb-4">
        <SATextarea
          :model-value="code"
          label="Code Output"
          fieldID="code_output"
          :hasWhiteBackground="true"
        />
      </div>
    </div>
    <div class="row">
      <div class="col">
        <button class="btn btn-secondary" type="button" id="copy-code-button" @click="copyCode">
          Copy Code
        </button>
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

.copy-icon {
  position: absolute;
  top: 0;
  right: 0;
  background: var(--secondary);
  border: none;
  cursor: pointer;
  font-size: 1.2rem;
  color: var(--vt-white);
}
</style>
