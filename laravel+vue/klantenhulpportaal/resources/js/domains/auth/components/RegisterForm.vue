<template>
    <form @submit.prevent="handleSubmit" class="formCard">
        <div class="formGrid2">
            <div class="formGroup">
                <label>Voornaam</label>
                <input v-model="form.first_name" type="text" required>
            </div>
            <div class="formGroup">
                <label>Achternaam</label>
                <input v-model="form.last_name" type="text" required>
            </div>
        </div>

        <div class="formGroup">
            <label>Email</label>
            <input v-model="form.email" type="email" required>
        </div>

        <div class="formGroup">
            <label>Telefoonnummer</label>
            <input v-model="form.phone_number" type="tel" required>
        </div>

        <div class="formGrid2">
            <div class="formGroup">
                <label>Wachtwoord</label>
                <input v-model="form.password" type="password" required>
            </div>
            <div class="formGroup">
                <label>Bevestig Wachtwoord</label>
                <input v-model="form.password_confirmation" type="password" required>
            </div>
        </div>

        <div class="formActions">
            <button type="submit">
                Opslaan
            </button>
        </div>

        <div class="errorText" v-if="getMessage">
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