<template>
  <div
    class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900"
  >
    <div class="flex items-center justify-between">
      <div>
        <p class="text-sm font-medium text-gray-600 dark:text-gray-400">
          {{ title }}
        </p>
        <p class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">
          {{ formattedValue }}
        </p>
        <p v-if="subtitle" class="mt-1 text-sm text-gray-500 dark:text-gray-400">
          {{ subtitle }}
        </p>
      </div>
      <div
        v-if="icon"
        class="flex h-12 w-12 items-center justify-center rounded-lg"
        :class="iconBgClass"
      >
        <span class="text-2xl">{{ icon }}</span>
      </div>
    </div>
    <div v-if="trend" class="mt-4 flex items-center gap-2">
      <span
        class="inline-flex items-center gap-1 rounded-full px-2 py-1 text-xs font-medium"
        :class="trendClass"
      >
        <svg
          v-if="trend.direction === 'up'"
          class="h-3 w-3"
          fill="none"
          stroke="currentColor"
          viewBox="0 0 24 24"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M5 10l7-7m0 0l7 7m-7-7v18"
          />
        </svg>
        <svg
          v-else-if="trend.direction === 'down'"
          class="h-3 w-3"
          fill="none"
          stroke="currentColor"
          viewBox="0 0 24 24"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M19 14l-7 7m0 0l-7-7m7 7V3"
          />
        </svg>
        {{ trend.value }}
      </span>
      <span class="text-xs text-gray-500 dark:text-gray-400">{{ trend.label }}</span>
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue'

interface Trend {
  direction: 'up' | 'down' | 'neutral'
  value: string | number
  label: string
}

interface Props {
  title: string
  value: number | string
  subtitle?: string
  icon?: string
  iconBgClass?: string
  trend?: Trend
  format?: 'number' | 'currency' | 'percentage'
}

const props = withDefaults(defineProps<Props>(), {
  iconBgClass: 'bg-brand-100 dark:bg-brand-900/20',
  format: 'number',
})

const formattedValue = computed(() => {
  if (props.format === 'currency') {
    return new Intl.NumberFormat('ar-YE', {
      style: 'decimal',
      minimumFractionDigits: 0,
    }).format(Number(props.value))
  } else if (props.format === 'percentage') {
    return `${props.value}%`
  }
  return props.value
})

const trendClass = computed(() => {
  if (props.trend?.direction === 'up') {
    return 'bg-success-100 text-success-700 dark:bg-success-900/20 dark:text-success-400'
  } else if (props.trend?.direction === 'down') {
    return 'bg-error-100 text-error-700 dark:bg-error-900/20 dark:text-error-400'
  }
  return 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-400'
})
</script>
