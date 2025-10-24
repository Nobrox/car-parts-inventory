<script setup lang="ts">
import { ref, onMounted, computed, watch } from 'vue';
import { useRouter, RouterLink } from 'vue-router';
import { partService } from '../services/partService';
import { carService } from '../services/carService';
import type { Part, Car } from '../types';
import { debounce } from '../utils/debounce';
import DataTable from '../components/DataTable.vue';
import type { Column, Action } from '../components/DataTable.vue';
import CarLink from '../components/CarLink.vue';

const router = useRouter();

const parts = ref<Part[]>([]);
const cars = ref<Car[]>([]);
const loading = ref(false);
const error = ref<string | null>(null);
const currentPage = ref(1);
const totalPages = ref(1);
const total = ref(0);
const perPage = ref(15);

const searchQuery = ref('');
const filterCarId = ref<number | null>(null);

const hasFilters = computed(() => {
  return searchQuery.value !== '' || filterCarId.value !== null;
});

const columns = computed<Column[]>(() => [
  {
    key: 'name',
    label: 'Názov',
  },
  {
    key: 'serialnumber',
    label: 'Sériové číslo',
  },
  {
    key: 'car',
    label: 'Auto',
    component: CarLink,
    componentProps: (row) => ({
      car: row.car,
    }),
  },
  {
    key: 'created_at',
    label: 'Dátum pridania',
    formatter: (value) => value ? new Date(value).toLocaleDateString('sk-SK') : '-',
  },
]);

const actions = computed<Action[]>(() => [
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
  },
]);

const paginationInfo = computed(() => ({
  currentPage: currentPage.value,
  totalPages: totalPages.value,
  total: total.value,
  perPage: perPage.value,
}));

const loadParts = async () => {
  loading.value = true;
  error.value = null;
  
  try {
    const params: any = {
      page: currentPage.value,
      per_page: perPage.value,
    };
    
    if (searchQuery.value) {
      params.search = searchQuery.value;
    }
    
    if (filterCarId.value) {
      params.car_id = filterCarId.value;
    }
    
    const response = await partService.getAll(params);
    parts.value = response.data;
    currentPage.value = response.current_page;
    totalPages.value = response.last_page;
    total.value = response.total;
  } catch (err: any) {
    error.value = err.response?.data?.message || 'Chyba pri načítaní dielov.';
  } finally {
    loading.value = false;
  }
};

const loadCars = async () => {
  try {
    const response = await carService.getAll({ per_page: 100 });
    cars.value = response.data;
  } catch (err: any) {
    console.error('Failed to load cars for filter:', err);
  }
};

const deletePart = async (part: Part) => {
  if (!confirm(`Naozaj chcete vymazať diel "${part.name}"?`)) {
    return;
  }
  
  try {
    await partService.delete(part.id!);
    await loadParts();
  } catch (err: any) {
    error.value = err.response?.data?.message || 'Chyba pri mazaní dielu.';
  }
};

const clearFilters = () => {
  searchQuery.value = '';
  filterCarId.value = null;
};

const changePage = (page: number) => {
  currentPage.value = page;
  loadParts();
};

const debouncedSearch = debounce(() => {
  currentPage.value = 1;
  loadParts();
}, 500);

watch(searchQuery, debouncedSearch);
watch(filterCarId, () => {
  currentPage.value = 1;
  loadParts();
});

onMounted(() => {
  loadParts();
  loadCars();
});
</script>

<template>
  <div>
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h1>Zoznam dielov</h1>
      <router-link to="/parts/new" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Pridať diel
      </router-link>
    </div>

    <div class="card mb-4">
      <div class="card-body">
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label">Vyhľadávanie</label>
            <input
              v-model="searchQuery"
              type="text"
              class="form-control"
              placeholder="Hľadať podľa názvu alebo sériového čísla..."
            />
          </div>
          <div class="col-md-4">
            <label class="form-label">Auto</label>
            <select v-model="filterCarId" class="form-select">
              <option :value="null">Všetky autá</option>
              <option v-for="car in cars" :key="car.id" :value="car.id">
                {{ car.name }}
              </option>
            </select>
          </div>
          <div class="col-md-2 d-flex align-items-end">
            <button
              v-if="hasFilters"
              @click="clearFilters"
              class="btn btn-secondary w-100"
            >
              Vyčistiť
            </button>
          </div>
        </div>
      </div>
    </div>

    <div v-if="error" class="alert alert-danger alert-dismissible" role="alert">
      {{ error }}
      <button
        type="button"
        class="btn-close"
        @click="error = null"
        aria-label="Close"
      ></button>
    </div>

    <DataTable
      :columns="columns"
      :data="parts"
      :actions="actions"
      :loading="loading"
      :pagination="paginationInfo"
      empty-message="Žiadne diely neboli nájdené."
      @page-change="changePage"
    />
  </div>
</template>
