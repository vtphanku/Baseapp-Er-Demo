/**
* Provides an example of how to handle forms within Vue.
* @author Joseph Pahl - phanku@vt.edu
* @version 1.2.0_129_677bb24_2023-02-13_13:12:17
*/

<template>
  <section class="container-fluid">
    <div class="row">
      <div class="col-12">
        <h2>WYSIWYG</h2>
      </div>
    </div>
    <div class="row">
      <div class="col-12">
        <h3>Default WYSIWYG</h3>
        <Editor v-model="editorContentDefault" editorStyle="height: 320px"/>
      </div>
    </div>
    <div class="row">
      <div class="col-12">
        <h4>Captured content</h4>
        <textarea v-model="editorContentDefault" class="max-width"></textarea>
      </div>
    </div>
    <div class="row">
      <div class="col-12">
        <h3>Custom toolbar</h3>
        <Editor v-model="editorContentCustom" editorStyle="height: 320px">
          <template v-slot:toolbar>
            <span class="ql-formats">
                <select class="ql-size">
                  <option value="small"></option>
                  <!-- Note a missing, thus falsy value, is used to reset to default -->
                  <option selected></option>
                  <option value="large"></option>
                  <option value="huge"></option>
                </select>
            </span>
            <span class="ql-formats">
              <button class="ql-bold" v-tooltip.bottom="'Bold'"></button>
              <button class="ql-italic" v-tooltip.bottom="'Italic'"></button>
              <button class="ql-underline" v-tooltip.bottom="'Underline'"></button>
            </span>
            <span class="ql-formats">
              <button class="ql-list" v-tooltip.bottom="'Ordered List'" value="ordered"></button>
              <button class="ql-list" v-tooltip.bottom="'Unordered List'" value="bullet"></button>
            </span>
            <span class="ql-formats">
              <select class="ql-align" v-tooltip.bottom="'Justify'" style="padding: 0 3px; height: 32px; width: 32px; margin-top: -4px;">
                  <option defaultValue></option>
                  <option value="center"></option>
                  <option value="right"></option>
                  <option value="justify"></option>
              </select>
            </span>
            <span class="ql-formats">
                <button class="ql-link" type="button"></button>
            </span>
          </template>
        </Editor>
      </div>
    </div>
    <div class="row">
      <div class="col-12">
        <h4>Captured content</h4>
        <textarea v-model="editorContentCustom" class="max-width"></textarea>
      </div>
    </div>
  </section>
</template>

<script>
// Note: The Primevue editor uses Quill as the WYSIWYG.
// @see https://quilljs.com/docs/quickstart/
import Editor from 'primevue/editor';
// @see https://www.primefaces.org/primevue/tooltip
import Tooltip from 'primevue/tooltip';
import PageTitleManager from "@/composables/PageTitleManager";

export default {
  // Name of the component.
  name: 'WysiwygExample',
  // Registering the other components used in this component.
  components: {
    Editor,
  },
  /*
   * Registers any Vue directives needed.
   */
  directives: {
    'tooltip': Tooltip,
  },
  // Setting up data points for this component.
  data() {
    return {
      pageTitle: "WYSIWYG",
      editorContentDefault: '',
      editorContentCustom: '',
      // Determines if the loading overlay is showing.
      isLoading: false,
    };
  },
  setup() {
  },
  created() {
    this.pageTitleManager = new PageTitleManager(this.pageTitle);
  },
  // Methods available in this component.
  methods: {},
  // Mounting actions.
  mounted() {
  }
}
</script>

<!-- Add "scoped" attribute to limit CSS to this component only -->
<style lang="scss" scoped>

@import "../assets/scss/hr";

h1 {
  @extend %hr_bottom_1_black;
  margin-bottom: 10px;
}

.max-width {
  width: 100%;
  height: 300px;
}
</style>
