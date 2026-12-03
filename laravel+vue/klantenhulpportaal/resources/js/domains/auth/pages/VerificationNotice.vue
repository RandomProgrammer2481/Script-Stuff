<template>
    <div class="mx-auto max-w-md">
        <div class="space-y-2 rounded border border-amber-300 bg-amber-50 p-6 text-sm shadow-sm">
            <h1 class="text-2xl font-semibold">Please Verify!</h1>
            <p>This website requires you to verify with your provided email. Please check your inbox and verify!</p>
            <p>You won't be able to acces this website untill you have.</p>
            <p>If you haven't received an verification email you can resend it by clicking</p>
            <button class="mt-2 rounded border border-gray-300 bg-white px-4 py-2 hover:bg-gray-100" @click="postRequest('/email/verification-notification', '')">This Button</button>
        </div>
    </div>
</template>

<script setup lang="ts">
import { postRequest } from '../../../services/http';

</script>