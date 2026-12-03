<template>
    <form @submit.prevent="handleSubmit"
        class="w-full space-y-4 rounded border border-gray-300 bg-white p-6 text-sm shadow-sm">
        <div class="space-y-1">
            <label class="block font-medium">Email</label>
            <input v-model="auth.email" type="email" required
                class="w-full rounded border border-gray-300 px-3 py-2 focus:border-gray-500 focus:outline-none">
        </div>

        <div class="space-y-1">
            <label class="block font-medium">Wachtwoord</label>
            <input v-model="auth.password" type="password" required
                class="w-full rounded border border-gray-300 px-3 py-2 focus:border-gray-500 focus:outline-none">
            <RouterLink :to="{name: 'password.forgot'}" class="block text-gray-500 hover:text-gray-900">Forgot your password?</RouterLink>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="rounded border border-gray-300 bg-gray-100 px-4 py-2 hover:bg-gray-200">
                Inloggen.
            </button>
        </div>

        <div class="font-medium text-red-700" v-if="getMessage">
            {{ getMessage }}
        </div>
    </form>
</template>
<script setup lang="ts">
import { ref } from 'vue';
import { getMessage } from '../../../services/error';

const props = defineProps({ credentials: Object });

const emit = defineEmits(['submit']);

const auth = ref({ ...props.credentials });

const handleSubmit = () => emit('submit', auth.value);
</script>