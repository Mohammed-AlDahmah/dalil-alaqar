<template>
  <form @submit.prevent="submit" class="space-y-6">
    <!-- Basic Information -->
    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
      <!-- Name -->
      <div>
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
          {{ t('common.name') }} <span class="text-error-500">*</span>
        </label>
        <input v-model="form.name" type="text" :placeholder="t('offices.namePlaceholder')" class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30" />
        <p v-if="form.errors.name" class="mt-1 text-sm text-error-500">{{ form.errors.name }}</p>
      </div>

      <!-- Email -->
      <div>
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
          {{ t('common.email') }} <span class="text-error-500">*</span>
        </label>
        <input v-model="form.email" type="email" :placeholder="t('common.emailPlaceholder')" class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30" />
        <p v-if="form.errors.email" class="mt-1 text-sm text-error-500">{{ form.errors.email }}</p>
      </div>

      <!-- Phone -->
      <div>
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
          {{ t('common.phoneNumber') }} <span class="text-error-500">*</span>
        </label>
        <input v-model="form.phone" type="text" :placeholder="t('common.phonePlaceholder')" class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30" />
        <p v-if="form.errors.phone" class="mt-1 text-sm text-error-500">{{ form.errors.phone }}</p>
      </div>

      <!-- WhatsApp -->
      <div>
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
          {{ t('offices.whatsappNumber') }}
        </label>
        <input v-model="form.whatsapp_number" type="text" :placeholder="t('offices.whatsappPlaceholder')" class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30" />
        <p v-if="form.errors.whatsapp_number" class="mt-1 text-sm text-error-500">{{ form.errors.whatsapp_number }}</p>
      </div>
    </div>

    <!-- Logo Upload -->
    <div>
      <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
        {{ t('offices.logo') }}
      </label>
      <div class="flex items-center gap-4">
        <div v-if="imagePreview || (isEdit && office?.logo)" class="relative h-20 w-20 rounded-lg overflow-hidden border border-gray-300 dark:border-gray-700">
          <img :src="imagePreview || `/storage/${office.logo}`" class="h-full w-full object-cover" alt="Logo" />
          <button @click="removeImage" type="button" class="absolute top-1 right-1 bg-error-500 text-white rounded-full p-1 hover:bg-error-600">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>
        <input ref="fileInput" @change="handleFileUpload" type="file" accept="image/*" class="hidden" />
        <button @click="$refs.fileInput.click()" type="button" class="inline-flex items-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 shadow-theme-xs hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
          </svg>
          {{ t('common.uploadImage') }}
        </button>
      </div>
      <p v-if="form.errors.logo" class="mt-1 text-sm text-error-500">{{ form.errors.logo }}</p>
    </div>

    <!-- Location -->
    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
      <!-- Governorate -->
      <div>
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
          {{ t('common.governorate') }} <span class="text-error-500">*</span>
        </label>
        <select v-model="form.governorate_id" class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
          <option value="">{{ t('common.selectGovernorate') }}</option>
          <option v-for="gov in governorates" :key="gov.id" :value="gov.id">{{ gov.name_ar }}</option>
        </select>
        <p v-if="form.errors.governorate_id" class="mt-1 text-sm text-error-500">{{ form.errors.governorate_id }}</p>
      </div>

      <!-- District -->
      <div>
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
          {{ t('common.district') }}
        </label>
        <select v-model="form.district_id" :disabled="!form.governorate_id || loadingDistricts" class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 disabled:opacity-50 disabled:cursor-not-allowed">
          <option value="">{{ loadingDistricts ? t('common.loading') : t('common.selectDistrict') }}</option>
          <option v-for="district in districts" :key="district.id" :value="district.id">{{ district.name_ar }}</option>
        </select>
        <p v-if="form.errors.district_id" class="mt-1 text-sm text-error-500">{{ form.errors.district_id }}</p>
      </div>
    </div>

    <!-- Address -->
    <div>
      <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
        {{ t('common.address') }}
      </label>
      <textarea v-model="form.address" rows="3" :placeholder="t('offices.addressPlaceholder')" class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"></textarea>
      <p v-if="form.errors.address" class="mt-1 text-sm text-error-500">{{ form.errors.address }}</p>
    </div>

    <!-- Description -->
    <div>
      <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
        {{ t('common.description') }}
      </label>
      <textarea v-model="form.description" rows="4" :placeholder="t('offices.descriptionPlaceholder')" class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"></textarea>
      <p v-if="form.errors.description" class="mt-1 text-sm text-error-500">{{ form.errors.description }}</p>
    </div>

    <!-- Social Media -->
    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
      <div>
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
          {{ t('offices.website') }}
        </label>
        <input v-model="form.website" type="url" placeholder="https://example.com" class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30" />
        <p v-if="form.errors.website" class="mt-1 text-sm text-error-500">{{ form.errors.website }}</p>
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
          {{ t('offices.facebook') }}
        </label>
        <input v-model="form.facebook" type="url" placeholder="https://facebook.com/..." class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30" />
        <p v-if="form.errors.facebook" class="mt-1 text-sm text-error-500">{{ form.errors.facebook }}</p>
      </div>
    </div>

    <!-- Status -->
    <div class="flex items-center gap-3">
      <label class="flex items-center cursor-pointer">
        <input v-model="form.is_verified" type="checkbox" class="sr-only" />
        <div class="relative">
          <div class="block h-5 w-9 rounded-full" :class="form.is_verified ? 'bg-brand-500' : 'bg-gray-200 dark:bg-gray-700'"></div>
          <div :class="[form.is_verified ? 'rtl:translate-x-[-100%] ltr:translate-x-full' : 'translate-x-0']" class="absolute top-0.5 h-4 w-4 rounded-full bg-white duration-200 ease-linear rtl:right-0.5 ltr:left-0.5 shadow-sm"></div>
        </div>
        <span class="ml-3 text-sm font-medium text-gray-700 dark:text-gray-300">{{ t('offices.verified') }}</span>
      </label>
    </div>

    <!-- Actions -->
    <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-200 dark:border-gray-800">
      <button @click="router.visit(route('admin.offices.index'))" type="button" class="inline-flex items-center justify-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 shadow-theme-xs hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700">
        {{ t('common.cancel') }}
      </button>
      <button type="submit" :disabled="form.processing" class="inline-flex items-center justify-center gap-2 rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white shadow-theme-xs hover:bg-brand-600 disabled:opacity-50">
        <span v-if="form.processing" class="inline-block h-4 w-4 animate-spin rounded-full border-2 border-white border-t-transparent"></span>
        {{ isEdit ? t('common.update') : t('common.create') }}
      </button>
    </div>
  </form>
