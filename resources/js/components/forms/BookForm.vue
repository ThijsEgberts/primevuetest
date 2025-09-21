<script setup lang="ts">

import { useForm } from '@inertiajs/vue3';
import { computed, onMounted } from 'vue';
import type { Book } from '@/types';
import { update, store } from '@/actions/App/Http/Controllers/BookController';
import InputText from 'primevue/inputtext';
import InputNumber from 'primevue/inputnumber';

const props = defineProps<{ book?: Book}>();

const submitForm = () => {
    if (props.book) form.submit(update(props.book.id));
    else form.submit(store());
}

// const form = useForm(() => {
const form = useForm({
    title: null,
    year: null,
    code: null,
    country: null,
    type: null,
});

onMounted(() => {
    if (props.book) {
        form.defaults({
           title: props.book.title,
           year: props.book.year,
           code: props.book.code,
           country: props.book.country,
           type: props.book.type,
        });

        form.reset(); //actually put the new defaults in the form
    }
});

//fields exposed via templaterefs
defineExpose({
    submitForm
});

</script>

<template>
    <form class="flex flex-col gap-2">
        <div class="flex flex-col">
            <label for="title">Title</label>
            <InputText id="title" type="text" v-model="form.title" />
            <span class="text-red-600 text-sm mt-1" v-if="form.errors.title">{{ form.errors.title }}</span>
        </div>
        <div class="flex flex-auto flex-wrap gap-4">
            <div class="flex flex-col">
                <label for="year">Year</label>
                <InputNumber id="year" type="text" v-model="form.year" :use-grouping="false" />
                <span class="text-red-600 text-sm mt-1" v-if="form.errors.year">{{ form.errors.year }}</span>
            </div>
            <div class="flex flex-col grow">
                <label for="country">Country</label>
                <InputText id="country" type="text" v-model="form.country" />
                <span class="text-red-600 text-sm mt-1" v-if="form.errors.country">{{ form.errors.country }}</span>
            </div>
            <div class="flex flex-col grow">
                <label for="type">Type</label>
                <InputText id="type" type="text" v-model="form.type"  />
                <span class="text-red-600 text-sm mt-1" v-if="form.errors.type">{{ form.errors.type}}</span>
            </div>
            <div class="flex flex-col grow">
                <label for="code">Code</label>
                <InputText id="code" type="text" v-model="form.code" />
                <span class="text-red-600 text-sm mt-1" v-if="form.errors.code">{{ form.errors.code }}</span>
            </div>
        </div>
<!--        <div class="flex flex-row gap-4 mt-4">-->
<!--            <Button label="save" type="submit"/>-->
<!--            <Button label="cancel" severity="danger" />-->
<!--        </div>-->
    </form>
</template>

<style scoped>

</style>
