import Error403 from "./pages/Error403.vue";
import Error404 from "./pages/Error404.vue";

export const errorRoutes =[
    { path: '/403', component: Error403, name: 'errors.forbidden', meta: { public: true } },
    { path: '/404', component: Error404, name: 'errors.notfound', meta: { public: true } },
]
