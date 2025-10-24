<script setup lang="ts">
import { ref, onMounted, computed } from 'vue';
import { useRouter, useRoute } from 'vue-router';
import { carService } from '../services/carService';
import type { Car, ValidationErrors } from '../types';

const props = defineProps<{
  id?: string;
}>();

const router = useRouter();
const route = useRoute();

const car = ref<Partial<Car>>({
  name: '',
  registration_number: '',
  is_registered: false,
});
const loading = ref(false);
const saving = ref(false);
const error = ref<string | null>(null);
const validationErrors = ref<ValidationErrors>({});

const isEditMode = computed(() => !!props.id);
const pageTitle = computed(() => 
  isEditMode.value ? 'Upraviť auto' : 'Nové auto'
);

const loadCar = async () => {
  if (!props.id) return;
  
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

const handleSubmit = async () => {
  saving.value = true;
  error.value = null;
  validationErrors.value = {};
  
  try {
    if (isEditMode.value) {
      await carService.update(parseInt(props.id!), car.value);
    } else {
      await carService.create(car.value as Omit<Car, 'id'>);
    }
    
    router.push('/cars');
  } catch (err: any) {
    if (err.response?.status === 422) {
      validationErrors.value = err.response.data.errors || {};
    } else {
      error.value = err.response?.data?.message || 'Chyba pri ukladaní auta.';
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

onMounted(() => {
  if (isEditMode.value) {
    loadCar();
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
              <label for="name" class="form-label">Názov auta *</label>
              <input
                v-model="car.name"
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
              <div class="form-check">
                <input
                  v-model="car.is_registered"
                  @change="clearValidationError('is_registered')"
                  type="checkbox"
                  class="form-check-input"
                  id="is_registered"
                />
                <label class="form-check-label" for="is_registered">
                  Auto je registrované
                </label>
              </div>
              <div v-if="getValidationError('is_registered')" class="text-danger small mt-1">
                {{ getValidationError('is_registered') }}
              </div>
            </div>

            <div v-if="car.is_registered" class="mb-3">
              <label for="registration_number" class="form-label">
                Evidenčné číslo (EČV) *
              </label>
              <input
                v-model="car.registration_number"
                @input="clearValidationError('registration_number')"
                type="text"
                class="form-control"
                :class="{ 'is-invalid': getValidationError('registration_number') }"
                id="registration_number"
                placeholder="napr. BA123AB"
                :required="car.is_registered"
              />
              <div v-if="getValidationError('registration_number')" class="invalid-feedback">
                {{ getValidationError('registration_number') }}
              </div>
              <div class="form-text">
                Formát: písmená a čísla, môže obsahovať pomlčku
              </div>
            </div>

            <div class="d-flex justify-content-between">
              <router-link to="/cars" class="btn btn-secondary">
                Zrušiť
              </router-link>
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
                  {{ isEditMode ? 'Uložiť zmeny' : 'Vytvoriť auto' }}
                </span>
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</template>
