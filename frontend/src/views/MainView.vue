// Provides the main view for the application. // @version 2.4.0_857_f2ce55a_2026-02-05_12:53:25
<script>
import Fluid from 'primevue/fluid';
import UserGuide from '@/components/standard/UserGuide.vue';
import PageTitleManager from '@/composables/PageTitleManager.js';

export default {
  name: 'MainView',

  components: {
    UserGuide,
    Fluid
  },

  data() {
    return {
      pageTitle: 'Home'
    };
  },
  created() {
    this.pageTitleManager = new PageTitleManager(this.pageTitle);
  },
  mounted() {},
  /* Computed properties for this component. */
  computed: {
    /**
     * Returns the user guide title for the Home page.
     * @returns {string} The user guide title.
     */
    userGuideTitle() {
      return `<i class="pi pi-info-circle mr-2"></i>View the <em style="font-weight: bold">Home</em> page user guide.`;
    },
    /**
     * Returns the user guide content for the Home page.
     * @returns {string} The user guide message.
     */
    userGuideContent() {
      return `
        This is the home page for this application. Please click on the links in the navigation menu to explore
        different features and sections of the application.
      `;
    }
  }
};
</script>
<template>
  <Fluid>
    <div class="row">
      <div class="col-12">
        <h1>{{ pageTitle }}</h1>
      </div>
    </div>
    <UserGuide
      fieldID="home_page_user_guide"
      :display="userGuideTitle"
      :content="userGuideContent" />
    <div class="row mt-4">
      <div class="col-12">
        <h2>Welcome to CIDSAF 2.0.0</h2>
      </div>
    </div>
    <div class="row">
      <div class="col-12">
        <p>
          This project contains the base framework that should be used within SAIT development.
          <br />
          This project contains examples for both SPA and NON-SPA examples.
        </p>
      </div>
    </div>
  </Fluid>
</template>

<!-- Add "scoped" attribute to limit CSS to this component only -->
<style scoped></style>
