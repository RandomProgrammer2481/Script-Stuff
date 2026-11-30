<template>
    <form @submit.prevent="handleSubmit">
        <label>Voornaam</label>
        <br>
        <input v-model="form.first_name" type="text" required>
        <br>
        <label>Achternaam</label>
        <br>
        <input v-model="form.last_name" type="text" required>
        <br>
        <label>Email</label>
        <br>
        <input v-model="form.email" type="email" required>
        <br>
        <label>Telefoonnummer</label>
        <br>
        <input v-model="form.phone_number" type="tel" required>
        <br>
        <label>Wachtwoord</label>
        <br>
        <input v-model="form.password" type="password" required>
        <br>
        <label>Bevestig Wachtwoord</label>
        <br>
        <input v-model="form.password_confirmation" type="password" required>
        <br>
        <button type="submit">Inloggen.</button>
        <br>
        <br>
        <div class="text-red-900 font-bold" v-if="getMessage">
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