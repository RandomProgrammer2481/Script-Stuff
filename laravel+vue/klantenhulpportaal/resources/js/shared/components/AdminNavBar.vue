<template>
  <nav>
    <RouterLink :to="{ name: 'tickets.index' }">Tickets</RouterLink>
    <RouterLink :to="{ name: 'categories.index' }">Categorieën</RouterLink>
    <RouterLink :to="{ name: 'users.index' }">Gebruikers</RouterLink>
    <LogoutButton class="navEnd"></LogoutButton>
  </nav>
</template>

<script setup lang="ts">
import LogoutButton from './logoutButton.vue';


</script>