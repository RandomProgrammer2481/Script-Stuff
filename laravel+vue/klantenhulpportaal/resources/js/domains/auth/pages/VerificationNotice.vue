<template>
    <div class="pageNarrow">
        <div class="noticeCard">
            <h1 class="noticeTitle">Verifieer uw email.</h1>
            <p>Om in te loggen op deze website dient u zich te verifiëren</p>
            <p>Check alstublieft uw email om zich te verifiëren</p>
            <p>Als u geen email ontvangen heeft kunt u die verzenden door op de knop hieronder te klikken</p>
            <button @click="postRequest('/email/verification-notification', '')">Verzend email</button>
        </div>
    </div>
</template>

<script setup lang="ts">
import { postRequest } from '../../../services/http';

</script>