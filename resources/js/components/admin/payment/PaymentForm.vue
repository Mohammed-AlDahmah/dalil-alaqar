<template>
  <div class="rounded-xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">
    <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-800">
      <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
        {{ t('payments.addPayment') }}
      </h3>
      <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
        {{ t('payments.addPaymentDescription') }}
      </p>
    </div>

    <form @submit.prevent="submit" class="p-6 space-y-6">
      <!-- Office Selection -->
      <div>
        <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
          {{ t('payments.office') }} <span class="text-red-500">*</span>
        </label>
        <select
          v-model="form.office_id"
          @change="loadSubscriptions"
          class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
          :class="{ 'border-red-500': form.errors.office_id }"
        >
          <option value="">{{ t('common.select') }}</option>
          <option v-for="office in offices" :key="office.id" :value="office.id">
            {{ office.name }}
          </option>
        </select>
        <p v-if="form.errors.office_id" class="mt-1 text-sm text-red-500">
          {{ form.errors.office_id }}
        </p>
      </div>

      <!-- Subscription Selection -->
      <div v-if="form.office_id">
        <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
          {{ t('payments.subscription') }} <span class="text-red-500">*</span>
        </label>
        
        <div v-if="loadingSubscriptions" class="text-center py-4">
          <div class="inline-block h-8 w-8 animate-spin rounded-full border-4 border-solid border-brand-500 border-r-transparent"></div>
          <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">{{ t('common.loading') }}...</p>
        </div>

        <div v-else-if="availableSubscriptions.length === 0" class="rounded-lg border border-yellow-200 bg-yellow-50 p-4 dark:border-yellow-800 dark:bg-yellow-900/20">
          <p class="text-sm text-yellow-800 dark:text-yellow-200">
            ⚠️ {{ t('payments.noPendingSubscriptions') }}
          </p>
        </div>

        <div v-else class="space-y-3">
          <div
            v-for="subscription in availableSubscriptions"
            :key="subscription.id"
            @click="selectSubscription(subscription)"
            :class="[
              'cursor-pointer rounded-lg border-2 p-4 transition',
              form.subscription_id === subscription.id
                ? 'border-brand-500 bg-brand-50 dark:bg-brand-500/10'
                : 'border-gray-200 hover:border-gray-300 dark:border-gray-700 dark:hover:border-gray-600'
            ]"
          >
            <div class="flex items-start justify-between">
              <div class="flex-1">
                <h4 class="text-base font-semibold text-gray-900 dark:text-white">
                  {{ subscription.plan_name }}
                </h4>
                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                  {{ t(`subscriptions.billingPeriods.${subscription.billing_period}`) }}
                </p>
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-500">
                  {{ t('common.from') }} {{ subscription.start_date }} {{ t('common.to') }} {{ subscription.end_date }}
                </p>
              </div>
              <div class="text-right">
                <p class="text-lg font-bold text-brand-600 dark:text-brand-400">
                  {{ formatPrice(subscription.amount) }}
                </p>
              </div>
            </div>
          </div>
        </div>
        <p v-if="form.errors.subscription_id" class="mt-1 text-sm text-red-500">
          {{ form.errors.subscription_id }}
        </p>
      </div>

      <!-- Amount -->
      <div v-if="form.subscription_id">
        <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
          {{ t('payments.amount') }} <span class="text-red-500">*</span>
        </label>
        <div class="relative">
          <input
            v-model="form.amount"
            type="number"
            step="0.01"
            min="0"
            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
            :class="{ 'border-red-500': form.errors.amount }"
          />
          <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm text-gray-500 dark:text-gray-400 pointer-events-none">
            {{ t('common.riyals') }}
          </span>
        </div>
        <p v-if="form.errors.amount" class="mt-1 text-sm text-red-500">
          {{ form.errors.amount }}
        </p>
      </div>

      <!-- Payment Method -->
      <div v-if="form.subscription_id">
        <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
          {{ t('payments.paymentMethod') }} <span class="text-red-500">*</span>
        </label>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
          <button
            v-for="method in paymentMethodOptions"
            :key="method.value"
            type="button"
            @click="form.payment_method = method.value"
            :class="[
              'rounded-lg border-2 px-4 py-3 text-sm font-medium transition text-right',
              form.payment_method === method.value
                ? 'border-brand-500 bg-brand-50 text-brand-700 dark:bg-brand-500/10 dark:text-brand-400'
                : 'border-gray-200 text-gray-700 hover:border-gray-300 dark:border-gray-700 dark:text-gray-300 dark:hover:border-gray-600'
            ]"
          >
            <div class="flex items-center gap-2">
              <span class="text-lg">{{ method.value === 'cash' ? '💵' : '🏦' }}</span>
              <span>{{ method.label }}</span>
            </div>
          </button>
        </div>
        <p v-if="form.errors.payment_method" class="mt-1 text-sm text-red-500">
          {{ form.errors.payment_method }}
        </p>
      </div>

      <!-- Payment Date -->
      <div v-if="form.subscription_id">
        <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
          {{ t('payments.paymentDate') }} <span class="text-red-500">*</span>
        </label>
        <input
          v-model="form.payment_date"
          type="date"
          class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
          :class="{ 'border-red-500': form.errors.payment_date }"
        />
        <p v-if="form.errors.payment_date" class="mt-1 text-sm text-red-500">
          {{ form.errors.payment_date }}
        </p>
      </div>

      <!-- Receipt Image -->
      <div v-if="form.subscription_id">
        <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
          {{ t('payments.receiptImage') }}
          <span class="text-xs text-gray-500">({{ t('common.optional') }})</span>
        </label>
        <div class="flex items-center gap-4">
          <label
            class="flex cursor-pointer items-center gap-2 rounded-lg border-2 border-dashed border-gray-300 px-4 py-3 text-sm font-medium text-gray-700 hover:border-brand-400 hover:bg-brand-50 dark:border-gray-700 dark:text-gray-300 dark:hover:border-brand-600 dark:hover:bg-brand-500/10"
          >
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
            <span>{{ t('payments.uploadReceipt') }}</span>
            <input
              type="file"
              accept="image/*"
              @change="handleFileUpload"
              class="hidden"
            />
          </label>
          <span v-if="form.receipt_image" class="text-sm text-gray-600 dark:text-gray-400">
            {{ form.receipt_image.name }}
          </span>
        </div>
        <p v-if="form.errors.receipt_image" class="mt-1 text-sm text-red-500">
          {{ form.errors.receipt_image }}
        </p>
      </div>

      <!-- Notes -->
      <div v-if="form.subscription_id">
        <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
          {{ t('common.notes') }}
        </label>
        <textarea
          v-model="form.notes"
          rows="3"
          class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
          :class="{ 'border-red-500': form.errors.notes }"
          :placeholder="t('payments.notesPlaceholder')"
        ></textarea>
        <p v-if="form.errors.notes" class="mt-1 text-sm text-red-500">
          {{ form.errors.notes }}
        </p>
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
          :disabled="form.processing || !form.subscription_id"
          class="bg-brand-500 hover:bg-brand-600 rounded-lg px-4 py-2.5 text-sm font-medium text-white disabled:opacity-50 disabled:cursor-not-allowed"
        >
          {{ form.processing ? t('common.saving') : t('common.save') }}
        </button>
      </div>
    </form>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import { useForm, router } from '@inertiajs/vue3'
