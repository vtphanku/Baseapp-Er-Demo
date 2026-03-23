// Provides the navigation component // @version 2.4.0_875_ea79e3f_2026-03-23_13:38:58

<script>
import {AppState} from '@/state/AppState';
import AppNavigationRouterLink from '@/components/standard/AppNavigationRouterLink.vue';

export default {
  name: 'AppNavigation',
  components: {AppNavigationRouterLink},
  created() {},
  data() {
    return {
      AppState,
      mainNavigationItems: [
        {label: 'Home', to: '/'},
        {label: 'ER Cases', to: '/ERCases'},
        {label: 'Manage Users', to: '/ManageUsers', permission: 'admin.users.manage'},
        {label: 'Manage User Groups', to: '/ManageUserGroups', permission: 'admin.users.manage'}
      ]
    };
  },
  methods: {
    /**
     * Closes the navigation menu.
     * @returns {void} No return value.
     */
    closeNavigation() {
      window.navToggle();
    },
    /**
     * Checks if the current user has the specified permission.
     * @param permission {string} The permission to check for the current user.
     * @returns {boolean|*} True if the user has the specified permission, false otherwise.
     */
    hasPermission(permission) {
      return this.AppState.currentUser.hasPermission(permission);
    }
  }
};
</script>
<template>
  <!-- Navigation items for the HR ER Case Tracker -->
  <template
    v-for="item in mainNavigationItems"
    :key="item.label">
    <AppNavigationRouterLink
      v-if="!item.permission || hasPermission(item.permission)"
      :closeNavigation="closeNavigation"
      :title="item.label"
      :to="item.to"
      :isSingleItemEntry="true" />
  </template>
</template>

<!-- Add "scoped" attribute to limit CSS to this component only -->
<style></style>
