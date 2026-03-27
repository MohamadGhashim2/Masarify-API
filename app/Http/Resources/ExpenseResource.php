<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ExpenseResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'amount' => (float) $this->amount, 
            'category' => $this->category,
            'date' => $this->entry_date, 
            
            'image_url' => $this->image ? asset('storage/' . $this->image) : 'لا توجد فاتورة',
            
            'added_since' => $this->created_at->diffForHumans(),
        ];
    }
}