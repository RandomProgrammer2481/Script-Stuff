<template>
    <div class="flex flex-col w-full gap-3">

        <!-- Header -->
        <div class="flex items-center justify-between">
            <h1>
                Alle Tickets
            </h1>

            <button
                class="rounded border border-orange-400 bg-orange-300 px-4 py-2
                       text-sm font-medium text-gray-800
                       hover:bg-orange-200 transition"
                @click="router.push({ name: 'tickets.create' })"
            >
                Nieuwe Ticket +
            </button>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table>
                <thead class="bg-gray-100">
                    <tr>
                        <th>ID</th>
                        <th>Titel</th>
                        <th>Categorieën</th>
                        <th>Status</th>
                        <th>Aangemaakt door</th>
                        <th>Aangemaakt op</th>
                        <th>Laatste update op</th>
                        <th>Toegewezen aan</th>
                    </tr>
                </thead>

                <tbody>
                    <tr
                        v-for="ticket in tickets"
                        :key="ticket.id"
                        @click="router.push({
                            name: 'tickets.show',
                            params: { id: ticket.id }
                        })"
                        class="clickableRow"
                    >
                        <td>{{ ticket.id }} </td>

                        <td>{{ ticket.title }}</td>
                        
                        <td>
                            <p v-for="category_id in ticket.category_ids" :key="category_id">
                                {{ category(category_id)?.title }}
                            </p>
                        </td>

                        <td>{{ status(ticket.status_id)?.title}}</td>

                        <td>
                            {{ user(ticket.creator_id)?.first_name ?? 'Verwijderd'}}
                            {{ user(ticket.creator_id)?.last_name ?? ''}}
                        </td>

                        <td>{{ ticket.created_at }}</td>

                        <td>{{ ticket.updated_at }}</td>

                        <td>
                            {{ ticket.assignee_id? user(ticket.assignee_id)?.first_name : 'Verwijderd'}}
                            {{ ticket.assignee_id? user(ticket.assignee_id)?.last_name : ''}}
                        </td>

                    </tr>

                    <!-- Empty state -->
                    <tr v-if="!tickets">
                        <td colspan="8" class="border border-gray-300 px-4 py-8 text-center text-gray-500">
                            Geen tickets gevonden.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>

<script setup lang="ts">
import { onMounted } from 'vue';
import { ticketStore } from '../store';
import { useRouter } from 'vue-router';
import { User, userStore } from '../../users/store';
import { Category, categoryStore } from '../../categories/store';
import { Status, statusStore } from '../../statuses/store';

const router = useRouter()
const tickets = ticketStore.getters.all;
const user = (id:number): User => userStore.getters.getById(id).value
const status = (id:number): Status => statusStore.getters.getById(id).value 
const category = (id:number): Category => categoryStore.getters.getById(id).value


onMounted(async() => {
    await ticketStore.actions.fetchAll()
    await userStore.actions.fetchAll()
    await categoryStore.actions.fetchAll()
    await statusStore.actions.fetchAll()
});
</script>