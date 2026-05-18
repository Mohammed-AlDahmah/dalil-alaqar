<template>
    <AdminLayout>
        <PageBreadcrumb title="إعدادات الشات بوت (n8n)" />
        <ComponentCard
            title="إعدادات الاتصال بـ n8n"
            desc="إدارة إعدادات الربط بين التطبيق ومنصة n8n للشات بوت"
        >
            <!-- Connection Status -->
            <div
                class="flex items-center gap-3 p-4 rounded-lg border"
                :class="connectionStatusClass"
            >
                <span
                    class="flex h-3 w-3 rounded-full"
                    :class="connectionDotClass"
                ></span>
                <span class="text-sm font-medium">{{
                    connectionStatusText
                }}</span>
                <span
                    v-if="settings?.last_tested_at"
                    class="text-xs text-gray-500 dark:text-gray-400 mr-auto"
                >
                    آخر فحص: {{ formatDate(settings.last_tested_at) }}
                </span>
            </div>

            <form @submit.prevent="handleSubmit" class="space-y-6">
                <!-- WhatsApp Webhook URL -->
                <div>
                    <label
                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                    >
                        عنوان Webhook للواتساب
                    </label>
                    <input
                        v-model="form.whatsapp_webhook_url"
                        type="url"
                        dir="ltr"
                        placeholder="https://your-n8n-instance.com/webhook/whatsapp"
                        class="w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-gray-900 focus:border-brand-500 focus:ring-brand-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                    />
                    <p
                        v-if="form.errors.whatsapp_webhook_url"
                        class="mt-1 text-sm text-red-600"
                    >
                        {{ form.errors.whatsapp_webhook_url }}
                    </p>
                </div>

                <!-- In-App Webhook URL -->
                <div>
                    <label
                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                    >
                        عنوان Webhook للشات الداخلي
                    </label>
                    <input
                        v-model="form.in_app_webhook_url"
                        type="url"
                        dir="ltr"
                        placeholder="https://your-n8n-instance.com/webhook/in-app"
                        class="w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-gray-900 focus:border-brand-500 focus:ring-brand-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                    />
                    <p
                        v-if="form.errors.in_app_webhook_url"
                        class="mt-1 text-sm text-red-600"
                    >
                        {{ form.errors.in_app_webhook_url }}
                    </p>
                </div>

                <!-- API Key -->
                <div>
                    <label
                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                    >
                        مفتاح API <span class="text-red-500">*</span>
                    </label>
                    <input
                        v-model="form.api_key"
                        type="password"
                        dir="ltr"
                        placeholder="أدخل مفتاح API (20 حرف على الأقل)"
                        class="w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-gray-900 focus:border-brand-500 focus:ring-brand-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                    />
                    <p
                        v-if="form.errors.api_key"
                        class="mt-1 text-sm text-red-600"
                    >
                        {{ form.errors.api_key }}
                    </p>
                </div>

                <!-- Is Enabled Toggle -->
                <div class="flex items-center gap-3">
                    <button
                        type="button"
                        role="switch"
                        :aria-checked="form.is_enabled"
                        @click="form.is_enabled = !form.is_enabled"
                        :class="[
                            'relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-brand-500 focus:ring-offset-2',
                            form.is_enabled
                                ? 'bg-brand-500'
                                : 'bg-gray-200 dark:bg-gray-600',
                        ]"
                    >
                        <span
                            :class="[
                                'pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out',
                                form.is_enabled
                                    ? 'ltr:translate-x-5 rtl:-translate-x-5'
                                    : 'translate-x-0',
                            ]"
                        ></span>
                    </button>
                    <label
                        class="text-sm font-medium text-gray-900 dark:text-gray-300"
                    >
                        {{ form.is_enabled ? "مفعّل" : "معطّل" }}
                    </label>
                </div>
                <p
                    v-if="form.errors.is_enabled"
                    class="mt-1 text-sm text-red-600"
                >
                    {{ form.errors.is_enabled }}
                </p>

                <!-- Action Buttons -->
                <div
                    class="flex items-center gap-3 pt-4 border-t border-gray-200 dark:border-gray-700"
                >
                    <!-- Save Button -->
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="inline-flex items-center justify-center gap-2 rounded-lg bg-brand-500 px-6 py-2.5 text-sm font-medium text-white hover:bg-brand-600 focus:outline-none focus:ring-4 focus:ring-brand-300 disabled:opacity-50 disabled:cursor-not-allowed"
                    >
                        <span v-if="form.processing">جاري الحفظ...</span>
                        <span v-else>حفظ الإعدادات</span>
                    </button>

                    <!-- Test Connection Button -->
                    <button
                        type="button"
                        :disabled="!canTestConnection || testingConnection"
                        @click="testConnection"
                        class="inline-flex items-center justify-center gap-2 rounded-lg border border-gray-300 bg-white px-6 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-4 focus:ring-gray-200 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700 disabled:opacity-50 disabled:cursor-not-allowed"
                    >
                        <svg
                            v-if="testingConnection"
                            class="animate-spin h-4 w-4"
                            xmlns="http://www.w3.org/2000/svg"
                            fill="none"
                            viewBox="0 0 24 24"
                        >
                            <circle
                                class="opacity-25"
                                cx="12"
                                cy="12"
                                r="10"
                                stroke="currentColor"
                                stroke-width="4"
                            ></circle>
                            <path
                                class="opacity-75"
                                fill="currentColor"
                                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
                            ></path>
                        </svg>
                        <span v-if="testingConnection">جاري الاختبار...</span>
                        <span v-else>اختبار الاتصال</span>
                    </button>
                </div>
            </form>

            <!-- Test Connection Result -->
            <div
                v-if="testResult"
                class="mt-4 p-4 rounded-lg border"
                :class="testResultClass"
            >
                <div class="flex items-center gap-2">
                    <svg
                        v-if="testResult.success"
                        class="h-5 w-5 text-green-500"
                        fill="currentColor"
                        viewBox="0 0 20 20"
                    >
                        <path
                            fill-rule="evenodd"
                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                            clip-rule="evenodd"
                        />
                    </svg>
                    <svg
                        v-else
                        class="h-5 w-5 text-red-500"
                        fill="currentColor"
                        viewBox="0 0 20 20"
                    >
                        <path
                            fill-rule="evenodd"
                            d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                            clip-rule="evenodd"
                        />
                    </svg>
                    <span class="text-sm font-medium">
                        {{ testResult.message }}
                    </span>
                    <span
                        v-if="testResult.success && testResult.response_time"
                        class="text-xs text-gray-500 dark:text-gray-400"
                    >
                        ({{ testResult.response_time }} مللي ثانية)
                    </span>
                </div>
            </div>
        </ComponentCard>
    </AdminLayout>
