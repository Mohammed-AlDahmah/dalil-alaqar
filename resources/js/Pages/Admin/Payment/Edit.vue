<template>
  <AdminLayout>
    <PageBreadcrumb :title="t('payments.editPayment')" />
    <ComponentCard>
      <PaymentEditForm
        :payment="payment"
        :payment-methods="paymentMethods"
      />
    </ComponentCard>
  </AdminLayout>
</template>

<script setup>
import PageBreadcrumb from '@/components/common/PageBreadcrumb.vue'
import AdminLayout from '@/components/layout/AdminLayout.vue'
import ComponentCard from '@/components/common/ComponentCard.vue'
import PaymentEditForm from '@/components/admin/payment/PaymentEditForm.vue'
import { useI18n } from 'vue-i18n'

const { t} = useI18n()

defineProps({
  payment: Object,
  paymentMethods: Array,
})
</script>
