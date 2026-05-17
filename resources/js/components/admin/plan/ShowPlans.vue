<template>
    <div class="overflow-hidden">
        <!-- Header with Search and Add Button -->
        <div
            class="flex flex-col gap-2 px-4 py-4 border border-b-0 border-gray-200 rounded-b-none rounded-xl dark:border-gray-800 sm:flex-row sm:items-center sm:justify-between"
        >
            <div class="flex items-center gap-3">
                <span class="text-gray-500 dark:text-gray-400">{{
                    t("datatable.show")
                }}</span>
                <div class="relative z-20 bg-transparent">
                    <select
                        v-model="perPage"
                        class="w-full py-2 pl-3 pr-8 text-sm text-gray-800 bg-transparent border border-gray-300 rounded-lg appearance-none dark:bg-dark-900 h-9 bg-none shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800"
                    >
                        <option value="10">10</option>
                        <option value="8">8</option>
                        <option value="5">5</option>
                    </select>
                </div>
                <span class="text-gray-500 dark:text-gray-400">{{
                    t("datatable.entries")
                }}</span>
            </div>

            <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                <div class="relative">
                    <button
                        class="absolute text-gray-500 -translate-y-1/2 left-4 top-1/2 dark:text-gray-400"
                    >
                        <svg
                            class="fill-current"
                            width="20"
                            height="20"
                            viewBox="0 0 20 20"
                            fill="none"
                        >
                            <path
                                fill-rule="evenodd"
                                clip-rule="evenodd"
                                d="M3.04199 9.37363C3.04199 5.87693 5.87735 3.04199 9.37533 3.04199C12.8733 3.04199 15.7087 5.87693 15.7087 9.37363C15.7087 12.8703 12.8733 15.7053 9.37533 15.7053C5.87735 15.7053 3.04199 12.8703 3.04199 9.37363ZM9.37533 1.54199C5.04926 1.54199 1.54199 5.04817 1.54199 9.37363C1.54199 13.6991 5.04926 17.2053 9.37533 17.2053C11.2676 17.2053 13.0032 16.5344 14.3572 15.4176L17.1773 18.238C17.4702 18.5309 17.945 18.5309 18.2379 18.238C18.5308 17.9451 18.5309 17.4703 18.238 17.1773L15.4182 14.3573C16.5367 13.0033 17.2087 11.2669 17.2087 9.37363C17.2087 5.04817 13.7014 1.54199 9.37533 1.54199Z"
                                fill=""
                            />
                        </svg>
                    </button>
                    <input
                        v-model="search"
                        type="text"
                        :placeholder="t('datatable.searchPlaceholder')"
                        class="dark:bg-dark-900 h-11 w-full rounded-lg border border-gray-300 bg-transparent py-2.5 pl-11 pr-4 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800 xl:w-[300px]"
                    />
                </div>

                <Tooltip :text="t('messages.notAuthorized')" :show="!canCreate">
                    <button
                        :disabled="!canCreate"
                        @click="handleCreateClick"
                        class="bg-brand-500 shadow-theme-xs hover:bg-brand-600 inline-flex items-center justify-center gap-2 rounded-lg px-4 py-[11px] text-sm font-medium text-white transition sm:w-auto disabled:bg-brand-300 disabled:hover:bg-brand-300 disabled:text-white/70"
                    >
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            width="20"
                            height="20"
                            viewBox="0 0 20 20"
                            fill="none"
                        >
                            <path
                                d="M5 10.0002H15.0006M10.0002 5V15.0006"
                                stroke="currentColor"
                                stroke-width="1.5"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            />
                        </svg>
                        {{ t("plans.addPlan") }}
                    </button>
                </Tooltip>
            </div>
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
                                {{ t("common.name") }}
                            </p>
                        </th>
                        <th
                            class="px-4 py-3 text-start border border-gray-100 dark:border-gray-800"
                        >
                            <p
                                class="font-medium text-gray-700 text-theme-xs dark:text-gray-400"
                            >
                                {{ t("plans.priceMonthly") }}
                            </p>
                        </th>
                        <th
                            class="px-4 py-3 text-start border border-gray-100 dark:border-gray-800"
                        >
                            <p
                                class="font-medium text-gray-700 text-theme-xs dark:text-gray-400"
                            >
                                {{ t("plans.priceAnnual") }}
                            </p>
                        </th>
                        <th
                            class="px-4 py-3 text-start border border-gray-100 dark:border-gray-800"
                        >
                            <p
                                class="font-medium text-gray-700 text-theme-xs dark:text-gray-400"
                            >
                                {{ t("plans.maxProperties") }}
                            </p>
                        </th>
                        <th
                            class="px-4 py-3 text-start border border-gray-100 dark:border-gray-800"
                        >
                            <p
                                class="font-medium text-gray-700 text-theme-xs dark:text-gray-400"
                            >
                                {{ t("plans.priority") }}
                            </p>
                        </th>
                        <th
                            class="px-4 py-3 text-start border border-gray-100 dark:border-gray-800"
                        >
                            <p
                                class="font-medium text-gray-700 text-theme-xs dark:text-gray-400"
                            >
                                {{ t("plans.subscriptions") }}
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
                                {{ t("common.toggle") }}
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
                    <tr v-for="plan in paginatedData" :key="plan.id">
                        <td
                            class="px-4 py-3 border border-gray-100 dark:border-gray-800"
                        >
                            <p
                                class="text-sm font-medium text-gray-700 dark:text-gray-400"
                            >
                                {{ plan.name }}
                            </p>
                        </td>
                        <td
                            class="px-4 py-3 border border-gray-100 dark:border-gray-800"
                        >
                            <p
                                class="text-gray-700 text-theme-sm dark:text-gray-400"
                            >
                                {{ formatPrice(plan.price_monthly, plan) }}
                            </p>
                        </td>
                        <td
                            class="px-4 py-3 border border-gray-100 dark:border-gray-800"
                        >
                            <p
                                class="text-gray-700 text-theme-sm dark:text-gray-400"
                            >
                                {{ formatPrice(plan.price_annual, plan) }}
                            </p>
                        </td>
                        <td
                            class="px-4 py-3 border border-gray-100 dark:border-gray-800"
                        >
                            <span
                                v-if="plan.is_unlimited_properties"
                                class="text-blue-600 dark:text-blue-500 text-sm font-medium"
                            >
                                {{ t("common.unlimited") }}
                            </span>
                            <span
                                v-else
                                class="text-gray-700 text-theme-sm dark:text-gray-400"
                                >{{ plan.max_properties }}</span
                            >
                        </td>
                        <td
                            class="px-4 py-3 border border-gray-100 dark:border-gray-800"
                        >
                            <span
                                class="inline-flex items-center justify-center gap-1 rounded-full px-2.5 py-0.5 text-xs font-medium bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-500"
                            >
                                {{ plan.priority_level }}
                            </span>
                        </td>
                        <td
                            class="px-4 py-3 border border-gray-100 dark:border-gray-800"
                        >
                            <p
                                class="text-gray-700 text-theme-sm dark:text-gray-400"
                            >
                                {{ plan.subscriptions_count }}
                            </p>
                        </td>
                        <td
                            class="px-4 py-3 border border-gray-100 dark:border-gray-800"
                        >
                            <span
                                :class="
                                    plan.is_active
                                        ? 'bg-green-50 text-green-600 dark:bg-green-500/15 dark:text-green-500'
                                        : 'bg-red-50 text-red-600 dark:bg-red-500/15 dark:text-red-500'
                                "
                                class="inline-flex items-center justify-center gap-1 rounded-full px-2.5 py-0.5 text-xs font-medium"
                            >
                                {{
                                    plan.is_active
                                        ? t("common.active")
                                        : t("common.inactive")
                                }}
                            </span>
                        </td>
                        <td
                            class="px-4 py-3 border border-gray-100 dark:border-gray-800"
                        >
                            <label
                                class="relative inline-flex cursor-pointer items-center"
                            >
                                <input
                                    type="checkbox"
                                    :checked="plan.is_active"
                                    @change="
                                        toggleStatus(plan.id, plan.is_active)
                                    "
                                    class="peer sr-only"
                                    :disabled="!canUpdate"
                                />
                                <div
                                    class="peer h-6 w-11 rounded-full bg-gray-200 after:absolute after:left-[2px] after:top-[2px] after:h-5 after:w-5 after:rounded-full after:border after:border-gray-300 after:bg-white after:transition-all after:content-[''] peer-checked:bg-brand-500 peer-checked:after:translate-x-full peer-checked:after:border-white peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-brand-300 dark:border-gray-600 dark:bg-gray-700 dark:peer-focus:ring-brand-800 peer-disabled:opacity-50 peer-disabled:cursor-not-allowed"
                                ></div>
                            </label>
                        </td>
                        <td
                            class="px-4 py-3 border border-gray-100 dark:border-gray-800"
                        >
                            <div class="flex items-center gap-2">
                                <Tooltip :text="t('common.view')">
                                    <button
                                        @click="goToShow(plan.id)"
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
                                    :text="t('common.edit')"
                                    :show="!canUpdate"
                                >
                                    <button
                                        :disabled="!canUpdate"
                                        @click="goToEdit(plan.id)"
                                        class="text-brand-500 hover:text-brand-600 dark:text-brand-400 dark:hover:text-brand-300 disabled:opacity-50 disabled:cursor-not-allowed"
                                    >
                                        <svg
                                            class="fill-current"
                                            width="21"
                                            height="21"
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
                                </Tooltip>

                                <Tooltip
                                    :text="t('common.delete')"
                                    :show="!canDelete"
                                >
                                    <button
                                        :disabled="!canDelete"
                                        @click="openDeleteModal(plan.id)"
                                        class="text-error-500 hover:text-error-600 dark:text-error-400 dark:hover:text-error-300 disabled:opacity-50 disabled:cursor-not-allowed"
                                    >
                                        <svg
                                            class="fill-current"
                                            width="21"
                                            height="21"
                                            viewBox="0 0 21 21"
                                            fill="none"
                                        >
                                            <path
                                                fill-rule="evenodd"
                                                clip-rule="evenodd"
                                                d="M7.04142 4.29199C7.04142 3.04935 8.04878 2.04199 9.29142 2.04199H11.7081C12.9507 2.04199 13.9581 3.04935 13.9581 4.29199V4.54199H16.1252H17.166C17.5802 4.54199 17.916 4.87778 17.916 5.29199C17.916 5.70621 17.5802 6.04199 17.166 6.04199H16.8752V8.74687V13.7469V16.7087C16.8752 17.9513 15.8678 18.9587 14.6252 18.9587H6.37516C5.13252 18.9587 4.12516 17.9513 4.12516 16.7087V13.7469V8.74687V6.04199H3.8335C3.41928 6.04199 3.0835 5.70621 3.0835 5.29199C3.0835 4.87778 3.41928 4.54199 3.8335 4.54199H4.87516H7.04142V4.29199ZM15.3752 13.7469V8.74687V6.04199H13.9581H13.2081H7.79142H7.04142H5.62516V8.74687V13.7469V16.7087C5.62516 17.1229 5.96095 17.4587 6.37516 17.4587H14.6252C15.0394 17.4587 15.3752 17.1229 15.3752 16.7087V13.7469ZM8.54142 4.54199H12.4581V4.29199C12.4581 3.87778 12.1223 3.54199 11.7081 3.54199H9.29142C8.87721 3.54199 8.54142 3.87778 8.54142 4.29199V4.54199ZM8.8335 8.50033C9.24771 8.50033 9.5835 8.83611 9.5835 9.25033V14.2503C9.5835 14.6645 9.24771 15.0003 8.8335 15.0003C8.41928 15.0003 8.0835 14.6645 8.0835 14.2503V9.25033C8.0835 8.83611 8.41928 8.50033 8.8335 8.50033ZM12.9168 9.25033C12.9168 8.83611 12.581 8.50033 12.1668 8.50033C11.7526 8.50033 11.4168 8.83611 11.4168 9.25033V14.2503C11.4168 14.6645 11.7526 15.0003 12.1668 15.0003C12.581 15.0003 12.9168 14.6645 12.9168 14.2503V9.25033Z"
                                                fill=""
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
                        start: from,
                        end: to,
                        total: total,
                    })
                }}
            </p>
            <div class="flex items-center gap-2">
                <button
                    @click="goToPage(currentPage - 1)"
                    :disabled="currentPage === 1"
                    class="px-3 py-1.5 text-sm text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed dark:bg-gray-800 dark:text-gray-300 dark:border-gray-700 dark:hover:bg-gray-700"
                >
                    {{ t("datatable.previous") }}
                </button>
                <button
                    v-for="page in visiblePages"
                    :key="page"
                    @click="goToPage(page)"
                    :class="[
                        'px-3 py-1.5 text-sm rounded-lg',
                        page === currentPage
                            ? 'bg-brand-500 text-white'
                            : 'text-gray-700 bg-white border border-gray-300 hover:bg-gray-50 dark:bg-gray-800 dark:text-gray-300 dark:border-gray-700 dark:hover:bg-gray-700',
                    ]"
                >
                    {{ page }}
                </button>
                <button
                    @click="goToPage(currentPage + 1)"
                    :disabled="currentPage === lastPage"
                    class="px-3 py-1.5 text-sm text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed dark:bg-gray-800 dark:text-gray-300 dark:border-gray-700 dark:hover:bg-gray-700"
                >
                    {{ t("datatable.next") }}
                </button>
            </div>
        </div>

        <!-- Delete Modal -->
        <DangerAlert
            :isOpen="showDeleteModal"
            :title="t('plans.deletePlan')"
            :message="t('plans.deleteConfirmation')"
            @close="closeDeleteModal"
            @confirm="confirmDelete"
        />
    </div>
