<template>
    <div v-if="ticket" class="mx-auto grid max-w-5xl gap-6 text-sm lg:grid-cols-3">

        <!-- Ticket -->
        <div class="space-y-4 self-start rounded border border-gray-300 bg-white p-6 shadow-sm lg:col-span-2">
            <div class="flex items-start gap-2">
                <h3 class="text-2xl font-semibold">{{ ticket.title }}</h3>
                    <div class="ml-auto">
                        <button class="rounded border border-gray-300 bg-gray-100 px-4 py-2 mr-1 hover:bg-gray-200"
                            @click="router.push({ name: 'tickets.edit', params: { id: ticket.id } })">Edit</button>
                        <button class="rounded border border-gray-300 bg-gray-100 px-4 py-2 ml-1 hover:bg-gray-200"
                            @click="ticketStore.actions.delete(ticket.id)">Verwijderen</button>
                    </div>
            </div>
            <p class="whitespace-pre-wrap border-t border-gray-300 pt-4">{{ ticket.body }}</p>
        </div>

        <!-- Details sidebar -->
        <div class="space-y-4 self-start rounded border border-gray-300 bg-white p-4 shadow-sm lg:col-start-3 lg:row-span-2 lg:row-start-1">
            <div class="space-y-1">
                <p class="text-xs font-medium uppercase text-gray-500">Status</p>
                <select v-if="isAdmin" v-model="selectedStatusId" @change="handleStatusUpdate"
                    class="w-full rounded border border-gray-300 bg-white px-2 py-1 focus:border-gray-500 focus:outline-none">
                    <option v-for="status in statuses" :key="status.id" :value="status.id">
                        {{ status.title }}
                    </option>
                </select>
                <p v-else>{{ ticket.status?.title }}</p>
            </div>

            <div v-if="isAdmin" class="space-y-1">
                <p class="text-xs font-medium uppercase text-gray-500">Toegewezen aan</p>
                <p v-if="ticket.assignee">Deze ticket is toegewezen aan {{ ticket.assignee?.first_name.concat(" ", ticket.assignee?.last_name)}}</p>
                <form v-else @submit.prevent="handleAssigneeUpdate" class="space-y-2">
                    <label class="block">Wijs dit ticket toe aan </label>
                    <select v-model="selectedAdminId"
                        class="w-full rounded border border-gray-300 bg-white px-2 py-1 focus:border-gray-500 focus:outline-none">
                        <option :value="null" disabled>Select an admin</option>
                        <option v-for="admin in admins" :key="admin.id" :value="admin.id">{{ admin.first_name.concat(" ", admin.last_name)}} </option>
                    </select>
                    <button type="submit"
                        class="rounded border border-gray-300 bg-gray-100 px-3 py-1 hover:bg-gray-200">confirm</button>
                </form>
            </div>

            <div class="space-y-1 border-t border-gray-300 pt-4">
                <p class="text-xs font-medium uppercase text-gray-500">Categorieën</p>
                <div class="flex flex-wrap gap-1">
                    <span v-for="category in ticket.categories" :key="category.id"
                        class="rounded border border-gray-300 bg-gray-100 px-2 py-0.5 text-xs">{{ category.title }}</span>
                </div>
            </div>

            <div class="space-y-1">
                <p class="text-xs font-medium uppercase text-gray-500">Aangemaakt door</p>
                <p>{{ ticket.creator?.first_name ?? 'Verwijderd'}}</p>
            </div>

            <div class="space-y-1">
                <p class="text-xs font-medium uppercase text-gray-500">Aangemaakt op</p>
                <p>{{ ticket.created_at }}</p>
            </div>

            <div class="space-y-1">
                <p class="text-xs font-medium uppercase text-gray-500">Laatste update op</p>
                <p>{{ ticket.updated_at }}</p>
            </div>
        </div>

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
import { userStore } from '../../users/store'
import { statusStore } from '../../statuses/store'
import NoteIndex from '../../notes/components/NoteIndex.vue'
import NoteCreate from '../../notes/components/NoteCreate.vue'
import ReactionIndex from '../../reactions/components/ReactionIndex.vue'
import ReactionCreate from '../../reactions/components/ReactionCreate.vue'


const {isAdmin} = auth()
const route = useRoute()
const router = useRouter()
const ticket_id = Number(route.params.id)

const ticket = ticketStore.getters.getById(ticket_id)
const admins = userStore.getters.getAdmins()
const statuses = statusStore.getters.all

const selectedAdminId = ref<number | null>(null)
const selectedStatusId = ref<number | null>(null)

const handleAssigneeUpdate = async () => {
    if (selectedAdminId.value === null) return;
    await ticketStore.actions.assign(ticket_id, selectedAdminId.value);
    await ticketStore.actions.fetchAll(); 
    
};

const handleStatusUpdate = async () => {
    if (selectedStatusId.value === null) return;
    await ticketStore.actions.updateStatus(ticket_id, selectedStatusId.value);
    await ticketStore.actions.fetchAll(); 
};

watch(
    () => ticket.value?.status?.id,
    (id) => { selectedStatusId.value = id ?? null },
    { immediate: true }
)

onMounted( async () => {
    if (isAdmin.value === true) {
        await userStore.actions.fetchAdmins()
        await statusStore.actions.fetchAll()
    }
    await ticketStore.actions.fetchAll()
});
</script>