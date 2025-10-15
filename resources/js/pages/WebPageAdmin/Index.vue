<script setup lang="ts">

import { Head, router } from '@inertiajs/vue3';
import { create, edit, exportWebPages, show } from '@/actions/App/Http/Controllers/WebPageController';
import AppLayout from '@/layouts/AppLayout.vue';
import Card from 'primevue/card';
import InputText from 'primevue/inputtext';
import IconField from 'primevue/iconfield';
import { Column, DataTable } from 'primevue';
import InputIcon from 'primevue/inputicon';
import Button from 'primevue/button';
import type { WebPage } from '@/types';
import { ref } from 'vue';
import { FilterMatchMode } from '@primevue/core/api';

defineProps<{ webPages: Array<WebPage> }>();

const filters = ref({
    'global': {value: null, matchMode: FilterMatchMode.CONTAINS},
});

const handleExport = () => {
    window.location.href = exportWebPages().url;
}
</script>

<template>
    <Head title="Books"/>
    <AppLayout>
        <Card class="flex">
            <template #title>Web pages</template>
            <template #content>

                <DataTable
                    v-model:filters="filters"
                    :value="webPages"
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
                    :global-filter-fields="['title', 'slug']"
                    stateStorage="session"
                    state-key="dt-book-index"
                >
                    <template #header>
                        <div class="flex flex-wrap gap-2 items-center justify-between">
                            <!--                            <h1 class="m-0 text-xl font-bold">Books</h1>-->
                            <div class="flex flex-wrap gap-4">
                                <Button label="New" icon="pi pi-plus" @click="router.visit(create())"/>
                                <Button label="Export" icon="pi pi-upload" @click="handleExport" severity="secondary"/>
        <!--                        <Button label="Import" icon="pi pi-plus" severity="secondary" disabled />-->
                            </div>
                            <IconField>
                                <InputIcon>
                                    <i class="pi pi-search" />
                                </InputIcon>
                                <InputText v-model="filters['global'].value" placeholder="Search..." />
                            </IconField>
                        </div>
                    </template>

                    <template #empty> No pages found. </template>
                    <template #loading> Loading pages. Please wait. </template>

                    <Column field="title" header="Title" sortable style="min-width: 20rem"></Column>
                    <Column field="slug" header="URL" sortable style="width: 12rem;"></Column>

                    <!--        For admin tables-->
                    <Column style="width: 7rem">
                        <template #body="slotProps">
                            <div class="flex flex-row gap-2 items-center justify-sides">
                                <Button icon="pi pi-pencil" outlined rounded size="small" @click="router.visit(edit(slotProps.data.id))" />
                                <Button icon="pi pi-eye"    outlined rounded size="small" @click="router.visit(show(slotProps.data.id))" severity="info" />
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
