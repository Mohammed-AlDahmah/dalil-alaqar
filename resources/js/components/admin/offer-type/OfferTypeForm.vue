<template>
  <form @submit.prevent="handleSubmit" class="space-y-6">
    <!-- Name -->
    <div>
      <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
        {{ t('common.name') }} <span class="text-red-500">*</span>
      </label>
      <input
        v-model="form.name"
        type="text"
        :placeholder="t('offerTypes.namePlaceholder')"
        class="w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-gray-900 focus:border-brand-500 focus:ring-brand-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
        required
      />
      <p v-if="form.errors.name" class="mt-1 text-sm text-red-600">{{ form.errors.name }}</p>
    </div>

    <!-- Is Active -->
    <div class="flex items-center">
      <input
        v-model="form.is_active"
        type="checkbox"
        id="is_active"
        class="w-4 h-4 text-brand-600 bg-gray-100 border-gray-300 rounded focus:ring-brand-500 dark:focus:ring-brand-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600"
      />
      <label for="is_active" class="ml-2 text-sm font-medium text-gray-900 dark:text-gray-300">
        {{ t('common.active') }}
      </label>
    </div>

    <!-- Buttons -->
    <div class="flex items-center gap-3">
      <button
        type="submit"
        :disabled="form.processing"
        class="inline-flex items-center justify-center gap-2 rounded-lg bg-brand-500 px-6 py-2.5 text-sm font-medium text-white hover:bg-brand-600 focus:outline-none focus:ring-4 focus:ring-brand-300 disabled:opacity-50 disabled:cursor-not-allowed"
      >
        <span v-if="form.processing">{{ t('common.saving') }}...</span>
        <span v-else>{{ isEdit ? t('common.update') : t('common.save') }}</span>
      </button>

      <button
        type="button"
        @click="handleCancel"
        class="inline-flex items-center justify-center gap-2 rounded-lg border border-gray-300 bg-white px-6 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-4 focus:ring-gray-200 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700"
      >
        {{ t('common.cancel') }}
      </button>
    </div>
  </form>
</template>

<script setup>
import { useForm } from '@inertiajs/vue3'
import { router } from '@inertiajs/vue3'
import { useI18n } from 'vue-i18n'
import { route } from '@/route'

const { t } = useI18n()

const props = defineProps({
  isEdit: {
    type: Boolean,
    default: false,
  },
  offerType: {
    type: Object,
    default: null,
  },
})

const form = useForm({
  name: props.offerType?.name || '',
  is_active: props.offerType?.is_active ?? true,
})

const handleSubmit = () => {
  if (props.isEdit) {
    form.put(route('admin.offer-types.update', props.offerType.id), {
      preserveScroll: true,
    })
  } else {
    form.post(route('admin.offer-types.store'), {
      preserveScroll: true,
    })
  }
}

const handleCancel = () => {
  router.visit(route('admin.offer-types.index'))
}
</script>
