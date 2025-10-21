<script>
/**
 * Usage: This component's purpose is to be a wrapper around router-link specifically
 * for use in the AppNavigation component.
 *
 * <AppNavigationRouterLink
 *  :closeNavigation="someFunctionHere"
 *  :title="someTitleHere"
 *  :to="hrefPathHere"
 *  :isSingleItemEntry="trueOrFalseHere" />
 */
export default {
  // Name of the component.
  name: 'AppNavigationRouterLink',
  props: {
    closeNavigation: {type: Function, required: true},
    title: {type: String, required: true},
    to: {type: String, required: true},
    isSingleItemEntry: {type: Boolean, default: false}
  }
};
</script>

<template>
  <template v-if="isSingleItemEntry">
    <li class="nav-item">
      <div class="link-wrapper">
        <router-link
          :to="to"
          v-on:click="closeNavigation">
          {{ title }}
        </router-link>
      </div>
    </li>
  </template>
  <template v-else>
    <li class="nav-item">
      <router-link
        :to="to"
        v-on:click="closeNavigation">
        {{ title }}
      </router-link>
    </li>
  </template>
</template>

<style scoped></style>
