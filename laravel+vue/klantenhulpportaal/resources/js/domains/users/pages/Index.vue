<template>
    <div class="flex flex-col w-full gap-3">

        <!-- Header -->
        <div class="flex items-center justify-between">
            <h1 class="text-xl font-bold text-gray-800">
                Alle Gebruikers
            </h1>
        </div>

        <table class="w-full border-collapse border border-gray-300 bg-white text-left text-sm">
            <thead class="bg-gray-100">
                <tr>
                    <th class="border border-gray-300 px-4 py-2">Voornaam</th>
                    <th class="border border-gray-300 px-4 py-2">Achternaam</th>
                    <th class="border border-gray-300 px-4 py-2">Email</th>
                    <th class="border border-gray-300 px-4 py-2">Rol</th>
                    <th class="border border-gray-300 px-4 py-2">Telefoonnummer</th>
                    <th class="border border-gray-300 px-4 py-2">Acties</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="user in users" :key="user.id" class="hover:bg-gray-50">

                    <td class="border border-gray-300 px-4 py-2">{{ user.first_name }}</td>
                    <td class="border border-gray-300 px-4 py-2">{{ user.last_name }}</td>
                    <td class="border border-gray-300 px-4 py-2">{{ user.email }}</td>
                    <td class="border border-gray-300 px-4 py-2">{{ user.is_admin? "Admin": "Gebruiker" }}</td>
                    <td class="border border-gray-300 px-4 py-2">{{ user.phone_number }}</td>
                    <td class="border border-gray-300 px-4 py-2">
                        <div class="flex gap-2">
                            <button class="rounded border border-gray-300 bg-gray-100 px-3 py-1 hover:bg-gray-200"
                                @click="router.push({name: 'users.edit', params: { id: user.id } })">Edit</button>
                            <button class="rounded border border-gray-300 bg-gray-100 px-3 py-1 hover:bg-gray-200"
                                @click="userStore.actions.delete(user.id)">Verwijderen</button>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</template>
<script setup lang="ts">
import { onMounted } from 'vue';
import { userStore } from '../store';
import { useRouter } from 'vue-router';

const router = useRouter()

const users = userStore.getters.all

onMounted(() => {
    userStore.actions.fetchAll()
})
</script>