<template>
  <div class="flex items-center gap-4 border-b border-gray-300 bg-white px-4 py-3 text-sm
              [&>a]:text-gray-500 [&>a:hover]:text-gray-900
              [&>a.router-link-exact-active]:font-medium [&>a.router-link-exact-active]:text-gray-900">
    <RouterLink :to="{ name: 'tickets.index' }">Tickets</RouterLink>
    <RouterLink :to="{ name: 'categories.index' }">Categorieën</RouterLink>
    <RouterLink :to="{ name: 'users.index' }">Gebruikers</RouterLink>
    <LogoutButton class="ml-auto"></LogoutButton>
  </div>
</template>

<script setup lang="ts">
import LogoutButton from './logoutButton.vue';


</script>