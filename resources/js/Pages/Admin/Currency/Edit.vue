<template>
    <AdminLayout>
        <PageBreadcrumb :title="t('currencies.editCurrency')" />
        <ComponentCard>
            <div class="p-6 text-center text-gray-500 dark:text-gray-400">
                <p class="text-lg">🚧 قريباً</p>
                <p class="mt-2 text-sm">صفحة تعديل العملة</p>
            </div>
        </ComponentCard>
    </AdminLayout>
</template>

<script setup>
import { useI18n } from "vue-i18n";
import PageBreadcrumb from "@/components/common/PageBreadcrumb.vue";
import AdminLayout from "@/components/layout/AdminLayout.vue";
import ComponentCard from "@/components/common/ComponentCard.vue";

const { t } = useI18n();

defineProps({ currency: Object });
</script>
