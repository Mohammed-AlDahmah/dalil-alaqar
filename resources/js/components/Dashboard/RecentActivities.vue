<template>
  <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900">
    <h3 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">
      {{ t('recentActivities') }}
    </h3>
    <div v-if="activities.length > 0" class="space-y-4">
      <div
        v-for="activity in activities"
        :key="activity.id"
        class="flex items-start gap-3 border-b border-gray-100 pb-4 last:border-0 last:pb-0 dark:border-gray-800"
      >
        <div class="flex-shrink-0">
          <div
            class="flex h-10 w-10 items-center justify-center rounded-full bg-brand-100 dark:bg-brand-900/20"
          >
            <span class="text-lg">{{ getActivityIcon(activity.subject_type) }}</span>
          </div>
        </div>
        <div class="flex-1">
          <p class="text-sm font-medium text-gray-900 dark:text-white">
            {{ activity.causer_name }}
          </p>
          <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
            {{ activity.description }}
          </p>
          <p class="mt-1 text-xs text-gray-500 dark:text-gray-500">
            {{ activity.created_at_human }}
          </p>
        </div>
      </div>
    </div>
    <div v-else class="py-8 text-center">
      <p class="text-sm text-gray-500 dark:text-gray-400">
        {{ t('noActivities') }}
      </p>
    </div>
  </div>
</template>

<script setup lang="ts">
import { useI18n } from 'vue-i18n'

interface Activity {
  id: number
  description: string
  subject_type: string
  subject_id: number
  causer_name: string
  causer_id: number | null
  created_at: string
  created_at_human: string
}

interface Props {
  activities: Activity[]
}

defineProps<Props>()

const { t } = useI18n({
  useScope: 'local',
  messages: {
    ar: {
      recentActivities: 'آخر النشاطات',
      noActivities: 'لا توجد نشاطات حتى الآن',
    },
    en: {
      recentActivities: 'Recent Activities',
      noActivities: 'No activities yet',
    },
  },
})

const getActivityIcon = (subjectType: string): string => {
  const icons: Record<string, string> = {
    Office: '🏢',
    Subscription: '📋',
    Payment: '💰',
    Property: '🏠',
    User: '👤',
    Plan: '📦',
  }
  return icons[subjectType] || '📌'
}
</script>
