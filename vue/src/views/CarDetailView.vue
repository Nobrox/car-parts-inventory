<script setup lang="ts">
import { ref, onMounted, computed } from 'vue';
import { useRouter, useRoute } from 'vue-router';
import { carService } from '../services/carService';
import { partService } from '../services/partService';
import type { Car, Part } from '../types';
import DataTable from '../components/DataTable.vue';
import type { Column, Action } from '../components/DataTable.vue';

const props = defineProps<{
  id: string;
}>();

const router = useRouter();
const route = useRoute();

const car = ref<Car | null>(null);
const loading = ref(false);
const error = ref<string | null>(null);
const deletingPart = ref<number | null>(null);
const partsLoading = ref(false);

const partsColumns = computed<Column[]>(() => [
  {
    key: 'name',
    label: 'Názov',
  },
  {
    key: 'serialnumber',
    label: 'Sériové číslo',
  },
  {
    key: 'created_at',
    label: 'Dátum pridania',
    formatter: (value) => value ? new Date(value).toLocaleDateString('sk-SK') : '-',
  },
]);

const partsActions = computed<Action[]>(() => [
  {
    icon: 'pencil',
    label: 'Upraviť diel',
    class: 'btn-warning',
    to: (part: Part) => `/parts/${part.id}/edit`,
  },
  {
    icon: 'trash',
    label: 'Vymazať diel',
    class: 'btn-danger',
    handler: deletePart,
    disabled: (part: Part) => deletingPart.value === part.id,
  },
]);

const loadCar = async () => {
  loading.value = true;
  error.value = null;
  
  try {
    const data = await carService.getById(parseInt(props.id));
    car.value = data;
  } catch (err: any) {
    error.value = err.response?.data?.message || 'Chyba pri načítaní auta.';
  } finally {
    loading.value = false;
  }
};

const deletePart = async (part: Part) => {
  if (!confirm(`Naozaj chcete vymazať diel "${part.name}"?`)) {
    return;
  }
  
  deletingPart.value = part.id!;
  
  try {
    await partService.delete(part.id!);
    await loadCar();
  } catch (err: any) {
    error.value = err.response?.data?.message || 'Chyba pri mazaní dielu.';
  } finally {
    deletingPart.value = null;
  }
};

onMounted(() => {
  loadCar();
});
</script>

<template>
  <div>
    <div v-if="loading" class="text-center py-5">
      <div class="spinner-border" role="status">
        <span class="visually-hidden">Načítava sa...</span>
      </div>
    </div>

    <div v-else-if="error" class="alert alert-danger" role="alert">
      {{ error }}
      <div class="mt-3">
        <router-link to="/cars" class="btn btn-secondary">
          Späť na zoznam
        </router-link>
      </div>
    </div>

    <div v-else-if="car">
      <div class="d-flex justify-content-between align-items-start mb-4">
        <div>
          <h1>{{ car.name }}</h1>
          <p class="text-muted mb-0">Detail auta</p>
        </div>
        <div>
          <router-link
            :to="`/cars/${car.id}/edit`"
            class="btn btn-warning me-2"
          >
            <i class="bi bi-pencil"></i> Upraviť
          </router-link>
          <router-link to="/cars" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Späť
          </router-link>
        </div>
      </div>

      <div class="card mb-4">
        <div class="card-body">
          <h5 class="card-title">Informácie o aute</h5>
          <div class="row">
            <div class="col-md-6">
              <p class="mb-2">
                <strong>Názov:</strong> {{ car.name }}
              </p>
              <p class="mb-2">
                <strong>Registrované:</strong>
                <span
                  class="badge"
                  :class="car.is_registered ? 'bg-success' : 'bg-secondary'"
                >
                  {{ car.is_registered ? 'Áno' : 'Nie' }}
                </span>
              </p>
            </div>
            <div class="col-md-6">
              <p class="mb-2">
                <strong>EČV:</strong> 
                {{ car.registration_number || '-' }}
              </p>
              <p class="mb-2">
                <strong>Počet dielov:</strong> 
                {{ car.parts?.length || 0 }}
              </p>
            </div>
          </div>
        </div>
      </div>

      <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h5 class="mb-0">Diely auta</h5>
          <router-link
            :to="`/parts/new?car_id=${car.id}`"
            class="btn btn-sm btn-primary"
          >
            <i class="bi bi-plus-circle"></i> Pridať diel
          </router-link>
        </div>
        <div class="card-body p-0">
          <DataTable
            :columns="partsColumns"
            :data="car.parts || []"
            :actions="partsActions"
            :loading="partsLoading"
            empty-message="Toto auto zatiaľ nemá žiadne diely."
          />
        </div>
      </div>
    </div>
  </div>
</template>
