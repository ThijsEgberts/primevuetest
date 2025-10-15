<script setup lang="ts">

import AppLayout from '@/layouts/AppLayout.vue';
import { Head } from '@inertiajs/vue3'
import { Card } from 'primevue'

defineProps<{ webPage: WebPage }>();
</script>

<template>
    <Head :title="webPage.title" />
    <AppLayout>
        <Card class="flex">
            <template #title>
                {{ webPage.title }}
            </template>
            <template #content>
                <div v-html="webPage.content" />
            </template>
        </Card>
    </AppLayout>
</template>

<style scoped>

</style>
