<template>
    <div
        class="rounded-xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900"
    >
        <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-800">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                {{ isEdit ? t("plans.editPlan") : t("plans.addPlan") }}
            </h3>
        </div>

        <form @submit.prevent="submit" class="p-6 space-y-6">
            <!-- Plan Name -->
            <div>
                <label
                    class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300"
                >
                    {{ t("common.name") }} <span class="text-red-500">*</span>
                </label>
                <input
                    v-model="form.name"
                    type="text"
                    class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                    :class="{ 'border-red-500': form.errors.name }"
                    :placeholder="t('plans.namePlaceholder')"
                />
                <p v-if="form.errors.name" class="mt-1 text-sm text-red-500">
                    {{ form.errors.name }}
                </p>
            </div>

            <!-- Description -->
            <div>
                <label
                    class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300"
                >
                    {{ t("common.description") }}
                </label>
                <textarea
                    v-model="form.description"
                    rows="3"
                    class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                    :class="{ 'border-red-500': form.errors.description }"
                    :placeholder="t('plans.descriptionPlaceholder')"
                ></textarea>
                <p
                    v-if="form.errors.description"
                    class="mt-1 text-sm text-red-500"
                >
                    {{ form.errors.description }}
                </p>
            </div>

            <!-- Currency -->
            <div>
                <label
                    class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300"
                >
                    {{ t("currencies.currency") }}
                </label>
                <select
                    v-model="form.currency_id"
                    class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                    :class="{ 'border-red-500': form.errors.currency_id }"
                >
                    <option value="">{{ t("currencies.currency") }}...</option>
                    <option
                        v-for="currency in currencies"
                        :key="currency.id"
                        :value="currency.id"
                    >
                        {{ currency.name }} ({{ currency.symbol }}){{
                            currency.is_default ? " ✓" : ""
                        }}
                    </option>
                </select>
                <p
                    v-if="form.errors.currency_id"
                    class="mt-1 text-sm text-red-500"
                >
                    {{ form.errors.currency_id }}
                </p>
            </div>

            <!-- Prices -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label
                        class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300"
                    >
                        {{ t("plans.priceMonthly") }}
                        <span class="text-red-500">*</span>
                    </label>
                    <input
                        v-model="form.price_monthly"
                        type="number"
                        step="0.01"
                        min="0"
                        class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                        :class="{ 'border-red-500': form.errors.price_monthly }"
                    />
                    <p
                        v-if="form.errors.price_monthly"
                        class="mt-1 text-sm text-red-500"
                    >
                        {{ form.errors.price_monthly }}
                    </p>
                </div>

                <div>
                    <label
                        class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300"
                    >
                        {{ t("plans.priceQuarterly") }}
                        <span class="text-red-500">*</span>
                    </label>
                    <input
                        v-model="form.price_quarterly"
                        type="number"
                        step="0.01"
                        min="0"
                        class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                        :class="{
                            'border-red-500': form.errors.price_quarterly,
                        }"
                    />
                    <p
                        v-if="form.errors.price_quarterly"
                        class="mt-1 text-sm text-red-500"
                    >
                        {{ form.errors.price_quarterly }}
                    </p>
                </div>

                <div>
                    <label
                        class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300"
                    >
                        {{ t("plans.priceSemiAnnual") }}
                        <span class="text-red-500">*</span>
                    </label>
                    <input
                        v-model="form.price_semi_annual"
                        type="number"
                        step="0.01"
                        min="0"
                        class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                        :class="{
                            'border-red-500': form.errors.price_semi_annual,
                        }"
                    />
                    <p
                        v-if="form.errors.price_semi_annual"
                        class="mt-1 text-sm text-red-500"
                    >
                        {{ form.errors.price_semi_annual }}
                    </p>
                </div>

                <div>
                    <label
                        class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300"
                    >
                        {{ t("plans.priceAnnual") }}
                        <span class="text-red-500">*</span>
                    </label>
                    <input
                        v-model="form.price_annual"
                        type="number"
                        step="0.01"
                        min="0"
                        class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                        :class="{ 'border-red-500': form.errors.price_annual }"
                    />
                    <p
                        v-if="form.errors.price_annual"
                        class="mt-1 text-sm text-red-500"
                    >
                        {{ form.errors.price_annual }}
                    </p>
                </div>
            </div>

            <!-- Limits -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label
                        class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300"
                    >
                        {{ t("plans.maxProperties") }}
                        <span class="text-red-500">*</span>
                    </label>
                    <input
                        v-model="form.max_properties"
                        type="number"
                        min="0"
                        class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                        :class="{
                            'border-red-500': form.errors.max_properties,
                        }"
                    />
                    <p class="mt-1 text-xs text-gray-500">
                        {{ t("plans.zeroUnlimited") }}
                    </p>
                    <p
                        v-if="form.errors.max_properties"
                        class="mt-1 text-sm text-red-500"
                    >
                        {{ form.errors.max_properties }}
                    </p>
                </div>

                <div>
                    <label
                        class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300"
                    >
                        {{ t("plans.maxEmployees") }}
                        <span class="text-red-500">*</span>
                    </label>
                    <input
                        v-model="form.max_employees"
                        type="number"
                        min="0"
                        class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                        :class="{ 'border-red-500': form.errors.max_employees }"
                    />
                    <p class="mt-1 text-xs text-gray-500">
                        {{ t("plans.zeroUnlimited") }}
                    </p>
                    <p
                        v-if="form.errors.max_employees"
                        class="mt-1 text-sm text-red-500"
                    >
                        {{ form.errors.max_employees }}
                    </p>
                </div>

                <div>
                    <label
                        class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300"
                    >
                        {{ t("plans.trialDays") }}
                        <span class="text-red-500">*</span>
                    </label>
                    <input
                        v-model="form.trial_days"
                        type="number"
                        min="0"
                        class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                        :class="{ 'border-red-500': form.errors.trial_days }"
                    />
                    <p
                        v-if="form.errors.trial_days"
                        class="mt-1 text-sm text-red-500"
                    >
                        {{ form.errors.trial_days }}
                    </p>
                </div>
            </div>

            <!-- Priority Level -->
            <div>
                <label
                    class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300"
                >
                    {{ t("plans.priority") }}
                    <span class="text-red-500">*</span>
                </label>
                <input
                    v-model="form.priority_level"
                    type="number"
                    min="0"
                    max="100"
                    class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                    :class="{ 'border-red-500': form.errors.priority_level }"
                />
                <p class="mt-1 text-xs text-gray-500">
                    {{ t("plans.priorityHelp") }}
                </p>
                <p
                    v-if="form.errors.priority_level"
                    class="mt-1 text-sm text-red-500"
                >
                    {{ form.errors.priority_level }}
                </p>
            </div>

            <!-- Features -->
            <div>
                <label
                    class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300"
                >
                    {{ t("plans.features") }}
                </label>
                <div class="space-y-2">
                    <div
                        v-for="(feature, index) in form.features"
                        :key="index"
                        class="flex gap-2"
                    >
                        <input
                            v-model="form.features[index]"
                            type="text"
                            class="flex-1 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                            :placeholder="t('plans.featurePlaceholder')"
                        />
                        <button
                            type="button"
                            @click="removeFeature(index)"
                            class="px-3 py-2 text-red-500 hover:text-red-600"
                        >
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                width="20"
                                height="20"
                                viewBox="0 0 20 20"
                                fill="none"
                            >
                                <path
                                    d="M15 5L5 15M5 5L15 15"
                                    stroke="currentColor"
                                    stroke-width="1.5"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                />
                            </svg>
                        </button>
                    </div>
                </div>
                <button
                    type="button"
                    @click="addFeature"
                    class="mt-2 text-sm text-brand-500 hover:text-brand-600"
                >
                    + {{ t("plans.addFeature") }}
                </button>
            </div>

            <!-- Status Toggles -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="flex items-center gap-3">
                    <label
                        class="relative inline-flex cursor-pointer items-center"
                    >
                        <input
                            v-model="form.is_active"
                            type="checkbox"
                            class="peer sr-only"
                        />
                        <div
                            class="peer h-6 w-11 rounded-full bg-gray-200 after:absolute after:left-[2px] after:top-[2px] after:h-5 after:w-5 after:rounded-full after:border after:border-gray-300 after:bg-white after:transition-all after:content-[''] peer-checked:bg-brand-500 peer-checked:after:translate-x-full peer-checked:after:border-white peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-brand-300 dark:border-gray-600 dark:bg-gray-700 dark:peer-focus:ring-brand-800"
                        ></div>
                    </label>
                    <span
                        class="text-sm font-medium text-gray-700 dark:text-gray-300"
                        >{{ t("plans.isActive") }}</span
                    >
                </div>

                <div class="flex items-center gap-3">
                    <label
                        class="relative inline-flex cursor-pointer items-center"
                    >
                        <input
                            v-model="form.is_visible"
                            type="checkbox"
                            class="peer sr-only"
                        />
                        <div
                            class="peer h-6 w-11 rounded-full bg-gray-200 after:absolute after:left-[2px] after:top-[2px] after:h-5 after:w-5 after:rounded-full after:border after:border-gray-300 after:bg-white after:transition-all after:content-[''] peer-checked:bg-brand-500 peer-checked:after:translate-x-full peer-checked:after:border-white peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-brand-300 dark:border-gray-600 dark:bg-gray-700 dark:peer-focus:ring-brand-800"
                        ></div>
                    </label>
                    <span
                        class="text-sm font-medium text-gray-700 dark:text-gray-300"
                        >{{ t("plans.isVisible") }}</span
                    >
                </div>
            </div>

            <!-- Actions -->
            <div
                class="flex items-center justify-end gap-3 pt-4 border-t border-gray-200 dark:border-gray-800"
            >
                <button
                    type="button"
                    @click="goBack"
                    class="rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-800"
                >
                    {{ t("common.cancel") }}
                </button>
                <button
                    type="submit"
                    :disabled="form.processing"
                    class="bg-brand-500 hover:bg-brand-600 rounded-lg px-4 py-2.5 text-sm font-medium text-white disabled:opacity-50"
                >
                    {{
                        form.processing ? t("common.saving") : t("common.save")
                    }}
                </button>
            </div>
        </form>
    </div>
