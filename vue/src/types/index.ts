export interface Car {
  id?: number;
  name: string;
  registration_number: string | null;
  is_registered: boolean;
  formatted_registration_number?: string | null;
  parts_count?: number;
  parts?: Part[];
  created_at?: string;
  updated_at?: string;
}

export interface Part {
  id?: number;
  name: string;
  serialnumber: string;
  car_id: number;
  car?: Car;
  created_at?: string;
  updated_at?: string;
}

export interface PaginatedResponse<T> {
  data: T[];
  current_page: number;
  last_page: number;
  per_page: number;
  total: number;
}

export interface ApiResponse<T> {
  data: T;
  message?: string;
}

export interface ValidationErrors {
  [key: string]: string[];
}
