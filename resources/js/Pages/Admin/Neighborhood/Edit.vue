<template>
    <AdminLayout>
        <PageBreadcrumb :pageTitle="currentPageTitle" />
        <EditNeighborhood :neighborhood="neighborhood" :districts="districts" />
    </AdminLayout>
</template>

<script setup>
import AdminLayout from "@/components/layout/AdminLayout.vue";
import PageBreadcrumb from "@/components/common/PageBreadcrumb.vue";
import EditNeighborhood from "@/components/admin/neighborhood/EditNeighborhood.vue";

import { computed } from "vue";
import { useI18n } from "vue-i18n";
import { usePage } from "@inertiajs/vue3";

const { t } = useI18n();
const currentPageTitle = computed(() => t("areas.editArea"));

const neighborhood = computed(() => usePage().props.neighborhood);
const districts = computed(() => usePage().props.districts);
</script>
