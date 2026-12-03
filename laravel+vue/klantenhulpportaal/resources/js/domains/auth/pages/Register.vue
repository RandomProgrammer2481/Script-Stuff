<template>
    <div class="mx-auto max-w-md space-y-4">
        <h2 class="text-lg font-semibold">Register</h2>
        <RegisterForm :user="user" @submit="handleSubmit" />
    </div>
</template>

<script setup lang="ts">
import { ref } from 'vue';
import { RegistrationUser } from './../../auth/store.js';
import { useRouter } from 'vue-router';
import RegisterForm from '../components/RegisterForm.vue';
import { userStore } from '../../users/store.js';

const router = useRouter();

const user = ref({} as RegistrationUser);

const handleSubmit = async (data: RegistrationUser) => {
    data.phone_number = validate_phone(data.phone_number)
    await userStore.actions.create(data)

    router.push({name: 'tickets.index'})
};

const validate_phone = (phone_number: string): string => {
    const new_number = phone_number.trim().replace(/\D/g, "")
    return new_number as string;
}

</script>