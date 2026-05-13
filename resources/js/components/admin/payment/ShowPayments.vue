<template>
  <div class="overflow-hidden">
    <!-- Header with Search and Filters -->
    <div class="flex flex-col gap-2 px-4 py-4 border border-b-0 border-gray-200 rounded-b-none rounded-xl dark:border-gray-800">
      <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex items-center gap-3">
          <span class="text-gray-500 dark:text-gray-400">{{ t('datatable.show') }}</span>
          <select v-model="perPage" class="w-full py-2 pl-3 pr-8 text-sm text-gray-800 bg-transparent border border-gray-300 rounded-lg appearance-none h-9 shadow-theme-xs focus:border-brand-300 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
            <option value="10">10</option>
            <option value="20">20</option>
            <option value="50">50</option>
          </select>
          <span class="text-gray-500 dark:text-gray-400">{{ t('datatable.entries') }}</span>
        </div>

        <div class="flex gap-3">
          <!-- Add Payment Button -->
          <button
            @click="goToCreate"
            class="flex items-center gap-2 rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white hover:bg-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:ring-offset-2 dark:focus:ring-offset-gray-900"
          >
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            <span>{{ t('payments.addPayment') }}</span>
          </button>

          <select v-model="statusFilter" class="py-2 pl-3 pr-8 text-sm text-gray-800 bg-transparent border border-gray-300 rounded-lg appearance-none h-9 shadow-theme-xs focus:border-brand-300 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
            <option value="">{{ t('payments.allStatuses') }}</option>
            <option value="pending">{{ t('payments.pending') }}</option>
            <option value="confirmed">{{ t('payments.confirmed') }}</option>
            <option value="rejected">{{ t('payments.rejected') }}</option>
          </select>

          <input v-model="search" type="text" :placeholder="t('datatable.searchPlaceholder')" class="h-9 w-full rounded-lg border border-gray-300 bg-transparent py-2 px-4 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 xl:w-[300px]" />
        </div>
      </div>
    </div>

    <!-- Table -->
    <div class="max-w-full overflow-x-auto">
      <table class="w-full min-w-full">
        <thead>
          <tr>
            <th class="px-4 py-3 text-start border border-gray-100 dark:border-gray-800">
              <p class="font-medium text-gray-700 text-theme-xs dark:text-gray-400">{{ t('payments.office') }}</p>
            </th>
            <th class="px-4 py-3 text-start border border-gray-100 dark:border-gray-800">
              <p class="font-medium text-gray-700 text-theme-xs dark:text-gray-400">{{ t('payments.plan') }}</p>
            </th>
            <th class="px-4 py-3 text-start border border-gray-100 dark:border-gray-800">
              <p class="font-medium text-gray-700 text-theme-xs dark:text-gray-400">{{ t('payments.amount') }}</p>
            </th>
            <th class="px-4 py-3 text-start border border-gray-100 dark:border-gray-800">
              <p class="font-medium text-gray-700 text-theme-xs dark:text-gray-400">{{ t('payments.paymentDate') }}</p>
            </th>
            <th class="px-4 py-3 text-start border border-gray-100 dark:border-gray-800">
              <p class="font-medium text-gray-700 text-theme-xs dark:text-gray-400">{{ t('common.status') }}</p>
            </th>
            <th class="px-4 py-3 text-start border border-gray-100 dark:border-gray-800">
              <p class="font-medium text-gray-700 text-theme-xs dark:text-gray-400">{{ t('common.action') }}</p>
            </th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="payment in paginatedData" :key="payment.id">
            <td class="px-4 py-3 border border-gray-100 dark:border-gray-800">
              <p class="text-sm font-medium text-gray-700 dark:text-gray-400">{{ payment.office_name }}</p>
            </td>
            <td class="px-4 py-3 border border-gray-100 dark:border-gray-800">
              <p class="text-gray-700 text-theme-sm dark:text-gray-400">{{ payment.plan_name }}</p>
            </td>
            <td class="px-4 py-3 border border-gray-100 dark:border-gray-800">
              <p class="text-gray-700 text-theme-sm dark:text-gray-400 font-semibold">{{ formatPrice(payment.amount) }}</p>
            </td>
            <td class="px-4 py-3 border border-gray-100 dark:border-gray-800">
              <p class="text-gray-700 text-theme-sm dark:text-gray-400">{{ payment.payment_date }}</p>
            </td>
            <td class="px-4 py-3 border border-gray-100 dark:border-gray-800">
              <span :class="getStatusClass(payment.payment_status)" class="inline-flex items-center justify-center gap-1 rounded-full px-2.5 py-0.5 text-xs font-medium">
                {{ payment.payment_status_label }}
              </span>
            </td>
            <td class="px-4 py-3 border border-gray-100 dark:border-gray-800">
              <Tooltip :text="t('common.view')">
                <button @click="goToShow(payment.id)" class="text-gray-500 hover:text-brand-500 dark:text-gray-400 dark:hover:text-brand-500">
                  <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                    <path d="M2.5 10C2.5 10 5 4.16667 10 4.16667C15 4.16667 17.5 10 17.5 10C17.5 10 15 15.8333 10 15.8333C5 15.8333 2.5 10 2.5 10Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M10 12.5C11.3807 12.5 12.5 11.3807 12.5 10C12.5 8.61929 11.3807 7.5 10 7.5C8.61929 7.5 7.5 8.61929 7.5 10C7.5 11.3807 8.61929 12.5 10 12.5Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                  </svg>
                </button>
              </Tooltip>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    <div class="flex flex-col items-center justify-between gap-4 px-4 py-4 border border-t-0 border-gray-200 rounded-t-none rounded-xl dark:border-gray-800 sm:flex-row">
      <p class="text-sm text-gray-500 dark:text-gray-400">
        {{ t('datatable.showing', { start: from, end: to, total: total }) }}
      </p>
      <div class="flex items-center gap-2">
        <button @click="goToPage(currentPage - 1)" :disabled="currentPage === 1" class="px-3 py-1.5 text-sm text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed dark:bg-gray-800 dark:text-gray-300 dark:border-gray-700 dark:hover:bg-gray-700">
          {{ t('datatable.previous') }}
        </button>
        <button v-for="page in visiblePages" :key="page" @click="goToPage(page)" :class="[
          'px-3 py-1.5 text-sm rounded-lg',
          page === currentPage
            ? 'bg-brand-500 text-white'
            : 'text-gray-700 bg-white border border-gray-300 hover:bg-gray-50 dark:bg-gray-800 dark:text-gray-300 dark:border-gray-700 dark:hover:bg-gray-700'
        ]">
          {{ page }}
        </button>
        <button @click="goToPage(currentPage + 1)" :disabled="currentPage === lastPage" class="px-3 py-1.5 text-sm text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed dark:bg-gray-800 dark:text-gray-300 dark:border-gray-700 dark:hover:bg-gray-700">
          {{ t('datatable.next') }}
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, watch } from 'vue'
import { router } from '@inertiajs/vue3'
import { useI18n } from 'vue-i18n'
import { route } from '@/route'
import Tooltip from '@/components/ui/Tooltip.vue'

