<script setup lang="ts">

import AppLayout from '@/layouts/AppLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import { Column, DataTable } from 'primevue';
import Button from 'primevue/button';
import IconField from 'primevue/iconfield';
import InputIcon from 'primevue/inputicon';
import InputText from 'primevue/inputtext';
import Card from 'primevue/card';
import { FilterMatchMode } from '@primevue/core/api';
import { ref } from 'vue';
import { type Book } from '@/types';
import { create, edit, show, exportBooks } from '@/actions/App/Http/Controllers/BookController';


defineProps<{ books: Array<Book> }>();

const filters = ref({
    'global': {value: null, matchMode: FilterMatchMode.CONTAINS},
});

const handleExport = () => {
    window.location.href = exportBooks().url;
}

// const editBook = (data: object) => {
//     router.get(`/books/${data.id}/edit`);
// };
//
// const viewBook = (data: object) => {
//     router.get(`/books/${data.id}`);
// }
</script>

<template>
    <Head title="Books"/>
    <AppLayout>
        <Card class="flex">
            <template #title>Books</template>
            <template #content>

                <DataTable
                    v-model:filters="filters"
                    :value="books"
                    removable-sort
                    paginator
                    :rows="5"
                    :rows-per-page-options="[5, 10, 20, 50]"
                    data-key="id"
                    filter-display="row"
                    :loading="loading"
                    striped-rows
                    show-gridlines
                    table-style="min-width: 50rem"
                    :global-filter-fields="['title', 'type', 'code', 'year', 'country']"
                    stateStorage="session"
                    state-key="dt-book-index"
                >
                    <template #header>
                        <div class="flex flex-wrap gap-2 items-center justify-between">
<!--                            <h1 class="m-0 text-xl font-bold">Books</h1>-->
                            <div class="flex flex-wrap gap-4">
                                <Button label="New" icon="pi pi-plus" @click="router.visit(create())"/>
                                <Button label="Export" icon="pi pi-upload" @click="handleExport" severity="secondary"/>
                                <Button label="Import" icon="pi pi-plus" severity="secondary" disabled />
<!--                                TODO make import functionality-->
                            </div>
                            <IconField>
                                <InputIcon>
                                    <i class="pi pi-search" />
                                </InputIcon>
                                <InputText v-model="filters['global'].value" placeholder="Search..." />
                            </IconField>
                        </div>
                    </template>

                    <template #empty> No books found. </template>
                    <template #loading> Loading books. Please wait. </template>

                    <Column field="title" header="Title" sortable style="min-width: 20rem"></Column>
                    <Column field="type" header="Type" sortable style="width: 12rem;"></Column>
                    <Column field="code" header="Code" sortable style="width: 8rem;"></Column>
                    <Column field="year" header="Year" sortable style="width: 6rem"></Column>
                    <Column field="country" header="Country" sortable style="width: 10rem"></Column>

                    <!--        For admin tables-->
                    <Column style="width: 7rem">
                        <template #body="slotProps">
                            <div class="flex flex-row gap-2 items-center justify-sides">
                                <Button icon="pi pi-pencil" outlined rounded size="small" class="" @click="router.visit(edit(slotProps.data.id))" />
                                <Button icon="pi pi-eye" outlined rounded severity="info" size="small" @click="router.visit(show(slotProps.data.id))" />
                            </div>
                        </template>
                    </Column>
                </DataTable>
            </template>
        </Card>
    </AppLayout>
</template>

<style scoped>

</style>
