import { createApp } from 'vue'
import ManageUsers from "@/views/ManageUsers";
import {AppState} from "@/state/AppState";
// Fetching Vue imports that are needed in Vue.
import PrimeVue from "primevue/config";
import ConfirmationService from 'primevue/confirmationservice';
import ToastService from "primevue/toastservice";
import CurrentUserService from "@/services/CurrentUserService";

// Method for officially launching Vue on the front end.
const initializeApp = () => {
    // The following creates a new instance of the component and puts it anywhere
    // a element has a data-vue-component="hello" attribute.
    document
        .querySelectorAll("#nsApp")
        .forEach((element) => {
            createApp(ManageUsers)
                .use(PrimeVue)
                .use(ConfirmationService)
                .use(ToastService)
                .mount(element);
        });
};

// Setting up the current user service.
const currentUserService = new CurrentUserService();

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
});


