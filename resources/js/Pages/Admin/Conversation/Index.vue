<template>
    <AdminLayout>
        <PageBreadcrumb :title="t('conversations.conversations')" />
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
                                        {{ t("common.office") }}
                                    </p>
                                </th>
                                <th
                                    class="px-4 py-3 text-start border border-gray-100 dark:border-gray-800"
                                >
                                    <p
                                        class="font-medium text-gray-700 text-theme-xs dark:text-gray-400"
                                    >
                                        {{ t("common.name") }}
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
                                        {{ t("conversations.lastMessage") }}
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
                                v-for="conversation in conversations.data"
                                :key="conversation.id"
                            >
                                <td
                                    class="px-4 py-3 border border-gray-100 dark:border-gray-800"
                                >
                                    <span
                                        :class="
                                            conversation.type === 'guest_office'
                                                ? 'bg-blue-50 text-blue-600 dark:bg-blue-500/15 dark:text-blue-500'
                                                : 'bg-purple-50 text-purple-600 dark:bg-purple-500/15 dark:text-purple-500'
                                        "
                                        class="inline-flex items-center justify-center gap-1 rounded-full px-2.5 py-0.5 text-xs font-medium"
                                    >
                                        {{
                                            conversation.type === "guest_office"
                                                ? t("conversations.guestOffice")
                                                : t("conversations.officeAdmin")
                                        }}
                                    </span>
                                </td>
                                <td
                                    class="px-4 py-3 border border-gray-100 dark:border-gray-800"
                                >
                                    <p
                                        class="text-sm font-medium text-gray-700 dark:text-gray-400"
                                    >
                                        {{ conversation.subject || "-" }}
                                    </p>
                                </td>
                                <td
                                    class="px-4 py-3 border border-gray-100 dark:border-gray-800"
                                >
                                    <p
                                        class="text-gray-700 text-theme-sm dark:text-gray-400"
                                    >
                                        {{ conversation.office?.name || "-" }}
                                    </p>
                                </td>
                                <td
                                    class="px-4 py-3 border border-gray-100 dark:border-gray-800"
                                >
                                    <p
                                        class="text-gray-700 text-theme-sm dark:text-gray-400"
                                    >
                                        {{ conversation.guest_name || "-" }}
                                    </p>
                                </td>
                                <td
                                    class="px-4 py-3 border border-gray-100 dark:border-gray-800"
                                >
                                    <span
                                        :class="
                                            conversation.status === 'open'
                                                ? 'bg-green-50 text-green-600 dark:bg-green-500/15 dark:text-green-500'
                                                : 'bg-gray-50 text-gray-600 dark:bg-gray-500/15 dark:text-gray-500'
                                        "
                                        class="inline-flex items-center justify-center gap-1 rounded-full px-2.5 py-0.5 text-xs font-medium"
                                    >
                                        {{
                                            conversation.status === "open"
                                                ? t("conversations.open")
                                                : t("conversations.closed")
                                        }}
                                    </span>
                                </td>
                                <td
                                    class="px-4 py-3 border border-gray-100 dark:border-gray-800"
                                >
                                    <p
                                        class="text-gray-700 text-theme-sm dark:text-gray-400"
                                    >
                                        {{
                                            conversation.last_message_at || "-"
                                        }}
                                    </p>
                                </td>
                                <td
                                    class="px-4 py-3 border border-gray-100 dark:border-gray-800"
                                >
                                    <div class="flex items-center gap-2">
                                        <Tooltip :text="t('common.view')">
                                            <button
                                                @click="
                                                    goToShow(conversation.id)
                                                "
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
                                        <Tooltip
                                            :text="t('conversations.close')"
                                        >
                                            <button
                                                v-if="
                                                    conversation.status ===
                                                    'open'
                                                "
                                                @click="
                                                    closeConversation(
                                                        conversation.id,
                                                    )
                                                "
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
                                start: conversations.from || 0,
                                end: conversations.to || 0,
                                total: conversations.total || 0,
                            })
                        }}
                    </p>
                    <div class="flex items-center gap-2">
                        <button
                            @click="goToPage(conversations.current_page - 1)"
                            :disabled="conversations.current_page === 1"
                            class="px-3 py-1.5 text-sm text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed dark:bg-gray-800 dark:text-gray-300 dark:border-gray-700 dark:hover:bg-gray-700"
                        >
                            {{ t("datatable.previous") }}
                        </button>
                        <button
                            @click="goToPage(conversations.current_page + 1)"
                            :disabled="
                                conversations.current_page ===
                                conversations.last_page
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
    conversations: Object,
});

const goToShow = (id) => router.visit(route("admin.conversations.show", id));

const closeConversation = (id) => {
    router.patch(
        route("admin.conversations.close", id),
        {},
        { preserveScroll: true },
    );
};

const goToPage = (page) => {
    router.get(
        route("admin.conversations.index"),
        { page },
        { preserveState: true, preserveScroll: true },
    );
};
</script>
