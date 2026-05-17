<template>
    <AdminLayout>
        <PageBreadcrumb :title="t('advertisements.showAdvertisement')" />
        <ComponentCard>
            <div class="flex flex-col items-center justify-center py-12">
                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    width="48"
                    height="48"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.5"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    class="text-gray-400 dark:text-gray-600 mb-4"
                >
                    <circle cx="12" cy="12" r="10" />
                    <path d="M12 6v6l4 2" />
                </svg>
                <p class="text-lg font-medium text-gray-600 dark:text-gray-400">
                    قريباً
                </p>
                <p class="text-sm text-gray-500 dark:text-gray-500 mt-1">
                    هذه الصفحة قيد التطوير
                </p>
            </div>
        </ComponentCard>
    </AdminLayout>
</template>

<script setup>
import PageBreadcrumb from "@/components/common/PageBreadcrumb.vue";
import AdminLayout from "@/components/layout/AdminLayout.vue";
import ComponentCard from "@/components/common/ComponentCard.vue";
import { useI18n } from "vue-i18n";

const { t } = useI18n();

defineProps({
    advertisement: Object,
});
</script>
