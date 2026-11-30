<template>
    <form @submit.prevent="handleSubmit">
        <label>Voornaam: </label>
        <input v-model="form.first_name" type="text">
        <br>
        <label>Achternaam: </label>
        <input v-model="form.last_name" type="text">
        <br>
        <label>Email: </label>
        <input v-model="form.email" type="email">
        <br>
        <label>Telefoonnummer: </label>
        <input v-model="form.phone_number" type="tel">
        <br>
        <label>Is Gebruiker een admin? </label>
        <input v-model="form.is_admin" type="checkbox">
        <br>
        <button type="submit">Opslaan</button>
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