<template>
  <AdminLayout>
    <PageBreadcrumb :title="t('offerTypes.offerTypes')" />
    <ComponentCard>
      <ShowOfferTypes
        :offerTypes="offerTypes"
        :filters="filters"
      />
    </ComponentCard>
  </AdminLayout>
</template>

<script setup>
import PageBreadcrumb from '@/components/common/PageBreadcrumb.vue'
import AdminLayout from '@/components/layout/AdminLayout.vue'
import ComponentCard from '@/components/common/ComponentCard.vue'
import ShowOfferTypes from '@/components/admin/offer-type/ShowOfferTypes.vue'
import { useI18n } from 'vue-i18n'

const { t } = useI18n()

defineProps({
  offerTypes: Object,
  filters: Object,
})
</script>
