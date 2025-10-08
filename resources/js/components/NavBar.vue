<script setup lang="ts">
import MenuBar from 'primevue/menubar';
import Menu from 'primevue/menu';
import { ref, computed } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import AppLogoIcon from '@/components/AppLogoIcon.vue';

//function to manually visit an inertia route
const navItemVisit = (route: string) => {
    console.log(route.item.route);
    router.visit(route.item.route);
};

const page = usePage();
const user = computed(() => page.props.auth.user);

const alignRightClass = ref('self-end');

const items = ref([
    {
        label: 'Home',
        route: '/',
        command: navItemVisit,
    },{
        label: 'Dashboard',
        route: '/dashboard',
        command: navItemVisit,
    },
    {
        label: 'Books',
        items: [
            {
                label: 'Index',
                route: '/books',
                command: navItemVisit,
            },
            {
                label: 'Create',
                route: '/books/create',
                command: navItemVisit,
            },
        ]
    },
    {
        label: 'Zekeringen',
        items: [
            {
                label: 'Index',
                route: '/zekeringen',
                command: navItemVisit,
            },
            {
                label: 'Create',
                route: '/zekeringen/create',
                command: navItemVisit,
            },
        ]
    },
    {
        label: 'test',
        items: [
            {
                label: 'test2',
                items: [
                    {
                        label: 'test3',
                        items: [
                            {
                                label: 'test4',
                                route: '/test',
                                command: navItemVisit,
                            }
                        ]
                    }
                ]
            },
        ]
    },
    {
        label: 'Management',
        route: '/management',
        command: navItemVisit,
    },
    {
        label: 'USER_NAME',
        items: [
            {
                label: 'Account overview',
                route: '/users/1',
                command: navItemVisit,
            },
            {
                label: 'Logout',
                route: '/logout',
                command: navItemVisit,
            }
        ]
    }
]);

const userSettingsMenu = ref();
const userSettingsMenuItems = [
    {
        label: 'Account overview',
        route: '/users/1',
        command: navItemVisit,
    },
    {
        label: 'Logout',
        route: '/logout',
        command: navItemVisit,
    }
];

const toggleUserSettingsMenu = (event) => {
    userSettingsMenu.value.toggle(event);
}

</script>

<template>
<MenuBar :model="items" class="">
    <template #start>
        <div class="flex items-center px-3">
            <Link href="/">
                <AppLogoIcon class="w-20 h-15 fill-current text-black"/>
            </Link>
        </div>
    </template>
    <template #item="{ item, props, hasSubmenu, root}">
        <a class="flex items-center" v-bind="props.action" :class="[item.route && item.route == '/management' ? alignRightClass : '']">
            <span>{{ item.label == "USER_NAME" ? user.name : item.label }}</span>
            <i
                v-if="hasSubmenu"
                class="pi text-xs text-surface-400"
                :class="{'pi-angle-down': root, 'pi-angle-right': !root, 'ml-auto': !root}"
            />
<!--            <template v-if="hasSubmenu">-->
<!--                <span v-if="root" class="pi pi-fw pi-angle-down" />-->
<!--                <span v-else class="pi pi-angle-right ml-auto" />-->
<!--            </template>-->
        </a>
    </template>
<!--    <template #end>-->
<!--        <div class="flex items-center gap-2">-->
<!--            <div class="p-menubar-item">-->
<!--                <div class="p-menubar-item-content">-->
<!--                    <Link class="flex items-center p-menubar-item-link" href="/management">-->
<!--                        {{"Management"}}-->
<!--                    </Link>-->
<!--                </div>-->
<!--            </div>-->
<!--            <div class="p-menubar-item">-->
<!--                <div class="p-menubar-item-content">-->
<!--                    <a class="flex items-center p-menubar-item-link" @click="toggleUserSettingsMenu">-->
<!--                        <span>{{"Username"}}</span>-->
<!--                        <i class="pi pi-fw pi-angle-down"/>-->
<!--                    </a>-->
<!--                </div>-->
<!--                <Menu ref="userSettingsMenu" id="user_settings_menu" :model="userSettingsMenuItems" :popup="true"/>-->
<!--            </div>-->
<!--        </div>-->
<!--    </template>-->
</MenuBar>
</template>

<style scoped>

</style>
