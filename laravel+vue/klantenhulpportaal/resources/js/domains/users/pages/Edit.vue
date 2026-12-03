<template>
    <div class="mx-auto max-w-xl">
        <Form :user="user" @submit="handleSubmit"></Form>
    </div>
</template>

<script setup lang="ts">
import { useRoute, useRouter } from 'vue-router';
import { User, userStore } from '../store';
import { ComputedRef, onMounted } from 'vue';
import Form from '../components/Form.vue';

const route = useRoute()
const router = useRouter()

const user_id = Number(route.params.id)

const user:ComputedRef<User> = userStore.getters.getById(user_id)

const handleSubmit = async(data: Partial<User>) => {
    await userStore.actions.update(user_id, data)
    router.push({name: 'users.index'})
}

onMounted(() => {
    userStore.actions.fetchAll()
})
</script>