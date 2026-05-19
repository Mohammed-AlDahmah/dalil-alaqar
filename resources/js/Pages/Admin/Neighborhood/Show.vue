<template>
    <AdminLayout>
        <PageBreadcrumb :pageTitle="currentPageTitle" />
        <ShowNeighborhood :neighborhood="neighborhood" />
    </AdminLayout>
</template>

<script setup>
import AdminLayout from "@/components/layout/AdminLayout.vue";
import PageBreadcrumb from "@/components/common/PageBreadcrumb.vue";
import ShowNeighborhood from "@/components/admin/neighborhood/ShowNeighborhood.vue";

import { computed } from "vue";
import { useI18n } from "vue-i18n";
import { usePage } from "@inertiajs/vue3";

const { t } = useI18n();
const currentPageTitle = computed(() => t("areas.showArea"));

const neighborhood = computed(() => usePage().props.neighborhood);
</script>
