<template>
    <form @submit.prevent="handleSubmit" class="space-y-2 text-sm">
        <textarea rows="2" v-model="form.body" required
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
import { Reaction } from '../store';



const props = defineProps<{reaction: Partial<Reaction>}>();

const emit = defineEmits(['submit']);

const form: Ref<Partial<Reaction>> = ref({ ...props.reaction});

const handleSubmit = () => emit('submit', form.value);
</script>