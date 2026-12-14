<template>
    <div class="card">
        <p class="font-medium text-gray-500">
            {{ getUser(note?.user_id)?.first_name ?? 'Verwijderd'}} noteerde:
        </p>
        
        <Form v-if="editing" :note="note" @submit="handleSubmit"></Form>
        
        <div v-else class="space-y-2">
            <p class="whitespace-pre-wrap">{{ note?.body }}</p>
            
            <div class="flex gap-2">
                <button @click="editing = true">Edit</button>
                <button @click="handleDelete">Delete</button>
            </div>
        </div>
    </div>
</template>


<script setup lang="ts">
import { onMounted, ref } from 'vue';
import { Note, noteStore } from '../store';
import Form from './Form.vue';
import { getUser, userStore } from '../../users/store';

const props = defineProps<{ note: Note }>();
const editing = ref(false);

const handleSubmit = async (data: Note) => {
    await noteStore.actions.update(props.note.id, data);
    editing.value = false;
}

const handleDelete = () => {
    noteStore.actions.delete(props.note.id)
}


onMounted(async() => {
    await userStore.actions.fetchById(props.note.user_id)
})
</script>