<script setup lang="ts">
import { RouterLink } from 'vue-router';
import type { Car } from '../types';

const props = defineProps<{
  car?: Car;
}>();
</script>

<template>
  <RouterLink
    v-if="car"
    :to="`/cars/${car.id}`"
    class="text-decoration-none"
  >
    {{ car.name }}
  </RouterLink>
  <span v-else>-</span>
</template>
