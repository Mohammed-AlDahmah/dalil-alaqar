<template>
  <admin-layout>
    <template #header>
      <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-white">
        {{ t('properties') }}
      </h2>
    </template>

    <div class="space-y-6">
      <!-- Filters -->
      <div class="rounded-lg border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900">
        <h3 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">
          {{ t('filters') }}
        </h3>
        <form @submit.prevent="applyFilters" class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-4">
          <!-- Search -->
          <div>
            <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
              {{ t('search') }}
            </label>
            <input
              v-model="filterForm.search"
              type="text"
              :placeholder="t('searchPlaceholder')"
              class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800"
            />
          </div>

          <!-- Office -->
          <div>
            <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
              {{ t('office') }}
            </label>
            <select
              v-model="filterForm.office_id"
              class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-brand-800"
            >
              <option value="">{{ t('all') }}</option>
              <option v-for="office in offices" :key="office.value" :value="office.value">
                {{ office.label }}
              </option>
            </select>
          </div>

          <!-- Property Type -->
          <div>
            <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
              {{ t('propertyType') }}
            </label>
            <select
              v-model="filterForm.property_type_id"
              class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-brand-800"
            >
              <option value="">{{ t('all') }}</option>
              <option v-for="type in propertyTypes" :key="type.value" :value="type.value">
                {{ type.label }}
              </option>
            </select>
          </div>

          <!-- Offer Type -->
          <div>
            <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
              {{ t('offerType') }}
            </label>
            <select
              v-model="filterForm.offer_type_id"
              class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-brand-800"
            >
              <option value="">{{ t('all') }}</option>
              <option v-for="type in offerTypes" :key="type.value" :value="type.value">
                {{ type.label }}
              </option>
            </select>
          </div>

          <!-- Status -->
          <div>
            <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
              {{ t('status') }}
            </label>
            <select
              v-model="filterForm.status"
              class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-brand-800"
            >
              <option value="">{{ t('all') }}</option>
              <option v-for="status in statusOptions" :key="status.value" :value="status.value">
                {{ status.label }}
              </option>
            </select>
          </div>

          <!-- Governorate -->
          <div>
            <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
              {{ t('governorate') }}
            </label>
            <select
              v-model="filterForm.governorate_id"
              class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-brand-800"
            >
              <option value="">{{ t('all') }}</option>
              <option v-for="gov in governorates" :key="gov.value" :value="gov.value">
                {{ gov.label }}
              </option>
            </select>
          </div>

          <!-- Buttons -->
          <div class="flex items-end gap-2 md:col-span-2">
            <button
              type="submit"
              class="inline-flex h-11 items-center justify-center rounded-lg bg-brand-500 px-6 text-sm font-medium text-white shadow-theme-xs transition hover:bg-brand-600"
            >
              {{ t('apply') }}
            </button>
            <button
              type="button"
              @click="resetFilters"
              class="inline-flex h-11 items-center justify-center rounded-lg border border-gray-300 bg-white px-6 text-sm font-medium text-gray-700 shadow-theme-xs transition hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:hover:bg-gray-800"
            >
              {{ t('reset') }}
            </button>
          </div>
        </form>
      </div>

      <!-- Properties Table -->
      <div class="rounded-lg border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">
        <div class="overflow-x-auto">
          <table class="w-full">
            <thead class="border-b border-gray-200 bg-gray-50 dark:border-gray-800 dark:bg-gray-800/50">
              <tr>
                <th class="px-6 py-3 text-start text-xs font-medium uppercase text-gray-500 dark:text-gray-400">
                  {{ t('image') }}
                </th>
                <th class="px-6 py-3 text-start text-xs font-medium uppercase text-gray-500 dark:text-gray-400">
                  {{ t('title') }}
                </th>
                <th class="px-6 py-3 text-start text-xs font-medium uppercase text-gray-500 dark:text-gray-400">
                  {{ t('office') }}
                </th>
                <th class="px-6 py-3 text-start text-xs font-medium uppercase text-gray-500 dark:text-gray-400">
                  {{ t('type') }}
                </th>
                <th class="px-6 py-3 text-start text-xs font-medium uppercase text-gray-500 dark:text-gray-400">
                  {{ t('price') }}
                </th>
                <th class="px-6 py-3 text-start text-xs font-medium uppercase text-gray-500 dark:text-gray-400">
                  {{ t('location') }}
                </th>
                <th class="px-6 py-3 text-start text-xs font-medium uppercase text-gray-500 dark:text-gray-400">
                  {{ t('status') }}
                </th>
                <th class="px-6 py-3 text-start text-xs font-medium uppercase text-gray-500 dark:text-gray-400">
                  {{ t('views') }}
                </th>
                <th class="px-6 py-3 text-end text-xs font-medium uppercase text-gray-500 dark:text-gray-400">
                  {{ t('actions') }}
                </th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
              <tr
                v-for="property in properties.data"
                :key="property.id"
                class="hover:bg-gray-50 dark:hover:bg-gray-800/50"
              >
                <td class="px-6 py-4">
                  <img
                    v-if="property.primary_image_url"
                    :src="property.primary_image_url"
                    :alt="property.title"
                    class="h-16 w-16 rounded-lg object-cover"
                    @error="handleImageError"
                  />
                  <div
                    v-else
                    class="flex h-16 w-16 items-center justify-center rounded-lg bg-gray-100 dark:bg-gray-800"
                  >
                    <span class="text-2xl">🏠</span>
                  </div>
                </td>
                <td class="px-6 py-4">
                  <div class="text-sm font-medium text-gray-900 dark:text-white">
                    {{ property.title }}
                  </div>
                  <div class="text-xs text-gray-500 dark:text-gray-400">
                    {{ property.reference_number }}
                  </div>
                </td>
                <td class="px-6 py-4">
                  <div class="text-sm text-gray-900 dark:text-white">
                    {{ property.office_name }}
                  </div>
                </td>
                <td class="px-6 py-4">
                  <div class="text-sm text-gray-900 dark:text-white">
                    {{ property.property_type_name }}
                  </div>
                  <div class="text-xs text-gray-500 dark:text-gray-400">
                    {{ property.offer_type_name }}
                  </div>
                </td>
                <td class="px-6 py-4">
                  <div class="text-sm font-medium text-gray-900 dark:text-white">
                    {{ formatCurrency(property.price) }} {{ t('yer') }}
                  </div>
                </td>
                <td class="px-6 py-4">
                  <div class="text-sm text-gray-900 dark:text-white">
                    {{ property.governorate_name }}
                  </div>
                  <div v-if="property.district_name" class="text-xs text-gray-500 dark:text-gray-400">
                    {{ property.district_name }}
                  </div>
                </td>
                <td class="px-6 py-4">
                  <span
                    class="inline-flex rounded-full px-2 py-1 text-xs font-medium"
                    :class="getStatusClass(property.status)"
                  >
                    {{ getStatusLabel(property.status) }}
                  </span>
                </td>
                <td class="px-6 py-4">
                  <div class="text-sm text-gray-900 dark:text-white">
                    {{ property.views_count }}
                  </div>
                </td>
                <td class="px-6 py-4 text-end">
                  <Link
                    :href="route('admin.properties.show', property.id)"
                    class="inline-flex items-center gap-1 text-sm font-medium text-brand-600 hover:text-brand-700 dark:text-brand-400 dark:hover:text-brand-300"
                  >
                    {{ t('view') }}
                  </Link>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        <div v-if="properties.data.length > 0" class="border-t border-gray-200 px-6 py-4 dark:border-gray-800">
          <div class="flex items-center justify-between">
            <div class="text-sm text-gray-700 dark:text-gray-400">
              {{ t('showing') }} {{ properties.from }} {{ t('to') }} {{ properties.to }} {{ t('of') }}
              {{ properties.total }} {{ t('results') }}
            </div>
            <div class="flex gap-2">
              <template v-for="(link, index) in properties.links" :key="index">
                <Link
                  v-if="link.url"
                  :href="link.url"
                  :class="[
                    'inline-flex h-10 items-center justify-center rounded-lg px-4 text-sm font-medium transition',
                    link.active
                      ? 'bg-brand-500 text-white'
                      : 'border border-gray-300 bg-white text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:hover:bg-gray-800',
                  ]"
                  v-html="link.label"
                />
                <span
                  v-else
                  :class="[
                    'inline-flex h-10 items-center justify-center rounded-lg px-4 text-sm font-medium transition',
                    'border border-gray-300 bg-white text-gray-700 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90',
                    'cursor-not-allowed opacity-50',
                  ]"
                  v-html="link.label"
                />
              </template>
            </div>
          </div>
        </div>

        <!-- Empty State -->
        <div v-if="properties.data.length === 0" class="py-12 text-center">
          <p class="text-sm text-gray-500 dark:text-gray-400">
            {{ t('noProperties') }}
          </p>
        </div>
      </div>
    </div>
  </admin-layout>
