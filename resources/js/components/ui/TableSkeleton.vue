<template>
    <div class="overflow-hidden animate-pulse">
        <!-- Header Skeleton -->
        <div
            class="flex flex-col gap-2 px-4 py-4 border border-b-0 border-gray-200 rounded-b-none rounded-xl dark:border-gray-800 sm:flex-row sm:items-center sm:justify-between"
        >
            <div class="flex items-center gap-3">
                <div
                    class="h-4 w-10 bg-gray-200 rounded dark:bg-gray-700"
                ></div>
                <div
                    class="h-9 w-16 bg-gray-200 rounded-lg dark:bg-gray-700"
                ></div>
                <div
                    class="h-4 w-14 bg-gray-200 rounded dark:bg-gray-700"
                ></div>
            </div>
            <div class="flex gap-3">
                <div
                    class="h-11 w-64 bg-gray-200 rounded-lg dark:bg-gray-700"
                ></div>
                <div
                    class="h-11 w-32 bg-gray-200 rounded-lg dark:bg-gray-700"
                ></div>
            </div>
        </div>

        <!-- Table Skeleton -->
        <div class="max-w-full overflow-x-auto">
            <table class="w-full min-w-full">
                <thead>
                    <tr>
                        <th
                            v-for="i in columns"
                            :key="i"
                            class="px-4 py-3 border border-gray-100 dark:border-gray-800"
                        >
                            <div
                                class="h-3 w-20 bg-gray-200 rounded dark:bg-gray-700"
                            ></div>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="row in rows" :key="row">
                        <td
                            v-for="col in columns"
                            :key="col"
                            class="px-4 py-3 border border-gray-100 dark:border-gray-800"
                        >
                            <div
                                :class="[
                                    'bg-gray-200 rounded dark:bg-gray-700',
                                    getRandomWidth(),
                                ]"
                                class="h-4"
                            ></div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Pagination Skeleton -->
        <div
            class="flex items-center justify-between px-4 py-4 border border-t-0 border-gray-200 rounded-t-none rounded-xl dark:border-gray-800"
        >
            <div class="h-4 w-40 bg-gray-200 rounded dark:bg-gray-700"></div>
            <div class="flex items-center gap-2">
                <div
                    class="h-8 w-16 bg-gray-200 rounded-lg dark:bg-gray-700"
                ></div>
                <div
                    class="h-8 w-8 bg-gray-200 rounded-lg dark:bg-gray-700"
                ></div>
                <div
                    class="h-8 w-8 bg-gray-200 rounded-lg dark:bg-gray-700"
                ></div>
                <div
                    class="h-8 w-16 bg-gray-200 rounded-lg dark:bg-gray-700"
                ></div>
            </div>
        </div>
    </div>
</template>

<script setup>
defineProps({
    rows: { type: Number, default: 5 },
    columns: { type: Number, default: 6 },
});

const widths = ["w-16", "w-20", "w-24", "w-28", "w-32", "w-36"];
const getRandomWidth = () => widths[Math.floor(Math.random() * widths.length)];
</script>
