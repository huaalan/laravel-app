<?php

namespace App\Models;

use Nnjeim\World\Models\Country;
use Nnjeim\World\Models\City;
use Nnjeim\World\Models\State;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Event extends Model
{
	/** @use HasFactory<\Database\Factories\EventFactory> */
	use HasFactory;
	use SoftDeletes;

	protected $fillable = [
		'name',
		'location_name',
		'street_address',
		'start',
		'end'
	];

	/**
	 * Get the attributes that should be cast.
	 *
	 * @return array<string, string>
	 */
	protected function casts(): array
	{
		return [
			'start' => 'datetime',
			'end' => 'datetime'
		];
	}

	public function owner(): BelongsTo
	{
		return $this->belongsto(User::class);
	}

	public function category(): BelongsTo
	{
		return $this->belongsto(EventCategory::class);
	}

	public function country(): BelongsTo
	{
		return $this->belongsto(Country::class);
	}

	public function state(): BelongsTo
	{
		return $this->belongsto(State::class);
	}

	public function city(): BelongsTo
	{
		return $this->belongsto(City::class);
	}

	public function subcategory(): BelongsTo
	{
		return $this->belongsto(EventSubcategory::class);
	}

	public function attends(): HasMany
	{
		return $this->hasMany(Attend::class);
	}

	public function rolePermissions(): HasMany
	{
		return $this->hasMany(RolePermission::class);
	}
}
