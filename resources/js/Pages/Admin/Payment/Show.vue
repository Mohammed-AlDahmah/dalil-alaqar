<template>
  <AdminLayout>
    <PageBreadcrumb :title="t('payments.paymentDetails')" />
    <ComponentCard>
      <PaymentDetails :payment="payment" />
    </ComponentCard>
  </AdminLayout>
</template>

<script setup>
import PageBreadcrumb from '@/components/common/PageBreadcrumb.vue'
import AdminLayout from '@/components/layout/AdminLayout.vue'
import ComponentCard from '@/components/common/ComponentCard.vue'
import PaymentDetails from '@/components/admin/payment/PaymentDetails.vue'
import { useI18n } from 'vue-i18n'

const { t } = useI18n()

defineProps({
  payment: Object,
})
</script>
