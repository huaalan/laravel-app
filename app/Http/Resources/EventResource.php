<?php

namespace App\Http\Resources;

use App\Models\Attend;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\AttendResource;
use App\Models\User;

class EventResource extends JsonResource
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
					'owner_id' => $this->owner_id,
					'name' => $this->name,
					'start' => $this->start,
					'end' => $this->end,
					'attends' => AttendResource::collection(Attend::all()),
					'location_name' => $this->location_name,
					'street_address' => $this->street_address,
					'country_id' => $this->country_id,
					'state_id' => $this->state_id,
					'city_id' => $this->city_id,
					'category_id' => $this->category_id,
					'subcategory_id' => $this->subcategory_id,
					'created_at' => $this->created_at,
					'updated_at' => $this->updated_at,
				];
    }
}