</template>

<script setup>
import { ref, computed, watch } from "vue";
import { router } from "@inertiajs/vue3";
import { useI18n } from "vue-i18n";
import { route } from "@/route";
import { usePermissions } from "@/composables/usePermissions";
import Tooltip from "@/components/ui/Tooltip.vue";
import DangerAlert from "@/components/modals/DangerAlert.vue";

const { t } = useI18n();
const { can } = usePermissions();

const props = defineProps({
    plans: Object,
    filters: Object,
});

// Permissions
const canCreate = computed(() => can("plans.create"));
const canUpdate = computed(() => can("plans.update"));
const canDelete = computed(() => can("plans.delete"));

// State
const search = ref(props.filters?.search || "");
const perPage = ref(props.filters?.per_page || 10);
const showDeleteModal = ref(false);
const deleteId = ref(null);

// Computed
const paginatedData = computed(() => props.plans?.data || []);
const currentPage = computed(() => props.plans?.current_page || 1);
const lastPage = computed(() => props.plans?.last_page || 1);
const total = computed(() => props.plans?.total || 0);
const from = computed(() => props.plans?.from || 0);
const to = computed(() => props.plans?.to || 0);

const visiblePages = computed(() => {
    const pages = [];
    const maxVisible = 5;
    let start = Math.max(1, currentPage.value - Math.floor(maxVisible / 2));
    let end = Math.min(lastPage.value, start + maxVisible - 1);

    if (end - start < maxVisible - 1) {
        start = Math.max(1, end - maxVisible + 1);
    }

    for (let i = start; i <= end; i++) {
        pages.push(i);
    }

    return pages;
});

