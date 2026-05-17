<template>
  <admin-layout>
    <template #header>
      <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-white">
        {{ t('dashboard') }}
      </h2>
    </template>

    <div class="space-y-6">
      <!-- بطاقات الإحصائيات الرئيسية -->
      <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
        <!-- إجمالي المكاتب -->
        <StatCard
          :title="t('totalOffices')"
          :value="stats.offices.total"
          icon="🏢"
          icon-bg-class="bg-blue-100 dark:bg-blue-900/20"
          :subtitle="`${stats.offices.active} ${t('active')}`"
          :trend="{
            direction: stats.offices.new_this_month > 0 ? 'up' : 'neutral',
            value: `+${stats.offices.new_this_month}`,
            label: t('thisMonth'),
          }"
        />

        <!-- اشتراكات نشطة -->
        <StatCard
          :title="t('activeSubscriptions')"
          :value="stats.subscriptions.active"
          icon="✅"
          icon-bg-class="bg-success-100 dark:bg-success-900/20"
          :subtitle="`${stats.subscriptions.expiring_soon} ${t('expiringSoon')}`"
          :trend="{
            direction: stats.subscriptions.expiring_soon > 0 ? 'down' : 'neutral',
            value: stats.subscriptions.expiring_soon,
            label: t('expiringIn7Days'),
          }"
        />

        <!-- دفعات معلقة -->
        <StatCard
          :title="t('pendingPayments')"
          :value="stats.payments.pending"
          icon="⏳"
          icon-bg-class="bg-warning-100 dark:bg-warning-900/20"
          :subtitle="`${formatCurrency(stats.payments.pending_amount)} ${t('riyals')}`"
        />

        <!-- إجمالي العقارات -->
        <StatCard
          :title="t('totalProperties')"
          :value="stats.properties.total"
          icon="🏠"
          icon-bg-class="bg-purple-100 dark:bg-purple-900/20"
          :subtitle="`${stats.properties.available} ${t('available')}`"
          :trend="{
            direction: stats.properties.new_this_month > 0 ? 'up' : 'neutral',
            value: `+${stats.properties.new_this_month}`,
            label: t('thisMonth'),
          }"
        />
      </div>

      <!-- التنبيهات المهمة -->
      <div v-if="hasAlerts" class="grid grid-cols-1 gap-4 lg:grid-cols-2">
        <AlertCard
          v-if="alerts.pending_payments > 0"
          type="warning"
          icon="💰"
          :title="t('pendingPaymentsAlert')"
          :message="`${t('youHave')} ${alerts.pending_payments} ${t('pendingPaymentsNeedApproval')}`"
          :link="{
            href: route('admin.payments.pending'),
            text: t('reviewPayments'),
          }"
        />

        <AlertCard
          v-if="alerts.expiring_subscriptions > 0"
          type="warning"
          icon="⚠️"
          :title="t('expiringSubscriptionsAlert')"
          :message="`${alerts.expiring_subscriptions} ${t('subscriptionsWillExpireIn7Days')}`"
          :link="{
            href: route('admin.subscriptions.index'),
            text: t('viewSubscriptions'),
          }"
        />

        <AlertCard
          v-if="alerts.inactive_offices > 0"
          type="error"
          icon="🔴"
          :title="t('inactiveOfficesAlert')"
          :message="`${alerts.inactive_offices} ${t('officesAreInactive')}`"
          :link="{
            href: route('admin.offices.index'),
            text: t('viewOffices'),
          }"
        />
      </div>

      <!-- آخر النشاطات -->
      <RecentActivities :activities="recentActivities" />

      <!-- إحصائيات إضافية -->
      <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <!-- إحصائيات المكاتب -->
        <div
          class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900"
        >
          <h3 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">
            {{ t('officesStatistics') }}
          </h3>
          <div class="space-y-3">
            <div class="flex items-center justify-between">
              <span class="text-sm text-gray-600 dark:text-gray-400">{{ t('active') }}</span>
              <span class="font-semibold text-gray-900 dark:text-white">{{
                stats.offices.active
              }}</span>
            </div>
            <div class="flex items-center justify-between">
              <span class="text-sm text-gray-600 dark:text-gray-400">{{ t('inactive') }}</span>
              <span class="font-semibold text-gray-900 dark:text-white">{{
                stats.offices.inactive
              }}</span>
            </div>
            <div class="flex items-center justify-between">
              <span class="text-sm text-gray-600 dark:text-gray-400">{{ t('suspended') }}</span>
              <span class="font-semibold text-gray-900 dark:text-white">{{
                stats.offices.suspended
              }}</span>
            </div>
            <div class="border-t border-gray-200 pt-3 dark:border-gray-800">
              <div class="flex items-center justify-between">
                <span class="text-sm font-medium text-gray-900 dark:text-white">{{
                  t('total')
                }}</span>
                <span class="text-lg font-bold text-gray-900 dark:text-white">{{
                  stats.offices.total
                }}</span>
              </div>
            </div>
          </div>
        </div>

        <!-- إحصائيات الاشتراكات -->
        <div
          class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900"
        >
          <h3 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">
            {{ t('subscriptionsStatistics') }}
          </h3>
          <div class="space-y-3">
            <div class="flex items-center justify-between">
              <span class="text-sm text-gray-600 dark:text-gray-400">{{ t('active') }}</span>
              <span class="font-semibold text-success-600 dark:text-success-400">{{
                stats.subscriptions.active
              }}</span>
            </div>
            <div class="flex items-center justify-between">
              <span class="text-sm text-gray-600 dark:text-gray-400">{{ t('expired') }}</span>
              <span class="font-semibold text-error-600 dark:text-error-400">{{
                stats.subscriptions.expired
              }}</span>
            </div>
            <div class="flex items-center justify-between">
              <span class="text-sm text-gray-600 dark:text-gray-400">{{ t('cancelled') }}</span>
              <span class="font-semibold text-gray-900 dark:text-white">{{
                stats.subscriptions.cancelled
              }}</span>
            </div>
            <div class="border-t border-gray-200 pt-3 dark:border-gray-800">
              <div class="flex items-center justify-between">
                <span class="text-sm font-medium text-gray-900 dark:text-white">{{
                  t('expiringThisMonth')
                }}</span>
                <span class="text-lg font-bold text-warning-600 dark:text-warning-400">{{
                  stats.subscriptions.expiring_this_month
                }}</span>
              </div>
            </div>
          </div>
        </div>

        <!-- إحصائيات الدفعات -->
        <div
          class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900"
        >
          <h3 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">
            {{ t('paymentsStatistics') }}
          </h3>
          <div class="space-y-3">
            <div class="flex items-center justify-between">
              <span class="text-sm text-gray-600 dark:text-gray-400">{{ t('pending') }}</span>
              <span class="font-semibold text-warning-600 dark:text-warning-400">{{
                stats.payments.pending
              }}</span>
            </div>
            <div class="flex items-center justify-between">
              <span class="text-sm text-gray-600 dark:text-gray-400">{{ t('confirmed') }}</span>
              <span class="font-semibold text-success-600 dark:text-success-400">{{
                stats.payments.confirmed
              }}</span>
            </div>
            <div class="flex items-center justify-between">
              <span class="text-sm text-gray-600 dark:text-gray-400">{{ t('rejected') }}</span>
              <span class="font-semibold text-error-600 dark:text-error-400">{{
                stats.payments.rejected
              }}</span>
            </div>
            <div class="border-t border-gray-200 pt-3 dark:border-gray-800">
              <div class="flex items-center justify-between">
                <span class="text-sm font-medium text-gray-900 dark:text-white">{{
                  t('revenueThisMonth')
                }}</span>
                <span class="text-lg font-bold text-gray-900 dark:text-white">{{
                  formatCurrency(stats.payments.revenue_this_month)
                }}</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </admin-layout>
