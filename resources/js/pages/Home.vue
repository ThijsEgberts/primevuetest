<script setup lang="ts">

import NavBar from '@/components/NavBar.vue';
import Footer from '@/components/Footer.vue';
import Button from 'primevue/button'
import {router} from '@inertiajs/vue3';

</script>

<template>
    <div class="flex min-h-screen w-full flex-col">
        <NavBar/>
        <div>
            <div class="bg-[url(/assets/img/header-img8.jpeg)] w-full h-[700px] bg-cover bg-center bg-no-repeat">
                <div class="grid grid-cols-4 grid-rows-6 py-20 mx-auto max-w-7xl gap-10 sm:px-10 2xl:px-0">
                    <div class="col-start-1 row-start-1 col-span-3 row-span-4 flex flex-col gap-3 text-primary tracking-[0.2em]">
                        <span class="font-semibold text-4xl">Welcome to the</span>
                        <div class="flex flex-col gap-1 font-bold text-8xl">
                            <span>Eindhoven</span>
                            <span>Studenten</span>
                            <span>Alpen Club</span>
                        </div>
                    </div>
                    <div class="col-span-2 col-start-4 row-span-3 row-start-3 pb-15">
                        <div class="bg-surface-900/50 text-white p-5 flex flex-col">
                            <p class="text-3xl">
                                The student climbing and mountaineering association of Eindhoven
                                <br> <br>
                                Join us!
                            </p>
                            <Button
                                class="bg-white text-surface-950 mt-5 text-2xl px-1 py-1 tracking-widest"
                                @click="router.visit('/lidworden')"
                            >
                                Become a member
                            </Button>
                        </div>
                    </div>
                </div>
            </div>
            <div>
<!--                who we are/agenda preview...-->
            </div>
            <div>
<!--                instagram embed-->
            </div>
            <div>
<!--                faq-->
            </div>
        </div>
        <Footer/>

    </div>
</template>

<style scoped>

</style>
