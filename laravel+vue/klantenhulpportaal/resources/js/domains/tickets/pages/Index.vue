<template>
    <div class="flex flex-col w-full gap-3">

        <!-- Header -->
        <div class="flex items-center justify-between">
            <h1 class="text-xl font-bold text-gray-800">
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
            <table class="w-full border-collapse border border-gray-300 bg-white text-left text-sm">

                <thead class="bg-gray-100">
                    <tr>
                        <th class="border border-gray-300 px-4 py-3">ID</th>
                        <th class="border border-gray-300 px-4 py-3">Titel</th>
                        <th class="border border-gray-300 px-4 py-3">Categorieën</th>
                        <th class="border border-gray-300 px-4 py-3">Status</th>
                        <th class="border border-gray-300 px-4 py-3">Aangemaakt door</th>
                        <th class="border border-gray-300 px-4 py-3">Aangemaakt op</th>
                        <th class="border border-gray-300 px-4 py-3">Laatste update op</th>
                        <th class="border border-gray-300 px-4 py-3">Toegewezen aan</th>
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
                        class="cursor-pointer hover:bg-gray-50"
                    >
                        <td class="border border-gray-300 px-4 py-2">
                            {{ ticket.id }}
                        </td>

                        <td class="border border-gray-300 px-4 py-2">
                            {{ ticket.title }}
                        </td>

                        <td class="border border-gray-300 px-4 py-2">
                            <p v-for="category in ticket.categories" :key="category.id">
                                {{ category.title }}
                            </p>
                        </td>

                        <td class="border border-gray-300 px-4 py-2">
                            {{ ticket.status?.title }}
                        </td>

                        <td class="border border-gray-300 px-4 py-2">
                            {{ ticket.creator?.first_name ?? 'Verwijderd'}}
                            {{ ticket.creator?.last_name ?? ''}}
                        </td>

                        <td class="border border-gray-300 px-4 py-2">
                            {{ ticket.created_at }}
                        </td>

                        <td class="border border-gray-300 px-4 py-2">
                            {{ ticket.updated_at }}
                        </td>

                        <td class="border border-gray-300 px-4 py-2">
                            {{ ticket.assignee?.first_name ?? 'N/a' }}
                            {{ ticket.assignee?.last_name ?? '' }}
                        </td>

                    </tr>

                    <!-- Empty state -->
                    <tr v-if="tickets < 1">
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

const router = useRouter()
const tickets = ticketStore.getters.all;

onMounted(async() => {
    await ticketStore.actions.fetchAll()
});
</script>