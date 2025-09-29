<script setup lang="ts">

import AppLayout from '@/layouts/AppLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import { create, show } from '@/actions/App/Http/Controllers/MailListController';
import { Column, DataTable } from 'primevue';
import Card from 'primevue/card';
import Button from 'primevue/button';
import IconField from 'primevue/iconfield';
import InputIcon from 'primevue/inputicon';
import InputText from 'primevue/inputtext';
import type { MailList } from '@/types';
import { ref } from 'vue';
import { FilterMatchMode } from '@primevue/core/api';

defineProps<{ mailLists: Array<MailList>}>();

const filters = ref({
    'global': {value: null, matchMode: FilterMatchMode.CONTAINS},
});

const handleExport = () => {
    // window.location.href = exportBooks().url;
}

</script>

<template>
    <Head title="Maillist Index" />
    <AppLayout>
        <Card class="flex">
            <template #title>Mail lists</template>
            <template #content>
                <DataTable
                    v-model:filters="filters"
                    :value="mailLists"
                    removable-sort
                    paginator
                    :rows="5"
                    :rows-per-page-options="[5, 10, 20, 50]"
                    data-key="listId"
                    filter-display="row"
                    :loading="loading"
                    striped-rows
                    show-gridlines
                    table-style="min-width: 50rem"
                    :global-filter-fields="['displayName', 'emailAddress']"
                    stateStorage="session"
                    state-key="dt-mailList-index"
                >
                    <template #header>
                        <div class="flex flex-wrap gap-2 items-center justify-between">
                            <div class="flex flex-wrap gap-4">
                                <Button label="New" icon="pi pi-plus" @click="router.visit(create())"/>
                                <Button label="Export" icon="pi pi-upload" @click="handleExport" severity="secondary" disabled/>
                                <Button label="Import" icon="pi pi-plus" severity="secondary" disabled />
                                <!--                                TODO make import and export functionality-->
                            </div>
                            <IconField>
                                <InputIcon>
                                    <i class="pi pi-search" />
                                </InputIcon>
                                <InputText v-model="filters['global'].value" placeholder="Search..." />
                            </IconField>
                        </div>
                    </template>

                    <template #empty> No mail lists found. </template>
                    <template #loading> Loading mail lists. Please wait. </template>

                    <Column field="displayName" header="Name" sortable style="min-width: 11rem"></Column>
                    <Column field="emailAddress" header="Email" sortable style="width: 15rem;"></Column>
                    <Column field="memberCount" header="Member count" sortable style="width: 11rem;"></Column>

                    <!--        For admin tables-->
                    <Column style="width: 5rem">
                        <template #body="slotProps">
                            <div class="flex flex-row gap-2 items-center justify-sides">
                                <Button icon="pi pi-eye" outlined rounded severity="info" size="small" @click="router.visit(show(slotProps.data.listId))" />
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
