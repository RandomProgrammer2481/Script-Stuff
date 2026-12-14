<template>
    <form @submit.prevent="handleSubmit" class="space-y-2 text-sm">
        
        <textarea rows="3" v-model="note.body" required></textarea>
        
        <div class="flex justify-end">
            <button type="submit">Opslaan</button>
        </div>
    </form>
</template>

<script setup lang="ts">
import { Ref, ref } from 'vue';
import { Note } from '../store';

const emit = defineEmits(["submit"])

const props = defineProps<{note: Partial<Note>}>()

const note: Ref<Partial<Note>> = ref({...props.note})

const handleSubmit = () => {
    emit("submit", note.value)
}
</script>