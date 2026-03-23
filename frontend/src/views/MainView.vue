// Provides the home/landing view for the HR ER Case Tracker.
// @version 2.4.0_875_ea79e3f_2026-03-23_13:38:58

<script>
import Fluid from 'primevue/fluid';
import PageTitleManager from '@/composables/PageTitleManager.js';
import {AppState} from '@/state/AppState';

export default {
  name: 'MainView',

  components: {
    Fluid
  },

  data() {
    return {
      pageTitle: 'HR Employee Relations Case Tracker',
      AppState
    };
  },

  created() {
    this.pageTitleManager = new PageTitleManager(this.pageTitle);
  },

  mounted() {},

  computed: {
    /**
     * Returns the quick-nav cards visible to the current user.
     * @returns {Array}
     */
    quickNavCards() {
      return [
        {
          title: 'ER Cases',
          description: 'View, create, and manage Employee Relations cases.',
          to: '/ERCases',
          icon: 'pi pi-briefcase'
        },
        {
          title: 'Manage Users',
          description: 'Manage application user accounts and access.',
          to: '/ManageUsers',
          icon: 'pi pi-users',
          permission: 'admin.users.manage'
        },
        {
          title: 'Manage User Groups',
          description: 'Configure user groups and their permissions.',
          to: '/ManageUserGroups',
          icon: 'pi pi-sitemap',
          permission: 'admin.users.manage'
        }
      ].filter(card => !card.permission || this.AppState.currentUser.hasPermission(card.permission));
    }
  },

  methods: {}
};
</script>

<template>
  <Fluid>
    <div class="row mb-4">
      <div class="col-12">
        <h1>{{ pageTitle }}</h1>
        <p class="lead">Welcome. Use the navigation menu or the links below to get started.</p>
      </div>
    </div>

    <div class="row g-3">
      <div
        v-for="card in quickNavCards"
        :key="card.title"
        class="col-12 col-md-6 col-lg-4">
        <router-link :to="card.to" class="text-decoration-none">
          <div class="nav-card card h-100">
            <div class="card-body d-flex flex-column align-items-start gap-2 p-4">
              <i :class="card.icon" style="font-size: 2rem;"></i>
              <h5 class="card-title mb-1">{{ card.title }}</h5>
              <p class="card-text mb-0">{{ card.description }}</p>
            </div>
          </div>
        </router-link>
      </div>
    </div>
  </Fluid>
</template>

<!-- Add "scoped" attribute to limit CSS to this component only -->
<style scoped>
.nav-card {
  cursor: pointer;
  transition: box-shadow 0.2s ease;
}
.nav-card:hover {
  box-shadow: 0 4px 16px rgba(0, 0, 0, 0.2);
}
</style>
