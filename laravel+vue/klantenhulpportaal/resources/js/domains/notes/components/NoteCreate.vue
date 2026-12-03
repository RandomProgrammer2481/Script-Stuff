<template>
    <div class="space-y-2 rounded border border-gray-300 bg-white p-4 text-sm shadow-sm">
        <h2 class="font-semibold">Maak een notitie</h2>
        <Form :note="note" @submit="handleSubmit" />
    </div>
</template>


<script setup lang="ts">
import { ref, Ref } from 'vue';
import { Note, noteStore } from '../store';
import Form from './Form.vue';

const props = defineProps({ticketId: Number})
const ticket_id: Ref<number> = ref(Number(props.ticketId))

const note: Note = {} as Note

const handleSubmit = (data: Note) => {
    noteStore.actions.create(ticket_id.value, data)
}

</script>