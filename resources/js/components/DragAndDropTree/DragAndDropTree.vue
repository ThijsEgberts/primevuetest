<script setup lang="ts">

import { ref } from 'vue';
import TreeNode from '@/components/DragAndDropTree/TreeNode.vue';
import { flattenTree } from './utils'

const tree = ref([
    {
        id: 1,
        label: '<UNK>',
        expanded: true,
        children: [
            {
                id: 2,
                label: '<UNK>',
                expanded: true,
                children: []
            },
            {
                id: 3,
                label: '<UNK>',
                expanded: true,
                children: []
            }
        ]
    },
    {
        id: 4,
        label: '<UNK>',
        expanded: true,
        children: []
    },
    {
        id: 5,
        label: '<UNK>',
        expanded: true,
        children: [
            {
                id: 6,
                label: '<UNK>',
                expanded: true,
                children: [
                    {
                        id: 7,
                        label: '<UNK>',
                        expanded: true,
                        children: []
                    },
                    {
                        id: 8,
                        label: '<UNK>',
                        expanded: true,
                        children: []
                    },
                    {
                        id: 9,
                        label: '<UNK>',
                        expanded: true,
                        children: []
                    }
                ]
            }
        ]
    }
]);

const flattenedTree = ref(flattenTree(tree.value));
console.log(flattenedTree.value);

const MARGIN = 2;

// for (let node of flattenedTree.value) {
//     // node.addEventListener('dragstart', (e) => {
//     //    console.log(node.label);
//     // });
// }

const currentlyDraggedNode = ref(null);

const startDrag = (event, item) => {
    currentlyDraggedNode.value = item.id;
    // console.log(item.id);
    console.log(currentlyDraggedNode.value);
    event.dataTransfer.dropEffect = 'move';
    event.dataTransfer.effectAllowed = 'move';
    // event.dataTransfer.setData('itemID', item.id);
}

const endDrag = (event, item) => {
    currentlyDraggedNode.value = null;
    console.log(currentlyDraggedNode.value);
}

const dragOver = (event) => {
    event.preventDefault();

}

const getDragAfterElement = (y) => {

}

</script>

<template>
    <div
        class="flex flex-col my-3 py-3 bg-surface-200 gap-2"
        @dragover="dragOver($event)"
    >
<!--        <TreeNode-->
<!--            v-for="(treeNode, index) in treeNodes"-->
<!--            :tree-node="treeNode"-->
<!--            :level="0"-->
<!--            :key="index"-->
<!--        />-->
<!--        <TreeNode-->
<!--            v-for="(node) in flattenedTree"-->
<!--            :tree-node="node"-->
<!--        />-->
        <div
            v-for="node in flattenedTree"
            :key="node.id"
            class="p-1 border block w-fit treeNode cursor-move"
            :class="{ dragging: currentlyDraggedNode == node.id}"
            :style="{marginLeft: `${MARGIN * node.level}rem`}"
            draggable="true"
            @dragstart="startDrag($event, node)"
            @dragend="endDrag($event, node)"
        >
            <span>{{node.label}} {{ node.id }}</span>
        </div>
    </div>
</template>

<style scoped>

</style>
