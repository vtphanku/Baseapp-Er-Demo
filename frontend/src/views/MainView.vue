// Provides the main view for the application. // @version 2.4.0_821_6e6a944_2025-12-22_11:01:00
<script>
import Fluid from 'primevue/fluid';
import PageTitle from '@/components/PageTitle.vue';
import UserGuide from '@/components/standard/UserGuide.vue';

export default {
  name: 'MainView',

  components: {
    UserGuide,
    PageTitle,
    Fluid
  },

  data() {
    return {
      pageTitle: 'Home'
    };
  },
  created() {},
  mounted() {},
  /* Computed properties for this component. */
  computed: {
    /**
     * Returns the user guide message for the Home page.
     * @returns {string} The user guide message.
     */
    message() {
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
    <PageTitle :pageTitle="pageTitle" />
    <UserGuide
      fieldID="home_page_user_guide"
      :messageHTMLOrSting="message"
      size="small"
      :hasHTML="false" />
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
