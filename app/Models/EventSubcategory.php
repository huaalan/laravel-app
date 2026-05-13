<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EventSubcategory extends Model
{
	/** @use HasFactory<\Database\Factories\EventSubcategoryFactory> */
	use HasFactory;

	protected $fillable = [
		'name'
	];

	public $timestamps = false;

	public function category(): BelongsTo
	{
		return $this->belongsto(EventCategory::class);
	}

	public function events(): HasMany
	{
		return $this->hasMany(Event::class);
	}
}
