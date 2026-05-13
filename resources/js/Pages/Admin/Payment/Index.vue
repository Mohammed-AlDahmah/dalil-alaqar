<template>
  <AdminLayout>
    <PageBreadcrumb :title="t('payments.paymentHistory')" />
    <ComponentCard>
      <ShowPayments
        :payments="payments"
        :filters="filters"
      />
    </ComponentCard>
  </AdminLayout>
</template>

<script setup>
import PageBreadcrumb from '@/components/common/PageBreadcrumb.vue'
import AdminLayout from '@/components/layout/AdminLayout.vue'
import ComponentCard from '@/components/common/ComponentCard.vue'
import ShowPayments from '@/components/admin/payment/ShowPayments.vue'
import { useI18n } from 'vue-i18n'

const { t } = useI18n()

defineProps({
  payments: Object,
  filters: Object,
})
</script>
