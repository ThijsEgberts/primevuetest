<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import PlaceholderPattern from '../components/PlaceholderPattern.vue';
import Button from 'primevue/button';
import { index } from '@/actions/App/Http/Controllers/MailListController';
import DragAndDropTree from '@/components/DragAndDropTree/DragAndDropTree.vue';
import MenubarEditTree from '@/components/MenubarEditTree.vue';
import { ref } from 'vue';
import Editor from 'primevue/editor'

const editorModel = ref();

</script>

<template>
    <Head title="Dashboard" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
            <div>
                <Editor v-model="editorModel" editor-style="height: 320px" />
                <Button label="print editor model" @click="console.log(editorModel)" />
            </div>
            <div>
                <Button label="Fetch all maillists" @click="router.visit(index())"/>
                <DragAndDropTree />
<!--                <MenubarEditTree />-->
                <br />
                <MenubarEditTree />

            </div>
            <div class="grid auto-rows-min gap-4 md:grid-cols-3">
                <div class="relative aspect-video overflow-hidden rounded-xl border border-surface-950">
                    <PlaceholderPattern />
                </div>
                <div class="relative aspect-video overflow-hidden rounded-xl border border-surface-950">
                    <PlaceholderPattern />
                </div>
                <div class="relative aspect-video overflow-hidden rounded-xl border border-surface-950">
                    <PlaceholderPattern />
                </div>
            </div>
            <div class="relative min-h-[100vh] flex-1 rounded-xl border border-surface-950 md:min-h-min dark:border-sidebar-border">
                <PlaceholderPattern />
            </div>
        </div>
    </AppLayout>
</template>
