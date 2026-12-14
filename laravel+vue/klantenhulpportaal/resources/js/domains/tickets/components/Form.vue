<template>
    <form class="bordered" @submit.prevent="handleSubmit">
        <div class="space-y-1">
            <label class="block font-medium">Titel:</label>
            <input v-model="ticket.title" type="text" required/>
        </div>

        <div class="space-y-1">
            <label class="block font-medium">Categories:</label>
            <multiselect v-model="ticket.category_ids" mode="tags" :options="options"></multiselect>
        </div>

        <div class="space-y-1">
            <label class="block font-medium">Beschrijf het probleem:</label>
            <textarea rows="8" class="inputs" v-model="ticket.body" required></textarea>
        </div>

        <div class="flex justify-end">
            <button type="submit">Opslaan</button>
        </div>
    </form>
</template>

<script setup lang="ts">
import { computed, onMounted, Ref, ref } from 'vue';
import { categoryStore } from '../../categories/store';
import Multiselect from '@vueform/multiselect'
import { Ticket } from '../store';


const props = defineProps<{ ticket: Ticket }>();

const emit = defineEmits(['submit']);

const ticket: Ref<Ticket> = ref({ ...props.ticket});

const categories = categoryStore.getters.all
const options = computed(() => Object.values(categories.value).map(c => ({ value: c.id, label: c.title })))
const handleSubmit = () => emit('submit', ticket.value);

onMounted(async () => {
    await categoryStore.actions.fetchAll()
});
</script>