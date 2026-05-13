<template>
  <AdminLayout>
    <PageBreadcrumb :title="t('plans.plans')" />
    <ComponentCard>
      <ShowPlans
        :plans="plans"
        :filters="filters"
      />
    </ComponentCard>
  </AdminLayout>
</template>

<script setup>
import PageBreadcrumb from '@/components/common/PageBreadcrumb.vue'
import AdminLayout from '@/components/layout/AdminLayout.vue'
import ComponentCard from '@/components/common/ComponentCard.vue'
import ShowPlans from '@/components/admin/plan/ShowPlans.vue'
import { useI18n } from 'vue-i18n'

const { t } = useI18n()

defineProps({
  plans: Object,
  filters: Object,
})
</script>
