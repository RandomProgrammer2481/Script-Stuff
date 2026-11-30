<template>
    <div v-if="ticket">
        <div>
            <span class="flex flex-row gap-2">
                <h3 class="text-3xl font-semibold">{{ ticket.title }}</h3>
                <button class="ml-auto text-xl" @click="router.push({ name: 'tickets.edit', params: { id: ticket.id } })">Edit</button>
            </span>
            <p>Aangemaakt door: {{ ticket.creator?.first_name }}</p>
            <p>Aangemaakt op: {{ ticket.created_at }}</p>
            <p>Laatste update op: {{ ticket.updated_at }}</p>
            <span class="flex flex-row gap-2">
                <p>Categorieën: </p>
                <p v-for="category in ticket.categories">{{category.title}}, </p>
            </span>
            <div v-if="isAdmin">
                <div>
                    <label>Status: </label>
                    <select v-model="selectedStatusId" @change="handleStatusUpdate">
                        <option v-for="status in statuses" :key="status.id" :value="status.id">
                            {{ status.title }}
                        </option>
                    </select>
                </div>
                <div>
                    <p v-if="ticket.assignee">Deze ticket is toegewezen aan {{ ticket.assignee?.first_name.concat(" ", ticket.assignee?.last_name) }}</p>
                    <form v-else @submit.prevent="handleAssigneeUpdate">
                        <label>Wijs dit ticket toe aan </label>
                        <select v-model="selectedAdminId">
                            <option :value="null" disabled>Select an admin</option>
                            <option v-for="admin in admins" :key="admin.id" :value="admin.id">{{ admin.first_name.concat(" ", admin.last_name) }} </option>
                        </select>
                        <button type="submit" >confirm</button>
                    </form>
                </div>
            </div>
            <p v-else> Status: {{ ticket.status?.title }}</p>
            <br>
            <p>{{ ticket.body }}</p>
        </div>
        <br>
        <br>
        <ReactionCreate v-if="isAdmin"></ReactionCreate>
        <br>
        <ReactionIndex :ticket-id="ticket_id"></ReactionIndex>
        <br>
        <div v-if="isAdmin">
            <p class="font-semibold">Notes</p>
            <NoteCreate :ticket-id="ticket_id"></NoteCreate>
            <br>
            <NoteIndex :ticket-id="ticket_id"></NoteIndex>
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