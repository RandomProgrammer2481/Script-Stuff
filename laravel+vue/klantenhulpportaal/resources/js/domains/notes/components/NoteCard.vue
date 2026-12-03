<template>
    <div class="space-y-2 rounded border border-gray-300 bg-white p-4 text-sm shadow-sm">
        <p class="font-medium text-gray-500">{{ note?.user.first_name ?? 'Verwijderd'}} noteerde:</p>
        <Form v-if="editing" :note="note" @submit="handleSubmit"></Form>
        <div v-else class="space-y-2">
            <p class="whitespace-pre-wrap">{{ note?.body }}</p>
            <div class="flex gap-2">
                <button class="rounded border border-gray-300 bg-gray-100 px-3 py-1 hover:bg-gray-200" @click="editing = true">Edit</button>
                <button class="rounded border border-gray-300 bg-gray-100 px-3 py-1 hover:bg-gray-200" @click="handleDelete">Delete</button>
            </div>
        </div>
    </div>
</template>


<script setup lang="ts">
import { ref } from 'vue';
import { Note, noteStore } from '../store';
import Form from './Form.vue';

const props = defineProps<{ note: Note }>();
const editing = ref(false);

const handleSubmit = async (data: Note) => {
    await noteStore.actions.update(props.note.id, data);
    editing.value = false;
}

const handleDelete = () => {
    noteStore.actions.delete(props.note.id)
}

</script>