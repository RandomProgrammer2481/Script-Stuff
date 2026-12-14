<template>
    <div class="mx-auto max-w-xl space-y-4">
        <h2 class="text-lg font-semibold">Maak een nieuwe Ticket</h2>
        <Form :ticket="ticket" @submit="handleSubmit" />
    </div>
</template>

<script setup lang="ts">
import { Ref, ref } from 'vue';
import { useRouter } from 'vue-router';
import { Ticket, ticketStore } from '../store.js';
import Form from '../components/Form.vue';

const router = useRouter();

const ticket: Ref = ref({})

const handleSubmit = async (data: Ticket) => {
    await ticketStore.actions.create(data)
    router.push({name: 'tickets.index'})
};

</script>