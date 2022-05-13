/**
 * Provides the routes for the SPA on the front end.
 * @author Joseph Pahl - phanku@vt.edu
 * @version 0.0.0.A_001_5737dfa_2022-05-13_14:54:56
 */

const VueRouter = require('vue-router');

const MainView = () => Promise.resolve(import('../views/MainView'));
const ManageUsers = () => Promise.resolve(import('../views/ManageUsers'));
const DataTableBasicExample = () => Promise.resolve(import('../views/DataTableBasicExample'));
const DataTableDynamicColumnsExample = () => Promise.resolve(import('../views/DataTableDynamicColumnsExample'));
const FontAwesome = () => Promise.resolve(import('../views/FontAwesome'));
const NotFound = () => Promise.resolve(import('../views/NotFound'));

const routes = [
    {
        path: '/',
        // name: 'MainView',
        component: MainView,
    },
    {
        path: '/manageusers',
        // name: 'ManageUsers',
        component: ManageUsers,
    },
    {
        path: '/datatablebasicexample',
        // name: "DatatablesBasic",
        component: DataTableBasicExample
    },
    {
        path: '/datatabledynamiccolumnsexample',
        // name: "DataTableDynamic",
        component: DataTableDynamicColumnsExample
    },
    {
        path: '/fontawesome',
        // name: 'Fontawesome',
        component: FontAwesome
    },
    // Catch all for displaying 404 for a route not defined.
    {
        path: "/:pathMatch(.*)*",
        // name: "NotFound",
        component: NotFound
    }
]

const router = VueRouter.createRouter({
    history: VueRouter.createWebHashHistory(),
    routes
})

export default router
