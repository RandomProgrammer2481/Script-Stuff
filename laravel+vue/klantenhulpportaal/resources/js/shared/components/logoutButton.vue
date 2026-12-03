<template>
    <button class="ml-auto text-gray-500 hover:text-gray-900" @click="handleLogout">Log out</button>
</template>
<script setup lang="ts">
import { useRouter } from 'vue-router';
import { auth } from '../../domains/auth/store';

const router = useRouter()

const {logout, reset} = auth()

const handleLogout = async () => {
    await logout()
    await router.push({name: 'auth.login'})
    reset()
}
</script>