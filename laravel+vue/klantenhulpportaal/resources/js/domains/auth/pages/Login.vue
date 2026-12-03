<template>
    <div class="mx-auto max-w-md space-y-4">
        <h2 class="text-lg font-semibold">
            Log In or
            <RouterLink :to="{name: 'auth.register'}" class="font-normal text-gray-500 underline hover:text-gray-900">Register instead</RouterLink>
        </h2>
        <LoginForm :credentials="credentials" @submit="handleSubmit" />
    </div>
</template>
<script setup lang="ts">
import { ref } from 'vue';
import { getRequest, postRequest } from '../../../services/http/index.js';
import { auth } from './../../auth/store.js';
import { useRouter } from 'vue-router';
import LoginForm from '../components/LoginForm.vue';

const router = useRouter();

const {fetchUser} = auth()

const credentials = ref({
    email: '',
    password: ''
});

const handleSubmit = async (auth: any) => {
    await getRequest('/sanctum/csrf-cookie').then(async response => {
        await postRequest('/auth/login', auth)
        

        await fetchUser()
        router.push({name: 'tickets.index'})
    });
};

</script>