<script setup lang="ts">

import AppLayout from '@/layouts/AppLayout.vue';
import { Head } from '@inertiajs/vue3'
import { Card } from 'primevue'

defineProps<{ webPage: WebPage }>();
</script>

<template>
    <Head :title="webPage.title" />
    <AppLayout>
        <Card class="flex page-content">
            <template #title>
                {{ webPage.title }}
            </template>
            <template #content>
                <ol>
                    <li>Hi
                    <ol>
                        <li>Koekoek</li>
                        <li>Hi 2
                        <ol>
                            <li>Yo</li>
                        </ol>
                        </li>
                    </ol>
                    </li>
                </ol>
                <ul>
                    <li>Hi
                    <ul>
                        <li>Koekoek</li>
                        <li>Hi 2
                        <ul>
                            <li>Yo</li>
                        </ul>
                        </li>
                    </ul>
                    </li>
                </ul>
                <span v-html="webPage.content" />
            </template>
        </Card>
    </AppLayout>
</template>

<style scoped>
@reference "tailwindcss";

/* apply the classes that are removed by default by tailwind */
/*NOTE: don't forget the .page content parent class because elsewise it might mess with the styling of eg the navbar */
.page-content :deep(h1) {
    @apply text-xl font-bold;
}
.page-content :deep(h2) {
    @apply text-lg font-bold;
}
.page-content :deep(strong) {
    @apply font-bold;
}
.page-content :deep(em) {
    @apply italic;
}
.page-content :deep(ol) {
    @apply pl-4;
    /* List styling for 9 levels of nesting, a bit cursed but I don't think there's an automated way to do it. */
    @apply list-decimal;
    @apply [&_&]:list-[lower-alpha];
    @apply [&_&_&]:list-[lower-roman];
    @apply [&_&_&_&]:list-decimal;
    @apply [&_&_&_&_&]:list-[lower-alpha];
    @apply [&_&_&_&_&_&]:list-[lower-roman];
    @apply [&_&_&_&_&_&_&]:list-decimal;
    @apply [&_&_&_&_&_&_&_&]:list-[lower-alpha];
    @apply [&_&_&_&_&_&_&_&_&]:list-[lower-roman];
}
.page-content :deep(ul) {
    @apply pl-4;
    /* List styling for 9 levels of nesting, a bit cursed but I don't think there's an automated way to do it. */
    @apply list-disc;
    @apply [&_&]:list-[circle];
    @apply [&_&_&]:list-[square];
    @apply [&_&_&_&]:list-disc;
    @apply [&_&_&_&_&]:list-[circle];
    @apply [&_&_&_&_&_&]:list-[square];
    @apply [&_&_&_&_&_&_&]:list-disc;
    @apply [&_&_&_&_&_&_&_&]:list-[circle];
    @apply [&_&_&_&_&_&_&_&_&]:list-[square];
}
</style>
