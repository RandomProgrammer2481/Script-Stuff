<template>
  <div class="flex items-center gap-4 p-4 border-b">
    <RouterLink :to="{ name: 'tickets.index' }">View All Tickets</RouterLink>
    <RouterLink :to="{ name: 'tickets.create' }">Make a New Ticket</RouterLink>
    <RouterLink :to="{ name: 'categories.index' }">View All Categories</RouterLink>
    <RouterLink :to="{ name: 'categories.create' }">Make a New Category</RouterLink>
    <RouterLink :to="{ name: 'users.index' }">View All Users</RouterLink>
    <a href="#" class="ml-auto" @click.prevent="handleLogout">Log out</a>
  </div>
</template>

<script setup lang="ts">
import { useRouter } from 'vue-router';
import { auth } from '../domains/auth/store';

const router = useRouter()

const {logout} = auth()

const handleLogout = async () => {
    await logout()
    router.push({name: 'auth.login'})
}
</script>