import { beforeEach } from 'vitest'
import { createRouter, createWebHistory } from 'vue-router'

createRouter({
  history: createWebHistory(),
  routes: [
    { path: '/manageusergroups', component: { template: '<div />' } },
    { path: '/fontawesome', component: { template: '<div />' } },
    { path: '/fullcalendar', component: { template: '<div />' } },
    { path: '/applicationconfigurations', component: { template: '<div />' } },
    { path: '/SAAccordion', component: { template: '<div />' } },
    { path: '/SAAutocomplete', component: { template: '<div />' } },
    { path: '/SAButton', component: { template: '<div />' } },
    // ...add more as needed
  ]
})
// This file sets up the DOM for tests that require #site_name

beforeEach(async () => {
  let siteName = document.querySelector('#site_name')
  if (!siteName) {
    siteName = document.createElement('div')
    siteName.id = 'home'
    siteName.title = 'Home'
    document.body.appendChild(siteName)
  }
})
