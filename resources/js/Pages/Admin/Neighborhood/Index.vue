<template>
    <AdminLayout>
        <PageBreadcrumb :pageTitle="currentPageTitle" />
        <div class="space-y-5 sm:space-y-6">
            <ComponentCard :title="currentPageTitle">
                <ShowNeighborhoods :neighborhoods="neighborhoods" />
            </ComponentCard>
        </div>
    </AdminLayout>
</template>

<script setup>
import AdminLayout from "@/components/layout/AdminLayout.vue";
import PageBreadcrumb from "@/components/common/PageBreadcrumb.vue";
import ComponentCard from "@/components/common/ComponentCard.vue";
import ShowNeighborhoods from "@/components/admin/neighborhood/ShowNeighborhoods.vue";
import { usePage } from "@inertiajs/vue3";
import { computed } from "vue";
import { useI18n } from "vue-i18n";

const { t } = useI18n();
const currentPageTitle = computed(() => t("menu.areas"));

const neighborhoods = computed(() => usePage().props.neighborhoods);
</script>
