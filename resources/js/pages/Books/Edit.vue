<script setup lang="ts">

import { Head } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import Card from 'primevue/card';
import BookForm from '@/components/forms/BookForm.vue';
import type { Book } from '@/types';
import Button from 'primevue/button';
import { useTemplateRef } from 'vue';

defineProps<{ book: Book }>();

const bookForm = useTemplateRef('bookForm');

</script>

<template>
    <Head title="Edit book" />
    <AppLayout>
        <Card>
            <template #title>Edit book</template>
            <template #content>
                <BookForm :book="book" ref="bookForm"/>
            </template>
            <template #footer>
                <div class="flex flex-wrap gap-4">
                    <Button label="submit" @click="bookForm?.submitForm()"/>
                    <Button label="cancel" @click="window.history.back()" severity="danger" />
                </div>
            </template>
        </Card>
    </AppLayout>
</template>

<style scoped>

</style>
