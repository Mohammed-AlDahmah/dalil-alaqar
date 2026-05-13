<template>
  <div class="space-y-6">
    <!-- Payment Status -->
    <div class="flex items-center justify-between">
      <h3 class="text-lg font-semibold text-gray-900 dark:text-white">{{ t('payments.paymentDetails') }}</h3>
      <span :class="getStatusClass(payment.payment_status)" class="inline-flex items-center justify-center gap-1 rounded-full px-3 py-1 text-sm font-medium">
        {{ payment.payment_status_label }}
      </span>
    </div>

    <!-- Office & Plan Info -->
    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
      <div class="space-y-4">
        <h4 class="text-sm font-semibold text-gray-900 dark:text-white">{{ t('payments.officeInfo') }}</h4>
        <div class="space-y-2">
          <div>
            <p class="text-xs text-gray-500 dark:text-gray-400">{{ t('payments.office') }}</p>
            <p class="text-sm font-medium text-gray-900 dark:text-white">{{ payment.office_name }}</p>
          </div>
        </div>
      </div>

      <div class="space-y-4">
        <h4 class="text-sm font-semibold text-gray-900 dark:text-white">{{ t('payments.planInfo') }}</h4>
        <div class="space-y-2">
          <div>
            <p class="text-xs text-gray-500 dark:text-gray-400">{{ t('payments.plan') }}</p>
            <p class="text-sm font-medium text-gray-900 dark:text-white">{{ payment.plan_name }}</p>
          </div>
          <div>
            <p class="text-xs text-gray-500 dark:text-gray-400">{{ t('payments.billingPeriod') }}</p>
            <p class="text-sm font-medium text-gray-900 dark:text-white">{{ payment.billing_period_label }}</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Payment Info -->
    <div class="space-y-4">
      <h4 class="text-sm font-semibold text-gray-900 dark:text-white">{{ t('payments.paymentInfo') }}</h4>
      <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
        <div>
          <p class="text-xs text-gray-500 dark:text-gray-400">{{ t('payments.amount') }}</p>
          <p class="text-lg font-bold text-brand-600 dark:text-brand-500">{{ formatPrice(payment.amount) }}</p>
        </div>
        <div>
          <p class="text-xs text-gray-500 dark:text-gray-400">{{ t('payments.paymentMethod') }}</p>
          <p class="text-sm font-medium text-gray-900 dark:text-white">{{ payment.payment_method_label }}</p>
        </div>
        <div>
          <p class="text-xs text-gray-500 dark:text-gray-400">{{ t('payments.paymentDate') }}</p>
          <p class="text-sm font-medium text-gray-900 dark:text-white">{{ payment.payment_date }}</p>
        </div>
      </div>
    </div>

    <!-- Payment Proof -->
    <div v-if="payment.payment_proof_url" class="space-y-4">
      <h4 class="text-sm font-semibold text-gray-900 dark:text-white">{{ t('payments.paymentProof') }}</h4>
      <div class="border border-gray-200 rounded-lg p-4 dark:border-gray-700">
        <a :href="payment.payment_proof_url" target="_blank" class="flex items-center gap-2 text-brand-600 hover:text-brand-700 dark:text-brand-500 dark:hover:text-brand-400">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
            <path d="M10 3.33334V10M10 10L13.3333 6.66667M10 10L6.66667 6.66667" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M16.6667 10V14.1667C16.6667 15.0871 15.9205 15.8333 15 15.8333H5C4.07953 15.8333 3.33333 15.0871 3.33333 14.1667V10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
          </svg>
          {{ t('payments.viewProof') }}
        </a>
      </div>
    </div>

    <!-- Confirmation Info (if confirmed) -->
    <div v-if="payment.payment_status === 'confirmed' && payment.confirmed_by_name" class="space-y-4">
      <h4 class="text-sm font-semibold text-gray-900 dark:text-white">{{ t('payments.confirmationInfo') }}</h4>
      <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
        <div>
          <p class="text-xs text-gray-500 dark:text-gray-400">{{ t('payments.confirmedBy') }}</p>
          <p class="text-sm font-medium text-gray-900 dark:text-white">{{ payment.confirmed_by_name }}</p>
        </div>
        <div>
          <p class="text-xs text-gray-500 dark:text-gray-400">{{ t('payments.confirmedAt') }}</p>
          <p class="text-sm font-medium text-gray-900 dark:text-white">{{ payment.confirmed_at }}</p>
        </div>
      </div>
    </div>

    <!-- Rejection Info (if rejected) -->
    <div v-if="payment.payment_status === 'rejected' && payment.rejection_reason" class="space-y-4">
      <h4 class="text-sm font-semibold text-gray-900 dark:text-white">{{ t('payments.rejectionInfo') }}</h4>
      <div class="border border-red-200 rounded-lg p-4 bg-red-50 dark:border-red-800 dark:bg-red-900/20">
        <p class="text-sm text-red-700 dark:text-red-400">{{ payment.rejection_reason }}</p>
      </div>
    </div>

    <!-- Actions (if pending) -->
    <div v-if="payment.payment_status === 'pending'" class="flex items-center gap-3 pt-4 border-t border-gray-200 dark:border-gray-700">
      <Tooltip :text="t('messages.notAuthorized')" :show="!canConfirm">
        <button :disabled="!canConfirm" @click="openConfirmModal" class="flex-1 px-4 py-2 text-sm font-medium text-white bg-green-500 rounded-lg hover:bg-green-600 disabled:opacity-50 disabled:cursor-not-allowed">
          {{ t('payments.confirm') }}
        </button>
      </Tooltip>

      <Tooltip :text="t('messages.notAuthorized')" :show="!canReject">
        <button :disabled="!canReject" @click="openRejectModal" class="flex-1 px-4 py-2 text-sm font-medium text-white bg-error-500 rounded-lg hover:bg-error-600 disabled:opacity-50 disabled:cursor-not-allowed">
          {{ t('payments.reject') }}
        </button>
      </Tooltip>
    </div>

    <!-- Confirm Modal -->
    <DangerAlert
      :isOpen="showConfirmModal"
      :title="t('payments.confirmPayment')"
      :message="t('payments.confirmPaymentMessage')"
      :confirmText="t('payments.confirm')"
      @close="closeConfirmModal"
      @confirm="confirmPayment"
    />

    <!-- Reject Modal -->
    <div v-if="showRejectModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50">
      <div class="bg-white dark:bg-gray-800 rounded-lg p-6 max-w-md w-full mx-4">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">{{ t('payments.rejectPayment') }}</h3>
        <textarea
          v-model="rejectionReason"
          :placeholder="t('payments.rejectionReasonPlaceholder')"
          rows="4"
          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
        ></textarea>
        <div class="flex items-center gap-3 mt-4">
          <button @click="closeRejectModal" class="flex-1 px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600 dark:hover:bg-gray-600">
            {{ t('common.cancel') }}
          </button>
          <button @click="rejectPayment" :disabled="!rejectionReason" class="flex-1 px-4 py-2 text-sm font-medium text-white bg-error-500 rounded-lg hover:bg-error-600 disabled:opacity-50 disabled:cursor-not-allowed">
            {{ t('payments.reject') }}
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import { router } from '@inertiajs/vue3'
import { useI18n } from 'vue-i18n'
import { route } from '@/route'
import { usePermissions } from '@/composables/usePermissions'
import Tooltip from '@/components/ui/Tooltip.vue'
import DangerAlert from '@/components/modals/DangerAlert.vue'

