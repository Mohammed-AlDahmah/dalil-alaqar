<template>
  <AdminLayout>
    <PageBreadcrumb :title="t('propertyTypes.propertyTypes')" />
    <ComponentCard>
      <ShowPropertyTypes
        :propertyTypes="propertyTypes"
        :filters="filters"
      />
    </ComponentCard>
  </AdminLayout>
</template>

<script setup>
import PageBreadcrumb from '@/components/common/PageBreadcrumb.vue'
import AdminLayout from '@/components/layout/AdminLayout.vue'
import ComponentCard from '@/components/common/ComponentCard.vue'
import ShowPropertyTypes from '@/components/admin/property-type/ShowPropertyTypes.vue'
import { useI18n } from 'vue-i18n'

const { t } = useI18n()

defineProps({
  propertyTypes: Object,
  filters: Object,
})
</script>
