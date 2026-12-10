<template>
    <button @click="handleLogout">Log out</button>
</template>
<script setup lang="ts">
import { useRouter } from 'vue-router';
import { auth } from '../../domains/auth/store';

const router = useRouter()

const {logout} = auth()

const handleLogout = async () => {
    await logout()
    await router.push({name: 'auth.login'})
}
</script>