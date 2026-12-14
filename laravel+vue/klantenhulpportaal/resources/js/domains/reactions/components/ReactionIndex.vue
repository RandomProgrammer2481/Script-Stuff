<template>
    <div class="space-y-4">
        <ReactionCard v-for="reaction in sortedreactions" :key="reaction.id" :reaction="reaction"></ReactionCard>
    </div>
</template>


<script setup lang="ts">
import { computed, onMounted, ref, Ref } from 'vue';
import { reactionStore } from '../store';
import ReactionCard from './ReactionCard.vue';

const props = defineProps<{ticketId: number}>()
const ticket_id: Ref<number> = ref(Number(props.ticketId))

const reactions = reactionStore.getters.getByTicketId(props.ticketId)
const sortedreactions = computed(() =>
    Object.values(reactions.value).sort((a, b) => b.id - a.id)
);

onMounted(() => {
    reactionStore.actions.fetchByTicketId(ticket_id.value)
})
</script>