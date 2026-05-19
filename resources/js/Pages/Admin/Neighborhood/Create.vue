<template>
    <AdminLayout>
        <PageBreadcrumb :pageTitle="currentPageTitle" />
        <CreateNeighborhood :districts="districts" />
    </AdminLayout>
</template>

<script setup>
import AdminLayout from "@/components/layout/AdminLayout.vue";
import PageBreadcrumb from "@/components/common/PageBreadcrumb.vue";
import CreateNeighborhood from "@/components/admin/neighborhood/CreateNeighborhood.vue";

import { computed } from "vue";
import { useI18n } from "vue-i18n";
import { usePage } from "@inertiajs/vue3";

const { t } = useI18n();
const currentPageTitle = computed(() => t("areas.addArea"));

const districts = computed(() => usePage().props.districts);
</script>
