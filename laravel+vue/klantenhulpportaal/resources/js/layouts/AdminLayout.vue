<template>
    <div class="min-h-screen bg-gray-50">
        <AdminNavBar></AdminNavBar>
        <RouterView class="p-4" />
    </div>
</template>

<script setup lang="ts">
import AdminNavBar from '../shared/components/AdminNavBar.vue';



</script>