// Methods
const formatPrice = (price, plan = null) => {
    const symbol = plan?.currency?.symbol || "⃁";
    return (
        new Intl.NumberFormat("en-US", {
            minimumFractionDigits: 0,
            maximumFractionDigits: 0,
        }).format(price) +
        " " +
        symbol
    );
};

const handleCreateClick = () => {
    router.visit(route("admin.plans.create"));
};

const goToShow = (id) => {
    router.visit(route("admin.plans.show", id));
};

const goToEdit = (id) => {
    router.visit(route("admin.plans.edit", id));
};

const goToPage = (page) => {
    router.get(
        route("admin.plans.index"),
        {
            ...props.filters,
            page,
            per_page: perPage.value,
            search: search.value,
        },
        {
            preserveState: true,
            preserveScroll: true,
        },
    );
};

const toggleStatus = (id, currentStatus) => {
    if (!canUpdate.value) return;

    const action = currentStatus ? "deactivate" : "activate";
    router.patch(
        route(`admin.plans.${action}`, id),
        {},
        {
            preserveScroll: true,
        },
    );
};

const openDeleteModal = (id) => {
    deleteId.value = id;
    showDeleteModal.value = true;
};

const closeDeleteModal = () => {
    showDeleteModal.value = false;
    deleteId.value = null;
};

const confirmDelete = () => {
    if (deleteId.value) {
        router.delete(route("admin.plans.destroy", deleteId.value), {
            preserveScroll: true,
            onSuccess: () => {
                closeDeleteModal();
            },
        });
    }
};

// Watchers
watch(
    [search, perPage],
    () => {
        router.get(
            route("admin.plans.index"),
            {
                ...props.filters,
                search: search.value,
                per_page: perPage.value,
            },
            {
                preserveState: true,
                preserveScroll: true,
            },
        );
    },
    { debounce: 300 },
);
</script>
