<template>
    <form @submit.prevent="handleSubmit"
        class="w-full space-y-4 rounded border border-gray-300 bg-white p-6 text-sm shadow-sm">
        <div class="space-y-1">
            <label class="block font-medium">Titel:</label>
            <input v-model="form.title" type="text" required
                class="w-full rounded border border-gray-300 px-3 py-2 focus:border-gray-500 focus:outline-none" />
        </div>

        <div class="space-y-1">
            <label class="block font-medium">Categories:</label>
            <multiselect v-model="form.categories" mode="tags" :options="options"></multiselect>
        </div>

        <div class="space-y-1">
            <label class="block font-medium">Beschrijf het probleem:</label>
            <textarea rows="8" v-model="form.body" required
                class="w-full rounded border border-gray-300 px-3 py-2 focus:border-gray-500 focus:outline-none"></textarea>
        </div>

        <div class="flex justify-end">
            <button type="submit"
                class="rounded border border-gray-300 bg-gray-100 px-4 py-2 hover:bg-gray-200">
                Opslaan
            </button>
        </div>
    </form>
</template>

<script setup lang="ts">
import { computed, onMounted, Ref, ref } from 'vue';
import { Category, categoryStore } from '../../categories/store';
import Multiselect from '@vueform/multiselect'
import { Ticket } from '../store';


const props = defineProps<{ ticket: Ticket }>();

const emit = defineEmits(['submit']);

const form: Ref = ref({ ...props.ticket,
    category_ids: (props.ticket?.category_ids).map((id: number) => (id)),
});

const categories = categoryStore.getters.all
const options = computed(() => Object.values(categories.value).map(c => ({ value: c.id, label: c.title })))
const handleSubmit = () => emit('submit', form.value);

onMounted(() => {
    categoryStore.actions.fetchAll()
});
</script>