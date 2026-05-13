<template>
  <div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
      <h2 class="text-2xl font-bold text-gray-900 dark:text-white">
        {{ t('subscriptions.showSubscription') }}
      </h2>
      <button
        @click="goBack"
        class="rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-800"
      >
        {{ t('common.back') }}
      </button>
    </div>

    <!-- Status Badge -->
    <div>
      <span :class="getStatusClass(subscription.status)">
        {{ subscription.status_label }}
      </span>
      <span v-if="subscription.is_on_trial" class="ml-2 inline-flex items-center justify-center gap-1 rounded-full px-2.5 py-0.5 text-xs font-medium bg-blue-50 text-blue-600 dark:bg-blue-500/15 dark:text-blue-500">
        {{ t('subscriptions.billingPeriods.trial') }}
      </span>
    </div>

    <!-- Main Info -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
      <!-- Office Info -->
      <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">
          {{ t('subscriptions.office') }}
        </h3>
        <div class="space-y-3">
          <div>
            <p class="text-sm text-gray-500 dark:text-gray-400">{{ t('common.name') }}</p>
            <p class="text-base font-medium text-gray-900 dark:text-white">{{ subscription.office_name }}</p>
          </div>
        </div>
      </div>

      <!-- Plan Info -->
      <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">
          {{ t('subscriptions.plan') }}
        </h3>
        <div class="space-y-3">
          <div>
            <p class="text-sm text-gray-500 dark:text-gray-400">{{ t('common.name') }}</p>
            <p class="text-base font-medium text-gray-900 dark:text-white">{{ subscription.plan_name }}</p>
          </div>
          <div>
            <p class="text-sm text-gray-500 dark:text-gray-400">{{ t('subscriptions.billingPeriod') }}</p>
            <p class="text-base font-medium text-gray-900 dark:text-white">{{ subscription.billing_period_label }}</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Dates -->
    <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900">
      <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">
        {{ t('common.dates') }}
      </h3>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div>
          <p class="text-sm text-gray-500 dark:text-gray-400">{{ t('subscriptions.startDate') }}</p>
          <p class="text-base font-medium text-gray-900 dark:text-white">{{ subscription.start_date }}</p>
        </div>
        <div>
          <p class="text-sm text-gray-500 dark:text-gray-400">{{ t('subscriptions.endDate') }}</p>
          <p class="text-base font-medium text-gray-900 dark:text-white">{{ subscription.end_date }}</p>
        </div>
        <div v-if="subscription.is_active">
          <p class="text-sm text-gray-500 dark:text-gray-400">{{ t('subscriptions.daysRemaining') }}</p>
          <p :class="[
            'text-base font-medium',
            subscription.is_expiring_soon ? 'text-yellow-600 dark:text-yellow-500' : 'text-green-600 dark:text-green-500'
          ]">
            {{ subscription.days_remaining }} {{ t('subscriptions.days') }}
          </p>
        </div>
      </div>
    </div>

    <!-- Notes -->
    <div v-if="subscription.notes" class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900">
      <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">
        {{ t('common.notes') }}
      </h3>
      <p class="text-gray-700 dark:text-gray-300">{{ subscription.notes }}</p>
    </div>

    <!-- Cancellation Info -->
    <div v-if="subscription.status === 'cancelled'" class="rounded-xl border border-red-200 bg-red-50 p-6 dark:border-red-800 dark:bg-red-900/20">
      <h3 class="text-lg font-semibold text-red-900 dark:text-red-400 mb-4">
        {{ t('subscriptions.cancel') }}
      </h3>
      <div class="space-y-3">
        <div>
          <p class="text-sm text-red-600 dark:text-red-400">{{ t('common.cancelledBy') }}</p>
          <p class="text-base font-medium text-red-900 dark:text-red-300">{{ subscription.cancelled_by_name }}</p>
        </div>
        <div>
          <p class="text-sm text-red-600 dark:text-red-400">{{ t('common.cancelledAt') }}</p>
          <p class="text-base font-medium text-red-900 dark:text-red-300">{{ subscription.cancelled_at }}</p>
        </div>
      </div>
    </div>

    <!-- Metadata -->
    <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900">
      <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">
        {{ t('common.metadata') }}
      </h3>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
          <p class="text-sm text-gray-500 dark:text-gray-400">{{ t('common.createdBy') }}</p>
          <p class="text-base font-medium text-gray-900 dark:text-white">{{ subscription.created_by_name || '-' }}</p>
        </div>
        <div>
          <p class="text-sm text-gray-500 dark:text-gray-400">{{ t('common.createdAt') }}</p>
          <p class="text-base font-medium text-gray-900 dark:text-white">{{ subscription.created_at }}</p>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { router } from '@inertiajs/vue3'
import { useI18n } from 'vue-i18n'
import { route } from '@/route'

const { t } = useI18n()

const props = defineProps({
  subscription: {
    type: Object,
    required: true,
  },
})

const getStatusClass = (status) => {
  const classes = {
    active: 'inline-flex items-center justify-center gap-1 rounded-full px-3 py-1 text-sm font-medium bg-green-50 text-green-600 dark:bg-green-500/15 dark:text-green-500',
    expired: 'inline-flex items-center justify-center gap-1 rounded-full px-3 py-1 text-sm font-medium bg-red-50 text-red-600 dark:bg-red-500/15 dark:text-red-500',
    cancelled: 'inline-flex items-center justify-center gap-1 rounded-full px-3 py-1 text-sm font-medium bg-gray-50 text-gray-600 dark:bg-gray-500/15 dark:text-gray-500',
    pending: 'inline-flex items-center justify-center gap-1 rounded-full px-3 py-1 text-sm font-medium bg-yellow-50 text-yellow-600 dark:bg-yellow-500/15 dark:text-yellow-500',
  }
  return classes[status] || classes.pending
}

const goBack = () => {
  router.visit(route('admin.subscriptions.index'))
}
</script>
