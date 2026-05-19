<template>
    <admin-layout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2
                    class="text-xl font-semibold leading-tight text-gray-800 dark:text-white"
                >
                    {{ t("propertyDetails") }}
                </h2>
                <Link
                    :href="route('admin.properties.index')"
                    class="inline-flex items-center gap-2 text-sm font-medium text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white"
                >
                    <svg
                        class="h-4 w-4"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18"
                        />
                    </svg>
                    {{ t("backToList") }}
                </Link>
            </div>
        </template>

        <div class="space-y-6">
            <!-- Basic Information -->
            <div
                class="rounded-lg border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900"
            >
                <div class="mb-4 flex items-center justify-between">
                    <h3
                        class="text-lg font-semibold text-gray-900 dark:text-white"
                    >
                        {{ t("basicInformation") }}
                    </h3>
                    <div class="flex gap-2">
                        <select
                            v-model="statusForm.status"
                            @change="updateStatus"
                            class="rounded-lg border border-gray-300 bg-transparent px-4 py-2 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-brand-800"
                        >
                            <option value="available">
                                {{ t("available") }}
                            </option>
                            <option value="reserved">
                                {{ t("reserved") }}
                            </option>
                            <option value="sold">{{ t("sold") }}</option>
                            <option value="rented">{{ t("rented") }}</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                    <!-- Title -->
                    <div>
                        <label
                            class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-400"
                        >
                            {{ t("title") }}
                        </label>
                        <p class="text-base text-gray-900 dark:text-white">
                            {{ property.title }}
                        </p>
                    </div>

                    <!-- Reference Number -->
                    <div>
                        <label
                            class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-400"
                        >
                            {{ t("referenceNumber") }}
                        </label>
                        <p class="text-base text-gray-900 dark:text-white">
                            {{ property.reference_number }}
                        </p>
                    </div>

                    <!-- Office -->
                    <div>
                        <label
                            class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-400"
                        >
                            {{ t("office") }}
                        </label>
                        <p class="text-base text-gray-900 dark:text-white">
                            {{ property.office_name }}
                        </p>
                    </div>

                    <!-- Property Type -->
                    <div>
                        <label
                            class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-400"
                        >
                            {{ t("propertyType") }}
                        </label>
                        <p class="text-base text-gray-900 dark:text-white">
                            {{ property.property_type_name }}
                        </p>
                    </div>

                    <!-- Offer Type -->
                    <div>
                        <label
                            class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-400"
                        >
                            {{ t("offerType") }}
                        </label>
                        <p class="text-base text-gray-900 dark:text-white">
                            {{ property.offer_type_name }}
                        </p>
                    </div>

                    <!-- Price -->
                    <div>
                        <label
                            class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-400"
                        >
                            {{ t("price") }}
                        </label>
                        <p
                            class="text-base font-semibold text-gray-900 dark:text-white"
                        >
                            {{ formatCurrency(property.price) }} {{ t("yer") }}
                            <span
                                v-if="property.price_negotiable"
                                class="ml-2 text-sm font-normal text-gray-500 dark:text-gray-400"
                            >
                                ({{ t("negotiable") }})
                            </span>
                        </p>
                    </div>

                    <!-- Status -->
                    <div>
                        <label
                            class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-400"
                        >
                            {{ t("status") }}
                        </label>
                        <span
                            class="inline-flex rounded-full px-3 py-1 text-sm font-medium"
                            :class="getStatusClass(property.status)"
                        >
                            {{ getStatusLabel(property.status) }}
                        </span>
                    </div>

                    <!-- Views -->
                    <div>
                        <label
                            class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-400"
                        >
                            {{ t("views") }}
                        </label>
                        <p class="text-base text-gray-900 dark:text-white">
                            {{ property.views_count }}
                        </p>
                    </div>

                    <!-- Description -->
                    <div class="md:col-span-2">
                        <label
                            class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-400"
                        >
                            {{ t("description") }}
                        </label>
                        <p class="text-base text-gray-900 dark:text-white">
                            {{ property.description || t("noDescription") }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Location Information -->
            <div
                class="rounded-lg border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900"
            >
                <h3
                    class="mb-4 text-lg font-semibold text-gray-900 dark:text-white"
                >
                    {{ t("locationInformation") }}
                </h3>

                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                    <!-- Governorate -->
                    <div>
                        <label
                            class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-400"
                        >
                            {{ t("governorate") }}
                        </label>
                        <p class="text-base text-gray-900 dark:text-white">
                            {{ property.governorate_name }}
                        </p>
                    </div>

                    <!-- District -->
                    <div v-if="property.district_name">
                        <label
                            class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-400"
                        >
                            {{ t("district") }}
                        </label>
                        <p class="text-base text-gray-900 dark:text-white">
                            {{ property.district_name }}
                        </p>
                    </div>

                    <!-- Neighborhood -->
                    <div v-if="property.neighborhood_name">
                        <label
                            class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-400"
                        >
                            {{ t("area") }}
                        </label>
                        <p class="text-base text-gray-900 dark:text-white">
                            {{ property.neighborhood_name }}
                        </p>
                    </div>

                    <!-- Address -->
                    <div v-if="property.address" class="md:col-span-2">
                        <label
                            class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-400"
                        >
                            {{ t("address") }}
                        </label>
                        <p class="text-base text-gray-900 dark:text-white">
                            {{ property.address }}
                        </p>
                    </div>

                    <!-- Coordinates -->
                    <div
                        v-if="property.latitude && property.longitude"
                        class="md:col-span-2"
                    >
                        <label
                            class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-400"
                        >
                            {{ t("coordinates") }}
                        </label>
                        <p class="text-base text-gray-900 dark:text-white">
                            {{ property.latitude }}, {{ property.longitude }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Contact Information -->
            <div
                class="rounded-lg border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900"
            >
                <h3
                    class="mb-4 text-lg font-semibold text-gray-900 dark:text-white"
                >
                    {{ t("contactInformation") }}
                </h3>

                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                    <!-- Contact Name -->
                    <div>
                        <label
                            class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-400"
                        >
                            {{ t("contactName") }}
                        </label>
                        <p class="text-base text-gray-900 dark:text-white">
                            {{ property.office_name || t("notProvided") }}
                        </p>
                    </div>

                    <!-- Contact Phone -->
                    <div>
                        <label
                            class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-400"
                        >
                            {{ t("contactPhone") }}
                        </label>
                        <p class="text-base text-gray-900 dark:text-white">
                            {{ property.office_phone || t("notProvided") }}
                        </p>
                    </div>

                    <!-- Contact WhatsApp -->
                    <div>
                        <label
                            class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-400"
                        >
                            {{ t("contactWhatsApp") }}
                        </label>
                        <p class="text-base text-gray-900 dark:text-white">
                            {{
                                property.office_whatsapp_number ||
                                t("notProvided")
                            }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Property Images -->
            <div
                class="rounded-lg border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900"
            >
                <h3
                    class="mb-4 text-lg font-semibold text-gray-900 dark:text-white"
                >
                    {{ t("propertyImages") }}
                </h3>

                <div v-if="property.images && property.images.length > 0">
                    <div class="mb-3 text-sm text-gray-600 dark:text-gray-400">
                        {{ t("totalImages") }}: {{ property.images.length }}
                    </div>
                    <div
                        class="grid grid-cols-2 gap-4 md:grid-cols-3 lg:grid-cols-4"
                    >
                        <div
                            v-for="image in property.images"
                            :key="image.id"
                            class="group relative aspect-square overflow-hidden rounded-lg border border-gray-200 dark:border-gray-700"
                        >
                            <img
                                :src="
                                    image.image_url ||
                                    `/storage/${image.image_path}`
                                "
                                :alt="property.title"
                                class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-110"
                                @error="handleImageError"
                            />
                            <span
                                v-if="image.is_primary"
                                class="absolute left-2 top-2 rounded-full bg-brand-500 px-2.5 py-1 text-xs font-medium text-white shadow-lg"
                            >
                                <svg
                                    class="inline-block h-3 w-3 mr-1"
                                    fill="currentColor"
                                    viewBox="0 0 20 20"
                                >
                                    <path
                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"
                                    />
                                </svg>
                                {{ t("primary") }}
                            </span>
                            <div
                                class="absolute bottom-2 right-2 rounded-full bg-black/50 px-2 py-1 text-xs text-white"
                            >
                                #{{ image.order + 1 }}
                            </div>
                        </div>
                    </div>
                </div>

                <div
                    v-else
                    class="rounded-lg border-2 border-dashed border-gray-300 p-12 text-center dark:border-gray-700"
                >
                    <svg
                        class="mx-auto h-12 w-12 text-gray-400"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"
                        />
                    </svg>
                    <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                        {{ t("noImages") }}
                    </p>
                </div>
            </div>

            <!-- Audit Information -->
            <div
                class="rounded-lg border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900"
            >
                <h3
                    class="mb-4 text-lg font-semibold text-gray-900 dark:text-white"
                >
                    {{ t("auditInformation") }}
                </h3>

                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                    <!-- Created By -->
                    <div>
                        <label
                            class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-400"
                        >
                            {{ t("createdBy") }}
                        </label>
                        <p class="text-base text-gray-900 dark:text-white">
                            {{ property.creator_name || t("unknown") }}
                        </p>
                    </div>

                    <!-- Created At -->
                    <div>
                        <label
                            class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-400"
                        >
                            {{ t("createdAt") }}
                        </label>
                        <p class="text-base text-gray-900 dark:text-white">
                            {{ formatDate(property.created_at) }}
                        </p>
                    </div>

                    <!-- Updated By -->
                    <div v-if="property.updater_name">
                        <label
                            class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-400"
                        >
                            {{ t("updatedBy") }}
                        </label>
                        <p class="text-base text-gray-900 dark:text-white">
                            {{ property.updater_name }}
                        </p>
                    </div>

                    <!-- Updated At -->
                    <div v-if="property.updated_at">
                        <label
                            class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-400"
                        >
                            {{ t("updatedAt") }}
                        </label>
                        <p class="text-base text-gray-900 dark:text-white">
                            {{ formatDate(property.updated_at) }}
                        </p>
                    </div>

                    <!-- Published At -->
                    <div v-if="property.published_at">
                        <label
                            class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-400"
                        >
                            {{ t("publishedAt") }}
                        </label>
                        <p class="text-base text-gray-900 dark:text-white">
                            {{ formatDate(property.published_at) }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="flex gap-4">
                <button
                    @click="confirmDelete"
                    class="inline-flex items-center gap-2 rounded-lg border border-error-300 bg-white px-6 py-3 text-sm font-medium text-error-700 shadow-theme-xs transition hover:bg-error-50 dark:border-error-800 dark:bg-gray-900 dark:text-error-400 dark:hover:bg-error-900/20"
                >
                    <svg
                        class="h-4 w-4"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
                        />
                    </svg>
                    {{ t("deleteProperty") }}
                </button>
            </div>
        </div>
    </admin-layout>
</template>

<script setup lang="ts">
import { ref } from "vue";
import { Link, router } from "@inertiajs/vue3";
import { route } from "@/route";
import AdminLayout from "@/components/layout/AdminLayout.vue";
import { useI18n } from "vue-i18n";

interface Property {
    id: number;
    title: string;
    description: string | null;
    reference_number: string;
    office_name: string;
    office_phone: string | null;
    office_whatsapp_number: string | null;
    property_type_name: string;
    offer_type_name: string;
    price: number;
    price_negotiable: boolean;
    governorate_name: string;
    district_name: string | null;
    neighborhood_name: string | null;
    address: string | null;
    latitude: number | null;
    longitude: number | null;
    status: string;
    views_count: number;
    published_at: string | null;
    images: Array<{
        id: number;
        image_path: string;
        is_primary: boolean;
        order: number;
    }>;
    creator_name: string | null;
    updater_name: string | null;
    created_at: string;
    updated_at: string | null;
}

interface Props {
    property: Property;
}

const props = defineProps<Props>();

const { t } = useI18n({
    useScope: "local",
    messages: {
        ar: {
            propertyDetails: "تفاصيل العقار",
            backToList: "العودة للقائمة",
            images: "الصور",
            propertyImages: "صور العقار",
            totalImages: "إجمالي الصور",
            noImages: "لا توجد صور لهذا العقار",
            primary: "رئيسية",
            basicInformation: "المعلومات الأساسية",
            title: "العنوان",
            referenceNumber: "رقم الإعلان",
            office: "المكتب",
            propertyType: "نوع العقار",
            offerType: "نوع العرض",
            price: "السعر",
            yer: "ريال",
            negotiable: "قابل للتفاوض",
            status: "الحالة",
            views: "المشاهدات",
            description: "الوصف",
            noDescription: "لا يوجد وصف",
            locationInformation: "معلومات الموقع",
            governorate: "المحافظة",
            district: "المديرية",
            area: "الحي",
            address: "العنوان",
            coordinates: "الإحداثيات",
            contactInformation: "معلومات الاتصال",
            contactName: "اسم جهة الاتصال",
            contactPhone: "رقم الهاتف",
            contactWhatsApp: "رقم الواتساب",
            notProvided: "غير متوفر",
            auditInformation: "معلومات التتبع",
            createdBy: "أنشئ بواسطة",
            createdAt: "تاريخ الإنشاء",
            updatedBy: "حدث بواسطة",
            updatedAt: "تاريخ التحديث",
            publishedAt: "تاريخ النشر",
            unknown: "غير معروف",
            deleteProperty: "حذف العقار",
            available: "متاح",
            reserved: "محجوز",
            sold: "مباع",
            rented: "مؤجر",
            confirmDeleteMessage: "هل أنت متأكد من حذف هذا العقار؟",
            statusUpdated: "تم تحديث حالة العقار بنجاح",
        },
        en: {
            propertyDetails: "Property Details",
            backToList: "Back to List",
            images: "Images",
            propertyImages: "Property Images",
            totalImages: "Total Images",
            noImages: "No images for this property",
            primary: "Primary",
            basicInformation: "Basic Information",
            title: "Title",
            referenceNumber: "Reference Number",
            office: "Office",
            propertyType: "Property Type",
            offerType: "Offer Type",
            price: "Price",
            yer: "YER",
            negotiable: "Negotiable",
            status: "Status",
            views: "Views",
            description: "Description",
            noDescription: "No description",
            locationInformation: "Location Information",
            governorate: "Governorate",
            district: "District",
            area: "Area",
            address: "Address",
            coordinates: "Coordinates",
            contactInformation: "Contact Information",
            contactName: "Contact Name",
            contactPhone: "Contact Phone",
            contactWhatsApp: "WhatsApp Number",
            notProvided: "Not provided",
            auditInformation: "Audit Information",
            createdBy: "Created By",
            createdAt: "Created At",
            updatedBy: "Updated By",
            updatedAt: "Updated At",
            publishedAt: "Published At",
            unknown: "Unknown",
            deleteProperty: "Delete Property",
            available: "Available",
            reserved: "Reserved",
            sold: "Sold",
            rented: "Rented",
            confirmDeleteMessage:
                "Are you sure you want to delete this property?",
            statusUpdated: "Property status updated successfully",
        },
    },
});

const statusForm = ref({
    status: props.property.status,
});

const updateStatus = () => {
    router.patch(
        route("admin.properties.updateStatus", props.property.id),
        { status: statusForm.value.status },
        {
            preserveScroll: true,
            onSuccess: () => {
                // Success message handled by backend
            },
        },
    );
};

const confirmDelete = () => {
    if (confirm(t("confirmDeleteMessage"))) {
        router.delete(route("admin.properties.destroy", props.property.id));
    }
};

const formatCurrency = (value: number): string => {
    return new Intl.NumberFormat("en-US", {
        style: "decimal",
        minimumFractionDigits: 0,
    }).format(value);
};

const formatDate = (date: string): string => {
    return new Date(date).toLocaleDateString("en-US", {
        year: "numeric",
        month: "long",
        day: "numeric",
        hour: "2-digit",
        minute: "2-digit",
    });
};

const getStatusClass = (status: string): string => {
    const classes: Record<string, string> = {
        available:
            "bg-success-100 text-success-700 dark:bg-success-900/20 dark:text-success-400",
        reserved:
            "bg-warning-100 text-warning-700 dark:bg-warning-900/20 dark:text-warning-400",
        sold: "bg-error-100 text-error-700 dark:bg-error-900/20 dark:text-error-400",
        rented: "bg-info-100 text-info-700 dark:bg-info-900/20 dark:text-info-400",
    };
    return classes[status] || "";
};

const getStatusLabel = (status: string): string => {
    const labels: Record<string, string> = {
        available: t("available"),
        reserved: t("reserved"),
        sold: t("sold"),
        rented: t("rented"),
    };
    return labels[status] || status;
};

const handleImageError = (event: Event) => {
    const img = event.target as HTMLImageElement;
    img.style.display = "none";
    const parent = img.parentElement;
    if (parent) {
        parent.innerHTML =
            '<div class="flex h-full w-full items-center justify-center bg-gray-100 dark:bg-gray-800"><span class="text-4xl">🏠</span></div>';
    }
};
</script>
