<script setup lang="ts">
import type { TreeNode } from '@/types';
import { inject, defineComponent } from 'vue';

const props = defineProps<{ item: any, depth: number, expanded: boolean }>();
defineEmits(['setExpanded']);

const MARGIN = 2;

const deleteHandler = inject('deleteNode');
const dragStartHandler = inject('dragStart');
const dragEndHandler = inject('dragEnd');

const deleteNode = () => {
    deleteHandler(props.item.id);
}

</script>

<template>
    <div
        class="p-1 border block w-fit treeNode"
        :style="{marginLeft: `${MARGIN * depth}rem`}"
        draggable="true"
    >
        <span>{{ item.label }} {{ item.id }}</span>
    </div>
</template>

<style scoped>
    .treeNode {
        background: #fff;
        cursor: move;
    }
</style>
