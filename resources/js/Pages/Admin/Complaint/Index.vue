<template>
    <AdminLayout>
        <PageBreadcrumb :title="t('complaints.complaints')" />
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
                                        {{ t("common.type") }}
                                    </p>
                                </th>
                                <th
                                    class="px-4 py-3 text-start border border-gray-100 dark:border-gray-800"
                                >
                                    <p
                                        class="font-medium text-gray-700 text-theme-xs dark:text-gray-400"
                                    >
                                        {{ t("complaints.subject") }}
                                    </p>
                                </th>
                                <th
                                    class="px-4 py-3 text-start border border-gray-100 dark:border-gray-800"
                                >
                                    <p
                                        class="font-medium text-gray-700 text-theme-xs dark:text-gray-400"
                                    >
                                        {{ t("complaints.sender") }}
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
                                        {{ t("complaints.priority") }}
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
                            <tr
                                v-for="complaint in complaints.data"
                                :key="complaint.id"
                            >
                                <td
                                    class="px-4 py-3 border border-gray-100 dark:border-gray-800"
                                >
                                    <span
                                        :class="
                                            complaint.type === 'complaint'
                                                ? 'bg-red-50 text-red-600 dark:bg-red-500/15 dark:text-red-500'
                                                : 'bg-blue-50 text-blue-600 dark:bg-blue-500/15 dark:text-blue-500'
                                        "
                                        class="inline-flex items-center justify-center gap-1 rounded-full px-2.5 py-0.5 text-xs font-medium"
                                    >
                                        {{
                                            complaint.type === "complaint"
                                                ? t("complaints.complaint")
                                                : t("complaints.suggestion")
                                        }}
                                    </span>
                                </td>
                                <td
                                    class="px-4 py-3 border border-gray-100 dark:border-gray-800"
                                >
                                    <p
                                        class="text-sm font-medium text-gray-700 dark:text-gray-400"
                                    >
                                        {{ complaint.subject }}
                                    </p>
                                </td>
                                <td
                                    class="px-4 py-3 border border-gray-100 dark:border-gray-800"
                                >
                                    <p
                                        class="text-gray-700 text-theme-sm dark:text-gray-400"
                                    >
                                        {{ complaint.sender_name }}
                                    </p>
                                </td>
                                <td
                                    class="px-4 py-3 border border-gray-100 dark:border-gray-800"
                                >
                                    <p
                                        class="text-gray-700 text-theme-sm dark:text-gray-400"
                                    >
                                        {{ complaint.office?.name || "-" }}
                                    </p>
                                </td>
                                <td
                                    class="px-4 py-3 border border-gray-100 dark:border-gray-800"
                                >
                                    <span
                                        :class="
                                            priorityClass(complaint.priority)
                                        "
                                        class="inline-flex items-center justify-center gap-1 rounded-full px-2.5 py-0.5 text-xs font-medium"
                                    >
                                        {{ priorityLabel(complaint.priority) }}
                                    </span>
                                </td>
                                <td
                                    class="px-4 py-3 border border-gray-100 dark:border-gray-800"
                                >
                                    <span
                                        :class="statusClass(complaint.status)"
                                        class="inline-flex items-center justify-center gap-1 rounded-full px-2.5 py-0.5 text-xs font-medium"
                                    >
                                        {{ statusLabel(complaint.status) }}
                                    </span>
                                </td>
                                <td
                                    class="px-4 py-3 border border-gray-100 dark:border-gray-800"
                                >
                                    <div class="flex items-center gap-2">
                                        <Tooltip :text="t('common.view')">
                                            <button
                                                @click="goToShow(complaint.id)"
                                                class="text-brand-500 hover:text-brand-600 dark:text-brand-400 dark:hover:text-brand-300"
                                            >
                                                <svg
                                                    xmlns="http://www.w3.org/2000/svg"
                                                    width="20"
                                                    height="20"
                                                    viewBox="0 0 20 20"
                                                    fill="none"
                                                >
                                                    <circle
                                                        cx="10"
                                                        cy="10"
                                                        r="8"
                                                        stroke="currentColor"
                                                        stroke-width="1.5"
                                                    />
                                                    <path
                                                        d="M10 9V14"
                                                        stroke="currentColor"
                                                        stroke-width="1.5"
                                                        stroke-linecap="round"
                                                    />
                                                    <circle
                                                        cx="10"
                                                        cy="6.5"
                                                        r="0.75"
                                                        fill="currentColor"
                                                    />
                                                </svg>
                                            </button>
                                        </Tooltip>
                                        <Tooltip :text="t('complaints.reply')">
                                            <button
                                                @click="goToReply(complaint.id)"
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
                                                        d="M7 8L3 12L7 16"
                                                        stroke="currentColor"
                                                        stroke-width="1.5"
                                                        stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                    />
                                                    <path
                                                        d="M3 12H13C15.2091 12 17 10.2091 17 8V4"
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
                                start: complaints.from || 0,
                                end: complaints.to || 0,
                                total: complaints.total || 0,
                            })
                        }}
                    </p>
                    <div class="flex items-center gap-2">
                        <button
                            @click="goToPage(complaints.current_page - 1)"
                            :disabled="complaints.current_page === 1"
                            class="px-3 py-1.5 text-sm text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed dark:bg-gray-800 dark:text-gray-300 dark:border-gray-700 dark:hover:bg-gray-700"
                        >
                            {{ t("datatable.previous") }}
                        </button>
                        <button
                            @click="goToPage(complaints.current_page + 1)"
                            :disabled="
                                complaints.current_page === complaints.last_page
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
    complaints: Object,
});

const priorityClass = (priority) => {
    const classes = {
        high: "bg-red-50 text-red-600 dark:bg-red-500/15 dark:text-red-500",
        medium: "bg-yellow-50 text-yellow-600 dark:bg-yellow-500/15 dark:text-yellow-500",
        low: "bg-green-50 text-green-600 dark:bg-green-500/15 dark:text-green-500",
    };
    return (
        classes[priority] ||
        "bg-gray-50 text-gray-600 dark:bg-gray-500/15 dark:text-gray-500"
    );
};

const priorityLabel = (priority) => {
    const labels = {
        high: t("complaints.high"),
        medium: t("complaints.medium"),
        low: t("complaints.low"),
    };
    return labels[priority] || priority;
};

const statusClass = (status) => {
    const classes = {
        new: "bg-blue-50 text-blue-600 dark:bg-blue-500/15 dark:text-blue-500",
        in_progress:
            "bg-yellow-50 text-yellow-600 dark:bg-yellow-500/15 dark:text-yellow-500",
        resolved:
            "bg-green-50 text-green-600 dark:bg-green-500/15 dark:text-green-500",
        closed: "bg-gray-50 text-gray-600 dark:bg-gray-500/15 dark:text-gray-500",
    };
    return (
        classes[status] ||
        "bg-gray-50 text-gray-600 dark:bg-gray-500/15 dark:text-gray-500"
    );
};

const statusLabel = (status) => {
    const labels = {
        new: t("complaints.statuses.new"),
        in_progress: t("complaints.statuses.in_progress"),
        resolved: t("complaints.statuses.resolved"),
        closed: t("complaints.statuses.closed"),
    };
    return labels[status] || status;
};

const goToShow = (id) => router.visit(route("admin.complaints.show", id));
const goToReply = (id) => router.visit(route("admin.complaints.reply", id));

const goToPage = (page) => {
    router.get(
        route("admin.complaints.index"),
        { page },
        { preserveState: true, preserveScroll: true },
    );
};
</script>