const { t } = useI18n()

const props = defineProps({
  payments: Object,
  filters: Object,
})

// State
const search = ref(props.filters?.search || '')
const perPage = ref(props.filters?.per_page || 10)
const statusFilter = ref(props.filters?.payment_status || '')

// Computed
const paginatedData = computed(() => props.payments?.data || [])
const currentPage = computed(() => props.payments?.current_page || 1)
const lastPage = computed(() => props.payments?.last_page || 1)
const total = computed(() => props.payments?.total || 0)
const from = computed(() => props.payments?.from || 0)
const to = computed(() => props.payments?.to || 0)

const visiblePages = computed(() => {
  const pages = []
  const maxVisible = 5
  let start = Math.max(1, currentPage.value - Math.floor(maxVisible / 2))
  let end = Math.min(lastPage.value, start + maxVisible - 1)

  if (end - start < maxVisible - 1) {
    start = Math.max(1, end - maxVisible + 1)
  }

  for (let i = start; i <= end; i++) {
    pages.push(i)
  }

  return pages
})

// Methods
const formatPrice = (price) => {
  return new Intl.NumberFormat('ar-YE', {
    style: 'currency',
    currency: 'YER',
    minimumFractionDigits: 0,
  }).format(price)
}

const getStatusClass = (status) => {
  switch (status) {
    case 'confirmed':
      return 'bg-green-50 text-green-600 dark:bg-green-500/15 dark:text-green-500'
    case 'rejected':
      return 'bg-red-50 text-red-600 dark:bg-red-500/15 dark:text-red-500'
    case 'pending':
      return 'bg-yellow-50 text-yellow-600 dark:bg-yellow-500/15 dark:text-yellow-500'
    default:
      return 'bg-gray-50 text-gray-600 dark:bg-gray-500/15 dark:text-gray-500'
  }
}

const goToShow = (id) => {
  router.visit(route('admin.payments.show', id))
}

const goToCreate = () => {
  console.log('goToCreate clicked!')
  console.log('Route:', route('admin.payments.create'))
  router.visit(route('admin.payments.create'))
}

const goToPage = (page) => {
  router.get(route('admin.payments.index'), {
    ...props.filters,
    page,
    per_page: perPage.value,
    search: search.value,
    payment_status: statusFilter.value,
  }, {
    preserveState: true,
    preserveScroll: true,
  })
}

// Watchers
watch([search, perPage, statusFilter], () => {
  router.get(route('admin.payments.index'), {
    ...props.filters,
    search: search.value,
    per_page: perPage.value,
    payment_status: statusFilter.value,
  }, {
    preserveState: true,
    preserveScroll: true,
  })
}, { debounce: 300 })
</script>
