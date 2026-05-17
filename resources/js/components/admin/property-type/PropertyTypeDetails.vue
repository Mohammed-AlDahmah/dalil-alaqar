<template>
  <div class="space-y-6">
    <!-- Header with Actions -->
    <div class="flex items-center justify-between">
      <h2 class="text-xl font-semibold text-gray-900 dark:text-white">
        {{ propertyType.name }}
      </h2>
      <div class="flex items-center gap-2">
        <Tooltip :text="t('common.edit')" :show="!canUpdate">
          <button
            :disabled="!canUpdate"
            @click="goToEdit"
            class="inline-flex items-center gap-2 rounded-lg bg-blue-500 px-4 py-2 text-sm font-medium text-white hover:bg-blue-600 disabled:opacity-50 disabled:cursor-not-allowed"
          >
            <svg width="16" height="16" viewBox="0 0 21 21" fill="none">
              <path fill-rule="evenodd" clip-rule="evenodd" d="M17.0911 3.53206C16.2124 2.65338 14.7878 2.65338 13.9091 3.53206L5.6074 11.8337C5.29899 12.1421 5.08687 12.5335 4.99684 12.9603L4.26177 16.445C4.20943 16.6931 4.286 16.9508 4.46529 17.1301C4.64458 17.3094 4.90232 17.3859 5.15042 17.3336L8.63507 16.5985C9.06184 16.5085 9.45324 16.2964 9.76165 15.988L18.0633 7.68631C18.942 6.80763 18.942 5.38301 18.0633 4.50433L17.0911 3.53206Z" fill="currentColor"/>
            </svg>
            {{ t('common.edit') }}
          </button>
        </Tooltip>

        <button
          @click="goBack"
          class="inline-flex items-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300"
        >
          {{ t('common.back') }}
        </button>
      </div>
    </div>

    <!-- Details Grid -->
    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
      <!-- Name -->
      <div class="rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-700 dark:bg-gray-800">
        <p class="text-sm text-gray-500 dark:text-gray-400">{{ t('common.name') }}</p>
        <p class="mt-1 text-base font-medium text-gray-900 dark:text-white">{{ propertyType.name }}</p>
      </div>

      <!-- Icon -->
      <div class="rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-700 dark:bg-gray-800">
        <p class="text-sm text-gray-500 dark:text-gray-400">{{ t('propertyTypes.icon') }}</p>
        <p class="mt-1 text-base font-medium text-gray-900 dark:text-white">
          <i v-if="propertyType.icon" :class="propertyType.icon" class="text-2xl"></i>
          <span v-else>-</span>
        </p>
      </div>

      <!-- Order -->
      <div class="rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-700 dark:bg-gray-800">
        <p class="text-sm text-gray-500 dark:text-gray-400">{{ t('propertyTypes.order') }}</p>
        <p class="mt-1 text-base font-medium text-gray-900 dark:text-white">{{ propertyType.order }}</p>
      </div>

      <!-- Status -->
      <div class="rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-700 dark:bg-gray-800">
        <p class="text-sm text-gray-500 dark:text-gray-400">{{ t('common.status') }}</p>
        <span
          :class="propertyType.is_active ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300' : 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300'"
          class="mt-1 inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium"
        >
          {{ propertyType.is_active ? t('common.active') : t('common.inactive') }}
        </span>
      </div>

      <!-- Description -->
      <div v-if="propertyType.description" class="col-span-full rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-700 dark:bg-gray-800">
        <p class="text-sm text-gray-500 dark:text-gray-400">{{ t('common.description') }}</p>
        <p class="mt-1 text-base text-gray-900 dark:text-white">{{ propertyType.description }}</p>
      </div>

      <!-- Created By -->
      <div v-if="propertyType.creator" class="rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-700 dark:bg-gray-800">
        <p class="text-sm text-gray-500 dark:text-gray-400">{{ t('common.createdBy') }}</p>
        <p class="mt-1 text-base font-medium text-gray-900 dark:text-white">{{ propertyType.creator.name }}</p>
        <p class="text-xs text-gray-500 dark:text-gray-400">{{ formatDate(propertyType.created_at) }}</p>
      </div>

      <!-- Updated By -->
      <div v-if="propertyType.updater" class="rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-700 dark:bg-gray-800">
        <p class="text-sm text-gray-500 dark:text-gray-400">{{ t('common.updatedBy') }}</p>
        <p class="mt-1 text-base font-medium text-gray-900 dark:text-white">{{ propertyType.updater.name }}</p>
        <p class="text-xs text-gray-500 dark:text-gray-400">{{ formatDate(propertyType.updated_at) }}</p>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue'
import { router } from '@inertiajs/vue3'
import { useI18n } from 'vue-i18n'
import { route } from '@/route'
import { usePermissions } from '@/composables/usePermissions'
import Tooltip from '@/components/ui/Tooltip.vue'

const { t } = useI18n()
const { can } = usePermissions()

const props = defineProps({
  propertyType: {
    type: Object,
    required: true,
  },
})

const canUpdate = computed(() => can('property-types.update'))

const formatDate = (date) => {
  if (!date) return '-'
  return new Date(date).toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'long',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit',
  })
}

const goToEdit = () => {
  router.visit(route('admin.property-types.edit', props.propertyType.id))
}

const goBack = () => {
  router.visit(route('admin.property-types.index'))
}
</script>
