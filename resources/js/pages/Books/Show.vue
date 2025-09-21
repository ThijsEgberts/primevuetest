<script setup lang="ts">

import { Head, router } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import { type Book } from '@/types';
import Card from 'primevue/card';
import Button from 'primevue/button';
import { edit, destroy } from '@/actions/App/Http/Controllers/BookController';
import { useConfirm } from 'primevue/useconfirm';
import { ConfirmDialog } from 'primevue';

defineProps<{ book: Book }>();

const confirm = useConfirm();

const confirmDelete = (book: Book) => {
    confirm.require({
        message: 'Are you sure you want to delete this book?',
        header: 'Confirmation',
        icon: 'pi pi-info-circle',
        rejectProps: {
            label: 'Cancel',
            severity: 'secondary',
            outlined: true,
        },
        acceptProps: {
            label: 'Delete',
            severity: 'danger'
        },
        accept: () => {
            router.visit(destroy(book.id))
        },
    });
};

</script>

<template>
    <Head title="Book show" />
    <ConfirmDialog></ConfirmDialog>
    <AppLayout>
        <Card class="flex">
            <template #title>Book</template>
            <template #content>
                <div class="flex flex-row gap-10">
                    <div class="flex flex-col">
                        <span class="font-semibold">Title:</span>
                        <span class="font-semibold">Year:</span>
                        <span class="font-semibold">Code:</span>
                        <span class="font-semibold">Country:</span>
                        <span class="font-semibold">Type:</span>

                    </div>
                    <div class="flex flex-col">
                        <span>{{ book.title }}</span>
                        <span>{{ book.year }}</span>
                        <span>{{ book.code }}</span>
                        <span>{{ book.country }}</span>
                        <span>{{ book.type }}</span>
                    </div>
                </div>
            </template>
            <template #footer>
                <div class="flex flex-wrap gap-4">
                    <Button label="Edit" icon="pi pi-pencil" @click="router.visit(edit(book.id))"/>
                    <Button label="Delete" icon="pi pi-trash" severity="danger" @click="confirmDelete(book)"/>
                    <Button label="Back" icon="pi pi-arrow-left" severity="info" @click="window.history.back()" />
                </div>
            </template>
        </Card>
    </AppLayout>
</template>

<style scoped>

</style>
