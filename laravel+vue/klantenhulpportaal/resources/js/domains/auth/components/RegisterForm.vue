<template>
    <form @submit.prevent="handleSubmit"
        class="w-full space-y-4 rounded border border-gray-300 bg-white p-6 text-sm shadow-sm">
        <div class="grid grid-cols-2 gap-4">
            <div class="space-y-1">
                <label class="block font-medium">Voornaam</label>
                <input v-model="form.first_name" type="text" required
                    class="w-full rounded border border-gray-300 px-3 py-2 focus:border-gray-500 focus:outline-none">
            </div>
            <div class="space-y-1">
                <label class="block font-medium">Achternaam</label>
                <input v-model="form.last_name" type="text" required
                    class="w-full rounded border border-gray-300 px-3 py-2 focus:border-gray-500 focus:outline-none">
            </div>
        </div>

        <div class="space-y-1">
            <label class="block font-medium">Email</label>
            <input v-model="form.email" type="email" required
                class="w-full rounded border border-gray-300 px-3 py-2 focus:border-gray-500 focus:outline-none">
        </div>

        <div class="space-y-1">
            <label class="block font-medium">Telefoonnummer</label>
            <input v-model="form.phone_number" type="tel" required
                class="w-full rounded border border-gray-300 px-3 py-2 focus:border-gray-500 focus:outline-none">
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div class="space-y-1">
                <label class="block font-medium">Wachtwoord</label>
                <input v-model="form.password" type="password" required
                    class="w-full rounded border border-gray-300 px-3 py-2 focus:border-gray-500 focus:outline-none">
            </div>
            <div class="space-y-1">
                <label class="block font-medium">Bevestig Wachtwoord</label>
                <input v-model="form.password_confirmation" type="password" required
                    class="w-full rounded border border-gray-300 px-3 py-2 focus:border-gray-500 focus:outline-none">
            </div>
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
import { RegistrationUser } from '../store';

const props = defineProps<{user: Partial<RegistrationUser>}>();

const emit = defineEmits(['submit']);

const form = ref({ ...props.user });

const handleSubmit = () => emit('submit', form.value);
</script>