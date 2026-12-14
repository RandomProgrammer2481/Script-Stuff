<?php

namespace App\Http\Resources;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TicketResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'body' => $this->body,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'category_ids' => $this->categories->pluck('id'),
            'creator' => new UserSummaryResource($this->creator),
            'assignee' => new UserSummaryResource($this->assignee),
            'status_id' => $this->status_id,
        ];
    }
}
