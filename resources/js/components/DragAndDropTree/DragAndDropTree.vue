<script setup lang="ts">

import { ref } from 'vue';
import TreeNode from '@/components/DragAndDropTree/TreeNode.vue';
import { flattenTree } from './utils'

const treeNodes = ref([
    {
        label: 'Test node 1',
        children: [],
    },
    {
        label: 'Test node 2',
        children: [
            {
                label: 'Child Node 1',
                children: []
            },
            {
                label: 'Child Node 2',
                children: [
                    {
                        label: 'Subchild Node 1',
                        children: []
                    },
                    {
                        label: 'Subchild Node 2',
                        children: []
                    }
                ]
            }
        ],
    },
    {
        label: 'Test node 3',
        children: [],
    },
]);

const flattenedTree = ref(flattenTree(treeNodes.value));
console.log(flattenedTree.value);

// for (let node of flattenedTree.value) {
//     // node.addEventListener('dragstart', (e) => {
//     //    console.log(node.label);
//     // });
// }

</script>

<template>
    <div class="flex flex-col my-3 py-3 bg-surface-200 gap-2">
<!--        <TreeNode-->
<!--            v-for="(treeNode, index) in treeNodes"-->
<!--            :tree-node="treeNode"-->
<!--            :level="0"-->
<!--            :key="index"-->
<!--        />-->
        <TreeNode
            v-for="(node) in flattenedTree"
            :tree-node="node"
        />
    </div>
</template>

<style scoped>

</style>
