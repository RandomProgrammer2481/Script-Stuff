import Login from "./pages/Login.vue";
import Register from "./pages/Register.vue";
import VerificationNotice from "./pages/VerificationNotice.vue";

export const authRoutes = [
    { path: '/login', component: Login, name: 'auth.login', meta: { public: true } },
    { path: '/register', component: Register, name: 'auth.register', meta: { public: true }},
    { path: '/email/verify', component: VerificationNotice, name: 'auth.verify', meta: { public: true }},
]
