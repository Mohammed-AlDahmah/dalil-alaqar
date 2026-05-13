<template>
  <AdminLayout>
    <PageBreadcrumb :title="t('subscriptions.subscriptions')" />
    <ComponentCard>
      <ShowSubscriptions
        :subscriptions="subscriptions"
        :filters="filters"
        :offices="offices"
        :plans="plans"
      />
    </ComponentCard>
  </AdminLayout>
</template>

<script setup>
import PageBreadcrumb from '@/components/common/PageBreadcrumb.vue'
import AdminLayout from '@/components/layout/AdminLayout.vue'
import ComponentCard from '@/components/common/ComponentCard.vue'
import ShowSubscriptions from '@/components/admin/subscription/ShowSubscriptions.vue'
import { useI18n } from 'vue-i18n'

const { t } = useI18n()

defineProps({
  subscriptions: Object,
  filters: Object,
  offices: Object,
  plans: Object,
})
</script>
