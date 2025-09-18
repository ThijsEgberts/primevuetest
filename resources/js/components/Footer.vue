<script setup lang="ts">

import AppLogoIcon from '@/components/AppLogoIcon.vue';
import Button from 'primevue/button';
</script>

<template>
    <footer class="bg-primary">
        <div class="grid grid-cols-4 gap-10 mx-auto max-w-7xl my-15">
            <div class="flex flex-col">
                <AppLogoIcon class="w-30 h-20 fill-current text-white"/>
                <p class="text-white">
                    © 2025 ESAC
                    <br/>
                    Eindhovense Studenten
                    <br/>
                    Alpen Club
                </p>
            </div>
            <div class="flex flex-col text-white gap-4">
                <p class="font-bold"> Reach out </p>
                <p>
                    T: 06-12345678
                    <br/>
                    M: bestuur@esac.nl
                </p>
                <p>
                    B: NL75 RABO 0117 0524 85
                </p>
                <p>
                    KvK: 40236076
                </p>
            </div>
            <div class="flex flex-col text-white gap-4">
                <p class="font-bold">Social media</p>
                <Button class="bg-white text-black mr-15">
                    <i class="pi pi-instagram"/>
                    <span>Instagram</span>
                </Button>
                <Button class="bg-white text-black mr-15">
                    <i class="pi pi-youtube"/>
                    <span>Youtube</span>
                </Button>
            </div>
            <div class="flex flex-col text-white gap-4">
                <p class="font-bold">Supported by</p>
                <div class="grid grid-cols-6 grid-rows-6 gap-6">
                    <div class="row-start-2 col-start-1 col-span-2 row-span-3">
                        <a href="https://www.neoliet.nl">
                            <img src="/assets/img/neoliet.png" alt="Neoliet logo">
                        </a>
                    </div>
                    <div class="col-start-3 row-start-1 col-span-4 row-span-4">
                        <a href="https://ssceindhoven.tue.nl/">
                            <img src="/assets/img/ssc.png" alt="SSC logo">
                        </a>
                    </div>
                    <div class="col-start-2 row-span-4 col-span-4 row-start-5">
                        <a href="https://www.klimwinkel.nl">
                            <img src="/assets/img/klimwinkel.png" alt="Klimwinkel logo">
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </footer>
</template>

<style scoped>

</style>