</template>

<script setup lang="ts">
import { formatCurrency } from '@/utils/formatNumber'
import { computed } from 'vue'
import AdminLayout from '@/components/layout/AdminLayout.vue'
import StatCard from '@/components/Dashboard/StatCard.vue'
import AlertCard from '@/components/Dashboard/AlertCard.vue'
import RecentActivities from '@/components/Dashboard/RecentActivities.vue'
import { useI18n } from 'vue-i18n'
import { route } from '@/route'

interface Stats {
  offices: {
    total: number
    active: number
    inactive: number
    suspended: number
    new_this_month: number
    active_percentage: number
  }
  subscriptions: {
    active: number
    expired: number
    cancelled: number
    expiring_soon: number
    expiring_this_month: number
  }
  payments: {
    pending: number
    confirmed: number
    rejected: number
    pending_amount: number
    confirmed_this_month: number
    revenue_this_month: number
  }
  properties: {
    total: number
    available: number
    reserved: number
    sold: number
    rented: number
    new_this_month: number
  }
}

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

interface Alerts {
  pending_payments: number
  expiring_subscriptions: number
  inactive_offices: number
  suspended_offices: number
}

interface Props {
  stats: Stats
  recentActivities: Activity[]
  alerts: Alerts
}

const props = defineProps<Props>()