</template>

<script setup>
import { ref, watch, onBeforeUnmount } from 'vue'
import { useForm, router } from '@inertiajs/vue3'
import { route } from '@/route'
import { useI18n } from 'vue-i18n'
import { useNotifications } from '@/composables/useNotifications'
import axios from 'axios'

const { t } = useI18n()
const { success, error } = useNotifications()

const props = defineProps({
  office: Object,
  governorates: Array,
  isEdit: Boolean
})

const form = useForm({
  name: props.office?.name || '',
  email: props.office?.email || '',
  phone: props.office?.phone || '',
  whatsapp_number: props.office?.whatsapp_number || '',
  governorate_id: props.office?.governorate_id || '',
  district_id: props.office?.district_id || '',
  address: props.office?.address || '',
  description: props.office?.description || '',
  website: props.office?.website || '',
  facebook: props.office?.facebook || '',
  logo: null,
  is_verified: props.office?.is_verified || false,
  status: props.office?.status || 'active',
})

const imagePreview = ref(null)
const fileInput = ref(null)
const districts = ref([])
const loadingDistricts = ref(false)

// تحميل المديريات عند تغيير المحافظة
watch(() => form.governorate_id, async (newGovernorateId) => {
  // إعادة تعيين المديرية عند تغيير المحافظة
  form.district_id = ''
  districts.value = []
  
  if (!newGovernorateId) {
    return
  }
  
  loadingDistricts.value = true
  
  try {
    const response = await axios.get(route('admin.governorates.districts', newGovernorateId))
    districts.value = response.data
  } catch (err) {
    console.error('Error loading districts:', err)
    error(t('common.errorLoadingData'))
  } finally {
    loadingDistricts.value = false
  }
})

// تحميل المديريات عند التعديل (إذا كانت المحافظة محددة مسبقاً)
if (props.isEdit && props.office?.governorate_id) {
  loadingDistricts.value = true
  axios.get(route('admin.governorates.districts', props.office.governorate_id))
    .then(response => {
      districts.value = response.data
    })
    .catch(err => {
      console.error('Error loading districts:', err)
    })
    .finally(() => {
      loadingDistricts.value = false
    })
}

function handleFileUpload(event) {
  const file = event.target.files?.[0] || null
  form.logo = file
  if (imagePreview.value) {
    URL.revokeObjectURL(imagePreview.value)
  }
  imagePreview.value = file ? URL.createObjectURL(file) : null
}

function removeImage() {
  form.logo = null
  if (imagePreview.value) {
    URL.revokeObjectURL(imagePreview.value)
    imagePreview.value = null
  }
  if (fileInput.value) {
    fileInput.value.value = ''
  }
}

onBeforeUnmount(() => {
  if (imagePreview.value) {
    URL.revokeObjectURL(imagePreview.value)
  }
})

function submit() {
  if (props.isEdit) {
    // استخدام POST مع _method للتحديث (لأن PUT لا يدعم multipart/form-data بشكل جيد)
    form.transform((data) => ({
      ...data,
      _method: 'PUT'
    })).post(route('admin.offices.update', props.office.id), {
      onSuccess: () => {
        success(t('offices.officeUpdatedSuccessfully'))
      },
      onError: () => {
        error(t('offices.officeUpdateFailed'))
      },
      preserveScroll: true,
      forceFormData: true,
    })
  } else {
    form.post(route('admin.offices.store'), {
      onSuccess: () => {
        success(t('offices.officeCreatedSuccessfully'))
      },
      onError: () => {
        error(t('offices.officeCreationFailed'))
      },
      preserveScroll: true,
      forceFormData: true,
    })
  }
}
</script>