</template>

<script setup lang="ts">
import { ref } from 'vue'
import { Link, router } from '@inertiajs/vue3'
import { route } from '@/route'
import AdminLayout from '@/components/layout/AdminLayout.vue'
import { useI18n } from 'vue-i18n'

interface Property {
  id: number
  title: string
  reference_number: string
  office_name: string
  property_type_name: string
  offer_type_name: string
  price: number
  governorate_name: string
  district_name: string | null
  status: string
  views_count: number
  primary_image: string | null
  primary_image_url: string | null
}

interface Props {
  properties: {
    data: Property[]
    from: number
    to: number
    total: number
    links: Array<{ label: string; url: string | null; active: boolean }>
  }
  filters: Record<string, any>
  offices: Array<{ value: number; label: string }>
  governorates: Array<{ value: number; label: string }>
  propertyTypes: Array<{ value: number; label: string }>
  offerTypes: Array<{ value: number; label: string }>
  statusOptions: Array<{ value: string; label: string }>
}

const props = defineProps<Props>()

const { t } = useI18n({
  useScope: 'local',
  messages: {
    ar: {
      properties: 'العقارات',
      filters: 'الفلاتر',
      search: 'بحث',
      searchPlaceholder: 'ابحث بالعنوان أو رقم الإعلان...',
      office: 'المكتب',
      propertyType: 'نوع العقار',
      offerType: 'نوع العرض',
      status: 'الحالة',
      governorate: 'المحافظة',
      all: 'الكل',
      apply: 'تطبيق',
      reset: 'إعادة تعيين',
      image: 'الصورة',
      title: 'العنوان',
      type: 'النوع',
      price: 'السعر',
      location: 'الموقع',
      views: 'المشاهدات',
      actions: 'الإجراءات',
      view: 'عرض',
      yer: 'ريال',
      showing: 'عرض',
      to: 'إلى',
      of: 'من',
      results: 'نتيجة',
      noProperties: 'لا توجد عقارات',
    },
    en: {
      properties: 'Properties',
      filters: 'Filters',
      search: 'Search',
      searchPlaceholder: 'Search by title or reference number...',
      office: 'Office',
      propertyType: 'Property Type',
      offerType: 'Offer Type',
      status: 'Status',
      governorate: 'Governorate',
      all: 'All',
      apply: 'Apply',
      reset: 'Reset',
      image: 'Image',
      title: 'Title',
      type: 'Type',
      price: 'Price',
      location: 'Location',
      views: 'Views',
      actions: 'Actions',
      view: 'View',
      yer: 'YER',
      showing: 'Showing',
      to: 'to',
      of: 'of',
      results: 'results',
      noProperties: 'No properties found',
    },
  },
})

