/**
 * Provides the routes for the SPA on the front end.
 * @author Joseph Pahl - phanku@vt.edu
 * @version 1.5.2_194_522564f_2024-04-24_11:58:18
 */

const VueRouter = require('vue-router');

// Setting the components, via lazy loading, for the various routes within the front end application.
const MainView = () => Promise.resolve(import('./views/MainView'));
const ManageUsers = () => Promise.resolve(import('./views/ManageUsers'));
const ManageUserGroups = () => Promise.resolve(import('./views/ManageUserGroups'));
const DataTableBasicExample = () => Promise.resolve(import('./views/DataTableBasicExample'));
const DataTableDynamicColumnsExample = () => Promise.resolve(import('./views/DataTableDynamicColumnsExample'));
const FileUploadExample = () => Promise.resolve(import('../views/FileUploadExample'));
const FontAwesome = () => Promise.resolve(import('../views/FontAwesome'));
const NotFound = () => Promise.resolve(import('../views/system/NotFound'));
const ServerError = () => Promise.resolve(import('../views/system/ServerError'));
const WysiwygExample = () => Promise.resolve(import('../views/WysiwygExample'));
const FullCalendarExample = () => Promise.resolve(import('../views/FullCalendarExample'));
const BlankVue = () => Promise.resolve(import('../views/BlankVue'));
const StepsExample = () => Promise.resolve(import('../views/StepsExample'));
const TimelineExample = () => Promise.resolve(import('../views/TimelineExample'));

// Defining the routes to be used for the front end.
const routes = [
    {path: '/', name: 'Home', component: MainView},
    {path: '/ManageUsers', name: 'ManageUsers', component: ManageUsers},
    {path: '/ManageUserGroups', name: 'ManageUserGroups', component: ManageUserGroups},
    {path: '/StepsExample/:step?', name: 'StepsExample', component: StepsExample},
    {path: '/DatatableBasicExample', name: "DatatableBasic", component: DataTableBasicExample},
    {path: '/DatatableDynamicColumnsExample', name: "DataTableDynamic", component: DataTableDynamicColumnsExample},
    {path: "/FileUploadExample", name: "FileUploadExample", component: FileUploadExample},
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
const router = VueRouter.createRouter({
    history: VueRouter.createWebHashHistory(),
    routes
});

export default router