import { useI18n } from 'vue-i18n'
import { route } from '@/route'
import axios from 'axios'

const { t } = useI18n()

const props = defineProps({
  offices: Array,
  paymentMethods: Array,
})

console.log('PaymentForm props:', props)
console.log('Payment Methods:', props.paymentMethods)

const loadingSubscriptions = ref(false)
const availableSubscriptions = ref([])

// Define payment methods locally as fallback
const paymentMethodOptions = [
  { value: 'cash', label: 'نقدي' },
  { value: 'bank_transfer', label: 'تحويل بنكي' }
]

const form = useForm({
  office_id: '',
  subscription_id: '',
  amount: '',
  payment_method: '',
  payment_date: new Date().toISOString().split('T')[0],
  receipt_image: null,
  notes: '',
})

const loadSubscriptions = async () => {
  if (!form.office_id) {
    availableSubscriptions.value = []
    return
  }

  loadingSubscriptions.value = true
  form.subscription_id = ''
  form.amount = ''

  try {
    console.log('Loading subscriptions for office_id:', form.office_id)
    const url = route('admin.payments.subscriptions', form.office_id)
    console.log('Request URL:', url)
    
    const response = await axios.get(url)
    console.log('Response:', response.data)
    
    availableSubscriptions.value = response.data.subscriptions || []
    console.log('Available subscriptions:', availableSubscriptions.value)
  } catch (error) {
    console.error('Error loading subscriptions:', error)
    console.error('Error response:', error.response)
    availableSubscriptions.value = []
  } finally {
    loadingSubscriptions.value = false
  }
}

const selectSubscription = (subscription) => {
  console.log('Selecting subscription:', subscription)
  form.subscription_id = subscription.id
  form.amount = subscription.amount
  console.log('Form after selection:', {
    subscription_id: form.subscription_id,
    amount: form.amount,
    paymentMethods: props.paymentMethods
  })
}

const handleFileUpload = (event) => {
  const file = event.target.files[0]
  if (file) {
    form.receipt_image = file
  }
}

const formatPrice = (price) => {
  return new Intl.NumberFormat('ar-YE', {
    style: 'currency',
    currency: 'YER',
    minimumFractionDigits: 0,
  }).format(price)
}

const submit = () => {
  form.post(route('admin.payments.store'), {
    forceFormData: true,
  })
}

const goBack = () => {
  router.visit(route('admin.payments.index'))
}
</script>
