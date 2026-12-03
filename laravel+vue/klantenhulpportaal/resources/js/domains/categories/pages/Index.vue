<template>
    <div class="flex flex-col w-full gap-3">

        <!-- Header -->
        <div class="flex items-center justify-between">
            <h1 class="text-xl font-bold text-gray-800">
                Alle categorieen
            </h1>

            <button
                class="rounded border border-orange-400 bg-orange-300 px-4 py-2
                       text-sm font-medium text-gray-800
                       hover:bg-orange-200 transition"
                @click="router.push({ name: 'categories.create' })"
            >
                Nieuwe Categorie +
            </button>
        </div>


    <table class="w-full border-collapse border border-gray-300 bg-white text-left text-sm">
        <thead class="bg-gray-100">
            <tr>
                <th class="border border-gray-300 px-4 py-2">Id</th>
                <th class="border border-gray-300 px-4 py-2">Titel</th>
                <th class="border border-gray-300 px-4 py-2">Acties</th>
            </tr>
        </thead>
        <tbody>
            <tr v-for="category in categories" :key="category.id" class="hover:bg-gray-50">
                <td class="border border-gray-300 px-4 py-2">{{ category.id }}</td>
                <td class="border border-gray-300 px-4 py-2">{{ category.title }}</td>
                <td class="border border-gray-300 px-4 py-2">
                    <div class="flex gap-2">
                        <button class="rounded border border-gray-300 bg-gray-100 px-3 py-1 hover:bg-gray-200"
                            @click="router.push({ name: 'categories.edit', params: { id: category.id } })">Edit</button>
                        <button class="rounded border border-gray-300 bg-gray-100 px-3 py-1 hover:bg-gray-200"
                            @click="categoryStore.actions.delete(category.id)">Verwijderen</button>
                    </div>
                </td>
            </tr>
            <!-- Empty state -->
            <tr v-if="categories < 1">
                <td colspan="8" class="border border-gray-300 px-4 py-8 text-center text-gray-500">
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