<template>
    <div class="space-y-4 self-start rounded border border-gray-300 bg-white p-4 shadow-sm lg:col-start-3 lg:row-span-2 lg:row-start-1">
            <div class="space-y-1">
                <p class="detailTitle">Status</p>
                <select v-if="isAdmin" v-model="selectedStatusId" @change="handleStatusUpdate">
                    <option v-for="status in statuses" :key="status.id" :value="status.id">
                        {{ status.title }}
                    </option>
                </select>
                <p v-else>{{ status?.title}}</p>
            </div>

            <div v-if="isAdmin" class="space-y-1">
                <p class="detailTitle">Toegewezen aan</p>
                <p v-if="ticket.assignee_id">Deze ticket is toegewezen aan {{ assignee?.first_name ?? 'Verwijderd'}}</p>
                <form v-else @submit.prevent="handleAssigneeUpdate" class="space-y-2">
                    <label class="block">Wijs dit ticket toe aan </label>
                    <select v-model="selectedAdminId">
                        <option :value="null" disabled>Select an admin</option>
                        <option v-for="admin in admins" :key="admin.id" :value="admin.id">{{ admin.first_name}} {{admin.last_name}} </option>
                    </select>
                    <button type="submit">confirm</button>
                </form>
            </div>

            <div class="space-y-1 border-t border-gray-300 pt-4">
                <p class="detailTitle">Categorieën</p>
                <div class="flex flex-wrap gap-1">
                    <span v-for="category in categories(ticket.category_ids)" :key="category.id"
                        class="categoryBadge">{{ category.title }}</span>
                </div>
            </div>

            <div class="space-y-1">
                <p class="detailTitle">Aangemaakt door</p>
                <p>{{ creator?.first_name ?? 'Verwijderd'}}</p>
            </div>

            <div class="space-y-1">
                <p class="detailTitle">Aangemaakt op</p>
                <p>{{ formatDate(ticket.created_at) }}</p>
            </div>

            <div class="space-y-1">
                <p class="detailTitle">Laatste update op</p>
                <p>{{ formatDate(ticket.updated_at) }}</p>
            </div>
        </div>
</template>

<script setup lang="ts">
import { computed, ref, watch } from 'vue'
import { Category, categoryStore } from '../../categories/store'
import { Status, statusStore } from '../../statuses/store'
import { getUser, User, userStore } from '../../users/store'
import { ticketStore } from '../store'
import { auth } from '../../auth/store'
import { formatDate } from '../../../shared/store/store'

const {isAdmin} = auth()

const props = defineProps<{ticket_id : number}>()

const ticket = ticketStore.getters.getById(props.ticket_id)
const admins = userStore.getters.getAdmins()
const statuses = statusStore.getters.all
const status = computed(() => statusStore.getters.getById(ticket.value.status_id).value)
const creator = computed(() => userStore.getters.getById(ticket.value.creator_id).value)
const assignee = computed(() => userStore.getters.getById(ticket.value.assignee_id ?? NaN).value)
const categories = (ids: number[]): Category[] =>
    ids.map((id) => categoryStore.getters.getById(id).value)
    .filter((c): c is Category => c !== undefined)

const handleAssigneeUpdate = async () => {
    if (selectedAdminId.value === null) return;
    await ticketStore.actions.assign(props.ticket_id, selectedAdminId.value);
    
};

const handleStatusUpdate = async () => {
    if (selectedStatusId.value === null) return;
    await ticketStore.actions.updateStatus(props.ticket_id, selectedStatusId.value);
};

const selectedAdminId = ref<number | null>(null)
const selectedStatusId = ref<number | null>(null)

watch(
    () => ticket.value?.status_id,
    (status_id) => { selectedStatusId.value = status_id ?? null },
    { immediate: true }
)

</script>