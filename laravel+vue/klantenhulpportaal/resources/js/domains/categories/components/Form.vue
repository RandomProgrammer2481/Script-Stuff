<template>
    <form @submit.prevent="handleSubmit"
        class="w-full space-y-4 rounded border border-gray-300 bg-white p-6 text-sm shadow-sm">
        <div class="space-y-1">
            <label class="block font-medium">Titel:</label>
            <input v-model="form.title" type="text" required
                class="w-full rounded border border-gray-300 px-3 py-2 focus:border-gray-500 focus:outline-none" />
        </div>

        <div class="flex justify-end">
            <button type="submit" class="rounded border border-gray-300 bg-gray-100 px-4 py-2 hover:bg-gray-200">
                Opslaan
            </button>
        </div>
    </form>
</template>

<script setup lang="ts">
import { Ref, ref } from 'vue';
import { Category } from '../store';

const props = defineProps<{category: Partial<Category>}>();

const emit = defineEmits(['submit']);

const form: Ref<Partial<Category>> = ref({ ...props.category});

const handleSubmit = () => emit('submit', form.value);

</script>