// Main JS file for the front end.
// @version 1.7.1_229_c0bd96a_2024-12-05_14:21:32

import Introduction from '@/composables/Introduction'
import { createApp } from 'vue'
import PrimeVue from 'primevue/config'
import { AppState } from '@/state/AppState'
import App from './App.vue'
import router from './router'
import ConfirmationService from 'primevue/confirmationservice'
import ToastService from 'primevue/toastservice'
import AppNavigation from '@/views/system/AppNavigation.vue'
import CurrentUserService from '@/services/CurrentUserService.js'
import Material from '@primevue/themes/material'
import "@/assets/main.css";

// Main application..
const MainApp = createApp(App)

MainApp.use(PrimeVue, {
    theme: {
        preset: Material,
        options: {
            prefix: 'p',
            darkModeSelector: 'system',
            cssLayer: true,
        }
    },
});
MainApp.use(router)
MainApp.use(ConfirmationService)
MainApp.use(ToastService)

// Navigation application.
const NavApp = createApp(AppNavigation)
NavApp.use(router)

// Method for officially launching Vue on the front end.
const initializeApp = () => {
  console.log('Initializing the application.')
  MainApp.mount('#app')
  NavApp.mount('#vt_main_nav')
}

// Setting up the current user service.
const currentUserService = new CurrentUserService()

// Fetching the current user from the API.
// Need to ensure that the current user is returned from the server until
currentUserService
  .readCurrentUser()
  .then((response) => {
    // Checking for a csrf token returned from the server.
    if (response.headers['x-csrf-token']) {
      AppState.csrf.set(response.headers['x-csrf-token'])
    } else {
      console.warn('CSRF was not provided from server.')
    }

    // Setting the current user in the application state.
    AppState.currentUser.set(response.data)

    // Initializing the front end.
    initializeApp()
  })
  .catch((error) => {
    console.error(error)
    // The server threw an error while attempting to fetch the current user of the application.
    router.push('/serverError').then(initializeApp)
  })

new Introduction()
