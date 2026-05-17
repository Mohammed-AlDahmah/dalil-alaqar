<template>
    <AdminLayout>
        <PageBreadcrumb :title="t('promotions.promotions')" />
        <ComponentCard>
            <ShowPromotions :promotions="promotions" :filters="filters" />
        </ComponentCard>
    </AdminLayout>
</template>

<script setup>
import PageBreadcrumb from "@/components/common/PageBreadcrumb.vue";
import AdminLayout from "@/components/layout/AdminLayout.vue";
import ComponentCard from "@/components/common/ComponentCard.vue";
import ShowPromotions from "@/components/admin/promotion/ShowPromotions.vue";
import { useI18n } from "vue-i18n";

const { t } = useI18n();

defineProps({
    promotions: Object,
    filters: Object,
});
</script>
