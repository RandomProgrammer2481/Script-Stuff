<template>
    <div class="flex flex-col w-full gap-3">

        <!-- Header -->
        <div class="flex items-center justify-between">
            <h1 class="text-xl font-bold text-gray-800">
                Alle categorieen
            </h1>

            <button class="newResourceButton" @click="router.push({ name: 'categories.create' })">
                Nieuwe Categorie +
            </button>
        </div>


    <table>
        <thead class="bg-gray-100">
            <tr>
                <th>Id</th>
                <th>Titel</th>
                <th>Acties</th>
            </tr>
        </thead>
        <tbody>
            <tr v-for="category in categories" :key="category.id" class="clickableRow">
                <td>{{ category.id }}</td>
                <td>{{ category.title }}</td>
                <td>
                    <div class="flex gap-2">
                        <button @click="router.push({ name: 'categories.edit', params: { id: category.id } })">
                            Edit
                        </button>
                        <button @click="categoryStore.actions.delete(category.id)">
                            Verwijderen
                        </button>
                    </div>
                </td>
            </tr>
            <!-- Empty state -->
            <tr v-if="!categories">
                <td colspan="8">
                        Geen categorieen gevonden.
                </td>
            </tr>
        </tbody>
    </table>
</div>
</template>
<script setup lang="ts">
import { computed, onMounted } from 'vue';
import { categoryStore } from '../store';
import { useRouter } from 'vue-router';

const router = useRouter()

const categories = computed(() =>
    Object.values(categoryStore.getters.all.value)
        .sort((a,b) => a.title.localeCompare(b.title))
)

onMounted(() => {
    categoryStore.actions.fetchAll()
})
</script>