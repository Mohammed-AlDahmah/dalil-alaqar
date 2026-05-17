<template>
    <div class="min-h-screen xl:flex">
        <LoadingBar />
        <app-sidebar />
        <Backdrop />
        <div
            class="flex-1 transition-all duration-300 ease-in-out bg-gray-50 dark:bg-gray-900"
            :class="[
                isExpanded || isHovered
                    ? 'lg:[padding-inline-start:290px]'
                    : 'lg:[padding-inline-start:90px]',
            ]"
        >
            <app-header />
            <div class="p-4 mx-auto max-w-(--breakpoint-2xl) md:p-6">
                <!-- Skeleton أثناء التنقل -->
                <PageSkeleton v-if="isNavigating" />
                <!-- المحتوى الفعلي -->
                <div v-else>
                    <slot></slot>
                </div>
            </div>
        </div>
        <NotificationHost position="top-end" />
    </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from "vue";
import { router } from "@inertiajs/vue3";
import AppSidebar from "./AppSidebar.vue";
import AppHeader from "./AppHeader.vue";
import { useSidebar } from "@/composables/useSidebar";
import Backdrop from "./Backdrop.vue";
import NotificationHost from "@/components/notification/NotificationHost.vue";
import LoadingBar from "@/components/ui/LoadingBar.vue";
import PageSkeleton from "@/components/ui/PageSkeleton.vue";

const { isExpanded, isHovered } = useSidebar();

const isNavigating = ref(false);
let timeout = null;

onMounted(() => {
    router.on("start", () => {
        timeout = setTimeout(() => {
            isNavigating.value = true;
        }, 200);
    });

    router.on("finish", () => {
        if (timeout) clearTimeout(timeout);
        isNavigating.value = false;
    });
});

onUnmounted(() => {
    if (timeout) clearTimeout(timeout);
});
</script>