</template>

<script setup>
import { ref, computed } from "vue";
import { useForm, usePage } from "@inertiajs/vue3";
import PageBreadcrumb from "@/components/common/PageBreadcrumb.vue";
import AdminLayout from "@/components/layout/AdminLayout.vue";
import ComponentCard from "@/components/common/ComponentCard.vue";
import { route } from "@/route";
import axios from "axios";

const page = usePage();

const props = defineProps({
    settings: {
        type: Object,
        default: null,
    },
});

const form = useForm({
    whatsapp_webhook_url: props.settings?.whatsapp_webhook_url || "",
    in_app_webhook_url: props.settings?.in_app_webhook_url || "",
    api_key: "",
    is_enabled: props.settings?.is_enabled ?? false,
});

const testingConnection = ref(false);
const testResult = ref(null);

const canTestConnection = computed(() => {
    // Disable test connection when settings not saved (no settings exist yet)
    return props.settings !== null;
});

const connectionStatusText = computed(() => {
    if (!props.settings) return "غير مُهيّأ";
    if (props.settings.last_test_status === "success") return "متصل";
    if (props.settings.last_test_status === "failed") return "غير متصل";
    return "غير مُهيّأ";
});

const connectionStatusClass = computed(() => {
    if (!props.settings)
        return "border-gray-200 bg-gray-50 dark:border-gray-700 dark:bg-gray-800";
    if (props.settings.last_test_status === "success")
        return "border-green-200 bg-green-50 dark:border-green-800 dark:bg-green-900/20";
    if (props.settings.last_test_status === "failed")
        return "border-red-200 bg-red-50 dark:border-red-800 dark:bg-red-900/20";
    return "border-gray-200 bg-gray-50 dark:border-gray-700 dark:bg-gray-800";
});

const connectionDotClass = computed(() => {
    if (!props.settings) return "bg-gray-400";
    if (props.settings.last_test_status === "success") return "bg-green-500";
    if (props.settings.last_test_status === "failed") return "bg-red-500";
    return "bg-gray-400";
});

const testResultClass = computed(() => {
    if (!testResult.value) return "";
    return testResult.value.success
        ? "border-green-200 bg-green-50 dark:border-green-800 dark:bg-green-900/20"
        : "border-red-200 bg-red-50 dark:border-red-800 dark:bg-red-900/20";
});

const handleSubmit = () => {
    form.post(route("admin.n8n-settings.store"), {
        preserveScroll: true,
    });
};

const testConnection = async () => {
    testingConnection.value = true;
    testResult.value = null;

    const webhookUrl = form.whatsapp_webhook_url || form.in_app_webhook_url;

    try {
        const response = await axios.post(
            route("admin.n8n-settings.test-connection"),
            {
                webhook_url: webhookUrl,
            },
        );
        testResult.value = response.data;
    } catch (error) {
        if (error.response?.data) {
            testResult.value = {
                success: false,
                message: error.response.data.message || "فشل اختبار الاتصال",
            };
        } else {
            testResult.value = {
                success: false,
                message: "فشل الاتصال بالخادم",
            };
        }
    } finally {
        testingConnection.value = false;
    }
};

const formatDate = (dateString) => {
    if (!dateString) return "";
    const date = new Date(dateString);
    return date.toLocaleString("ar-SA");
};
</script>
