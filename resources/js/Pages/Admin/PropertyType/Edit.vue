<template>
  <AdminLayout>
    <PageBreadcrumb :title="t('propertyTypes.editPropertyType')" />
    <ComponentCard>
      <PropertyTypeForm :is-edit="true" :property-type="propertyType" />
    </ComponentCard>
  </AdminLayout>
</template>

<script setup>
import PageBreadcrumb from '@/components/common/PageBreadcrumb.vue'
import AdminLayout from '@/components/layout/AdminLayout.vue'
import ComponentCard from '@/components/common/ComponentCard.vue'
import PropertyTypeForm from '@/components/admin/property-type/PropertyTypeForm.vue'
import { useI18n } from 'vue-i18n'

const { t } = useI18n()

defineProps({
  propertyType: Object,
})
</script>
