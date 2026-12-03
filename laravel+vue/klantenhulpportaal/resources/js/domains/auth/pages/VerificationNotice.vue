<template>
    <div class="mx-auto max-w-md">
        <div class="space-y-2 rounded border border-amber-300 bg-amber-50 p-6 text-sm shadow-sm">
            <h1 class="text-2xl font-semibold">Verifiëer uw email.</h1>
            <p>Om in te loggen op deze website dient u zich te verifiëren</p>
            <p>Check alstublieft uw email om zich te verifiëren</p>
            <p>Als u geen email otvangen heeft kunt u die verzenden door op de knop hieronder te klikken</p>
            <button class="mt-2 rounded border border-gray-300 bg-white px-4 py-2 hover:bg-gray-100" @click="postRequest('/email/verification-notification', '')">Verzend email</button>
        </div>
    </div>
</template>

<script setup lang="ts">
import { postRequest } from '../../../services/http';

</script>