<script setup lang="ts">

import { Head } from '@inertiajs/vue3';
import Card from 'primevue/card';
import BookForm from '@/components/forms/BookForm.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import Button from 'primevue/button';
import { useTemplateRef } from 'vue';

const bookForm = useTemplateRef('bookForm');
</script>

<template>
    <Head title="Create book" />
    <AppLayout>
        <Card>
            <template #title>Create book</template>
            <template #content>
                <BookForm ref="bookForm"/>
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
