<script setup lang="ts">

import NavBar from '@/components/NavBar.vue';
import Footer from '@/components/Footer.vue';
import Button from 'primevue/button';
import Galleria from 'primevue/galleria';
import Accordion from 'primevue/accordion';
import AccordionPanel from 'primevue/accordionpanel';
import AccordionHeader from 'primevue/accordionheader';
import AccordionContent from 'primevue/accordioncontent';
import Divider from 'primevue/divider';
import { Link, router } from '@inertiajs/vue3';
import HomePageAgenda from '@/components/HomePageAgenda.vue';
import {ref} from 'vue';

const images = ref([
    {
        title: 'Stunts',
        src: '/assets/img/header-img1.jpeg',
        alt: 'Img 1',
    },
    {
        title: 'Ski mountaineering courses',
        src: '/assets/img/header-img2.jpeg',
        alt: 'Img 2',
    },
    {
        title: 'Sport climbing',
        src: '/assets/img/header-img3.jpeg',
        alt: 'Img 3',
    },
    {
        title: 'Climbing competitions',
        src: '/assets/img/header-img4.jpeg',
        alt: 'Img 4',
    },
    {
        title: 'Piste skiing',
        src: '/assets/img/header-img5.jpeg',
        alt: 'Img 5',
    },
    {
        title: 'Outdoor climbing',
        src: '/assets/img/header-img6.jpeg',
        alt: 'Img 6',
    },
    {
        title: 'Alpinism',
        src: '/assets/img/header-img7.jpeg',
        alt: 'Img 7',
    },
    {
        title: 'More alpinism',
        src: '/assets/img/header-img8.jpeg',
        alt: 'Img 8',
    },
    {
        title: 'Lots of gezelligheid',
        src: '/assets/img/header-img9.jpeg',
        alt: 'Img 9',
    },
    {
        title: 'Bouldering',
        src: '/assets/img/header-img10.jpeg',
        alt: 'Img 10',
    },
])

</script>

<template>
    <div class="flex min-h-screen w-full flex-col">
        <NavBar/>
        <div>
            <div class="bg-[url(/assets/img/header-img7.jpeg)] w-full h-[700px] bg-cover bg-center bg-no-repeat">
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
                        <div class="bg-surface-950/50 text-white p-5 flex flex-col">
                            <p class="text-3xl">
                                The student climbing and mountaineering association of Eindhoven
                                <br> <br>
                                Join us!
                            </p>
                            <Button
                                class="bg-white text-black mt-5 text-2xl px-1 py-1 tracking-widest border-0"
                                @click="router.visit('/lidworden')"
                            >
                                Become a member
                            </Button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="grid grid-cols-2 flex-row mx-auto max-w-4xl gap-x-10 sm:px-10 2xl:px-0 pt-15 pb-5">
<!--                who we are/agenda preview...-->
                <div class="flex flex-col gap-4">
                    <span class="text-4xl font-bold">
                        Who we are
                    </span>
                    <p>
                        Welcome to the <strong>Eindhoven Studenten Alpen Club</strong>, or ESAC.
                        At ESAC we're all about sport climbing, bouldering, mountaineering, hiking and winter sports - basically everything connected to the mountains.
                        Whether in the gym or in nature, we enjoy climbing and spending time together.
                    </p>
                    <p>
                        Throughout the year, we organise plenty of activities: climbing weekends, a summer and winter climbing week, a winter sports week,
                        weekly climbing and bouldering trainings, competitions, and of course social events like borrels and parties.
                    </p>
                    <p>
                        <strong>Want to know more?</strong>
                        <br>
                        Explore our website or get in touch with the
                        <Link class="underline" href="/board">board</Link>!
                    </p>
                </div>
                <div class="flex flex-col gap-4">
                    <span class="text-4xl font-bold">
                        Agenda
                    </span>
                    <HomePageAgenda />
                </div>
                <div class="flex flex-row">
                    <span class="text-4xl font-semibold">What we offer</span>
                    <svg viewBox="0 -7 24 31" xmlns="http://www.w3.org/2000/svg" class="size-20 text-black fill-current">
                        <path id="primary" d="M18.71,17.29a1,1,0,0,0-1.42,0L16,18.59v-3.1A14.14,14.14,0,0,0,6.32,2.05,1,1,0,1,0,5.68,4,12.14,12.14,0,0,1,14,15.49v3.1l-1.29-1.3a1,1,0,0,0-1.42,1.42l3,3a1,1,0,0,0,1.42,0l3-3A1,1,0,0,0,18.71,17.29Z" style="fill: rgb(0, 0, 0);"></path>
                    </svg>
                </div>
                <div class="px-4 pt-4">
                    <Link href="/agenda">See more events <i class="pi pi-arrow-right" /></Link>
                </div>
            </div>
            <div>
                <Galleria
                    :value="images"
                    :num-visible="5"
                    :circular="true"
                    container-style="max-width: auto"
                    :show-item-navigators="true"
                    :show-thumbnails="false"
                    :show-indicators="true"
                    :auto-play="true"
                    :transition-interval="3000"
                >
                    <template #item="slotProps">
                        <div
                            :style="{backgroundImage: 'url(' + slotProps.item.src + ')', backgroundSize: 'cover', objectPosition: 'center'}"
                            class="w-full h-[800px]"
                        >
                            <div class="bg-linear-to-r from-black/100 via-black/30 to-black/0 w-full h-full flex flex-col justify-center">
                                <span class="text-white text-5xl font-bold pl-40 text-wrap max-w-lg">
                                    {{slotProps.item.title}}
                                </span>
                            </div>
                        </div>
                    </template>
                </Galleria>
            </div>
            <div class="flex flex-col items-center pt-10 sm:px-10 2xl:px-0 mx-auto max-w-7xl pb-10 gap-10">
                <span class="text-black text-4xl font-bold">Come climbing with us!</span>
                <div class="grid grid-cols-3">
