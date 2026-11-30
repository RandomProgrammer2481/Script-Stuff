<template>
    <table class="w-full border-collapse border border-gray-300 text-left text-sm">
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
                    <button @click="router.push({name: 'users.edit', params: { id: user.id } })">Edit</button>
                     | 
                    <button @click="userStore.actions.delete(user.id)">Verwijderen</button>
                </td>
            </tr>
        </tbody>
    </table>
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