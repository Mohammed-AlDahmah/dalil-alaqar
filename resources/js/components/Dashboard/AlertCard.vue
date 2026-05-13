<template>
  <div
    class="rounded-lg border p-4"
    :class="[
      type === 'error'
        ? 'border-error-200 bg-error-50 dark:border-error-900 dark:bg-error-900/10'
        : type === 'warning'
          ? 'border-warning-200 bg-warning-50 dark:border-warning-900 dark:bg-warning-900/10'
          : 'border-info-200 bg-info-50 dark:border-info-900 dark:bg-info-900/10',
    ]"
  >
    <div class="flex items-start gap-3">
      <div class="flex-shrink-0">
        <span
          class="flex h-8 w-8 items-center justify-center rounded-full text-lg"
          :class="[
            type === 'error'
              ? 'bg-error-100 dark:bg-error-900/30'
              : type === 'warning'
                ? 'bg-warning-100 dark:bg-warning-900/30'
                : 'bg-info-100 dark:bg-info-900/30',
          ]"
        >
          {{ icon }}
        </span>
      </div>
      <div class="flex-1">
        <h4
          class="text-sm font-semibold"
          :class="[
            type === 'error'
              ? 'text-error-800 dark:text-error-300'
              : type === 'warning'
                ? 'text-warning-800 dark:text-warning-300'
                : 'text-info-800 dark:text-info-300',
          ]"
        >
          {{ title }}
        </h4>
        <p
          class="mt-1 text-sm"
          :class="[
            type === 'error'
              ? 'text-error-700 dark:text-error-400'
              : type === 'warning'
                ? 'text-warning-700 dark:text-warning-400'
                : 'text-info-700 dark:text-info-400',
          ]"
        >
          {{ message }}
        </p>
        <Link
          v-if="link"
          :href="link.href"
          class="mt-2 inline-flex items-center gap-1 text-sm font-medium hover:underline"
          :class="[
            type === 'error'
              ? 'text-error-700 dark:text-error-400'
              : type === 'warning'
                ? 'text-warning-700 dark:text-warning-400'
                : 'text-info-700 dark:text-info-400',
          ]"
        >
          {{ link.text }}
          <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M9 5l7 7-7 7"
            />
          </svg>
        </Link>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { Link } from '@inertiajs/vue3'

interface LinkProps {
  href: string
  text: string
}

interface Props {
  type?: 'error' | 'warning' | 'info'
  icon?: string
  title: string
  message: string
  link?: LinkProps
}

withDefaults(defineProps<Props>(), {
  type: 'info',
  icon: '🔔',
})
</script>
