/**
 * تنسيق الأرقام بالشكل الغربي (0123456789) مع فواصل
 * يُستخدم في جميع أنحاء النظام لضمان عرض موحد
 */

/**
 * تنسيق رقم عادي مع فواصل
 */
export function formatNumber(value: number | string | null | undefined, decimals: number = 0): string {
  if (value === null || value === undefined) return '0'
  const num = typeof value === 'string' ? parseFloat(value) : value
  if (isNaN(num)) return '0'
  return new Intl.NumberFormat('en-US', {
    minimumFractionDigits: decimals,
    maximumFractionDigits: decimals,
  }).format(num)
}

/**
 * تنسيق مبلغ مالي مع رمز العملة
 * يعرض الأرقام بالشكل الغربي دائماً
 */
export function formatCurrency(value: number | string | null | undefined, symbol: string = 'ر.ي', decimals: number = 0): string {
  if (value === null || value === undefined) return `0 ${symbol}`
  const num = typeof value === 'string' ? parseFloat(value) : value
  if (isNaN(num)) return `0 ${symbol}`
  const formatted = new Intl.NumberFormat('en-US', {
    minimumFractionDigits: decimals,
    maximumFractionDigits: decimals,
  }).format(num)
  return `${formatted} ${symbol}`
}

/**
 * تنسيق نسبة مئوية
 */
export function formatPercent(value: number | string | null | undefined, decimals: number = 1): string {
  if (value === null || value === undefined) return '0%'
  const num = typeof value === 'string' ? parseFloat(value) : value
  if (isNaN(num)) return '0%'
  return `${formatNumber(num, decimals)}%`
}
