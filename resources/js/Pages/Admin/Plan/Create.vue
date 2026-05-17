<template>
    <AdminLayout>
        <PageBreadcrumb :title="t('plans.addPlan')" />
        <ComponentCard>
            <PlanForm :is-edit="false" :currencies="currencies" />
        </ComponentCard>
    </AdminLayout>
</template>

<script setup>
import PageBreadcrumb from "@/components/common/PageBreadcrumb.vue";
import AdminLayout from "@/components/layout/AdminLayout.vue";
import ComponentCard from "@/components/common/ComponentCard.vue";
import PlanForm from "@/components/admin/plan/PlanForm.vue";
import { useI18n } from "vue-i18n";

const { t } = useI18n();

defineProps({
    currencies: Array,
});
</script>
