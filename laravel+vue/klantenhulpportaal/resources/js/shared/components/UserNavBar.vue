<template>
  <nav>
    <RouterLink :to="{ name: 'tickets.index' }">Tickets</RouterLink>
    <LogoutButton class="navEnd"></LogoutButton>
  </nav>
</template>

<script setup lang="ts">
import LogoutButton from './logoutButton.vue';

</script>