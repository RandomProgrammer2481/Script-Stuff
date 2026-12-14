import Create from "./pages/Create.vue";
import Edit from "./pages/Edit.vue";
import Index from "./pages/Index.vue";
import Show from "./pages/Show.vue";




export const ticketRoutes = [
    { path: '/tickets', component: Index, name: 'tickets.index'},
    { path: '/tickets/create', component: Create, name: 'tickets.create'},
    { path: '/tickets/:id', component: Show, name: 'tickets.show'},
    { path: '/tickets/:id/edit', component: Edit, name: 'tickets.edit'},
    { path: '/', redirect: { name: 'tickets.index' }}
]