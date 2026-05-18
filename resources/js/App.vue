<template>
    <ThemeProvider>
        <SidebarProvider>
            <slot />
        </SidebarProvider>
        <ChatWidget />
    </ThemeProvider>
</template>

<script setup lang="ts">
import ThemeProvider from "./components/layout/ThemeProvider.vue";
import SidebarProvider from "./components/layout/SidebarProvider.vue";
import ChatWidget from "./components/ChatWidget.vue";
</script>
