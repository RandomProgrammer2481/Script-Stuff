<template>
    <form @submit.prevent="handleSubmit" class="formCard">
        <div class="formGrid2">
            <div class="formGroup">
                <label>Voornaam: </label>
                <input v-model="form.first_name" type="text">
            </div>
            <div class="formGroup">
                <label>Achternaam: </label>
                <input v-model="form.last_name" type="text">
            </div>
        </div>

        <div class="formGroup">
            <label>Email: </label>
            <input v-model="form.email" type="email">
        </div>

        <div class="formGroup">
            <label>Telefoonnummer: </label>
            <input v-model="form.phone_number" type="tel">
        </div>

        <div class="inlineCheck">
            <label>Is Gebruiker een admin? </label>
            <input v-model="form.is_admin" type="checkbox">
        </div>

        <div class="formActions">
            <button type="submit">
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