const { t } = useI18n()
const { can } = usePermissions()

const props = defineProps({
  payment: Object,
})

// Permissions
const canConfirm = computed(() => can('payments.confirm'))
const canReject = computed(() => can('payments.reject'))

// State
const showConfirmModal = ref(false)
const showRejectModal = ref(false)
const rejectionReason = ref('')

// Methods
const formatPrice = (price) => {
  return new Intl.NumberFormat('ar-YE', {
    style: 'currency',
    currency: 'YER',
    minimumFractionDigits: 0,
  }).format(price)
}

const getStatusClass = (status) => {
  switch (status) {
    case 'confirmed':
      return 'bg-green-50 text-green-600 dark:bg-green-500/15 dark:text-green-500'
    case 'rejected':
      return 'bg-red-50 text-red-600 dark:bg-red-500/15 dark:text-red-500'
    case 'pending':
      return 'bg-yellow-50 text-yellow-600 dark:bg-yellow-500/15 dark:text-yellow-500'
    default:
      return 'bg-gray-50 text-gray-600 dark:bg-gray-500/15 dark:text-gray-500'
  }
}

const openConfirmModal = () => {
  showConfirmModal.value = true
}

const closeConfirmModal = () => {
  showConfirmModal.value = false
}

const confirmPayment = () => {
  router.patch(route('admin.payments.confirm', props.payment.id), {}, {
    preserveScroll: true,
    onSuccess: () => {
      closeConfirmModal()
    },
  })
}

const openRejectModal = () => {
  rejectionReason.value = ''
  showRejectModal.value = true
}

const closeRejectModal = () => {
  showRejectModal.value = false
  rejectionReason.value = ''
}

const rejectPayment = () => {
  if (rejectionReason.value) {
    router.patch(route('admin.payments.reject', props.payment.id), {
      rejection_reason: rejectionReason.value,
    }, {
      preserveScroll: true,
      onSuccess: () => {
        closeRejectModal()
      },
    })
  }
}
</script>
