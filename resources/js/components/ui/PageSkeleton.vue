<template>
    <div class="animate-pulse space-y-6">
        <!-- Breadcrumb Skeleton -->
        <div class="flex items-center justify-between">
            <div class="h-7 w-40 bg-gray-200 rounded dark:bg-gray-700"></div>
            <div class="flex items-center gap-2">
                <div
                    class="h-4 w-16 bg-gray-200 rounded dark:bg-gray-700"
                ></div>
                <div class="h-4 w-4 bg-gray-200 rounded dark:bg-gray-700"></div>
                <div
                    class="h-4 w-24 bg-gray-200 rounded dark:bg-gray-700"
                ></div>
            </div>
        </div>

        <!-- Content Skeleton -->
        <div
            class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03] p-6"
        >
            <slot>
                <TableSkeleton :rows="rows" :columns="columns" />
            </slot>
        </div>
    </div>
</template>

<script setup>
import TableSkeleton from "./TableSkeleton.vue";

defineProps({
    rows: { type: Number, default: 5 },
    columns: { type: Number, default: 6 },
});
</script>
