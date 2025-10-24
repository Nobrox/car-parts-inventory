import apiClient from '../config/api';
import type { Part, PaginatedResponse, ApiResponse } from '../types';

export const partService = {
  async getAll(params?: {
    page?: number;
    per_page?: number;
    search?: string;
    car_id?: number;
  }): Promise<PaginatedResponse<Part>> {
    const response = await apiClient.get('/parts', { params });
    return response.data;
  },

  async getById(id: number): Promise<Part> {
    const response = await apiClient.get(`/parts/${id}`);
    return response.data.data;
  },

  async create(part: Omit<Part, 'id'>): Promise<ApiResponse<Part>> {
    const response = await apiClient.post('/parts', part);
    return response.data;
  },

  async update(id: number, part: Partial<Part>): Promise<ApiResponse<Part>> {
    const response = await apiClient.put(`/parts/${id}`, part);
    return response.data;
  },

  async delete(id: number): Promise<ApiResponse<void>> {
    const response = await apiClient.delete(`/parts/${id}`);
    return response.data;
  },
};