<!--                <div class="flex flex-row items-center justify-between gap-10">-->
                    <div class="flex flex-col text-center items-center justify-between gap-5">
                        <span class="text-3xl col-span-3">Join one of our <strong>courses</strong></span>
                        <p>
                            At the start of every semester, we offer <strong class="text-yellow-600">beginner climbing courses</strong> for all new members.
                            In this course, you'll learn everything you need to climb safely and independently in any climbing hall.
                        </p>
                        <p>
                            Once you've mastered <strong class="text-yellow-600">indoor lead climbing</strong> and want to venture outdoors, we've got you covered!
                            After completing the <strong class="text-yellow-600">outdoor single pitch course</strong> and passing the exam, you can join ESAC weekends as an independent climber.
                            From there, you can move to the <strong class="text-yellow-600">Multi-Pitch course</strong> where you'll learn how to climb multiple rope lengths.
                        </p>
                        <Button class="w-fit">
                            All courses <i class="pi pi-arrow-right"/>
                        </Button>
                    </div>
                    <div class="flex items-center justify-center">
                        <div class="size-70 overflow-hidden rounded-full">
                            <img class="inline mx-0 my-auto h-full w-auto object-cover object-center" src="/assets/img/header-img4.jpeg" alt="gif">
                        </div>
                    </div>
                    <div class="flex flex-col text-center items-center justify-between gap-5">
                        <span class="text-3xl col-span-3">Join one of our <strong>trainings</strong></span>
                        <p>
                            Want to start climbing with ESAC? Join our weekly trainings for advanced and beginner climbers!
                            The <strong class="text-yellow-600">beginners' training is every Monday at 20:30 in Neoliet South</strong>.
                            Try it out during the open trainings at the start of each semester!
                            A toprope certificate is required, which you can easily obtain through ESAC at the beginning of the year or during the spring introduction.
                        </p>
                        <Button class="w-fit">
                            All courses <i class="pi pi-arrow-right"/>
                        </Button>
                    </div>
                </div>
                <Divider />
            </div>
            <div>
<!--                instagram embed-->
            </div>
            <div class="flex flex-col mx-auto max-w-xl sm:px-10 2xl:px-0 items-center gap-5 pb-10">
                <span class="text-4xl font-semibold pb-5">Frequently asked questions</span>
                <Accordion class="w-full">
                    <AccordionPanel value="0">
                        <AccordionHeader>What does ESAC do? What is ESAC?</AccordionHeader>
                        <AccordionContent>
                            <p>
                                The ESAC is the Eindhovense Studenten Alpen Club.
                                The ESAC is the place to be if you're interested in climbing, bouldering, and/or alpinism.
                                At ESAC you can join sport climbing and bouldering trainings, but we also organise climbing weekends and many other climbing and social activities.
                                You can find more information about our association <Link href="/about" class="underline">here</Link>.
                            </p>
                        </AccordionContent>
                    </AccordionPanel>
                </Accordion>
                <Accordion class="w-full">
                    <AccordionPanel value="0">
                        <AccordionHeader>When/how can i become a member?</AccordionHeader>
                        <AccordionContent>
                            <p>
                                You can become a member at any time.
                                To join ESAC you can sign up by pressing the "become a member" button in the top right, or by clicking <Link href="/lidworden" class="underline">this link</Link>.
                                To become a member you need an SSCE sports card.
                            </p>
                        </AccordionContent>
                    </AccordionPanel>
                </Accordion>
                <Accordion class="w-full">
                    <AccordionPanel value="0">
                        <AccordionHeader>Can I sign up for any activity/course?</AccordionHeader>
                        <AccordionContent>
                            <p>
                                Members can sign up for any activity or course through the corresponding agenda-items in the <Link href="/agenda" class="underline">agenda</Link>.
                                Be sure to check the requirements in the agenda-items since activities or courses (for example weekends) may require specific climbing certificates.
                            </p>
                        </AccordionContent>
                    </AccordionPanel>
                </Accordion>
                <Button class="mt-10">
                    See more <i class="pi pi-arrow-right" />
                </Button>
            </div>
        </div>
        <Footer/>

    </div>
</template>

<style scoped>

</style>
