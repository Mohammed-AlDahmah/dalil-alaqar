<template>
  <AdminLayout>
    <PageBreadcrumb :pageTitle="t('offices.officeDetails')" />
    <div class="space-y-5 sm:space-y-6">
      <ComponentCard :title="t('offices.officeDetails')">
        <OfficeDetails :office="office" />
      </ComponentCard>
    </div>
  </AdminLayout>
</template>

<script setup>
import PageBreadcrumb from '@/components/common/PageBreadcrumb.vue'
import AdminLayout from '@/components/layout/AdminLayout.vue'
import ComponentCard from '@/components/common/ComponentCard.vue'
import OfficeDetails from '@/components/admin/office/OfficeDetails.vue'
import { usePage } from '@inertiajs/vue3'
import { computed } from 'vue'
import { useI18n } from 'vue-i18n'

const { t } = useI18n()
const office = computed(() => usePage().props.office)
</script>
