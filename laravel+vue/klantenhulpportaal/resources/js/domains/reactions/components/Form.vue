<template>
    <form @submit.prevent="handleSubmit" class="space-y-2 text-sm">
        <textarea rows="3" v-model="form.body" required></textarea>
        
            <div class="flex justify-end">
            <button type="submit">Opslaan</button>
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