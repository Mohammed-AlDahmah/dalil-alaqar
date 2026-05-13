<template>
  <AdminLayout>
    <PageBreadcrumb :title="t('subscriptions.showSubscription')" />
    <ComponentCard>
      <SubscriptionDetails :subscription="subscription" />
    </ComponentCard>
  </AdminLayout>
</template>

<script setup>
import PageBreadcrumb from '@/components/common/PageBreadcrumb.vue'
import AdminLayout from '@/components/layout/AdminLayout.vue'
import ComponentCard from '@/components/common/ComponentCard.vue'
import SubscriptionDetails from '@/components/admin/subscription/SubscriptionDetails.vue'
import { useI18n } from 'vue-i18n'

const { t } = useI18n()

defineProps({
  subscription: Object,
})
</script>
