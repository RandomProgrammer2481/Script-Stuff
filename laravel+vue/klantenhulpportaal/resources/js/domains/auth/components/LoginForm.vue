<template>
    <form @submit.prevent="handleSubmit" class="formCard">
        <div class="formGroup">
            <label>Email</label>
            <input v-model="auth.email" type="email" required>
        </div>

        <div class="formGroup">
            <label>Wachtwoord</label>
            <input v-model="auth.password" type="password" required>
            <RouterLink :to="{name: 'password.forgot'}" class="hint">Wachtwoord vergeten?</RouterLink>
        </div>

        <div class="formActions">
            <button type="submit">Inloggen</button>
        </div>

        <div class="errorText" v-if="getMessage">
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