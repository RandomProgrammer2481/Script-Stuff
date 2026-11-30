<template>
    <form @submit.prevent="handleSubmit">
        <textarea cols="75" rows="2" v-model="form.body" required></textarea>
        <br>
        <button type="submit">Opslaan</button>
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