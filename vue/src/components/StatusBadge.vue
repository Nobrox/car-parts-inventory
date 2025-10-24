<script setup lang="ts">
const props = defineProps<{
  value: boolean;
  trueLabel?: string;
  falseLabel?: string;
  trueClass?: string;
  falseClass?: string;
}>();
</script>

<template>
  <span
    class="badge"
    :class="value ? (trueClass || 'bg-success') : (falseClass || 'bg-secondary')"
  >
    {{ value ? (trueLabel || 'Áno') : (falseLabel || 'Nie') }}
  </span>
</template>
