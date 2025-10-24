<script setup lang="ts">
import { ref, onMounted, computed, watch } from 'vue';
import { useRouter } from 'vue-router';
import { carService } from '../services/carService';
import type { Car } from '../types';
import { debounce } from '../utils/debounce';
import DataTable from '../components/DataTable.vue';
import type { Column, Action } from '../components/DataTable.vue';
import StatusBadge from '../components/StatusBadge.vue';

const router = useRouter();

const cars = ref<Car[]>([]);
const loading = ref(false);
const error = ref<string | null>(null);
const currentPage = ref(1);
const totalPages = ref(1);
const total = ref(0);
const perPage = ref(15);

const searchQuery = ref('');
const filterRegistered = ref<boolean | null>(null);

const hasFilters = computed(() => {
  return searchQuery.value !== '' || filterRegistered.value !== null;
});

const columns = computed<Column[]>(() => [
  {
    key: 'name',
    label: 'Názov',
  },
  {
    key: 'registration_number',
    label: 'EČV',
    formatter: (value) => value || '-',
  },
  {
    key: 'is_registered',
    label: 'Registrované',
    component: StatusBadge,
    componentProps: (row) => ({
      value: row.is_registered,
    }),
  },
  {
    key: 'parts_count',
    label: 'Počet dielov',
    formatter: (value) => value || 0,
  },
]);

const actions = computed<Action[]>(() => [
  {
    icon: 'eye',
    label: 'Zobraziť detail',
    class: 'btn-info',
    to: (car: Car) => `/cars/${car.id}`,
  },
  {
    icon: 'pencil',
    label: 'Upraviť auto',
    class: 'btn-warning',
    to: (car: Car) => `/cars/${car.id}/edit`,
  },
  {
    icon: 'trash',
    label: 'Vymazať auto',
    class: 'btn-danger',
    handler: deleteCar,
    disabled: (car: Car) => car.parts_count !== undefined && car.parts_count > 0,
    tooltip: (car: Car) => car.parts_count && car.parts_count > 0 
      ? 'Auto má diely, najprv ich odstráňte' 
      : 'Vymazať auto',
  },
]);

const paginationInfo = computed(() => ({
  currentPage: currentPage.value,
  totalPages: totalPages.value,
  total: total.value,
  perPage: perPage.value,
}));

const loadCars = async () => {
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
    
    if (filterRegistered.value !== null) {
      params.is_registered = filterRegistered.value;
    }
    
    const response = await carService.getAll(params);
    cars.value = response.data;
    currentPage.value = response.current_page;
    totalPages.value = response.last_page;
    total.value = response.total;
  } catch (err: any) {
    error.value = err.response?.data?.message || 'Chyba pri načítaní áut.';
  } finally {
    loading.value = false;
  }
};

const deleteCar = async (car: Car) => {
  if (!confirm(`Naozaj chcete vymazať auto "${car.name}"?`)) {
    return;
  }
  
  try {
    await carService.delete(car.id!);
    await loadCars();
  } catch (err: any) {
    error.value = err.response?.data?.message || 'Chyba pri mazaní auta.';
  }
};

const clearFilters = () => {
  searchQuery.value = '';
  filterRegistered.value = null;
};

const changePage = (page: number) => {
  currentPage.value = page;
  loadCars();
};

const debouncedSearch = debounce(() => {
  currentPage.value = 1;
  loadCars();
}, 500);

watch(searchQuery, debouncedSearch);
watch(filterRegistered, () => {
  currentPage.value = 1;
  loadCars();
});

onMounted(() => {
  loadCars();
});
</script>

<template>
  <div>
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h1>Zoznam áut</h1>
      <router-link to="/cars/new" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Pridať auto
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
              placeholder="Hľadať podľa názvu alebo EČV..."
            />
          </div>
          <div class="col-md-4">
            <label class="form-label">Registrácia</label>
            <select v-model="filterRegistered" class="form-select">
              <option :value="null">Všetky</option>
              <option :value="true">Registrované</option>
              <option :value="false">Neregistrované</option>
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
      :data="cars"
      :actions="actions"
      :loading="loading"
      :pagination="paginationInfo"
      empty-message="Žiadne autá neboli nájdené."
      @page-change="changePage"
    />
  </div>
</template>
