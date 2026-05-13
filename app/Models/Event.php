<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
	/** @use HasFactory<\Database\Factories\EventFactory> */
	use HasFactory;

	protected $fillable = [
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
