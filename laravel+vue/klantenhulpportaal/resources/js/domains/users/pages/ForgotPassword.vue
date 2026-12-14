<template>
    <div class="authCard">
        <h1 v-if="loading" class="mutedText">Laden...</h1>
        <h1 v-else-if="error" class="errorText">{{ error }}</h1>
        <h1 v-else-if="submitted_request">Als deze email een account gekoppeld heeft zal die snel een email ontvangen</h1>
        <form v-else @submit.prevent="handleSubmit" class="sectionStack">
            <div class="formGroup">
                <label>Voer in uw Email:</label>
                <input v-model="email" type="email" required>
            </div>
            <div class="formActions">
                <button type="submit">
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