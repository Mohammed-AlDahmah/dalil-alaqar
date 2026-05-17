<template>
    <AdminLayout>
        <PageBreadcrumb :title="t('currencies.currencies')" />
        <ComponentCard>
            <div class="overflow-hidden">
                <!-- Header -->
                <div
                    class="flex flex-col gap-2 px-4 py-4 border border-b-0 border-gray-200 rounded-b-none rounded-xl dark:border-gray-800 sm:flex-row sm:items-center sm:justify-between"
                >
                    <div class="flex items-center gap-3">
                        <span class="text-gray-500 dark:text-gray-400">{{
                            t("datatable.show")
                        }}</span>
                        <select
                            v-model="perPage"
                            class="py-2 pl-3 pr-8 text-sm text-gray-800 bg-transparent border border-gray-300 rounded-lg h-9 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                        >
                            <option value="10">10</option>
                            <option value="25">25</option>
                        </select>
                        <span class="text-gray-500 dark:text-gray-400">{{
                            t("datatable.entries")
                        }}</span>
                    </div>
                    <button
                        @click="goToCreate"
                        class="bg-brand-500 hover:bg-brand-600 inline-flex items-center gap-2 rounded-lg px-4 py-2.5 text-sm font-medium text-white"
                    >
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            width="20"
                            height="20"
                            viewBox="0 0 20 20"
                            fill="none"
                        >
                            <path
                                d="M5 10H15M10 5V15"
                                stroke="currentColor"
                                stroke-width="1.5"
                                stroke-linecap="round"
                            />
                        </svg>
                        {{ t("currencies.addCurrency") }}
                    </button>
                </div>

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
                                        {{ t("currencies.name") }}
                                    </p>
                                </th>
                                <th
                                    class="px-4 py-3 text-start border border-gray-100 dark:border-gray-800"
                                >
                                    <p
                                        class="font-medium text-gray-700 text-theme-xs dark:text-gray-400"
                                    >
                                        {{ t("currencies.code") }}
                                    </p>
                                </th>
                                <th
                                    class="px-4 py-3 text-start border border-gray-100 dark:border-gray-800"
                                >
                                    <p
                                        class="font-medium text-gray-700 text-theme-xs dark:text-gray-400"
                                    >
                                        {{ t("currencies.symbol") }}
                                    </p>
                                </th>
                                <th
                                    class="px-4 py-3 text-start border border-gray-100 dark:border-gray-800"
                                >
                                    <p
                                        class="font-medium text-gray-700 text-theme-xs dark:text-gray-400"
                                    >
                                        {{ t("currencies.exchangeRate") }}
                                    </p>
                                </th>
                                <th
                                    class="px-4 py-3 text-start border border-gray-100 dark:border-gray-800"
                                >
                                    <p
                                        class="font-medium text-gray-700 text-theme-xs dark:text-gray-400"
                                    >
                                        {{ t("currencies.isDefault") }}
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
                                v-for="currency in currencies.data"
                                :key="currency.id"
                            >
                                <td
                                    class="px-4 py-3 border border-gray-100 dark:border-gray-800"
                                >
                                    <p
                                        class="text-sm font-medium text-gray-700 dark:text-gray-400"
                                    >
                                        {{ currency.name }}
                                    </p>
                                </td>
                                <td
                                    class="px-4 py-3 border border-gray-100 dark:border-gray-800"
                                >
                                    <p
                                        class="text-gray-700 text-theme-sm dark:text-gray-400"
                                    >
                                        {{ currency.code }}
                                    </p>
                                </td>
                                <td
                                    class="px-4 py-3 border border-gray-100 dark:border-gray-800"
                                >
                                    <p
                                        class="text-gray-700 text-theme-sm dark:text-gray-400"
                                    >
                                        {{ currency.symbol }}
                                    </p>
                                </td>
                                <td
                                    class="px-4 py-3 border border-gray-100 dark:border-gray-800"
                                >
                                    <p
                                        class="text-gray-700 text-theme-sm dark:text-gray-400"
                                    >
                                        {{ currency.exchange_rate }}
                                    </p>
                                </td>
                                <td
                                    class="px-4 py-3 border border-gray-100 dark:border-gray-800"
                                >
                                    <span
                                        v-if="currency.is_default"
                                        class="inline-flex items-center rounded-full bg-brand-50 px-2.5 py-0.5 text-xs font-medium text-brand-600 dark:bg-brand-500/15 dark:text-brand-400"
                                        >{{ t("currencies.isDefault") }}</span
                                    >
                                    <span v-else class="text-gray-400">-</span>
                                </td>
                                <td
                                    class="px-4 py-3 border border-gray-100 dark:border-gray-800"
                                >
                                    <span
                                        :class="
                                            currency.is_active
                                                ? 'bg-green-50 text-green-600 dark:bg-green-500/15 dark:text-green-500'
                                                : 'bg-red-50 text-red-600 dark:bg-red-500/15 dark:text-red-500'
                                        "
                                        class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium"
                                    >
                                        {{
                                            currency.is_active
                                                ? t("common.active")
                                                : t("common.inactive")
                                        }}
                                    </span>
                                </td>
                                <td
                                    class="px-4 py-3 border border-gray-100 dark:border-gray-800"
                                >
                                    <div class="flex items-center gap-2">
                                        <button
                                            @click="goToEdit(currency.id)"
                                            class="text-brand-500 hover:text-brand-600 dark:text-brand-400"
                                        >
                                            <svg
                                                class="fill-current"
                                                width="20"
                                                height="20"
                                                viewBox="0 0 21 21"
                                                fill="none"
                                            >
                                                <path
                                                    fill-rule="evenodd"
                                                    clip-rule="evenodd"
                                                    d="M17.0911 3.53206C16.2124 2.65338 14.7878 2.65338 13.9091 3.53206L5.6074 11.8337C5.29899 12.1421 5.08687 12.5335 4.99684 12.9603L4.26177 16.445C4.20943 16.6931 4.286 16.9508 4.46529 17.1301C4.64458 17.3094 4.90232 17.3859 5.15042 17.3336L8.63507 16.5985C9.06184 16.5085 9.45324 16.2964 9.76165 15.988L18.0633 7.68631C18.942 6.80763 18.942 5.38301 18.0633 4.50433L17.0911 3.53206ZM14.9697 4.59272C15.2626 4.29982 15.7375 4.29982 16.0304 4.59272L17.0027 5.56499C17.2956 5.85788 17.2956 6.33276 17.0027 6.62565L16.1043 7.52402L14.0714 5.49109L14.9697 4.59272ZM13.0107 6.55175L6.66806 12.8944C6.56526 12.9972 6.49455 13.1277 6.46454 13.2699L5.96704 15.6283L8.32547 15.1308C8.46772 15.1008 8.59819 15.0301 8.70099 14.9273L15.0436 8.58468L13.0107 6.55175Z"
                                                    fill=""
                                                />
                                            </svg>
                                        </button>
                                        <button
                                            v-if="!currency.is_default"
                                            @click="deleteCurrency(currency.id)"
                                            class="text-error-500 hover:text-error-600 dark:text-error-400"
                                        >
                                            <svg
                                                class="fill-current"
                                                width="20"
                                                height="20"
                                                viewBox="0 0 21 21"
                                                fill="none"
                                            >
                                                <path
                                                    fill-rule="evenodd"
                                                    clip-rule="evenodd"
                                                    d="M7.04142 4.29199C7.04142 3.04935 8.04878 2.04199 9.29142 2.04199H11.7081C12.9507 2.04199 13.9581 3.04935 13.9581 4.29199V4.54199H16.1252H17.166C17.5802 4.54199 17.916 4.87778 17.916 5.29199C17.916 5.70621 17.5802 6.04199 17.166 6.04199H16.8752V8.74687V13.7469V16.7087C16.8752 17.9513 15.8678 18.9587 14.6252 18.9587H6.37516C5.13252 18.9587 4.12516 17.9513 4.12516 16.7087V13.7469V8.74687V6.04199H3.8335C3.41928 6.04199 3.0835 5.70621 3.0835 5.29199C3.0835 4.87778 3.41928 4.54199 3.8335 4.54199H4.87516H7.04142V4.29199ZM15.3752 13.7469V8.74687V6.04199H13.9581H13.2081H7.79142H7.04142H5.62516V8.74687V13.7469V16.7087C5.62516 17.1229 5.96095 17.4587 6.37516 17.4587H14.6252C15.0394 17.4587 15.3752 17.1229 15.3752 16.7087V13.7469ZM8.54142 4.54199H12.4581V4.29199C12.4581 3.87778 12.1223 3.54199 11.7081 3.54199H9.29142C8.87721 3.54199 8.54142 3.87778 8.54142 4.29199V4.54199Z"
                                                    fill=""
                                                />
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div
                    class="flex items-center justify-between px-4 py-4 border border-t-0 border-gray-200 rounded-t-none rounded-xl dark:border-gray-800"
                >
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        {{
                            t("datatable.showing", {
                                start: currencies.from || 0,
                                end: currencies.to || 0,
                                total: currencies.total || 0,
                            })
                        }}
                    </p>
                </div>
            </div>
        </ComponentCard>
    </AdminLayout>
</template>

<script setup>
import { ref, watch } from "vue";
import { router } from "@inertiajs/vue3";
import { useI18n } from "vue-i18n";
import { route } from "@/route";
import PageBreadcrumb from "@/components/common/PageBreadcrumb.vue";
import AdminLayout from "@/components/layout/AdminLayout.vue";
import ComponentCard from "@/components/common/ComponentCard.vue";

const { t } = useI18n();

const props = defineProps({
    currencies: Object,
});

const perPage = ref(10);

const goToCreate = () => router.visit(route("admin.currencies.create"));
const goToEdit = (id) => router.visit(route("admin.currencies.edit", id));
const deleteCurrency = (id) => {
    if (confirm(t("currencies.deleteConfirmation"))) {
        router.delete(route("admin.currencies.destroy", id), {
            preserveScroll: true,
        });
    }
};

watch(perPage, () => {
    router.get(
        route("admin.currencies.index"),
        { per_page: perPage.value },
        { preserveState: true },
    );
});
</script>
