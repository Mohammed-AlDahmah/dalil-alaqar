<template>
  <AdminLayout>
    <PageBreadcrumb :title="t('subscriptions.addSubscription')" />
    <ComponentCard>
      <SubscriptionForm
        :offices="offices"
        :plans="plans"
        :is-edit="false"
      />
    </ComponentCard>
  </AdminLayout>
</template>

<script setup>
import PageBreadcrumb from '@/components/common/PageBreadcrumb.vue'
import AdminLayout from '@/components/layout/AdminLayout.vue'
import ComponentCard from '@/components/common/ComponentCard.vue'
import SubscriptionForm from '@/components/admin/subscription/SubscriptionForm.vue'
import { useI18n } from 'vue-i18n'

const { t } = useI18n()

defineProps({
  offices: Object,
  plans: Array,
})
</script>
