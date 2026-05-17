<template>
    <AdminLayout>
        <PageBreadcrumb :title="t('advertisements.advertisements')" />
        <ComponentCard>
            <ShowAdvertisements
                :advertisements="advertisements"
                :filters="filters"
            />
        </ComponentCard>
    </AdminLayout>
</template>

<script setup>
import PageBreadcrumb from "@/components/common/PageBreadcrumb.vue";
import AdminLayout from "@/components/layout/AdminLayout.vue";
import ComponentCard from "@/components/common/ComponentCard.vue";
import ShowAdvertisements from "@/components/admin/advertisement/ShowAdvertisements.vue";
import { useI18n } from "vue-i18n";

const { t } = useI18n();

defineProps({
    advertisements: Object,
    filters: Object,
});
</script>
