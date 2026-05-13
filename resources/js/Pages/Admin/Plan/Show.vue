<template>
  <AdminLayout>
    <PageBreadcrumb :title="t('plans.showPlan')" />
    <ComponentCard>
      <PlanDetails :plan="plan" />
    </ComponentCard>
  </AdminLayout>
</template>

<script setup>
import PageBreadcrumb from '@/components/common/PageBreadcrumb.vue'
import AdminLayout from '@/components/layout/AdminLayout.vue'
import ComponentCard from '@/components/common/ComponentCard.vue'
import PlanDetails from '@/components/admin/plan/PlanDetails.vue'
import { useI18n } from 'vue-i18n'

const { t } = useI18n()

defineProps({
  plan: Object,
})
</script>
