import { Injectable } from '@angular/core';
import { ApiClient } from '../../core/api/api-clients';
import { Campaign, PaginatedResponse } from './campaign.types';

@Injectable({ providedIn: 'root' })
export class CampaignService {
  constructor(private api: ApiClient) {}

  list(perPage = 10, page = 1) {
    return this.api.get<PaginatedResponse<Campaign>>(
      `/campaigns?per_page=${perPage}&page=${page}`
    );
  }
}