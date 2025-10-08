<script setup lang="ts">
import type { TreeNode } from '@/types';
import { inject, ref} from 'vue';
import Button from 'primevue/button';
import InputGroup from 'primevue/inputgroup';
import { InputGroupAddon, InputText, FloatLabel } from 'primevue';

const props = defineProps<{ item: TreeNode, depth: number, expanded: boolean }>();
defineEmits(['setExpanded']);

const MARGIN = 2;

const deleteHandler = inject('deleteNode');
const labelEditHandler = inject('labelEdit');
const treeLocked = inject('treeLocked');

const itemLabel = ref(props.item.label);

const deleteNode = () => {
    deleteHandler(props.item.id);
}

const editMode = ref(false);
const enterEditMode = () => {
    editMode.value = true;
}

const applyChanges = () => {
    labelEditHandler(props.item.id, itemLabel.value);
    editMode.value = false;
}

</script>

<template>
    <div
        class="p-2 my-1 border rounded-md block flex flex-row gap-2 items-center w-90"
        :style="{marginLeft: `${MARGIN * depth}rem`}"
        draggable="true"
    >
        <template v-if="editMode">
            <InputGroup>
                <FloatLabel variant="in">
                    <InputText v-model="itemLabel" id="page_name_label"/>
                    <label for="page_name_label">Page name</label>
                </FloatLabel>
<!--                <input :value="item.label" @input="emit('update:itemLabel', $event.target.value)">-->
                <InputGroupAddon>
                    <Button severity="secondary" icon="pi pi-check" @click="applyChanges" />
                </InputGroupAddon>
            </InputGroup>
        </template>
        <template v-else>
            <span class="mr-auto my-4 pl-2">{{ item.label }}</span>
            <Button icon="pi pi-pencil" rounded variant="outlined" severity="info" size="small" @click="enterEditMode" :disabled="treeLocked" />
            <Button icon="pi pi-trash" rounded variant="outlined" severity="danger" size="small" @click="deleteNode" :disabled="treeLocked" />
        </template>
    </div>
</template>

<style scoped>

</style>
