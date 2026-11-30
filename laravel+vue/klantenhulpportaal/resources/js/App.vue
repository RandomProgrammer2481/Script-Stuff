<template>
<div v-if="isAuthenticated">
  <AdminLayout v-if="isAdmin"></AdminLayout>
  <UserLayout v-else></UserLayout>
</div>
<GuestLayout v-else></GuestLayout>

</template>

<script setup lang="ts">
import { auth } from './domains/auth/store';
import AdminLayout from './layouts/AdminLayout.vue';
import GuestLayout from './layouts/GuestLayout.vue';
import UserLayout from './layouts/UserLayout.vue';

const {isAdmin, isAuthenticated} = auth()

</script>

<style src="@vueform/multiselect/themes/default.css"></style>
