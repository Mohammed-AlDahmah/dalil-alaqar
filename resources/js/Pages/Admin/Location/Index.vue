<template>
    <AdminLayout>
        <PageBreadcrumb :title="t('menu.locations')" />
        <ComponentCard>
            <!-- Tabs -->
            <div class="border-b border-gray-200 dark:border-gray-700 mb-4">
                <nav class="flex gap-4" aria-label="Tabs">
                    <button
                        @click="activeTab = 'governorates'"
                        :class="[
                            'px-4 py-2.5 text-sm font-medium rounded-t-lg border-b-2 transition-colors',
                            activeTab === 'governorates'
                                ? 'border-brand-500 text-brand-600 dark:text-brand-400'
                                : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300',
                        ]"
                    >
                        {{ t("menu.governorates") }}
                        <span
                            class="mr-2 inline-flex items-center justify-center rounded-full bg-brand-50 px-2 py-0.5 text-xs font-medium text-brand-600 dark:bg-brand-500/15 dark:text-brand-400"
                        >
                            {{ governorates?.total || 0 }}
                        </span>
                    </button>
                    <button
                        @click="activeTab = 'districts'"
                        :class="[
                            'px-4 py-2.5 text-sm font-medium rounded-t-lg border-b-2 transition-colors',
                            activeTab === 'districts'
                                ? 'border-brand-500 text-brand-600 dark:text-brand-400'
                                : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300',
                        ]"
                    >
                        {{ t("menu.districts") }}
                        <span
                            class="mr-2 inline-flex items-center justify-center rounded-full bg-brand-50 px-2 py-0.5 text-xs font-medium text-brand-600 dark:bg-brand-500/15 dark:text-brand-400"
                        >
                            {{ districts?.total || 0 }}
                        </span>
                    </button>
                    <button
                        @click="activeTab = 'neighborhoods'"
                        :class="[
                            'px-4 py-2.5 text-sm font-medium rounded-t-lg border-b-2 transition-colors',
                            activeTab === 'neighborhoods'
                                ? 'border-brand-500 text-brand-600 dark:text-brand-400'
                                : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300',
                        ]"
                    >
                        {{ t("menu.areas") }}
                        <span
                            class="mr-2 inline-flex items-center justify-center rounded-full bg-brand-50 px-2 py-0.5 text-xs font-medium text-brand-600 dark:bg-brand-500/15 dark:text-brand-400"
                        >
                            {{ neighborhoods?.total || 0 }}
                        </span>
                    </button>
                </nav>
            </div>

            <!-- Tab Content -->
            <ShowGovernorates
                v-if="activeTab === 'governorates'"
                :governorates="governorates"
            />
            <ShowDistricts
                v-else-if="activeTab === 'districts'"
                :districts="districts"
            />
            <ShowNeighborhoods
                v-else-if="activeTab === 'neighborhoods'"
                :neighborhoods="neighborhoods"
            />
        </ComponentCard>
    </AdminLayout>
</template>

<script setup>
import { ref, computed } from "vue";
import { usePage } from "@inertiajs/vue3";
import { useI18n } from "vue-i18n";
import PageBreadcrumb from "@/components/common/PageBreadcrumb.vue";
import AdminLayout from "@/components/layout/AdminLayout.vue";
import ComponentCard from "@/components/common/ComponentCard.vue";
import ShowGovernorates from "@/components/admin/governorate/ShowGovernorates.vue";
import ShowDistricts from "@/components/admin/district/ShowDistricts.vue";
import ShowNeighborhoods from "@/components/admin/neighborhood/ShowNeighborhoods.vue";

const { t } = useI18n();

const props = defineProps({
    governorates: Object,
    districts: Object,
    neighborhoods: Object,
    activeTab: {
        type: String,
        default: "governorates",
    },
});

const activeTab = ref(props.activeTab);
</script>
