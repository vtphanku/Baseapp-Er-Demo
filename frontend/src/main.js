/**
 * Provides the main entry point for the Vue frontend.
 * @author Joseph Pahl - phanku@vt.edu
 * @version 1.0.1_094_84b1435_2022-10-18_15:34:56
 */

// Loading Vue
const Vue = require('vue');
const VueRouter = require('vue-router');

// Fetching Vue imports that are needed in Vue.
import PrimeVue from "primevue/config";
import ConfirmationService from 'primevue/confirmationservice';
import ToastService from "primevue/toastservice";
import CurrentUserService from "@/services/CurrentUserService";
import { AppState } from '@/state/AppState';

// Importing the main front end application and the navigation for the application.
import App from './App';
import AppNavigation from "@/views/system/AppNavigation";
import 'primevue/resources/primevue.min.css';
import './assets/css/primevue-vt-theme.css';

// Setting up the current user service.
const currentUserService = new CurrentUserService();

// Setting the components, via lazy loading, for the various routes within the front end application.
const MainView = () => Promise.resolve(import('./views/MainView'));
const ManageUsers = () => Promise.resolve(import('./views/ManageUsers'));
const ManageUserGroups = () => Promise.resolve(import('./views/ManageUserGroups'));
const DataTableBasicExample = () => Promise.resolve(import('./views/DataTableBasicExample'));
const DataTableDynamicColumnsExample = () => Promise.resolve(import('./views/DataTableDynamicColumnsExample'));
const FileUploadExample = () => Promise.resolve(import('./views/FileUploadExample'));
const FontAwesome = () => Promise.resolve(import('./views/FontAwesome'));
const NotFound = () => Promise.resolve(import('./views/system/NotFound'));
const ServerError = () => Promise.resolve(import('./views/system/ServerError'));
const WysiwygExample = () => Promise.resolve(import('./views/WysiwygExample'));
const FullCalendarExample = () => Promise.resolve(import('./views/FullCalendarExample'));
const BlankVue = () => Promise.resolve(import('./views/BlankVue'));
const StepsExample = () => Promise.resolve(import('./views/StepsExample'));
const TimelineExample = () => Promise.resolve(import('./views/TimelineExample'));




// Defining the routes to be used for the front end.
const routes = [
    {path: '/', name: 'Home', component: MainView},
    {path: '/ManageUsers', name: 'ManageUsers', component: ManageUsers},
    {path: '/ManageUserGroups', name: 'ManageUserGroups', component: ManageUserGroups},
    {path: '/StepsExample/:step?', name: 'StepsExample', component: StepsExample},
    {path: '/DatatableBasicExample', name: "DatatableBasic", component: DataTableBasicExample},
    {path: '/DatatableDynamicColumnsExample', name: "DataTableDynamic", component: DataTableDynamicColumnsExample},
    {path: "/FileUpload", name: "FileUploadExample", component: FileUploadExample},
    {path: "/BlankVue", name: "BlankVue", component: BlankVue},
    {path: "/TimelineExample", name: "TimelineExample", component: TimelineExample},
    {path: '/FontAwesome', name: "FontAwesome", component: FontAwesome},
    {path: '/wysiwyg', name: "WysiwygExample", component: WysiwygExample},
    {path: '/fullcalendar', name: "FullCalendarExample", component: FullCalendarExample},
    {path: "/serverError", name: "ServerError", component: ServerError},
    // Catch all for displaying 404 for a route not defined.
    {path: "/:pathMatch(.*)*", name: "NotFound" , component: NotFound},
];

// Setting up Vue router.
const Router = VueRouter.createRouter({
    history: VueRouter.createWebHashHistory(),
    routes
});

// Establishing the main Vue application.
const MainApp = Vue.createApp(App);
MainApp.use(Router);
MainApp.use(PrimeVue);
MainApp.use(ConfirmationService);
MainApp.use(ToastService);

// Establishing the application's Vue app navigation.
const NavApp = Vue.createApp(AppNavigation);
NavApp.use(Router);

// Method for officially launching Vue on the front end.
const initializeApp = () => {
    MainApp.mount('#app');
    NavApp.mount('#vt_main_nav');
};

// Fetching the current user from the API.
// Need to ensure that the current user is returned from the server until
currentUserService.readCurrentUser().then((response) => {

    // Checking for a csrf token returned from the server.
    if (response.headers['x-csrf-token']) {
        AppState.csrf.set(response.headers['x-csrf-token']);
    } else {
        console.warn('CSRF was not provided from server.');
    }

    // Setting the current user in the application state.
    AppState.currentUser.set(response.data);

    // Initializing the front end.
    initializeApp();
}).catch((error) => {
    console.error(error);
    // The server threw an error while attempting to fetch the current user of the application.
    Router.push('/serverError').then(initializeApp);
});

