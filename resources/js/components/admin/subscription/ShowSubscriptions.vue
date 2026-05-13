<template>
  <div class="overflow-hidden">
    <!-- Header with Search and Filters -->
    <div class="flex flex-col gap-2 px-4 py-4 border border-b-0 border-gray-200 rounded-b-none rounded-xl dark:border-gray-800 sm:flex-row sm:items-center sm:justify-between">
      <div class="flex items-center gap-3">
        <span class="text-gray-500 dark:text-gray-400">{{ t('datatable.show') }}</span>
        <div class="relative z-20 bg-transparent">
          <select v-model="perPage" class="w-full py-2 pl-3 pr-8 text-sm text-gray-800 bg-transparent border border-gray-300 rounded-lg appearance-none dark:bg-dark-900 h-9 bg-none shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800">
            <option value="10">10</option>
            <option value="8">8</option>
            <option value="5">5</option>
          </select>
        </div>
        <span class="text-gray-500 dark:text-gray-400">{{ t('datatable.entries') }}</span>
      </div>

      <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
        <div class="relative">
          <button class="absolute text-gray-500 -translate-y-1/2 left-4 top-1/2 dark:text-gray-400">
            <svg class="fill-current" width="20" height="20" viewBox="0 0 20 20" fill="none">
              <path fill-rule="evenodd" clip-rule="evenodd" d="M3.04199 9.37363C3.04199 5.87693 5.87735 3.04199 9.37533 3.04199C12.8733 3.04199 15.7087 5.87693 15.7087 9.37363C15.7087 12.8703 12.8733 15.7053 9.37533 15.7053C5.87735 15.7053 3.04199 12.8703 3.04199 9.37363ZM9.37533 1.54199C5.04926 1.54199 1.54199 5.04817 1.54199 9.37363C1.54199 13.6991 5.04926 17.2053 9.37533 17.2053C11.2676 17.2053 13.0032 16.5344 14.3572 15.4176L17.1773 18.238C17.4702 18.5309 17.945 18.5309 18.2379 18.238C18.5308 17.9451 18.5309 17.4703 18.238 17.1773L15.4182 14.3573C16.5367 13.0033 17.2087 11.2669 17.2087 9.37363C17.2087 5.04817 13.7014 1.54199 9.37533 1.54199Z" fill=""/>
            </svg>
          </button>
          <input v-model="search" type="text" :placeholder="t('datatable.searchPlaceholder')" class="dark:bg-dark-900 h-11 w-full rounded-lg border border-gray-300 bg-transparent py-2.5 pl-11 pr-4 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800 xl:w-[300px]" />
        </div>

        <Tooltip :text="t('messages.notAuthorized')" :show="!canCreate">
          <button :disabled="!canCreate" @click="handleCreateClick" class="bg-brand-500 shadow-theme-xs hover:bg-brand-600 inline-flex items-center justify-center gap-2 rounded-lg px-4 py-[11px] text-sm font-medium text-white transition sm:w-auto disabled:bg-brand-300 disabled:hover:bg-brand-300 disabled:text-white/70">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
              <path d="M5 10.0002H15.0006M10.0002 5V15.0006" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            {{ t('subscriptions.addSubscription') }}
          </button>
        </Tooltip>
      </div>
    </div>

    <!-- Table -->
    <div class="max-w-full overflow-x-auto">
      <table class="w-full min-w-full">
        <thead>
          <tr>
            <th class="px-4 py-3 text-start border border-gray-100 dark:border-gray-800">
              <p class="font-medium text-gray-700 text-theme-xs dark:text-gray-400">{{ t('subscriptions.office') }}</p>
            </th>
            <th class="px-4 py-3 text-start border border-gray-100 dark:border-gray-800">
              <p class="font-medium text-gray-700 text-theme-xs dark:text-gray-400">{{ t('subscriptions.plan') }}</p>
            </th>
            <th class="px-4 py-3 text-start border border-gray-100 dark:border-gray-800">
              <p class="font-medium text-gray-700 text-theme-xs dark:text-gray-400">{{ t('subscriptions.billingPeriod') }}</p>
            </th>
            <th class="px-4 py-3 text-start border border-gray-100 dark:border-gray-800">
              <p class="font-medium text-gray-700 text-theme-xs dark:text-gray-400">{{ t('subscriptions.startDate') }}</p>
            </th>
            <th class="px-4 py-3 text-start border border-gray-100 dark:border-gray-800">
              <p class="font-medium text-gray-700 text-theme-xs dark:text-gray-400">{{ t('subscriptions.endDate') }}</p>
            </th>
            <th class="px-4 py-3 text-start border border-gray-100 dark:border-gray-800">
              <p class="font-medium text-gray-700 text-theme-xs dark:text-gray-400">{{ t('subscriptions.daysRemaining') }}</p>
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
          <tr v-for="subscription in paginatedData" :key="subscription.id">
            <td class="px-4 py-3 border border-gray-100 dark:border-gray-800">
              <p class="text-sm font-medium text-gray-700 dark:text-gray-400">{{ subscription.office_name }}</p>
            </td>
            <td class="px-4 py-3 border border-gray-100 dark:border-gray-800">
              <p class="text-gray-700 text-theme-sm dark:text-gray-400">{{ subscription.plan_name }}</p>
            </td>
            <td class="px-4 py-3 border border-gray-100 dark:border-gray-800">
              <p class="text-gray-700 text-theme-sm dark:text-gray-400">{{ subscription.billing_period_label }}</p>
            </td>
            <td class="px-4 py-3 border border-gray-100 dark:border-gray-800">
              <p class="text-gray-700 text-theme-sm dark:text-gray-400">{{ subscription.start_date }}</p>
            </td>
            <td class="px-4 py-3 border border-gray-100 dark:border-gray-800">
              <p class="text-gray-700 text-theme-sm dark:text-gray-400">{{ subscription.end_date }}</p>
            </td>
            <td class="px-4 py-3 border border-gray-100 dark:border-gray-800">
              <span v-if="subscription.is_active" :class="[
                'inline-flex items-center justify-center gap-1 rounded-full px-2.5 py-0.5 text-xs font-medium',
                subscription.is_expiring_soon ? 'bg-yellow-50 text-yellow-600 dark:bg-yellow-500/15 dark:text-yellow-500' : 'bg-green-50 text-green-600 dark:bg-green-500/15 dark:text-green-500'
              ]">
                {{ subscription.days_remaining }} {{ t('subscriptions.days') }}
              </span>
              <span v-else class="text-gray-500 dark:text-gray-400 text-xs">-</span>
            </td>
            <td class="px-4 py-3 border border-gray-100 dark:border-gray-800">
              <span :class="getStatusClass(subscription.status)">
                {{ subscription.status_label }}
              </span>
            </td>
            <td class="px-4 py-3 border border-gray-100 dark:border-gray-800">
              <div class="flex items-center gap-2">
                <Tooltip :text="t('messages.notAuthorized')" :show="!can('subscriptions.view')">
                  <button :disabled="!can('subscriptions.view')" @click="goToShow(subscription.id)" class="text-gray-500 hover:text-gray-800 dark:text-gray-400 dark:hover:text-white/90 disabled:text-gray-400 disabled:dark:text-gray-500">
                    <svg class="fill-current" width="21" height="20" viewBox="0 0 21 20" fill="none">
                      <path fill-rule="evenodd" clip-rule="evenodd" d="M10.8749 13.8619C8.10837 13.8619 5.74279 12.1372 4.79804 9.70241C5.74279 7.26761 8.10837 5.54297 10.8749 5.54297C13.6415 5.54297 16.0071 7.26762 16.9518 9.70243C16.0071 12.1372 13.6415 13.8619 10.8749 13.8619ZM10.8749 4.04297C7.35666 4.04297 4.36964 6.30917 3.29025 9.4593C3.23626 9.61687 3.23626 9.78794 3.29025 9.94552C4.36964 13.0957 7.35666 15.3619 10.8749 15.3619C14.3932 15.3619 17.3802 13.0957 18.4596 9.94555C18.5136 9.78797 18.5136 9.6169 18.4596 9.45932C17.3802 6.30919 14.3932 4.04297 10.8749 4.04297ZM10.8663 7.84413C9.84002 7.84413 9.00808 8.67606 9.00808 9.70231C9.00808 10.7286 9.84002 11.5605 10.8663 11.5605H10.8811C11.9074 11.5605 12.7393 10.7286 12.7393 9.70231C12.7393 8.67606 11.9074 7.84413 10.8811 7.84413H10.8663Z" fill=""/>
                    </svg>
                  </button>
                </Tooltip>

                <Tooltip v-if="subscription.status === 'pending'" :text="t('messages.notAuthorized')" :show="!canActivate">
                  <button :disabled="!canActivate" @click="handleActivate(subscription.id)" class="text-gray-500 hover:text-green-500 dark:text-gray-400 dark:hover:text-green-500 disabled:text-gray-400 disabled:dark:text-gray-500">
                    <svg class="fill-current" width="21" height="21" viewBox="0 0 21 21" fill="none">
                      <path fill-rule="evenodd" clip-rule="evenodd" d="M10.5 2.04199C5.80558 2.04199 2 5.84757 2 10.542C2 15.2364 5.80558 19.042 10.5 19.042C15.1944 19.042 19 15.2364 19 10.542C19 5.84757 15.1944 2.04199 10.5 2.04199ZM14.2803 8.82229C14.5732 8.5294 14.5732 8.05452 14.2803 7.76163C13.9874 7.46873 13.5126 7.46873 13.2197 7.76163L9.25 11.7313L7.78033 10.2617C7.48744 9.96878 7.01256 9.96878 6.71967 10.2617C6.42678 10.5546 6.42678 11.0294 6.71967 11.3223L8.71967 13.3223C9.01256 13.6152 9.48744 13.6152 9.78033 13.3223L14.2803 8.82229Z" fill=""/>
                    </svg>
                  </button>
                </Tooltip>

                <Tooltip v-if="subscription.status === 'active'" :text="t('messages.notAuthorized')" :show="!canCancel">
                  <button :disabled="!canCancel" @click="handleCancel(subscription.id)" class="text-gray-500 hover:text-yellow-500 dark:text-gray-400 dark:hover:text-yellow-500 disabled:text-gray-400 disabled:dark:text-gray-500">
                    <svg class="fill-current" width="21" height="21" viewBox="0 0 21 21" fill="none">
                      <path fill-rule="evenodd" clip-rule="evenodd" d="M10.5 2.04199C5.80558 2.04199 2 5.84757 2 10.542C2 15.2364 5.80558 19.042 10.5 19.042C15.1944 19.042 19 15.2364 19 10.542C19 5.84757 15.1944 2.04199 10.5 2.04199ZM7.96967 7.51166C7.67678 7.21877 7.20191 7.21877 6.90901 7.51166C6.61612 7.80456 6.61612 8.27943 6.90901 8.57232L9.43934 11.1027L6.90901 13.633C6.61612 13.9259 6.61612 14.4008 6.90901 14.6937C7.20191 14.9866 7.67678 14.9866 7.96967 14.6937L10.5 12.1633L13.0303 14.6937C13.3232 14.9866 13.7981 14.9866 14.091 14.6937C14.3839 14.4008 14.3839 13.9259 14.091 13.633L11.5607 11.1027L14.091 8.57232C14.3839 8.27943 14.3839 7.80456 14.091 7.51166C13.7981 7.21877 13.3232 7.21877 13.0303 7.51166L10.5 10.042L7.96967 7.51166Z" fill=""/>
                    </svg>
                  </button>
                </Tooltip>

                <Tooltip :text="t('messages.notAuthorized')" :show="!canDelete">
                  <button :disabled="!canDelete" @click="openDeleteModal(subscription.id)" class="text-gray-500 hover:text-error-500 dark:text-gray-400 dark:hover:text-error-500 disabled:text-gray-400 disabled:dark:text-gray-500">
                    <svg class="fill-current" width="21" height="21" viewBox="0 0 21 21" fill="none">
                      <path fill-rule="evenodd" clip-rule="evenodd" d="M7.04142 4.29199C7.04142 3.04935 8.04878 2.04199 9.29142 2.04199H11.7081C12.9507 2.04199 13.9581 3.04935 13.9581 4.29199V4.54199H16.1252H17.166C17.5802 4.54199 17.916 4.87778 17.916 5.29199C17.916 5.70621 17.5802 6.04199 17.166 6.04199H16.8752V8.74687V13.7469V16.7087C16.8752 17.9513 15.8678 18.9587 14.6252 18.9587H6.37516C5.13252 18.9587 4.12516 17.9513 4.12516 16.7087V13.7469V8.74687V6.04199H3.8335C3.41928 6.04199 3.0835 5.70621 3.0835 5.29199C3.0835 4.87778 3.41928 4.54199 3.8335 4.54199H4.87516H7.04142V4.29199ZM15.3752 13.7469V8.74687V6.04199H13.9581H13.2081H7.79142H7.04142H5.62516V8.74687V13.7469V16.7087C5.62516 17.1229 5.96095 17.4587 6.37516 17.4587H14.6252C15.0394 17.4587 15.3752 17.1229 15.3752 16.7087V13.7469ZM8.54142 4.54199H12.4581V4.29199C12.4581 3.87778 12.1223 3.54199 11.7081 3.54199H9.29142C8.87721 3.54199 8.54142 3.87778 8.54142 4.29199V4.54199ZM8.8335 8.50033C9.24771 8.50033 9.5835 8.83611 9.5835 9.25033V14.2503C9.5835 14.6645 9.24771 15.0003 8.8335 15.0003C8.41928 15.0003 8.0835 14.6645 8.0835 14.2503V9.25033C8.0835 8.83611 8.41928 8.50033 8.8335 8.50033ZM12.9168 9.25033C12.9168 8.83611 12.581 8.50033 12.1668 8.50033C11.7526 8.50033 11.4168 8.83611 11.4168 9.25033V14.2503C11.4168 14.6645 11.7526 15.0003 12.1668 15.0003C12.581 15.0003 12.9168 14.6645 12.9168 14.2503V9.25033Z" fill=""/>
                    </svg>
                  </button>
                </Tooltip>
              </div>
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

    <!-- Delete Modal -->
    <DangerAlert
      :isOpen="showDeleteModal"
      :title="t('subscriptions.deleteSubscription')"
      :message="t('subscriptions.deleteConfirmation')"
      @close="closeDeleteModal"
      @confirm="confirmDelete"
    />
  </div>
