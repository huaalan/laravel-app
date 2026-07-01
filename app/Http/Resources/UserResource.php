<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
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
				'name' => $this->name,
				'username' => $this->username,
				'birthdate' => $this->birthdate,
				'gender' => $this->gender,
				'phone' => $this->phone,
				'country_id' => $this->country_id,
				'state_id' => $this->state_id,
				'city_id' => $this->city_id,
				'bio' => $this->bio,
				'email' => $this->email,
				'created_at' => $this->created_at,
				'updated_at' => $this->updated_at,
				];
    }
}
