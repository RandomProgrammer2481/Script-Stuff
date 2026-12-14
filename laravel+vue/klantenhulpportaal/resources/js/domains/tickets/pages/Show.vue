<template>
    <div v-if="ticket" class="mx-auto grid max-w-5xl gap-6 text-sm lg:grid-cols-3">

        <!-- Ticket -->
        <div class="space-y-4 self-start rounded border border-gray-300 bg-white p-6 shadow-sm lg:col-span-2">
            <div class="flex items-start">
                <h3 class="text-2xl font-semibold">{{ ticket.title }}</h3>
                    <div class="ml-auto">
                        <button @click="router.push({ name: 'tickets.edit', params: { id: ticket.id } })">Edit</button>
                        <button @click="ticketStore.actions.delete(ticket.id)">Verwijderen</button>
                    </div>
            </div>
            <p class="whitespace-pre-wrap border-t border-gray-300 pt-4">{{ ticket.body }}</p>
        </div>

        <!-- Details sidebar -->
        <Sidebar :ticket_id="ticket_id"></Sidebar>

        <!-- Tabs: Reacties / Notes -->
        <Tabs :ticket_id="ticket_id"></Tabs>
    </div>
</template>
<script setup lang="ts">
import { useRoute, useRouter } from 'vue-router'
import { ticketStore } from '../store'
import { onMounted } from 'vue'
import { auth } from '../../auth/store'
import { userStore } from '../../users/store'
import { statusStore } from '../../statuses/store'
import { categoryStore } from '../../categories/store'
import Sidebar from '../components/Sidebar.vue'
import Tabs from '../components/Tabs.vue'


const {isAdmin} = auth()
const route = useRoute()
const router = useRouter()
const ticket_id = Number(route.params.id)

const ticket = ticketStore.getters.getById(ticket_id)



onMounted( async () => {
    try {
        await ticketStore.actions.fetchById(ticket_id)
    }
    catch (e:any) {
        const status = e.status ?? e.response?.status
        if (status === 403 || status === 404) {
            return router.replace({ name: 'errors.401' })
        }

        throw e
    } 
    finally {
        await Promise.allSettled([
            isAdmin.value === true? userStore.actions.fetchAdmins() : null,
            userStore.actions.fetchById(ticket.value.creator_id),
            ticket.value.assignee_id ? userStore.actions.fetchById(ticket.value.assignee_id) : null,
            categoryStore.actions.fetchAll(),
            statusStore.actions.fetchAll()
        ])
    }

    
});
</script>