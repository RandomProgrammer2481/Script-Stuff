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
        <div class="flex flex-wrap gap-x-6 gap-y-4 self-start lg:col-span-2">
            <input type="radio" name="ticket-tab" id="tab-reacties" class="peer/reacties sr-only" checked>
            <input v-if="isAdmin" type="radio" name="ticket-tab" id="tab-notes" class="peer/notes sr-only">

            <label for="tab-reacties"
                class="cursor-pointer border-b-2 border-transparent pb-2 font-medium text-gray-500 hover:text-gray-900
                       peer-checked/reacties:border-gray-900 peer-checked/reacties:text-gray-900">
                Reacties
            </label>
            <label v-if="isAdmin" for="tab-notes"
                class="cursor-pointer border-b-2 border-transparent pb-2 font-medium text-gray-500 hover:text-gray-900
                       peer-checked/notes:border-gray-900 peer-checked/notes:text-gray-900">
                Notes
            </label>

            <div class="hidden w-full space-y-4 peer-checked/reacties:block">
                <ReactionCreate v-if="isAdmin"></ReactionCreate>
                <ReactionIndex :ticket-id="ticket_id"></ReactionIndex>
            </div>

            <div v-if="isAdmin" class="hidden w-full space-y-4 peer-checked/notes:block">
                <NoteCreate :ticket-id="ticket_id"></NoteCreate>
                <NoteIndex :ticket-id="ticket_id"></NoteIndex>
            </div>
        </div>
    </div>
</template>
<script setup lang="ts">
import { useRoute, useRouter } from 'vue-router'
import { ticketStore } from '../store'
import { onMounted, ref, watch } from 'vue'
import { auth } from '../../auth/store'
import { User, userStore } from '../../users/store'
import { Status, statusStore } from '../../statuses/store'
import NoteIndex from '../../notes/components/NoteIndex.vue'
import NoteCreate from '../../notes/components/NoteCreate.vue'
import ReactionIndex from '../../reactions/components/ReactionIndex.vue'
import ReactionCreate from '../../reactions/components/ReactionCreate.vue'
import { Category, categoryStore } from '../../categories/store'
import Sidebar from '../components/Sidebar.vue'


const {isAdmin} = auth()
const route = useRoute()
const router = useRouter()
const ticket_id = Number(route.params.id)

const ticket = ticketStore.getters.getById(ticket_id)



onMounted( async () => {
    if (isAdmin.value === true) {
        await userStore.actions.fetchAdmins()
    }
    await ticketStore.actions.fetchById(ticket_id)
    await Promise.allSettled([
        userStore.actions.fetchById(ticket.value.creator_id),
        ticket.value.assignee_id ? userStore.actions.fetchById(ticket.value.assignee_id) : null,
        categoryStore.actions.fetchAll(),
        statusStore.actions.fetchAll()
    ])
});
</script>