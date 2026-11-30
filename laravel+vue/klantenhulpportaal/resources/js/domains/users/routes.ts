import Edit from "./pages/Edit.vue";
import ForgotPassword from "./pages/ForgotPassword.vue";
import Index from "./pages/Index.vue";
import ResetPassword from "./pages/ResetPassword.vue";

export const userRoutes = [
    { path:'/users', component: Index, name:"users.index", meta: { adminOnly: true }},
    { path:'/users/:id/edit', component: Edit, name:"users.edit", meta: { adminOnly: true }},
    { path:'/forgot-password', component: ForgotPassword, name:"password.forgot", meta: { public: true } },
    { path:'/reset-password/:token', component: ResetPassword, name:"password.reset", meta: { public: true } },
]