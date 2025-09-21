<script setup lang="ts">
import NavBar from '@/components/NavBar.vue';
import Footer from '@/components/Footer.vue';

</script>

<template>
    <div class="flex min-h-screen w-full flex-col bg-surface-100">
        <NavBar/>
        <main class="mx-auto my-10 flex h-full w-full max-w-7xl flex-1 flex-col gap-4 rounded-xl">
            <slot />
        </main>
        <Footer/>
    </div>
</template>
