<template>
    <form @submit.prevent="handleSubmit" class="formCard">
        <div class="formGroup">
            <label>Titel:</label>
            <input v-model="form.title" type="text" required />
        </div>

        <div class="formActions">
            <button type="submit">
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