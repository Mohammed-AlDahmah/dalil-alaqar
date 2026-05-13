<template>
  <div class="rounded-xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">
    <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-800">
      <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
        {{ t('payments.editPayment') }}
      </h3>
      <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
        تعديل تفاصيل الدفعة المعلقة
      </p>
    </div>

    <form @submit.prevent="submit" class="p-6 space-y-6">
      <!-- Payment Info (Read-only) -->
      <div class="rounded-lg border border-gray-200 bg-gray-50 p-4 dark:border-gray-700 dark:bg-gray-800/50">
        <h4 class="text-sm font-semibold text-gray-900 dark:text-white mb-3">معلومات الاشتراك</h4>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <p class="text-xs text-gray-500 dark:text-gray-400">المكتب</p>
            <p class="text-sm font-medium text-gray-900 dark:text-white">{{ payment.office_name }}</p>
          </div>
          <div>
            <p class="text-xs text-gray-500 dark:text-gray-400">الباقة</p>
            <p class="text-sm font-medium text-gray-900 dark:text-white">{{ payment.plan_name }}</p>
          </div>
          <div>
            <p class="text-xs text-gray-500 dark:text-gray-400">فترة الفوترة</p>
            <p class="text-sm font-medium text-gray-900 dark:text-white">{{ payment.billing_period_label }}</p>
          </div>
        </div>
      </div>

      <!-- Amount -->
      <div>
        <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
          {{ t('payments.amount') }} <span class="text-red-500">*</span>
        </label>
        <div class="relative">
          <input
            v-model="form.amount"
            type="number"
            step="0.01"
            min="0"
            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 pr-20 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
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
      <div>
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
      <div>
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
      <div>
        <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
          {{ t('payments.receiptImage') }}
          <span class="text-xs text-gray-500">({{ t('common.optional') }})</span>
        </label>
        
        <!-- Current Image -->
        <div v-if="payment.payment_proof && !form.receipt_image" class="mb-3 rounded-lg border border-gray-200 p-3 dark:border-gray-700">
          <div class="flex items-center justify-between">
            <div class="flex items-center gap-2">
              <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
              </svg>
              <span class="text-sm text-gray-600 dark:text-gray-400">صورة الإيصال الحالية</span>
            </div>
            <a :href="payment.payment_proof_url" target="_blank" class="text-sm text-brand-500 hover:text-brand-600">
              عرض
            </a>
          </div>
        </div>

        <!-- Upload New Image -->
        <div class="flex items-center gap-4">
          <label
            class="flex cursor-pointer items-center gap-2 rounded-lg border-2 border-dashed border-gray-300 px-4 py-3 text-sm font-medium text-gray-700 hover:border-brand-400 hover:bg-brand-50 dark:border-gray-700 dark:text-gray-300 dark:hover:border-brand-600 dark:hover:bg-brand-500/10"
          >
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
            <span>{{ form.receipt_image ? 'تغيير الصورة' : 'رفع صورة جديدة' }}</span>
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
      <div>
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
          :disabled="form.processing"
          class="bg-brand-500 hover:bg-brand-600 rounded-lg px-4 py-2.5 text-sm font-medium text-white disabled:opacity-50 disabled:cursor-not-allowed"
        >
          {{ form.processing ? t('common.saving') : t('common.save') }}
        </button>
      </div>
    </form>
  </div>
</template>

<script setup>
import { useForm, router } from '@inertiajs/vue3'
import { useI18n } from 'vue-i18n'
import { route } from '@/route'

const { t } = useI18n()

const props = defineProps({
  payment: Object,
  paymentMethods: Array,
})

// Define payment methods locally
const paymentMethodOptions = [
  { value: 'cash', label: 'نقدي' },
  { value: 'bank_transfer', label: 'تحويل بنكي' }
]

const form = useForm({
  amount: props.payment.amount,
  payment_method: props.payment.payment_method,
  payment_date: props.payment.payment_date,
  receipt_image: null,
  notes: props.payment.notes || '',
})

const handleFileUpload = (event) => {
  const file = event.target.files[0]
  if (file) {
    form.receipt_image = file
  }
}

const submit = () => {
  // استخدام POST مع _method بدلاً من PUT لدعم FormData بشكل أفضل
  form.post(route('admin.payments.update', props.payment.id), {
    forceFormData: true,
    _method: 'put',
  })
}

const goBack = () => {
  router.visit(route('admin.payments.show', props.payment.id))
}
</script>
