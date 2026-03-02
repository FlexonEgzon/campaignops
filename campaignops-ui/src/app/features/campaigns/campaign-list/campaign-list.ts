import { Component, OnInit, inject } from '@angular/core';
import { CommonModule } from '@angular/common';
import { CampaignService } from '../campaign.service';
import { Campaign } from '../campaign.types';
import { ChangeDetectorRef } from '@angular/core';

@Component({
  selector: 'app-campaign-list',
  standalone: true,
  imports: [CommonModule],
  templateUrl: './campaign-list.html',
  styleUrl: './campaign-list.scss',
})
export class CampaignListComponent implements OnInit {
  private campaignService = inject(CampaignService);
  private cdr = inject(ChangeDetectorRef); 
 

  campaigns: Campaign[] = [];
  loading = true;
  error: string | null = null;

  ngOnInit(): void {
  this.loading = true;

  this.campaignService.list(10, 1).subscribe({

    next: (res) => {
      this.campaigns = res.data ?? [];
      this.loading = false;
      this.cdr.detectChanges();  
    },
    error: (err) => {
      console.error(err);
      this.error = 'Konnte Campaigns nicht laden.';
      this.loading = false;
      this.cdr.detectChanges();  
    },
  });
}
}