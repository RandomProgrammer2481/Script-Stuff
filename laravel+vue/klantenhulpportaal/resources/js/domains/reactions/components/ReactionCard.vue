<template>
    <div class="space-y-2 rounded border border-gray-300 bg-white p-4 text-sm shadow-sm">
        <p class="font-medium text-gray-500">{{ reaction?.user.first_name ?? 'Verwijderd' }} reageerde:</p>
        <Form v-if="editing" :reaction="reaction" @submit="handleSubmit"></Form>
        <div v-else class="space-y-2">
            <p class="whitespace-pre-wrap">{{ reaction?.body }}</p>
            <div v-if="isAdmin" class="flex gap-2">
                <button @click="editing = true">Edit</button>
                <button @click="handleDelete">Delete</button>
            </div>
        </div>
    </div>
</template>


<script setup lang="ts">
import { ref } from 'vue';
import { Reaction, reactionStore } from '../store';
import Form from './Form.vue';
import { auth } from '../../auth/store';

const props = defineProps<{ reaction: Reaction }>();
const editing = ref(false);

const {isAdmin} = auth()

const handleSubmit = async (data: Reaction) => {
    await reactionStore.actions.update(props.reaction.id, data);
    editing.value = false;
}

const handleDelete = () => {
    reactionStore.actions.delete(props.reaction.id)
}

</script>