const { t } = useI18n({
  useScope: 'local',
  messages: {
    ar: {
      dashboard: 'لوحة التحكم',
      totalOffices: 'إجمالي المكاتب',
      activeSubscriptions: 'اشتراكات نشطة',
      pendingPayments: 'دفعات معلقة',
      totalProperties: 'إجمالي العقارات',
      active: 'نشطة',
      inactive: 'معطلة',
      suspended: 'معلقة',
      expired: 'منتهية',
      cancelled: 'ملغاة',
      pending: 'معلقة',
      confirmed: 'مؤكدة',
      rejected: 'مرفوضة',
      available: 'متاحة',
      thisMonth: 'هذا الشهر',
      expiringSoon: 'قريبة من الانتهاء',
      expiringIn7Days: 'خلال 7 أيام',
      expiringThisMonth: 'تنتهي هذا الشهر',
      riyals: 'ريال',
      total: 'الإجمالي',
      officesStatistics: 'إحصائيات المكاتب',
      subscriptionsStatistics: 'إحصائيات الاشتراكات',
      paymentsStatistics: 'إحصائيات الدفعات',
      revenueThisMonth: 'إيرادات هذا الشهر',
      pendingPaymentsAlert: 'دفعات معلقة تحتاج موافقة',
      youHave: 'لديك',
      pendingPaymentsNeedApproval: 'دفعة معلقة تحتاج موافقة',
      reviewPayments: 'مراجعة الدفعات',
      expiringSubscriptionsAlert: 'اشتراكات قريبة من الانتهاء',
      subscriptionsWillExpireIn7Days: 'اشتراك سينتهي خلال 7 أيام',
      viewSubscriptions: 'عرض الاشتراكات',
      inactiveOfficesAlert: 'مكاتب معطلة',
      officesAreInactive: 'مكتب معطل',
      viewOffices: 'عرض المكاتب',
    },
    en: {
      dashboard: 'Dashboard',
      totalOffices: 'Total Offices',
      activeSubscriptions: 'Active Subscriptions',
      pendingPayments: 'Pending Payments',
      totalProperties: 'Total Properties',
      active: 'Active',
      inactive: 'Inactive',
      suspended: 'Suspended',
      expired: 'Expired',
      cancelled: 'Cancelled',
      pending: 'Pending',
      confirmed: 'Confirmed',
      rejected: 'Rejected',
      available: 'Available',
      thisMonth: 'This Month',
      expiringSoon: 'Expiring Soon',
      expiringIn7Days: 'In 7 Days',
      expiringThisMonth: 'Expiring This Month',
      riyals: 'YER',
      total: 'Total',
      officesStatistics: 'Offices Statistics',
      subscriptionsStatistics: 'Subscriptions Statistics',
      paymentsStatistics: 'Payments Statistics',
      revenueThisMonth: 'Revenue This Month',
      pendingPaymentsAlert: 'Pending Payments Need Approval',
      youHave: 'You have',
      pendingPaymentsNeedApproval: 'pending payment(s) need approval',
      reviewPayments: 'Review Payments',
      expiringSubscriptionsAlert: 'Subscriptions Expiring Soon',
      subscriptionsWillExpireIn7Days: 'subscription(s) will expire in 7 days',
      viewSubscriptions: 'View Subscriptions',
      inactiveOfficesAlert: 'Inactive Offices',
      officesAreInactive: 'office(s) are inactive',
      viewOffices: 'View Offices',
    },
  },
})

const hasAlerts = computed(() => {
  return (
    props.alerts.pending_payments > 0 ||
    props.alerts.expiring_subscriptions > 0 ||
    props.alerts.inactive_offices > 0
  )
})

const formatCurrency = (value: number): string => {
  return new Intl.NumberFormat('en-US', {
    style: 'decimal',
    minimumFractionDigits: 0,
  }).format(value)
}
</script>
