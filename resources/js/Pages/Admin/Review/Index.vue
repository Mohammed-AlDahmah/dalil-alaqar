<template>
    <AdminLayout>
        <PageBreadcrumb :title="t('reviews.reviews')" />
        <ComponentCard>
            <div class="overflow-hidden">
                <!-- Table -->
                <div class="max-w-full overflow-x-auto">
                    <table class="w-full min-w-full">
                        <thead>
                            <tr>
                                <th
                                    class="px-4 py-3 text-start border border-gray-100 dark:border-gray-800"
                                >
                                    <p
                                        class="font-medium text-gray-700 text-theme-xs dark:text-gray-400"
                                    >
                                        {{ t("reviews.reviewer") }}
                                    </p>
                                </th>
                                <th
                                    class="px-4 py-3 text-start border border-gray-100 dark:border-gray-800"
                                >
                                    <p
                                        class="font-medium text-gray-700 text-theme-xs dark:text-gray-400"
                                    >
                                        {{ t("common.office") }}
                                    </p>
                                </th>
                                <th
                                    class="px-4 py-3 text-start border border-gray-100 dark:border-gray-800"
                                >
                                    <p
                                        class="font-medium text-gray-700 text-theme-xs dark:text-gray-400"
                                    >
                                        {{ t("reviews.rating") }}
                                    </p>
                                </th>
                                <th
                                    class="px-4 py-3 text-start border border-gray-100 dark:border-gray-800"
                                >
                                    <p
                                        class="font-medium text-gray-700 text-theme-xs dark:text-gray-400"
                                    >
                                        {{ t("reviews.comment") }}
                                    </p>
                                </th>
                                <th
                                    class="px-4 py-3 text-start border border-gray-100 dark:border-gray-800"
                                >
                                    <p
                                        class="font-medium text-gray-700 text-theme-xs dark:text-gray-400"
                                    >
                                        {{ t("common.status") }}
                                    </p>
                                </th>
                                <th
                                    class="px-4 py-3 text-start border border-gray-100 dark:border-gray-800"
                                >
                                    <p
                                        class="font-medium text-gray-700 text-theme-xs dark:text-gray-400"
                                    >
                                        {{ t("common.action") }}
                                    </p>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="review in reviews.data" :key="review.id">
                                <td
                                    class="px-4 py-3 border border-gray-100 dark:border-gray-800"
                                >
                                    <p
                                        class="text-sm font-medium text-gray-700 dark:text-gray-400"
                                    >
                                        {{ review.reviewer_name }}
                                    </p>
                                </td>
                                <td
                                    class="px-4 py-3 border border-gray-100 dark:border-gray-800"
                                >
                                    <p
                                        class="text-gray-700 text-theme-sm dark:text-gray-400"
                                    >
                                        {{ review.office?.name || "-" }}
                                    </p>
                                </td>
                                <td
                                    class="px-4 py-3 border border-gray-100 dark:border-gray-800"
                                >
                                    <div class="flex items-center gap-0.5">
                                        <svg
                                            v-for="star in 5"
                                            :key="star"
                                            class="w-4 h-4"
                                            :class="
                                                star <= review.rating
                                                    ? 'text-yellow-400'
                                                    : 'text-gray-300 dark:text-gray-600'
                                            "
                                            fill="currentColor"
                                            viewBox="0 0 20 20"
                                        >
                                            <path
                                                d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"
                                            />
                                        </svg>
                                    </div>
                                </td>
                                <td
                                    class="px-4 py-3 border border-gray-100 dark:border-gray-800"
                                >
                                    <p
                                        class="text-gray-700 text-theme-sm dark:text-gray-400 max-w-xs truncate"
                                    >
                                        {{ review.comment || "-" }}
                                    </p>
                                </td>
                                <td
                                    class="px-4 py-3 border border-gray-100 dark:border-gray-800"
                                >
                                    <span
                                        :class="
                                            review.is_approved
                                                ? 'bg-green-50 text-green-600 dark:bg-green-500/15 dark:text-green-500'
                                                : 'bg-yellow-50 text-yellow-600 dark:bg-yellow-500/15 dark:text-yellow-500'
                                        "
                                        class="inline-flex items-center justify-center gap-1 rounded-full px-2.5 py-0.5 text-xs font-medium"
                                    >
                                        {{
                                            review.is_approved
                                                ? t("reviews.approved")
                                                : t("reviews.pending")
                                        }}
                                    </span>
                                </td>
                                <td
                                    class="px-4 py-3 border border-gray-100 dark:border-gray-800"
                                >
                                    <div class="flex items-center gap-2">
                                        <Tooltip :text="t('reviews.approve')">
                                            <button
                                                @click="approve(review.id)"
                                                class="text-brand-500 hover:text-brand-600 dark:text-brand-400 dark:hover:text-brand-300"
                                            >
                                                <svg
                                                    xmlns="http://www.w3.org/2000/svg"
                                                    width="20"
                                                    height="20"
                                                    viewBox="0 0 20 20"
                                                    fill="none"
                                                >
                                                    <path
                                                        d="M4 10.5L8 14.5L16 6.5"
                                                        stroke="currentColor"
                                                        stroke-width="1.5"
                                                        stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                    />
                                                </svg>
                                            </button>
                                        </Tooltip>
                                        <Tooltip :text="t('reviews.reject')">
                                            <button
                                                @click="reject(review.id)"
                                                class="text-error-500 hover:text-error-600 dark:text-error-400 dark:hover:text-error-300"
                                            >
                                                <svg
                                                    xmlns="http://www.w3.org/2000/svg"
                                                    width="20"
                                                    height="20"
                                                    viewBox="0 0 20 20"
                                                    fill="none"
                                                >
                                                    <path
                                                        d="M6 6L14 14M14 6L6 14"
                                                        stroke="currentColor"
                                                        stroke-width="1.5"
                                                        stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                    />
                                                </svg>
                                            </button>
                                        </Tooltip>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <!-- Pagination -->
                <div
                    class="flex flex-col items-center justify-between gap-4 px-4 py-4 border border-t-0 border-gray-200 rounded-t-none rounded-xl dark:border-gray-800 sm:flex-row"
                >
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        {{
                            t("datatable.showing", {
                                start: reviews.from || 0,
                                end: reviews.to || 0,
                                total: reviews.total || 0,
                            })
                        }}
                    </p>
                    <div class="flex items-center gap-2">
                        <button
                            @click="goToPage(reviews.current_page - 1)"
                            :disabled="reviews.current_page === 1"
                            class="px-3 py-1.5 text-sm text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed dark:bg-gray-800 dark:text-gray-300 dark:border-gray-700 dark:hover:bg-gray-700"
                        >
                            {{ t("datatable.previous") }}
                        </button>
                        <button
                            @click="goToPage(reviews.current_page + 1)"
                            :disabled="
                                reviews.current_page === reviews.last_page
                            "
                            class="px-3 py-1.5 text-sm text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed dark:bg-gray-800 dark:text-gray-300 dark:border-gray-700 dark:hover:bg-gray-700"
                        >
                            {{ t("datatable.next") }}
                        </button>
                    </div>
                </div>
            </div>
        </ComponentCard>
    </AdminLayout>
</template>

<script setup>
import { router } from "@inertiajs/vue3";
import { useI18n } from "vue-i18n";
import { route } from "@/route";
import PageBreadcrumb from "@/components/common/PageBreadcrumb.vue";
import AdminLayout from "@/components/layout/AdminLayout.vue";
import ComponentCard from "@/components/common/ComponentCard.vue";
import Tooltip from "@/components/ui/Tooltip.vue";

const { t } = useI18n();

const props = defineProps({
    reviews: Object,
});

const approve = (id) => {
    router.patch(
        route("admin.reviews.approve", id),
        {},
        { preserveScroll: true },
    );
};

const reject = (id) => {
    router.patch(
        route("admin.reviews.reject", id),
        {},
        { preserveScroll: true },
    );
};

const goToPage = (page) => {
    router.get(
        route("admin.reviews.index"),
        { page },
        { preserveState: true, preserveScroll: true },
    );
};
</script>
