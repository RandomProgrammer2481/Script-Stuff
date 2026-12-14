<template>
    <div class="pageSection">

        <!-- Header -->
        <div class="pageHeader">
            <h1>
                Alle Gebruikers
            </h1>
        </div>

        <div class="tableWrap">
        <table>
            <thead>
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
                        <div class="rowActions">
                            <button @click="router.push({name: 'users.edit', params: { id: user.id } })">Edit</button>
                            <button class="dangerButton" @click="userStore.actions.delete(user.id)">Verwijderen</button>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
        </div>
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