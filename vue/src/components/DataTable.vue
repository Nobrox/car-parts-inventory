<script setup lang="ts">
import { onMounted, onUpdated, onBeforeUnmount, nextTick, ref } from 'vue';
import { Tooltip } from 'bootstrap';

export interface Column {
  key: string;
  label: string;
  sortable?: boolean;
  formatter?: (value: any, row: any) => string;
  component?: any;
  componentProps?: (row: any) => any;
}

export interface Action {
  icon: string;
  label: string;
  class?: string;
  handler?: (row: any) => void;
  to?: (row: any) => string;
  disabled?: (row: any) => boolean;
  tooltip?: string | ((row: any) => string);
}

export interface PaginationInfo {
  currentPage: number;
  totalPages: number;
  total: number;
  perPage: number;
}

const props = defineProps<{
  columns: Column[];
  data: any[];
  actions?: Action[];
  loading?: boolean;
  pagination?: PaginationInfo;
  emptyMessage?: string;
  actionsLabel?: string;
}>();

const emit = defineEmits<{
  pageChange: [page: number];
}>();

const tooltipInstances = ref<Tooltip[]>([]);

const destroyTooltips = () => {
  tooltipInstances.value.forEach(tooltip => {
    tooltip.dispose();
  });
  tooltipInstances.value = [];
};

const initTooltips = () => {
  destroyTooltips();
  
  nextTick(() => {
    const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
    tooltipTriggerList.forEach(tooltipTriggerEl => {
      const tooltip = new Tooltip(tooltipTriggerEl);
      tooltipInstances.value.push(tooltip);
      
      tooltipTriggerEl.addEventListener('click', () => {
        tooltip.hide();
      });
    });
  });
};

const changePage = (page: number) => {
  emit('pageChange', page);
};

const getTooltip = (action: Action, row: any): string => {
  if (typeof action.tooltip === 'function') {
    return action.tooltip(row);
  }
  return action.tooltip || action.label;
};

const formatValue = (column: Column, row: any): string => {
  const value = row[column.key];
  if (column.formatter) {
    return column.formatter(value, row);
  }
  return value ?? '-';
};

onMounted(() => {
  initTooltips();
});

onUpdated(() => {
  initTooltips();
});

onBeforeUnmount(() => {
  destroyTooltips();
});
</script>

<template>
  <div>
    <div v-if="loading" class="text-center py-5">
      <div class="spinner-border" role="status">
        <span class="visually-hidden">Načítava sa...</span>
      </div>
    </div>

    <div v-else-if="data.length > 0" class="card">
      <div class="table-responsive">
        <table class="table table-hover mb-0">
          <thead>
            <tr>
              <th v-for="column in columns" :key="column.key">
                {{ column.label }}
              </th>
              <th v-if="actions && actions.length > 0" class="text-end">
                {{ actionsLabel || 'Akcie' }}
              </th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="(row, index) in data" :key="index">
              <td v-for="column in columns" :key="column.key">
                <component
                  v-if="column.component"
                  :is="column.component"
                  v-bind="column.componentProps ? column.componentProps(row) : {}"
                />
                <span v-else>{{ formatValue(column, row) }}</span>
              </td>
              <td v-if="actions && actions.length > 0" class="text-end">
                <template v-for="(action, actionIndex) in actions" :key="actionIndex">
                  <router-link
                    v-if="action.to"
                    :to="action.to(row)"
                    :class="`btn btn-sm ${action.class || 'btn-secondary'} ${actionIndex < actions.length - 1 ? 'me-1' : ''}`"
                    data-bs-toggle="tooltip"
                    data-bs-placement="top"
                    :title="getTooltip(action, row)"
                  >
                    <i :class="`bi bi-${action.icon}`"></i>
                  </router-link>
                  <button
                    v-else
                    @click="action.handler && action.handler(row)"
                    :class="`btn btn-sm ${action.class || 'btn-secondary'} ${actionIndex < actions.length - 1 ? 'me-1' : ''}`"
                    :disabled="action.disabled ? action.disabled(row) : false"
                    data-bs-toggle="tooltip"
                    data-bs-placement="top"
                    :title="getTooltip(action, row)"
                  >
                    <i :class="`bi bi-${action.icon}`"></i>
                  </button>
                </template>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <div v-if="pagination && pagination.totalPages > 1" class="card-footer">
        <nav aria-label="Stránkovanie">
          <ul class="pagination justify-content-center mb-0">
            <li class="page-item" :class="{ disabled: pagination.currentPage === 1 }">
              <a
                class="page-link"
                href="#"
                @click.prevent="changePage(pagination.currentPage - 1)"
              >
                Predchádzajúca
              </a>
            </li>
            <li
              v-for="page in pagination.totalPages"
              :key="page"
              class="page-item"
              :class="{ active: page === pagination.currentPage }"
            >
              <a class="page-link" href="#" @click.prevent="changePage(page)">
                {{ page }}
              </a>
            </li>
            <li
              class="page-item"
              :class="{ disabled: pagination.currentPage === pagination.totalPages }"
            >
              <a
                class="page-link"
                href="#"
                @click.prevent="changePage(pagination.currentPage + 1)"
              >
                Ďalšia
              </a>
            </li>
          </ul>
        </nav>
      </div>
    </div>

    <div v-else class="alert alert-info">
      {{ emptyMessage || 'Žiadne záznamy neboli nájdené.' }}
    </div>
  </div>
</template>
