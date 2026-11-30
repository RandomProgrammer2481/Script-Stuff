<template>
    <div v-for="reaction in sortedreactions">
        <ReactionCard :reaction="reaction" :key="reaction.id"></reactionCard>
        <br>
    </div>
</template>


<script setup lang="ts">
import { computed, onMounted, ref, Ref } from 'vue';
import { reactionStore } from '../store';
import ReactionCard from './ReactionCard.vue';

const reactions = reactionStore.getters.all
const sortedreactions = computed(() =>
    Object.values(reactions.value).sort((a, b) => b.id - a.id)
);

const props = defineProps({ticketId: Number})
const ticket_id: Ref<number> = ref(Number(props.ticketId))

onMounted(() => {
    reactionStore.actions.fetchByTicketId(ticket_id.value)
})
</script>