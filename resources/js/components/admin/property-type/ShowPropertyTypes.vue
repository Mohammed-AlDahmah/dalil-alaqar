<template>
  <div class="overflow-hidden">
    <!-- Header -->
    <div class="flex flex-col gap-2 px-4 py-4 border border-b-0 border-gray-200 rounded-b-none rounded-xl dark:border-gray-800 sm:flex-row sm:items-center sm:justify-between">
      <div class="flex items-center gap-3">
        <span class="text-gray-500 dark:text-gray-400">{{ t('datatable.show') }}</span>
        <select v-model="perPage" class="w-full py-2 pl-3 pr-8 text-sm text-gray-800 bg-transparent border border-gray-300 rounded-lg dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
          <option value="10">10</option>
          <option value="25">25</option>
          <option value="50">50</option>
        </select>
        <span class="text-gray-500 dark:text-gray-400">{{ t('datatable.entries') }}</span>
      </div>

      <Tooltip :text="t('messages.notAuthorized')" :show="!canCreate">
        <button :disabled="!canCreate" @click="handleCreateClick" class="bg-brand-500 hover:bg-brand-600 inline-flex items-center justify-center gap-2 rounded-lg px-4 py-[11px] text-sm font-medium text-white disabled:bg-brand-300">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
            <path d="M5 10.0002H15.0006M10.0002 5V15.0006" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
          {{ t('propertyTypes.addPropertyType') }}
        </button>
      </Tooltip>
    </div>

    <!-- Table -->
    <div class="max-w-full overflow-x-auto">
      <table class="w-full min-w-full">
        <thead>
          <tr>
            <th class="px-4 py-3 text-start border border-gray-100 dark:border-gray-800">
              <p class="font-medium text-gray-700 text-theme-xs dark:text-gray-400">{{ t('common.name') }}</p>
            </th>
            <th class="px-4 py-3 text-start border border-gray-100 dark:border-gray-800">
              <p class="font-medium text-gray-700 text-theme-xs dark:text-gray-400">{{ t('propertyTypes.icon') }}</p>
            </th>
            <th class="px-4 py-3 text-start border border-gray-100 dark:border-gray-800">
              <p class="font-medium text-gray-700 text-theme-xs dark:text-gray-400">{{ t('propertyTypes.order') }}</p>
            </th>
            <th class="px-4 py-3 text-start border border-gray-100 dark:border-gray-800">
              <p class="font-medium text-gray-700 text-theme-xs dark:text-gray-400">{{ t('common.status') }}</p>
            </th>
            <th class="px-4 py-3 text-start border border-gray-100 dark:border-gray-800">
              <p class="font-medium text-gray-700 text-theme-xs dark:text-gray-400">{{ t('common.toggle') }}</p>
            </th>
            <th class="px-4 py-3 text-start border border-gray-100 dark:border-gray-800">
              <p class="font-medium text-gray-700 text-theme-xs dark:text-gray-400">{{ t('common.action') }}</p>
            </th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="propertyType in paginatedData" :key="propertyType.id">
            <td class="px-4 py-3 border border-gray-100 dark:border-gray-800">
              <p class="text-sm font-medium text-gray-700 dark:text-gray-400">{{ propertyType.name }}</p>
            </td>
            <td class="px-4 py-3 border border-gray-100 dark:border-gray-800">
              <p class="text-gray-700 text-theme-sm dark:text-gray-400">
                <i v-if="propertyType.icon" :class="propertyType.icon"></i>
                <span v-else>-</span>
              </p>
            </td>
            <td class="px-4 py-3 border border-gray-100 dark:border-gray-800">
              <p class="text-gray-700 text-theme-sm dark:text-gray-400">{{ propertyType.order }}</p>
            </td>
            <td class="px-4 py-3 border border-gray-100 dark:border-gray-800">
              <span :class="propertyType.is_active ? 'bg-green-50 text-green-600 dark:bg-green-500/15' : 'bg-red-50 text-red-600 dark:bg-red-500/15'" class="inline-flex items-center justify-center gap-1 rounded-full px-2.5 py-0.5 text-xs font-medium">
                {{ propertyType.is_active ? t('common.active') : t('common.inactive') }}
              </span>
            </td>
            <td class="px-4 py-3 border border-gray-100 dark:border-gray-800">
              <label class="relative inline-flex cursor-pointer items-center">
                <input type="checkbox" :checked="propertyType.is_active" @change="toggleStatus(propertyType.id, propertyType.is_active)" class="peer sr-only" :disabled="!canUpdate" />
                <div class="peer h-6 w-11 rounded-full bg-gray-200 after:absolute after:left-[2px] after:top-[2px] after:h-5 after:w-5 after:rounded-full after:bg-white after:transition-all peer-checked:bg-brand-500 peer-checked:after:translate-x-full peer-disabled:opacity-50"></div>
              </label>
            </td>
            <td class="px-4 py-3 border border-gray-100 dark:border-gray-800">
              <div class="flex items-center gap-2">
                <Tooltip :text="t('common.view')">
                  <button @click="goToShow(propertyType.id)" class="text-gray-500 hover:text-brand-500">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                      <path d="M2.5 10C2.5 10 5 4.16667 10 4.16667C15 4.16667 17.5 10 17.5 10C17.5 10 15 15.8333 10 15.8333C5 15.8333 2.5 10 2.5 10Z" stroke="currentColor" stroke-width="1.5"/>
                      <path d="M10 12.5C11.3807 12.5 12.5 11.3807 12.5 10C12.5 8.61929 11.3807 7.5 10 7.5C8.61929 7.5 7.5 8.61929 7.5 10C7.5 11.3807 8.61929 12.5 10 12.5Z" stroke="currentColor" stroke-width="1.5"/>
                    </svg>
                  </button>
                </Tooltip>

                <Tooltip :text="t('common.edit')" :show="!canUpdate">
                  <button :disabled="!canUpdate" @click="goToEdit(propertyType.id)" class="text-gray-500 hover:text-blue-500 disabled:opacity-50">
                    <svg width="21" height="21" viewBox="0 0 21 21" fill="none">
                      <path fill-rule="evenodd" clip-rule="evenodd" d="M17.0911 3.53206C16.2124 2.65338 14.7878 2.65338 13.9091 3.53206L5.6074 11.8337C5.29899 12.1421 5.08687 12.5335 4.99684 12.9603L4.26177 16.445C4.20943 16.6931 4.286 16.9508 4.46529 17.1301C4.64458 17.3094 4.90232 17.3859 5.15042 17.3336L8.63507 16.5985C9.06184 16.5085 9.45324 16.2964 9.76165 15.988L18.0633 7.68631C18.942 6.80763 18.942 5.38301 18.0633 4.50433L17.0911 3.53206Z" fill="currentColor"/>
                    </svg>
                  </button>
                </Tooltip>

                <Tooltip :text="t('common.delete')" :show="!canDelete">
                  <button :disabled="!canDelete" @click="openDeleteModal(propertyType.id)" class="text-gray-500 hover:text-error-500 disabled:opacity-50">
                    <svg width="21" height="21" viewBox="0 0 21 21" fill="none">
                      <path fill-rule="evenodd" clip-rule="evenodd" d="M7.04142 4.29199C7.04142 3.04935 8.04878 2.04199 9.29142 2.04199H11.7081C12.9507 2.04199 13.9581 3.04935 13.9581 4.29199V4.54199H16.1252H17.166C17.5802 4.54199 17.916 4.87778 17.916 5.29199C17.916 5.70621 17.5802 6.04199 17.166 6.04199H16.8752V8.74687V13.7469V16.7087C16.8752 17.9513 15.8678 18.9587 14.6252 18.9587H6.37516C5.13252 18.9587 4.12516 17.9513 4.12516 16.7087V13.7469V8.74687V6.04199H3.8335C3.41928 6.04199 3.0835 5.70621 3.0835 5.29199C3.0835 4.87778 3.41928 4.54199 3.8335 4.54199H4.87516H7.04142V4.29199Z" fill="currentColor"/>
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
        <button @click="goToPage(currentPage - 1)" :disabled="currentPage === 1" class="px-3 py-1.5 text-sm text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 disabled:opacity-50 dark:bg-gray-800 dark:text-gray-300">
          {{ t('datatable.previous') }}
        </button>
        <button v-for="page in visiblePages" :key="page" @click="goToPage(page)" :class="[
          'px-3 py-1.5 text-sm rounded-lg',
          page === currentPage ? 'bg-brand-500 text-white' : 'text-gray-700 bg-white border border-gray-300 hover:bg-gray-50 dark:bg-gray-800'
        ]">
          {{ page }}
        </button>
        <button @click="goToPage(currentPage + 1)" :disabled="currentPage === lastPage" class="px-3 py-1.5 text-sm text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 disabled:opacity-50 dark:bg-gray-800">
          {{ t('datatable.next') }}
        </button>
      </div>
    </div>

    <!-- Delete Modal -->
    <DangerAlert
      v-if="showDeleteModal"
      :title="t('propertyTypes.deletePropertyType')"
      :message="t('propertyTypes.deleteConfirmation')"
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
  propertyTypes: Object,
  filters: Object,
})

