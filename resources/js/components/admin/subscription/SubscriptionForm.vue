<template>
  <div class="rounded-xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">
    <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-800">
      <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
        {{ isEdit ? t('subscriptions.editSubscription') : t('subscriptions.addSubscription') }}
      </h3>
    </div>

    <form @submit.prevent="submit" class="p-6 space-y-6">
      <!-- Office Selection -->
      <div>
        <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
          {{ t('subscriptions.office') }} <span class="text-red-500">*</span>
        </label>
        <select
          v-model="form.office_id"
          :disabled="isEdit"
          class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 disabled:opacity-50 disabled:cursor-not-allowed"
          :class="{ 'border-red-500': form.errors.office_id }"
        >
          <option value="">{{ t('common.select') }}</option>
          <option v-for="(name, id) in offices" :key="id" :value="id">{{ name }}</option>
        </select>
        <p v-if="form.errors.office_id" class="mt-1 text-sm text-red-500">{{ form.errors.office_id }}</p>
      </div>

      <!-- Plan Selection -->
      <div>
        <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
          {{ t('subscriptions.plan') }} <span class="text-red-500">*</span>
        </label>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div
            v-for="plan in plans"
            :key="plan.id"
            @click="selectPlan(plan.id)"
            :class="[
              'cursor-pointer rounded-lg border-2 p-4 transition',
              form.plan_id === plan.id
                ? 'border-brand-500 bg-brand-50 dark:bg-brand-500/10'
                : 'border-gray-200 hover:border-gray-300 dark:border-gray-700 dark:hover:border-gray-600'
            ]"
          >
            <h4 class="text-lg font-semibold text-gray-900 dark:text-white">{{ plan.name }}</h4>
            <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
              {{ plan.max_properties === 0 ? t('common.unlimited') : plan.max_properties }} {{ t('common.properties') }}
            </p>
            <div class="mt-3 space-y-1">
              <p class="text-sm text-gray-700 dark:text-gray-300">
                {{ t('subscriptions.billingPeriods.monthly') }}: {{ formatPrice(plan.price_monthly) }}
              </p>
              <p class="text-sm text-gray-700 dark:text-gray-300">
                {{ t('subscriptions.billingPeriods.quarterly') }}: {{ formatPrice(plan.price_quarterly) }}
              </p>
              <p class="text-sm text-gray-700 dark:text-gray-300">
                {{ t('subscriptions.billingPeriods.annual') }}: {{ formatPrice(plan.price_annual) }}
              </p>
            </div>
          </div>
        </div>
        <p v-if="form.errors.plan_id" class="mt-1 text-sm text-red-500">{{ form.errors.plan_id }}</p>
      </div>

      <!-- Billing Period -->
      <div v-if="form.plan_id">
        <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
          {{ t('subscriptions.billingPeriod') }} <span class="text-red-500">*</span>
        </label>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
          <button
            v-for="period in billingPeriods"
            :key="period.value"
            type="button"
            @click="form.billing_period = period.value"
            :class="[
              'rounded-lg border-2 px-4 py-3 text-sm font-medium transition',
              form.billing_period === period.value
                ? 'border-brand-500 bg-brand-50 text-brand-700 dark:bg-brand-500/10 dark:text-brand-400'
                : 'border-gray-200 text-gray-700 hover:border-gray-300 dark:border-gray-700 dark:text-gray-300 dark:hover:border-gray-600'
            ]"
          >
            <div>{{ period.label }}</div>
            <div class="mt-1 text-xs">{{ period.price }}</div>
          </button>
        </div>
        <p v-if="form.errors.billing_period" class="mt-1 text-sm text-red-500">{{ form.errors.billing_period }}</p>
      </div>

      <!-- Notes -->
      <div>
        <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
          {{ t('common.notes') }}
        </label>
        <textarea
          v-model="form.notes"
          rows="3"
          class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
          :class="{ 'border-red-500': form.errors.notes }"
        ></textarea>
        <p v-if="form.errors.notes" class="mt-1 text-sm text-red-500">{{ form.errors.notes }}</p>
      </div>

      <!-- Actions -->
      <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-200 dark:border-gray-800">
        <button
          type="button"
          @click="goBack"
          class="rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-800"
        >
          {{ t('common.cancel') }}
        </button>
        <button
          type="submit"
          :disabled="form.processing"
          class="bg-brand-500 hover:bg-brand-600 rounded-lg px-4 py-2.5 text-sm font-medium text-white disabled:opacity-50"
        >
          {{ form.processing ? t('common.saving') : t('common.save') }}
        </button>
      </div>
    </form>
  </div>
</template>

<script setup>
import { computed } from 'vue'
import { useForm, router } from '@inertiajs/vue3'
import { useI18n } from 'vue-i18n'
import { route } from '@/route'

const { t } = useI18n()

const props = defineProps({
  offices: Object,
  plans: Array,
  subscription: {
    type: Object,
    default: null,
  },
  isEdit: {
    type: Boolean,
    default: false,
  },
})

const form = useForm({
  office_id: props.subscription?.office_id || '',
  plan_id: props.subscription?.plan_id || '',
  billing_period: props.subscription?.billing_period || '',
  notes: props.subscription?.notes || '',
})

const selectedPlan = computed(() => {
  return props.plans.find(p => p.id === form.plan_id)
})

const billingPeriods = computed(() => {
  if (!selectedPlan.value) return []
  
  return [
    {
      value: 'monthly',
      label: t('subscriptions.billingPeriods.monthly'),
      price: formatPrice(selectedPlan.value.price_monthly),
    },
    {
      value: 'quarterly',
      label: t('subscriptions.billingPeriods.quarterly'),
      price: formatPrice(selectedPlan.value.price_quarterly),
    },
    {
      value: 'semi_annual',
      label: t('subscriptions.billingPeriods.semi_annual'),
      price: formatPrice(selectedPlan.value.price_semi_annual),
    },
    {
      value: 'annual',
      label: t('subscriptions.billingPeriods.annual'),
      price: formatPrice(selectedPlan.value.price_annual),
    },
  ]
})

const selectPlan = (planId) => {
  form.plan_id = planId
  form.billing_period = '' // Reset billing period when plan changes
}

const formatPrice = (price) => {
  return new Intl.NumberFormat('ar-YE', {
    style: 'currency',
    currency: 'YER',
    minimumFractionDigits: 0,
  }).format(price)
}

const submit = () => {
  if (props.isEdit) {
    form.put(route('admin.subscriptions.update', props.subscription.id))
  } else {
    form.post(route('admin.subscriptions.store'))
  }
}

const goBack = () => {
  router.visit(route('admin.subscriptions.index'))
}
</script>
