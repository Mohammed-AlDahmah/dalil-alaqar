import { ref, onMounted, onUnmounted } from 'vue'
import { router } from '@inertiajs/vue3'

/**
 * Composable لإدارة حالة التحميل مع Inertia
 * يُظهر skeleton أثناء التنقل بين الصفحات
 */
export function useLoading() {
  const isLoading = ref(false)
  const isFirstLoad = ref(true)

  let startListener: (() => void) | null = null
  let finishListener: (() => void) | null = null

  onMounted(() => {
    // بعد أول تحميل، نوقف skeleton
    isFirstLoad.value = false

    startListener = router.on('start', () => {
      isLoading.value = true
    })

    finishListener = router.on('finish', () => {
      isLoading.value = false
    })
  })

  onUnmounted(() => {
    if (startListener) startListener()
    if (finishListener) finishListener()
  })

  return {
    isLoading,
    isFirstLoad,
  }
}
