<script setup lang="ts">
import { ref, provide } from 'vue';
import VueTreeDnd from 'vue-tree-dnd';
import TreeNode from './DragAndDropTree/TreeNode.vue';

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

const putElementInArray = (arr, element, toIndex) => {
    arr.splice(toIndex, 0, element);
}

const removeElementFromArray = (arr, elementIndex) => {
    arr.splice(elementIndex, 1);
}

const findNode = (subTree, id) => {
    for (const node of subTree) {
        if (node.id === id) {
            return [node, subTree];
        } else if (node.children || node.children.length) {
            const result = findNode(node.children, id);
            if (result) {
                return result;
            }
        }
    }
    return undefined;
}

const moveHandler = (event) => {
    // console.log(event);
    const [node, subTree] = findNode(tree.value, event.id);
    const [targetNode, targetSubTree] = findNode(tree.value, event.targetId);

    removeElementFromArray(subTree, subTree.indexOf(node));

    //process the move depending on the target location
    if (event.position == 'FIRST_CHILD')
    {
        targetNode.children.unshift(node);
    }
    else if (event.position == 'LAST_CHILD')
    {
        targetNode.children.push(node);
    }
    else if (event.position == 'RIGHT')
    {
        putElementInArray(targetSubTree, node, targetSubTree.indexOf(targetNode) + 1);
    }
    else if (event.position == 'LEFT')
    {
        targetSubTree.unshift(node);
    }
}

const deleteNodeHandler = (id: number) => {
    console.log(id);
};

provide('deleteNode', deleteNodeHandler);

</script>

<template>
    <VueTreeDnd
        :component="TreeNode"
        v-model="tree"
        @move="moveHandler"
    />
</template>

<style scoped>

</style>
