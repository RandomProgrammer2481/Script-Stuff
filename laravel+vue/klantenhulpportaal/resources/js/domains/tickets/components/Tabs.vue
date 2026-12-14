<template>
    <div class="ticketTabs">
            <input type="radio" name="ticket-tab" id="tab-reacties" class="peer/reacties sr-only" checked>
            <input v-if="isAdmin" type="radio" name="ticket-tab" id="tab-notes" class="peer/notes sr-only">

            <label for="tab-reacties"
                class="tab peer-checked/reacties:border-gray-900 peer-checked/reacties:text-gray-900">
                Reacties
            </label>
            
            <label v-if="isAdmin" for="tab-notes"
                class="tab peer-checked/notes:border-gray-900 peer-checked/notes:text-gray-900">
                Notes
            </label>

            <div class="tabPanel peer-checked/reacties:block">
                <ReactionCreate v-if="isAdmin"></ReactionCreate>
                <ReactionIndex :ticket-id="ticket_id"></ReactionIndex>
            </div>

            <div v-if="isAdmin" class="tabPanel peer-checked/notes:block">
                <NoteCreate :ticket-id="ticket_id"></NoteCreate>
                <NoteIndex :ticket-id="ticket_id"></NoteIndex>
            </div>
        </div>
</template>

<script setup lang="ts">
import { auth } from '../../auth/store';
import NoteCreate from '../../notes/components/NoteCreate.vue';
import NoteIndex from '../../notes/components/NoteIndex.vue';
import ReactionCreate from '../../reactions/components/ReactionCreate.vue';
import ReactionIndex from '../../reactions/components/ReactionIndex.vue';


const {isAdmin} = auth()
const props = defineProps<{ticket_id: number}>()

</script>