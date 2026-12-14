<template>
    <div class="authCard">
        <h1 v-if="loading" class="mutedText">Laden...</h1>
        <div v-else class="sectionStack">
            <form @submit.prevent="handleSubmit" class="sectionStack">
                <div class="formGroup">
                    <label>Nieuw Wachtwood:</label>
                    <input v-model="request.password" type="password" required>
                </div>
                <div class="formGroup">
                    <label>Wachtwoord bevestigen:</label>
                    <input v-model="request.password_confirmation" type="password" required>
                </div>
                <div class="formActions">
                    <button type="submit">
                        Reset Wachtwoord
                    </button>
                </div>
            </form>

            <div v-if="error">
                <h1 class="errorText">{{ error }}</h1>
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