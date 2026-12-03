<template>
    <form @submit.prevent="handleSubmit"
        class="w-full space-y-4 rounded border border-gray-300 bg-white p-6 text-sm shadow-sm">
        <div class="grid grid-cols-2 gap-4">
            <div class="space-y-1">
                <label class="block font-medium">Voornaam: </label>
                <input v-model="form.first_name" type="text"
                    class="w-full rounded border border-gray-300 px-3 py-2 focus:border-gray-500 focus:outline-none">
            </div>
            <div class="space-y-1">
                <label class="block font-medium">Achternaam: </label>
                <input v-model="form.last_name" type="text"
                    class="w-full rounded border border-gray-300 px-3 py-2 focus:border-gray-500 focus:outline-none">
            </div>
        </div>

        <div class="space-y-1">
            <label class="block font-medium">Email: </label>
            <input v-model="form.email" type="email"
                class="w-full rounded border border-gray-300 px-3 py-2 focus:border-gray-500 focus:outline-none">
        </div>

        <div class="space-y-1">
            <label class="block font-medium">Telefoonnummer: </label>
            <input v-model="form.phone_number" type="tel"
                class="w-full rounded border border-gray-300 px-3 py-2 focus:border-gray-500 focus:outline-none">
        </div>

        <div class="flex items-center gap-2">
            <label class="font-medium">Is Gebruiker een admin? </label>
            <input v-model="form.is_admin" type="checkbox">
        </div>

        <div class="flex justify-end">
            <button type="submit" class="rounded border border-gray-300 bg-gray-100 px-4 py-2 hover:bg-gray-200">
                Opslaan
            </button>
        </div>
    </form>
</template>

<script setup lang="ts">
import { Ref, ref } from 'vue';
import { User } from '../store';

const props = defineProps<{user: Partial<User>}>();

const emit = defineEmits(['submit']);

const form: Ref<Partial<User>> = ref({ ...props.user});

const handleSubmit = () => emit('submit', form.value);

</script>