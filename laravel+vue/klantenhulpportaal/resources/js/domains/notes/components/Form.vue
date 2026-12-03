<template>
    <form @submit.prevent="handleSubmit" class="space-y-2 text-sm">
        <textarea rows="2" v-model="note.body" required
            class="w-full rounded border border-gray-300 px-3 py-2 focus:border-gray-500 focus:outline-none"></textarea>
        <div class="flex justify-end">
            <button type="submit" class="rounded border border-gray-300 bg-gray-100 px-4 py-2 hover:bg-gray-200">
                Opslaan
            </button>
        </div>
    </form>
</template>

<script setup lang="ts">
import { Ref, ref } from 'vue';
import { Note } from '../store';

const emit = defineEmits(["submit"])
const props = defineProps<{note: Partial<Note>}>()
const note: Ref = ref({...props.note})



const handleSubmit = () => {
    emit("submit", note.value)
}
</script>