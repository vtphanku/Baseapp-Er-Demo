const Vue = require('vue');

import PrimeVue from "primevue/config";
import ConfirmationService from 'primevue/confirmationservice';
import ToastService from "primevue/toastservice";
import router from "@/router";

import App from './App';

const MainApp = Vue.createApp(App);

MainApp.use(router);
MainApp.use(PrimeVue);
MainApp.use(ConfirmationService);
MainApp.use(ToastService);
MainApp.mount('#app');

import AppNavigation from "@/views/AppNavigation";

const NavApp = Vue.createApp(AppNavigation);
NavApp.mount('#vt_main_nav');
