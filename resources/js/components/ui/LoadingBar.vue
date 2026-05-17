<template>
    <Transition
        enter-active-class="transition-opacity duration-200"
        enter-from-class="opacity-0"
        enter-to-class="opacity-100"
        leave-active-class="transition-opacity duration-300"
        leave-from-class="opacity-100"
        leave-to-class="opacity-0"
    >
        <div v-if="isLoading" class="fixed top-0 left-0 right-0 z-[999999] h-1">
            <div
                class="h-full bg-brand-500 animate-loading-bar rounded-r-full"
            ></div>
        </div>
    </Transition>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from "vue";
import { router } from "@inertiajs/vue3";

const isLoading = ref(false);
let timeout = null;

onMounted(() => {
    router.on("start", () => {
        timeout = setTimeout(() => {
            isLoading.value = true;
        }, 150); // تأخير بسيط لتجنب الوميض في التنقل السريع
    });

    router.on("finish", () => {
        if (timeout) clearTimeout(timeout);
        isLoading.value = false;
    });
});

onUnmounted(() => {
    if (timeout) clearTimeout(timeout);
});
</script>
