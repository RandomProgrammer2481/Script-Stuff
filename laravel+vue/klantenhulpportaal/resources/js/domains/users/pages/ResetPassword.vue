<template>
    <div class="mx-auto max-w-md rounded border border-gray-300 bg-white p-6 text-sm shadow-sm">
        <h1 v-if="loading" class="text-gray-500">Laden...</h1>
        <div v-else class="space-y-4">
            <form @submit.prevent="handleSubmit" class="space-y-4">
                <div class="space-y-1">
                    <label class="block font-medium">Nieuw Wachtwood:</label>
                    <input v-model="request.password" type="password" required
                        class="w-full rounded border border-gray-300 px-3 py-2 focus:border-gray-500 focus:outline-none">
                </div>
                <div class="space-y-1">
                    <label class="block font-medium">Wachtwoord bevestigen:</label>
                    <input v-model="request.password_confirmation" type="password" required
                        class="w-full rounded border border-gray-300 px-3 py-2 focus:border-gray-500 focus:outline-none">
                </div>
                <div class="flex justify-end">
                    <button type="submit" class="rounded border border-gray-300 bg-gray-100 px-4 py-2 hover:bg-gray-200">
                        Reset Wachtwoord
                    </button>
                </div>
            </form>

            <div v-if="error">
                <h1 class="font-medium text-red-700">{{ error }}</h1>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import { useRoute, useRouter } from 'vue-router';
import { postRequest } from '../../../services/http';
import { ref } from 'vue';

const route = useRoute()
const router = useRouter()

const error = ref('')

const request = ref({
    password: "",
    password_confirmation: "",
    token: String(route.params.token ?? ''),
    email: String(route.query.email ?? '')
});

const loading = ref(false)

const handleSubmit = async() => {
    loading.value = true;
    try {
        await postRequest('/auth/reset-password', request.value);
        router.push({name: 'auth.login'})
    } catch(e:any) {
        error.value = e.message
    } finally {
        loading.value = false
    }
    
};
</script>