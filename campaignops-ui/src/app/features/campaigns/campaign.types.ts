export interface Campaign {
  id: number;
  name: string;
  client_name: string | null;
  start_date: string;
  end_date: string | null;
  budget: string | number | null;
  status: string;
  created_at: string;
}

export interface PaginatedResponse<T> {
  data: T[];
  current_page: number;
  per_page: number;
  total: number;
  last_page: number;
}