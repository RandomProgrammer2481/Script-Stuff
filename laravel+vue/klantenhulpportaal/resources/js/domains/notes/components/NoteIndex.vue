<template>
    <div class="space-y-4">
        <NoteCard v-for="note in sortedNotes" :key="note.id" :note="note"></NoteCard>
    </div>
</template>


<script setup lang="ts">
import { computed, onMounted, ref, Ref } from 'vue';
import { noteStore } from '../store';
import NoteCard from './NoteCard.vue';

const props = defineProps<{ticketId: number}>()
const ticket_id: Ref<number> = ref(Number(props.ticketId))

const notes = noteStore.getters.getByTicketId(props.ticketId)
const sortedNotes = computed(() =>
    Object.values(notes.value).sort((a, b) => b.id - a.id)
);

onMounted(() => {
    noteStore.actions.fetchByTicketId(ticket_id.value)
})
</script>