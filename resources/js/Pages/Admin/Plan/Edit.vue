<template>
    <AdminLayout>
        <PageBreadcrumb :title="t('plans.editPlan')" />
        <ComponentCard>
            <PlanForm :plan="plan" :is-edit="true" :currencies="currencies" />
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
    plan: Object,
    currencies: Array,
});
</script>