const canCreate = computed(() => can('property-types.create'))
const canUpdate = computed(() => can('property-types.update'))
const canDelete = computed(() => can('property-types.delete'))

const perPage = ref(props.filters?.per_page || 10)
const showDeleteModal = ref(false)
const deleteId = ref(null)

const paginatedData = computed(() => props.propertyTypes?.data || [])
const currentPage = computed(() => props.propertyTypes?.current_page || 1)
const lastPage = computed(() => props.propertyTypes?.last_page || 1)
const total = computed(() => props.propertyTypes?.total || 0)
const from = computed(() => props.propertyTypes?.from || 0)
const to = computed(() => props.propertyTypes?.to || 0)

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

const handleCreateClick = () => {
  router.visit(route('admin.property-types.create'))
}

const goToShow = (id) => {
  router.visit(route('admin.property-types.show', id))
}

const goToEdit = (id) => {
  router.visit(route('admin.property-types.edit', id))
}

const goToPage = (page) => {
  router.get(route('admin.property-types.index'), {
    ...props.filters,
    page,
    per_page: perPage.value,
  }, {
    preserveState: true,
    preserveScroll: true,
  })
}

const toggleStatus = (id, currentStatus) => {
  if (!canUpdate.value) return
  const action = currentStatus ? 'deactivate' : 'activate'
  router.patch(route(`admin.property-types.${action}`, id), {}, {
    preserveScroll: true,
  })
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
    router.delete(route('admin.property-types.destroy', deleteId.value), {
      preserveScroll: true,
      onSuccess: () => {
        closeDeleteModal()
      },
    })
  }
}

watch(perPage, () => {
  router.get(route('admin.property-types.index'), {
    ...props.filters,
    per_page: perPage.value,
  }, {
    preserveState: true,
    preserveScroll: true,
  })
})
</script>
