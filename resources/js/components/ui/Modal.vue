<template>
  <Teleport to="body">
    <div v-if="isOpen" class="fixed inset-0 flex items-center justify-center overflow-y-auto z-99999">
      <div
        v-if="fullScreenBackdrop"
        class="fixed inset-0 h-full w-full bg-gray-400/50 backdrop-blur-[32px]"
        aria-hidden="true"
        @click="$emit('close')"
      ></div>
      <slot name="body"></slot>
    </div>
  </Teleport>
</template>

<script setup lang="ts">
interface ModalProps {
  fullScreenBackdrop?: boolean
  isOpen?: boolean
}

defineProps<ModalProps>()
defineEmits(['close'])
</script>
