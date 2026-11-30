<template>
    <div>
        <p>{{ reaction?.user.first_name }} reageerde:</p>
        <Form v-if="editing" :reaction="reaction" @submit="handleSubmit"></Form>
        <div v-else>
            <p>{{ reaction?.body }}</p>
            <p><button @click="editing = true">Edit</button> | <button @click="handleDelete">Delete</button></p>
        </div>
    </div>
</template>


<script setup lang="ts">
import { ref } from 'vue';
import { Reaction, reactionStore } from '../store';
import Form from './Form.vue';

const props = defineProps<{ reaction: Reaction }>();
const editing = ref(false);

const handleSubmit = async (data: Reaction) => {
    await reactionStore.actions.update(props.reaction.id, data);
    editing.value = false;
}

const handleDelete = () => {
    reactionStore.actions.delete(props.reaction.id)
}

</script>