---
inclusion: auto
---

# Frontend Conventions - Vue 3 + Inertia.js

## Tech Stack

- **Vue 3** مع Composition API (`<script setup>`)
- **Inertia.js** للتواصل مع Laravel backend
- **Vite** كـ build tool
- **vue-i18n** للترجمة
- **Ziggy** لاستخدام Laravel routes في الفرونت

## File Structure

```
resources/js/
├── Pages/
│   ├── Admin/           # صفحات لوحة التحكم
│   │   ├── Bookings/    # Index.vue, Show.vue, Edit.vue, Create.vue
│   │   ├── Leads/       # Index.vue, Show.vue, Edit.vue, Create.vue, Pipeline.vue
│   │   └── ...
│   ├── Hotel/           # صفحات الموقع العام
│   │   ├── Home.vue
│   │   ├── Booking.vue
│   │   ├── Units.vue
│   │   └── ...
│   └── Dashboard.vue
├── components/
│   ├── admin/           # مكونات لوحة التحكم
│   │   ├── booking/     # BookingCard.vue, ShowBookings.vue
│   │   ├── customer/    # CustomerCard.vue, ShowCustomers.vue
│   │   └── landing-sections/  # HeroEditor.vue, TeamEditor.vue
│   ├── hotel/           # مكونات الموقع العام
│   │   ├── Navbar.vue
│   │   ├── Footer.vue
│   │   ├── HeroSection.vue
│   │   └── ServiceCard.vue
│   ├── common/          # مكونات مشتركة
│   │   ├── BaseCard.vue
│   │   ├── CardGrid.vue
│   │   ├── ViewToggle.vue
│   │   ├── Pagination.vue
│   │   ├── ImageUploader.vue
│   │   └── LoadingSpinner.vue
│   └── layout/
│       ├── AdminLayout.vue
│       └── AppSidebar.vue
├── composables/         # Vue composables
│   ├── useLocale.js
│   ├── useTheme.js
│   ├── useCurrency.js
│   └── useSidebar.ts
├── layouts/
│   └── HotelLayout.vue
└── app.js               # Entry point
```

## Naming Conventions - Frontend

### Files:

- **Pages**: `PascalCase` → `Index.vue`, `Show.vue`, `Edit.vue`, `Create.vue`
- **Components**: `PascalCase` → `BookingCard.vue`, `BaseCard.vue`, `HeroSection.vue`
- **Composables**: `camelCase` مع prefix `use` → `useLocale.js`, `useTheme.js`
- **CSS**: `kebab-case` → `hotel-theme.css`, `admin-theme.css`, `theme-colors.css`

### Folders:

- **Pages/Admin/{Resource}**: `PascalCase` → `Bookings/`, `UnitCategories/`, `Leads/`
- **components/admin/{resource}**: `kebab-case` → `booking/`, `customer/`, `landing-sections/`
- **components/hotel**: `kebab-case` → مكونات الموقع العام
- **components/common**: `kebab-case` → مكونات مشتركة

### Component Naming:

- Admin list components: `Show{Resource}s.vue` → `ShowBookings.vue`, `ShowCustomers.vue`
- Admin card components: `{Resource}Card.vue` → `BookingCard.vue`, `CustomerCard.vue`
- Hotel sections: `{Name}Section.vue` → `HeroSection.vue`, `AboutSection.vue`
- Modal components: `{Action}{Resource}Modal.vue` → `AddGuestModal.vue`, `CheckInModal.vue`
- Editor components: `{Name}Editor.vue` → `HeroEditor.vue`, `TeamEditor.vue`

## Vue Component Pattern

```vue
<template>
    <AdminLayout>
        <PageBreadcrumb pageTitle="العنوان" />
        <div class="space-y-5 sm:space-y-6">
            <ComponentCard title="العنوان">
                <!-- Content -->
            </ComponentCard>
        </div>
    </AdminLayout>
</template>

<script setup>
import { usePage, router } from "@inertiajs/vue3";
import { computed, ref } from "vue";

const data = computed(() => usePage().props.data);
</script>
```

## Inertia.js Usage

- البيانات تأتي من Controller عبر `Inertia::render('Page', ['data' => $data])`
- الوصول للبيانات: `usePage().props.data`
- التنقل: `router.visit()`, `router.put()`, `router.post()`
- لا يوجد Axios calls مباشرة في Admin pages

## Composables Pattern

```javascript
// composables/useExample.js
import { ref, computed } from 'vue'

const sharedState = ref(defaultValue)  // Shared across instances

export function useExample() {
    function doSomething() { ... }
    return { sharedState, doSomething }
}
```

## Card/Table View Toggle

- صفحات الـ Admin تدعم عرض Card و Table
- `ViewToggle` component للتبديل
- `CardGrid` للعرض بشكل بطاقات
- `BaseCard` كـ base component للبطاقات

## RTL/LTR Support

- المشروع يدعم العربية (RTL) والإنجليزية (LTR)
- `useLocale()` composable لإدارة اللغة
- `document.documentElement.dir` يتغير حسب اللغة
- CSS يستخدم `[dir="rtl"]` و `[dir="ltr"]` selectors

## Theme Support

- Dark/Light mode عبر `useTheme()` composable
- `data-theme="dark"` أو `data-theme="light"` على root element
- CSS variables في `theme-colors.css`

## Hotel Layout vs Admin Layout

- **HotelLayout**: للصفحات العامة (Navbar, TopBar, Footer)
- **AdminLayout**: للوحة التحكم (Sidebar, Breadcrumb)
