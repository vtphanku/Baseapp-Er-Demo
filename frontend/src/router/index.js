// Provides the routing for the front end of the application.
// @version 1.5.2_194_522564f_2024-04-24_11:58:18

import {createRouter, createWebHashHistory} from 'vue-router'

// Setting the components, via lazy loading, for the various routes within the front end application.
const MainView = () => Promise.resolve(import('../views/MainView.vue'))
const ManageUsers = () => Promise.resolve(import('../views/ManageUsers.vue'))
const ManageUserGroups = () => Promise.resolve(import('../views/ManageUserGroups.vue'))
const NotFound = () => Promise.resolve(import('../views/system/NotFound.vue'))
const ServerError = () => Promise.resolve(import('../views/system/ServerError.vue'))
const FileUploadExample = () => Promise.resolve(import('../views/FileUploadExample.vue'))
const BlankVue = () => Promise.resolve(import('../views/BlankVue.vue'));

const router = createRouter({
    history: createWebHashHistory(import.meta.env.BASE_URL),
    routes: [
        {path: '/', name: 'Home', component: MainView},
        {path: '/ManageUsers', name: 'ManageUsers', component: ManageUsers},
        {path: '/ManageUserGroups', name: 'ManageUserGroups', component: ManageUserGroups},
        {path: '/FileUpload', name: 'FileUploadExample', component: FileUploadExample},
        {path: "/BlankVue", name: "BlankVue", component: BlankVue},
        {path: '/serverError', name: 'ServerError', component: ServerError},
        // // Catch all for displaying 404 for a route not defined.
        {path: '/:pathMatch(.*)*', name: 'NotFound', component: NotFound}
    ]
})

export default router
