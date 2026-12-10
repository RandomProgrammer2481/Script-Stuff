<template>
    <div class="flex flex-col w-full gap-3">

        <!-- Header -->
        <div class="flex items-center justify-between">
            <h1>
                Alle Gebruikers
            </h1>
        </div>

        <table>
            <thead class="bg-gray-100">
                <tr>
                    <th>Voornaam</th>
                    <th>Achternaam</th>
                    <th>Email</th>
                    <th>Rol</th>
                    <th>Telefoonnummer</th>
                    <th>Acties</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="user in users" :key="user.id" class="clickableRow">

                    <td>{{ user.first_name }}</td>
                    <td>{{ user.last_name }}</td>
                    <td>{{ user.email }}</td>
                    <td>{{ user.is_admin? "Admin": "Gebruiker" }}</td>
                    <td>{{ user.phone_number }}</td>
                    <td>
                        <div class="flex gap-2">
                            <button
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