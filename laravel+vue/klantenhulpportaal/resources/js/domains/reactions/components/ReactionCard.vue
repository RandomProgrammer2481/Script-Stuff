<template>
    <div class="card">
        <p class="font-medium text-gray-500">
            {{ getUser(reaction?.user_id)?.first_name ?? 'Verwijderd'}} reactionerde:
        </p>
        
        <Form v-if="editing" :reaction="reaction" @submit="handleSubmit"></Form>
        
        <div v-else class="space-y-2">
            <p class="whitespace-pre-wrap">{{ reaction?.body }}</p>
            
            <div class="flex gap-2">
                <button @click="editing = true">Edit</button>
                <button @click="handleDelete">Delete</button>
            </div>
        </div>
    </div>
</template>


<script setup lang="ts">
import { onMounted, ref } from 'vue';
import { Reaction, reactionStore } from '../store';
import Form from './Form.vue';
import { getUser, userStore } from '../../users/store';

const props = defineProps<{ reaction: Reaction }>();
const editing = ref(false);

const handleSubmit = async (data: Reaction) => {
    await reactionStore.actions.update(props.reaction.id, data);
    editing.value = false;
}

const handleDelete = () => {
    reactionStore.actions.delete(props.reaction.id)
}

onMounted(async() => {
    await userStore.actions.fetchById(props.reaction.user_id)
})
</script>