</template>

<script setup>
import { ref, computed, watch } from 'vue'
import { router } from '@inertiajs/vue3'
import { useI18n } from 'vue-i18n'
import { route } from '@/route'
import { usePermissions } from '@/composables/usePermissions'
import Tooltip from '@/components/ui/Tooltip.vue'
import DangerAlert from '@/components/modals/DangerAlert.vue'

const { t } = useI18n()
const { can } = usePermissions()

const props = defineProps({
  subscriptions: Object,
  filters: Object,
  offices: Object,
  plans: Object,
})

// Permissions
const canCreate = computed(() => can('subscriptions.create'))
const canActivate = computed(() => can('subscriptions.activate'))
const canCancel = computed(() => can('subscriptions.cancel'))
const canDelete = computed(() => can('subscriptions.delete'))

// State
const search = ref(props.filters?.search || '')
const perPage = ref(props.filters?.per_page || 10)
const showDeleteModal = ref(false)
const deleteId = ref(null)

// Computed
const paginatedData = computed(() => props.subscriptions?.data || [])
const currentPage = computed(() => props.subscriptions?.current_page || 1)
const lastPage = computed(() => props.subscriptions?.last_page || 1)
const total = computed(() => props.subscriptions?.total || 0)
const from = computed(() => props.subscriptions?.from || 0)
const to = computed(() => props.subscriptions?.to || 0)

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
const handleCreateClick = () => {
  router.visit(route('admin.subscriptions.create'))
}