const filterForm = ref({
  search: props.filters.search || '',
  office_id: props.filters.office_id || '',
  property_type_id: props.filters.property_type_id || '',
  offer_type_id: props.filters.offer_type_id || '',
  status: props.filters.status || '',
  governorate_id: props.filters.governorate_id || '',
})

const applyFilters = () => {
  router.get(route('admin.properties.index'), filterForm.value, {
    preserveState: true,
    preserveScroll: true,
  })
}

const resetFilters = () => {
  filterForm.value = {
    search: '',
    office_id: '',
    property_type_id: '',
    offer_type_id: '',
    status: '',
    governorate_id: '',
  }
  applyFilters()
}

const formatCurrency = (value: number): string => {
  return new Intl.NumberFormat('ar-YE', {
    style: 'decimal',
    minimumFractionDigits: 0,
  }).format(value)
}

const getStatusClass = (status: string): string => {
  const classes: Record<string, string> = {
    available: 'bg-success-100 text-success-700 dark:bg-success-900/20 dark:text-success-400',
    reserved: 'bg-warning-100 text-warning-700 dark:bg-warning-900/20 dark:text-warning-400',
    sold: 'bg-error-100 text-error-700 dark:bg-error-900/20 dark:text-error-400',
    rented: 'bg-info-100 text-info-700 dark:bg-info-900/20 dark:text-info-400',
  }
  return classes[status] || ''
}

const getStatusLabel = (status: string): string => {
  const labels: Record<string, string> = {
    available: 'متاح',
    reserved: 'محجوز',
    sold: 'مباع',
    rented: 'مؤجر',
  }
  return labels[status] || status
}

const handleImageError = (event: Event) => {
  const img = event.target as HTMLImageElement
  img.style.display = 'none'
  const parent = img.parentElement
  if (parent) {
    parent.innerHTML = '<div class="flex h-16 w-16 items-center justify-center rounded-lg bg-gray-100 dark:bg-gray-800"><span class="text-2xl">🏠</span></div>'
  }
}
</script>
