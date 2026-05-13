<template>
  <AdminLayout>
    <PageBreadcrumb :title="t('payments.addPayment')" />
    <ComponentCard>
      <PaymentForm
        :offices="offices"
        :payment-methods="paymentMethods"
      />
    </ComponentCard>
  </AdminLayout>
</template>

<script setup>
import PageBreadcrumb from '@/components/common/PageBreadcrumb.vue'
import AdminLayout from '@/components/layout/AdminLayout.vue'
import ComponentCard from '@/components/common/ComponentCard.vue'
import PaymentForm from '@/components/admin/payment/PaymentForm.vue'
import { useI18n } from 'vue-i18n'

const { t } = useI18n()

defineProps({
  offices: Array,
  paymentMethods: Array,
})
</script>
