import { createRouter, createWebHistory } from 'vue-router';
import type { RouteRecordRaw } from 'vue-router';

const routes: RouteRecordRaw[] = [
  {
    path: '/',
    name: 'home',
    redirect: '/cars',
  },
  {
    path: '/cars',
    name: 'cars',
    component: () => import('../views/CarsView.vue'),
  },
  {
    path: '/cars/new',
    name: 'car-create',
    component: () => import('../views/CarFormView.vue'),
  },
  {
    path: '/cars/:id/edit',
    name: 'car-edit',
    component: () => import('../views/CarFormView.vue'),
    props: true,
  },
  {
    path: '/cars/:id',
    name: 'car-detail',
    component: () => import('../views/CarDetailView.vue'),
    props: true,
  },
  {
    path: '/parts',
    name: 'parts',
    component: () => import('../views/PartsView.vue'),
  },
  {
    path: '/parts/new',
    name: 'part-create',
    component: () => import('../views/PartFormView.vue'),
  },
  {
    path: '/parts/:id/edit',
    name: 'part-edit',
    component: () => import('../views/PartFormView.vue'),
    props: true,
  },
];

const router = createRouter({
  history: createWebHistory(),
  routes,
});

export default router;
