<script setup lang="ts">
import type { TreeNode } from '@/types';

const props = defineProps<{ treeNode: TreeNode}>();

const MARGIN = 15;

const leftMargin = String(MARGIN * props.treeNode.level);

</script>

<template>
    <div
        class="p-1 border block w-fit treeNode"
        :style="{marginLeft: leftMargin + 'px'}"
        draggable="true"
    >
        <span>{{ treeNode.label }}</span>
    </div>
</template>

<style scoped>
    .treeNode {
        background: #fff;
        cursor: move;
    }
</style>
