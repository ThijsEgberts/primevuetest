<script setup lang="ts">
import { ref, provide } from 'vue';
import VueTreeDnd from 'vue-tree-dnd';
// import TreeNode from 'DragAndDropTree/TreeNode.vue';
import TreeNode from '@/components/DragAndDropTree/TreeNode.vue';
import { Checkbox, Card } from 'primevue';
import { Head } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';

const props = defineProps<{ menuItems: array }>();

const tree = ref(props.menuItems);
console.log(tree.value);
// const tree = ref([
//     {
//         id: 4,
//         label: 'Agenda',
//         expanded: true,
//         children: []
//     },
//     {
//         id: 1,
//         label: 'For members',
//         expanded: true,
//         children: [
//             {
//                 id: 2,
//                 label: 'Library',
//                 expanded: true,
//                 children: []
//             },
//             {
//                 id: 3,
//                 label: 'Members list',
//                 expanded: true,
//                 children: []
//             }
//         ]
//     },
//     {
//         id: 5,
//         label: 'About',
//         expanded: true,
//         children: [
//             {
//                 id: 6,
//                 label: 'Courses',
//                 expanded: true,
//                 children: [
//                     {
//                         id: 7,
//                         label: 'Alpine courses',
//                         expanded: true,
//                         children: []
//                     },
//                     {
//                         id: 8,
//                         label: 'Indoor courses',
//                         expanded: true,
//                         children: []
//                     },
//                     {
//                         id: 9,
//                         label: 'Outdoor courses',
//                         expanded: true,
//                         children: []
//                     }
//                 ]
//             }
//         ]
//     }
// ]);

const treeLocked = ref(false);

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
    //TODO make confirmation modal for deletion
};

const labelEditHandler = (id: number, newLabel: string) => {
    // eslint-disable-next-line @typescript-eslint/no-unused-vars
    const [node, subTree] = findNode(tree.value, id);
    node.label = newLabel;
    console.log(tree.value);
}

provide('deleteNode', deleteNodeHandler);
provide('labelEdit', labelEditHandler);
// provide('changeLockState', (state: boolean) => { treeLocked.value = state; });
provide('treeLocked', treeLocked);

</script>

<template>
    <Head title="Menubar admin" />
    <AppLayout>
        <Card class="flex">
            <template #title>Menubar edit</template>
            <template #content>
                <div class="flex items-center gap-2">
                    <label for="lockTreeCheckbox">Lock tree</label>
                    <Checkbox binary v-model="treeLocked" id="lockTreeCheckbox"/>
                </div>
                <VueTreeDnd
                    :component="TreeNode"
                    :locked="true"
                    v-model="tree"
                    @move="moveHandler"
                />

            </template>
        </Card>
    </AppLayout>
</template>

<style scoped>

</style>
