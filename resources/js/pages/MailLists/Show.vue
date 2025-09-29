<script setup lang="ts">

import { Head, router } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import { type MailList } from '@/types';
import Card from 'primevue/card';
import Button from 'primevue/button';
import { create, destroy, removeMember } from '@/actions/App/Http/Controllers/MailListController';
import { useConfirm } from 'primevue/useconfirm';
import { Column, ConfirmDialog, DataTable } from 'primevue';
import IconField from 'primevue/iconfield';
import InputIcon from 'primevue/inputicon';
import InputText from 'primevue/inputtext';
import { ref } from 'vue';
import { FilterMatchMode } from '@primevue/core/api';

defineProps<{ mailList: MailList }>();

const confirm = useConfirm();
const membersTable = ref();

const exportCSV = () => {
    membersTable.value.exportCSV();
};

const filters = ref({
    'global': {value: null, matchMode: FilterMatchMode.CONTAINS},
});

const confirmDelete = (mailList: MailList) => {
    confirm.require({
        message: 'Are you sure you want to delete this mail list?',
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
            router.visit(destroy(mailList.listId))
        },
    });
};

</script>

<template>
    <Head title="Mail list show" />
    <ConfirmDialog></ConfirmDialog>
    <AppLayout>
        <Card class="flex">
            <template #title>Mail list</template>
            <template #content>
                <div class="flex flex-row gap-10">
                    <div class="flex flex-col">
                        <span class="font-semibold">Name:</span>
                        <span class="font-semibold">Email address:</span>
                        <span class="font-semibold">Member count:</span>
                        <span class="font-semibold">Description:</span>
                        <span class="font-semibold">Members:</span>
                    </div>
                    <div class="flex flex-col">
                        <span>{{ mailList.displayName }}</span>
                        <span>{{ mailList.emailAddress }}</span>
                        <span>{{ mailList.memberCount }}</span>
                        <span>{{ mailList.description }}</span>
                    </div>
                </div>

                <DataTable
                    v-model:filters="filters"
                    ref="membersTable"
                    :value="mailList.members"
                    removable-sort
                    paginator
                    :rows="5"
                    :rows-per-page-options="[5, 10, 20, 50]"
                    data-key="memberId"
                    filter-display="row"
                    :loading="loading"
                    striped-rows
                    show-gridlines
                    table-style="min-width: 28rem"
                    :global-filter-fields="['displayName', 'email']"
                    stateStorage="session"
                    :state-key="`dt-mailList-${mailList.listId}-members`"
                >
                    <template #header>
                        <div class="flex flex-wrap gap-2 items-center justify-between">
                            <div class="flex flex-wrap gap-4">
                                <Button label="Add members" icon="pi pi-plus" @click="router.visit(create())"/>
                                <Button label="Export to csv" icon="pi pi-download" @click="exportCSV($event)" severity="secondary"/>
<!--                                <Button label="Import" icon="pi pi-plus" severity="secondary" disabled />-->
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

                    <template #empty> <div class="italic text-center w-full py-1">No members found.</div> </template>
                    <template #loading> Loading mail list members. Please wait. </template>

                    <Column field="displayName" header="Name" sortable style="min-width: 14rem"></Column>
                    <Column field="email" header="Email" sortable style="min-width: 14rem;"></Column>

                    <!--        For admin tables-->
                    <Column style="width: 4rem">
                        <template #body="slotProps">
                            <div class="flex flex-row gap-2 items-center">
                                <Button icon="pi pi-trash" outlined rounded severity="danger" size="small" @click="router.visit(removeMember([mailList.listId, slotProps.data.email]))" />
                            </div>
                        </template>
                    </Column>
                </DataTable>
            </template>

            <template #footer>
                <div class="flex flex-wrap gap-4">
                    <Button label="Delete" icon="pi pi-trash" severity="danger" @click="confirmDelete(mailList)"/>
                    <Button label="Back" icon="pi pi-arrow-left" severity="info" @click="window.history.back()" />
                </div>
            </template>
        </Card>
    </AppLayout>
</template>

<style scoped>

</style>
