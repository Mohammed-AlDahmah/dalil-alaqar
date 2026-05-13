<template>
  <AdminLayout>
    <PageBreadcrumb :pageTitle="currentPageTitle" />
    <CreateArea :districts="districts" />
  </AdminLayout>
</template>

<script setup>
import AdminLayout from '@/components/layout/AdminLayout.vue'
import PageBreadcrumb from '@/components/common/PageBreadcrumb.vue'
import CreateArea from '@/components/admin/area/CreateArea.vue'
import { computed } from 'vue'
import { useI18n } from 'vue-i18n'

const props = defineProps({
  districts: { type: Array, required: true },
})

const { t } = useI18n()
const currentPageTitle = computed(() => t('areas.addArea'))
</script>
