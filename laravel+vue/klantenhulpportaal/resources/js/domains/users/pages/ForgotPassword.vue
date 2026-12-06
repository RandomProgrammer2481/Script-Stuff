<template>
    <div class="mx-auto max-w-md rounded border border-gray-300 bg-white p-6 text-sm shadow-sm">
        <h1 v-if="loading" class="text-gray-500">Laden...</h1>
        <h1 v-else-if="error" class="font-medium text-red-700">{{ error }}</h1>
        <h1 v-else-if="submitted_request">Als deze email een account gekoppeld heeft zal die snel een email ontvangen</h1>
        <form v-else @submit.prevent="handleSubmit" class="space-y-4">
            <div class="space-y-1">
                <label class="block font-medium">Voer in uw Email:</label>
                <input v-model="email" type="email" required
                    class="w-full rounded border border-gray-300 px-3 py-2 focus:border-gray-500 focus:outline-none">
            </div>
            <div class="flex justify-end">
                <button type="submit" class="rounded border border-gray-300 bg-gray-100 px-4 py-2 hover:bg-gray-200">
                    Verzend Wachtwoord Reset Link
                </button>
            </div>
        </form>
    </div>
</template>

<script setup lang="ts">
import { postRequest } from '../../../services/http';
import { ref } from 'vue';

const email = ref('')
const error = ref('')
const submitted_request = ref(false);
const loading = ref(false)

const handleSubmit = async() => {
    loading.value = true;
     try {
        await postRequest('/auth/forgot-password', {email: email.value});
        
    } catch(e:any) {
        error.value = e.message
    } finally {
        loading.value = false
    }

    submitted_request.value = true;
};

</script>