const goToShow = (id) => {
  router.visit(route('admin.subscriptions.show', id))
}

const goToPage = (page) => {
  router.get(route('admin.subscriptions.index'), {
    ...props.filters,
    page,
    per_page: perPage.value,
    search: search.value,
  }, {
    preserveState: true,
    preserveScroll: true,
  })
}

const handleActivate = (id) => {
  if (confirm(t('subscriptions.activateConfirmation'))) {
    router.patch(route('admin.subscriptions.activate', id), {}, {
      preserveScroll: true,
    })
  }
}

const handleCancel = (id) => {
  const reason = prompt(t('subscriptions.cancelReason'))
  if (reason !== null) {
    router.patch(route('admin.subscriptions.cancel', id), { reason }, {
      preserveScroll: true,
    })
  }
}

const openDeleteModal = (id) => {
  deleteId.value = id
  showDeleteModal.value = true
}

const closeDeleteModal = () => {
  showDeleteModal.value = false
  deleteId.value = null
}

const confirmDelete = () => {
  if (deleteId.value) {
    router.delete(route('admin.subscriptions.destroy', deleteId.value), {
      preserveScroll: true,
      onSuccess: () => {
        closeDeleteModal()
      },
    })
  }
}

const getStatusClass = (status) => {
  const classes = {
    active: 'inline-flex items-center justify-center gap-1 rounded-full px-2.5 py-0.5 text-xs font-medium bg-green-50 text-green-600 dark:bg-green-500/15 dark:text-green-500',
    expired: 'inline-flex items-center justify-center gap-1 rounded-full px-2.5 py-0.5 text-xs font-medium bg-red-50 text-red-600 dark:bg-red-500/15 dark:text-red-500',
    cancelled: 'inline-flex items-center justify-center gap-1 rounded-full px-2.5 py-0.5 text-xs font-medium bg-gray-50 text-gray-600 dark:bg-gray-500/15 dark:text-gray-500',
    pending: 'inline-flex items-center justify-center gap-1 rounded-full px-2.5 py-0.5 text-xs font-medium bg-yellow-50 text-yellow-600 dark:bg-yellow-500/15 dark:text-yellow-500',
  }
  return classes[status] || classes.pending
}

// Watchers
watch([search, perPage], () => {
  router.get(route('admin.subscriptions.index'), {
    ...props.filters,
    search: search.value,
    per_page: perPage.value,
  }, {
    preserveState: true,
    preserveScroll: true,
  })
}, { debounce: 300 })
</script>
