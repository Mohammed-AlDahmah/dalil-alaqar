<template>
  <AdminLayout>
    <PageBreadcrumb :title="t('offerTypes.editOfferType')" />
    <ComponentCard>
      <OfferTypeForm :is-edit="true" :offer-type="offerType" />
    </ComponentCard>
  </AdminLayout>
</template>

<script setup>
import PageBreadcrumb from '@/components/common/PageBreadcrumb.vue'
import AdminLayout from '@/components/layout/AdminLayout.vue'
import ComponentCard from '@/components/common/ComponentCard.vue'
import OfferTypeForm from '@/components/admin/offer-type/OfferTypeForm.vue'
import { useI18n } from 'vue-i18n'

const { t } = useI18n()

defineProps({
  offerType: Object,
})
</script>
