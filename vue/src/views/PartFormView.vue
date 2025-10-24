<script setup lang="ts">
import { ref, onMounted, computed } from 'vue';
import { useRouter, useRoute } from 'vue-router';
import { partService } from '../services/partService';
import { carService } from '../services/carService';
import type { Part, Car, ValidationErrors } from '../types';

const props = defineProps<{
  id?: string;
}>();

const router = useRouter();
const route = useRoute();

const part = ref<Partial<Part>>({
  name: '',
  serialnumber: '',
  car_id: undefined,
});
const cars = ref<Car[]>([]);
const loading = ref(false);
const saving = ref(false);
const error = ref<string | null>(null);
const validationErrors = ref<ValidationErrors>({});

const isEditMode = computed(() => !!props.id);
const pageTitle = computed(() => 
  isEditMode.value ? 'Upraviť diel' : 'Nový diel'
);

const loadPart = async () => {
  if (!props.id) return;
  
  loading.value = true;
  error.value = null;
  
  try {
    const data = await partService.getById(parseInt(props.id));
    part.value = data;
  } catch (err: any) {
    error.value = err.response?.data?.message || 'Chyba pri načítaní dielu.';
  } finally {
    loading.value = false;
  }
};

const loadCars = async () => {
  try {
    const response = await carService.getAll({ per_page: 100 });
    cars.value = response.data;

    const carIdParam = route.query.car_id;
    if (carIdParam && !isEditMode.value) {
      part.value.car_id = parseInt(carIdParam as string);
    }
  } catch (err: any) {
    error.value = 'Chyba pri načítaní zoznamu áut.';
  }
};

const handleSubmit = async () => {
  saving.value = true;
  error.value = null;
  validationErrors.value = {};
  
  try {
    if (isEditMode.value) {
      await partService.update(parseInt(props.id!), part.value);
    } else {
      await partService.create(part.value as Omit<Part, 'id'>);
    }

    if (route.query.car_id) {
      router.push(`/cars/${route.query.car_id}`);
    } else {
      router.push('/parts');
    }
  } catch (err: any) {
    if (err.response?.status === 422) {
      validationErrors.value = err.response.data.errors || {};
    } else {
      error.value = err.response?.data?.message || 'Chyba pri ukladaní dielu.';
    }
  } finally {
    saving.value = false;
  }
};

const getValidationError = (field: string): string | null => {
  return validationErrors.value[field]?.[0] || null;
};

const clearValidationError = (field: string) => {
  if (validationErrors.value[field]) {
    delete validationErrors.value[field];
  }
};

onMounted(async () => {
  await loadCars();
  if (isEditMode.value) {
    await loadPart();
  }
});
</script>

<template>
  <div class="row justify-content-center">
    <div class="col-md-8">
      <div class="card">
        <div class="card-header">
          <h2 class="h4 mb-0">{{ pageTitle }}</h2>
        </div>
        <div class="card-body">
          <div v-if="loading" class="text-center py-5">
            <div class="spinner-border" role="status">
              <span class="visually-hidden">Načítava sa...</span>
            </div>
          </div>

          <form v-else @submit.prevent="handleSubmit">
            <div v-if="error" class="alert alert-danger alert-dismissible mb-4" role="alert">
              {{ error }}
              <button
                type="button"
                class="btn-close"
                @click="error = null"
                aria-label="Close"
              ></button>
            </div>

            <div class="mb-3">
              <label for="name" class="form-label">Názov dielu *</label>
              <input
                v-model="part.name"
                @input="clearValidationError('name')"
                type="text"
                class="form-control"
                :class="{ 'is-invalid': getValidationError('name') }"
                id="name"
                required
              />
              <div v-if="getValidationError('name')" class="invalid-feedback">
                {{ getValidationError('name') }}
              </div>
            </div>

            <div class="mb-3">
              <label for="serialnumber" class="form-label">Sériové číslo *</label>
              <input
                v-model="part.serialnumber"
                @input="clearValidationError('serialnumber')"
                type="text"
                class="form-control"
                :class="{ 'is-invalid': getValidationError('serialnumber') }"
                id="serialnumber"
                required
              />
              <div v-if="getValidationError('serialnumber')" class="invalid-feedback">
                {{ getValidationError('serialnumber') }}
              </div>
              <div class="form-text">
                Sériové číslo musí byť jedinečné
              </div>
            </div>

            <div class="mb-4">
              <label for="car_id" class="form-label">Auto *</label>
              <select
                v-model="part.car_id"
                @change="clearValidationError('car_id')"
                class="form-select"
                :class="{ 'is-invalid': getValidationError('car_id') }"
                id="car_id"
                required
              >
                <option :value="undefined" disabled>Vyberte auto</option>
                <option v-for="car in cars" :key="car.id" :value="car.id">
                  {{ car.name }} 
                  <span v-if="car.registration_number">
                    ({{ car.registration_number }})
                  </span>
                </option>
              </select>
              <div v-if="getValidationError('car_id')" class="invalid-feedback">
                {{ getValidationError('car_id') }}
              </div>
            </div>

            <div class="d-flex justify-content-between">
              <button
                type="button"
                @click="router.back()"
                class="btn btn-secondary"
              >
                Zrušiť
              </button>
              <button
                type="submit"
                class="btn btn-primary"
                :disabled="saving"
              >
                <span v-if="saving">
                  <span class="spinner-border spinner-border-sm me-2" role="status"></span>
                  Ukladá sa...
                </span>
                <span v-else>
                  {{ isEditMode ? 'Uložiť zmeny' : 'Vytvoriť diel' }}
                </span>
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</template>
