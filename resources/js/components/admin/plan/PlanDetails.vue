<template>
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex items-center justify-between">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">
                {{ plan.name }}
            </h2>
            <div class="flex items-center gap-3">
                <button
                    @click="goBack"
                    class="rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-800"
                >
                    {{ t("common.back") }}
                </button>
                <button
                    @click="goToEdit"
                    class="bg-brand-500 hover:bg-brand-600 rounded-lg px-4 py-2.5 text-sm font-medium text-white"
                >
                    {{ t("common.edit") }}
                </button>
            </div>
        </div>

        <!-- Status Badges -->
        <div class="flex items-center gap-2">
            <span
                :class="
                    plan.is_active
                        ? 'bg-green-50 text-green-600 dark:bg-green-500/15 dark:text-green-500'
                        : 'bg-red-50 text-red-600 dark:bg-red-500/15 dark:text-red-500'
                "
                class="inline-flex items-center justify-center gap-1 rounded-full px-3 py-1 text-sm font-medium"
            >
                {{ plan.is_active ? t("common.active") : t("common.inactive") }}
            </span>
            <span
                v-if="plan.is_visible"
                class="inline-flex items-center justify-center gap-1 rounded-full px-3 py-1 text-sm font-medium bg-blue-50 text-blue-600 dark:bg-blue-500/15 dark:text-blue-500"
            >
                {{ t("plans.visible") }}
            </span>
            <span
                class="inline-flex items-center justify-center gap-1 rounded-full px-3 py-1 text-sm font-medium bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-500"
            >
                {{ t("plans.priority") }}: {{ plan.priority_level }}
            </span>
        </div>

        <!-- Description -->
        <div
            v-if="plan.description"
            class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900"
        >
            <h3
                class="text-lg font-semibold text-gray-900 dark:text-white mb-4"
            >
                {{ t("common.description") }}
            </h3>
            <p class="text-gray-700 dark:text-gray-300">
                {{ plan.description }}
            </p>
        </div>

        <!-- Prices -->
        <div
            class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900"
        >
            <h3
                class="text-lg font-semibold text-gray-900 dark:text-white mb-4"
            >
                {{ t("plans.prices") }}
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        {{ t("plans.priceMonthly") }}
                    </p>
                    <p class="text-xl font-bold text-gray-900 dark:text-white">
                        {{ formatPrice(plan.price_monthly) }}
                    </p>
                </div>
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        {{ t("plans.priceQuarterly") }}
                    </p>
                    <p class="text-xl font-bold text-gray-900 dark:text-white">
                        {{ formatPrice(plan.price_quarterly) }}
                    </p>
                </div>
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        {{ t("plans.priceSemiAnnual") }}
                    </p>
                    <p class="text-xl font-bold text-gray-900 dark:text-white">
                        {{ formatPrice(plan.price_semi_annual) }}
                    </p>
                </div>
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        {{ t("plans.priceAnnual") }}
                    </p>
                    <p class="text-xl font-bold text-gray-900 dark:text-white">
                        {{ formatPrice(plan.price_annual) }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Limits -->
        <div
            class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900"
        >
            <h3
                class="text-lg font-semibold text-gray-900 dark:text-white mb-4"
            >
                {{ t("plans.limits") }}
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        {{ t("plans.maxProperties") }}
                    </p>
                    <p
                        class="text-base font-medium text-gray-900 dark:text-white"
                    >
                        {{
                            plan.is_unlimited_properties
                                ? t("common.unlimited")
                                : plan.max_properties
                        }}
                    </p>
                </div>
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        {{ t("plans.maxEmployees") }}
                    </p>
                    <p
                        class="text-base font-medium text-gray-900 dark:text-white"
                    >
                        {{
                            plan.is_unlimited_employees
                                ? t("common.unlimited")
                                : plan.max_employees
                        }}
                    </p>
                </div>
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        {{ t("plans.trialDays") }}
                    </p>
                    <p
                        class="text-base font-medium text-gray-900 dark:text-white"
                    >
                        {{ plan.trial_days }} {{ t("subscriptions.days") }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Features -->
        <div
            v-if="plan.features && plan.features.length > 0"
            class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900"
        >
            <h3
                class="text-lg font-semibold text-gray-900 dark:text-white mb-4"
            >
                {{ t("plans.features") }}
            </h3>
            <ul class="space-y-2">
                <li
                    v-for="(feature, index) in plan.features"
                    :key="index"
                    class="flex items-start gap-2"
                >
                    <svg
                        class="w-5 h-5 text-green-500 mt-0.5"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M5 13l4 4L19 7"
                        ></path>
                    </svg>
                    <span class="text-gray-700 dark:text-gray-300">{{
                        feature
                    }}</span>
                </li>
            </ul>
        </div>

        <!-- Statistics -->
        <div
            class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900"
        >
            <h3
                class="text-lg font-semibold text-gray-900 dark:text-white mb-4"
            >
                {{ t("plans.statistics") }}
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        {{ t("plans.subscriptions") }}
                    </p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-white">
                        {{ plan.subscriptions_count }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Metadata -->
        <div
            class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900"
        >
            <h3
                class="text-lg font-semibold text-gray-900 dark:text-white mb-4"
            >
                {{ t("common.metadata") }}
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        {{ t("common.createdBy") }}
                    </p>
                    <p
                        class="text-base font-medium text-gray-900 dark:text-white"
                    >
                        {{ plan.created_by_name || "-" }}
                    </p>
                </div>
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        {{ t("common.createdAt") }}
                    </p>
                    <p
                        class="text-base font-medium text-gray-900 dark:text-white"
                    >
                        {{ plan.created_at }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { formatCurrency } from "@/utils/formatNumber";
import { router } from "@inertiajs/vue3";
import { useI18n } from "vue-i18n";
import { route } from "@/route";

const { t } = useI18n();

const props = defineProps({
    plan: {
        type: Object,
        required: true,
    },
});

const formatPrice = (price) => {
    return formatCurrency(price);
};

const goBack = () => {
    router.visit(route("admin.plans.index"));
};

const goToEdit = () => {
    router.visit(route("admin.plans.edit", props.plan.id));
};
</script>
