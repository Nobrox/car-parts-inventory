import apiClient from '../config/api';
import type { Car, PaginatedResponse, ApiResponse } from '../types';

export const carService = {
  async getAll(params?: {
    page?: number;
    per_page?: number;
    search?: string;
    is_registered?: boolean;
  }): Promise<PaginatedResponse<Car>> {
    const response = await apiClient.get('/cars', { params });
    return response.data;
  },

  async getById(id: number): Promise<Car> {
    const response = await apiClient.get(`/cars/${id}`);
    return response.data.data;
  },

  async create(car: Omit<Car, 'id'>): Promise<ApiResponse<Car>> {
    const response = await apiClient.post('/cars', car);
    return response.data;
  },

  async update(id: number, car: Partial<Car>): Promise<ApiResponse<Car>> {
    const response = await apiClient.put(`/cars/${id}`, car);
    return response.data;
  },

  async delete(id: number): Promise<ApiResponse<void>> {
    const response = await apiClient.delete(`/cars/${id}`);
    return response.data;
  },
};
