<script setup lang="ts">
import {ref, computed} from 'vue';
import Select from 'primevue/select';
import {SHORT_MONTH_STRINGS} from '@/lib/timeDicts';
import { Link } from '@inertiajs/vue3';

const categories = ["All categories", "Climbing course", "Climbing weekend", "InterSACciaal", "Mountaineering", "Training", "Other activities"];
const selectedCategory = ref(categories[0]); //put all categories as default

const getMonth = (date: string) => {
    const index = Number(date.slice(5, 7)) -1; //months are 1 indexed, but the array is 0 indexed
    return SHORT_MONTH_STRINGS[index];
};

const getDate = (date: string) => {
    return date.slice(8, 10);
}

//TODO Make randomized colors
const iconColors = ['amber-600', 'primary-800'];

const selectedAgendaItems = computed(() => {
    return agendaItems.value.filter((item) => selectedCategory.value === item.category || selectedCategory.value === categories[0]);
})

const agendaItems = ref([
    {
        title: 'Indoor toprope course',
        date: '2020-05-01',
        id: '1',
        category: 'Climbing course',
    },
    {
        title: 'SP5 Freyr',
        date: '2020-09-15',
        id: '2',
        category: 'Climbing weekend',
    },
    {
        title: 'ESAC dies',
        date: '2020-02-27',
        id: '3',
        category: 'InterSACciaal',
    },
    {
        title: 'USAC dies',
        date: '2020-02-27',
        id: '3',
        category: 'InterSACciaal',
    },
    {
        title: 'TSAC dies',
        date: '2020-02-27',
        id: '3',
        category: 'InterSACciaal',
    },
]);

</script>

<template>
    <div class="min-h-150 flex flex-col gap-4">
        <Select v-model="selectedCategory" :options="categories" placeholder="Select a category" class="w-full md:w-56"/>
        <div class="flex flex-col gap-1">
            <Link v-for="agendaItem in selectedAgendaItems" :key="agendaItem.id" :href="'/agenda/' + agendaItem.id" class="flex flex-row gap-6 border-2 border-surface-200/0 hover:border-surface-200 rounded-xl p-3">
                <div class="bg-yellow-600 flex flex-col items-center size-19 rounded-lg text-white">
                    <span class="text-4xl font-semibold tracking-widest">{{ getDate(agendaItem.date )}}</span>
                    <span class="text-2xl tracking-widest">{{ getMonth(agendaItem.date) }}</span>
                </div>
                <div class="flex flex-col justify-center gap-1 pb-3">
                    <span class="text-2xl">{{agendaItem.title}}</span>
                    <span class="rounded-xl border-2 px-2 border-surface-400 text-surface-500 w-fit">{{agendaItem.category}}</span>
                </div>
            </Link>
        </div>
    </div>
</template>

<style scoped>

</style>