</template>

<script setup>
import { useForm, router } from "@inertiajs/vue3";
import { useI18n } from "vue-i18n";
import { route } from "@/route";

const { t } = useI18n();

const props = defineProps({
    plan: {
        type: Object,
        default: null,
    },
    isEdit: {
        type: Boolean,
        default: false,
    },
    currencies: {
        type: Array,
        default: () => [],
    },
});

const form = useForm({
    name: props.plan?.name || "",
    description: props.plan?.description || "",
    currency_id: props.plan?.currency_id || "",
    price_monthly: props.plan?.price_monthly || 0,
    price_quarterly: props.plan?.price_quarterly || 0,
    price_semi_annual: props.plan?.price_semi_annual || 0,
    price_annual: props.plan?.price_annual || 0,
    max_properties: props.plan?.max_properties || 0,
    max_employees: props.plan?.max_employees || 0,
    trial_days: props.plan?.trial_days || 0,
    features: props.plan?.features || [],
    priority_level: props.plan?.priority_level || 0,
    is_active: props.plan?.is_active ?? true,
    is_visible: props.plan?.is_visible ?? true,
});

const addFeature = () => {
    form.features.push("");
};

const removeFeature = (index) => {
    form.features.splice(index, 1);
};

const submit = () => {
    if (props.isEdit) {
        form.put(route("admin.plans.update", props.plan.id));
    } else {
        form.post(route("admin.plans.store"));
    }
};

const goBack = () => {
    router.visit(route("admin.plans.index"));
};
</script>
