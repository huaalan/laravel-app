<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
	/**
	 * Run the migrations.
	 */
	public function up(): void
	{
		Schema::table('users', function (Blueprint $table) {
			$table->foreignId('country_id')
				->nullable()
				->constrained(table: 'countries', indexName: 'users_country_fk')
				->nullOnDelete();
			$table->foreignId('state_id')
				->nullable()
				->constrained(table: 'states', indexName: 'users_state_fk')
				->nullOnDelete();
			$table->foreignId('city_id')
				->nullable()
				->constrained(table: 'cities', indexName: 'users_city_fk')
				->nullOnDelete();
		});

		Schema::table('event_subcategories', function (Blueprint $table) {
			$table->foreignId('category_id')
				->constrained(table: 'events', indexName: 'event_subcategories_category_fk')
				->cascadeOnDelete();
		});

		Schema::table('events', function (Blueprint $table) {
			$table->foreignId('owner_id')
				->constrained(table: 'users', indexName: 'events_user_fk')
				->nullOnDelete();
			$table->foreignId('country_id')
				->nullable()
				->constrained(table: 'countries', indexName: 'events_country_fk')
				->nullOnDelete();
				$table->foreignId('state_id')
				->nullable()
				->constrained(table: 'states', indexName: 'events_state_fk')
				->nullOnDelete();
			$table->foreignId('city_id')
				->nullable()
				->constrained(table: 'cities', indexName: 'events_city_fk')
				->nullOnDelete();
			$table->foreignId('category_id')
				->nullable()
				->constrained(table: 'event_categories', indexName: 'events_category_fk')
				->nullOnDelete();
			$table->foreignId('subcategory_id')
				->nullable()
				->constrained(table: 'event_subcategories', indexName: 'events_subcategory_fk')
				->nullOnDelete();
		});

		Schema::table('attends', function (Blueprint $table) {
			$table->foreignId('user_id')
				->constrained(table: 'users', indexName: 'attendees_user_fk')
				->cascadeOnDelete();
			$table->foreignId('event_id')
				->constrained(table: 'events', indexName: 'attendees_event_fk')
				->cascadeOnDelete();
		});

		Schema::table('role_permissions', function (Blueprint $table) {
			$table->foreignId('role_id')
				->constrained(table: 'roles', indexName: 'permissions_role_fk')
				->cascadeOnDelete();
			$table->foreignId('event_id')
				->constrained(table: 'events', indexName: 'permissions_event_fk')
				->cascadeOnDelete();
		});

		Schema::table('user_event_roles', function (Blueprint $table) {
			$table->foreignId('role_permission_id')
				->constrained(table: 'role_permissions', indexName: 'event_roles_permissions_fk')
				->cascadeOnDelete();
			$table->foreignId('user_id')
				->constrained(table: 'users', indexName: 'event_roles_user_fk')
				->cascadeOnDelete();
		});
	}

	/**
	 * Reverse the migrations.
	 */
	public function down(): void
	{
		Schema::table('users', function (Blueprint $table) {
			$table->dropForeign('users_country_fk');
			$table->dropForeign('users_state_fk');
			$table->dropForeign('users_city_fk');
			$table->dropColumn([
				'country_id',
				'state_id',
				'city_id'
			]);
		});

		Schema::table('event_subcategories', function (Blueprint $table) {
			$table->dropForeign('event_subcategories_category_fk');
			$table->dropColumn([
				'category_id'
			]);
		});

		Schema::table('events', function (Blueprint $table) {
			$table->dropForeign('events_user_fk');
			$table->dropForeign('events_country_fk');
			$table->dropForeign('events_state_fk');
			$table->dropForeign('events_city_fk');
			$table->dropForeign('events_category_fk');
			$table->dropForeign('events_subcategory_fk');
			$table->dropColumn([
				'owner_id',
				'country_id',
				'state_id',
				'city_id',
				'category_id',
				'subcategory_id'
			]);
		});

		Schema::table('attends', function (Blueprint $table) {
			$table->dropForeign('attendees_user_fk');
			$table->dropForeign('attendees_event_fk');
			$table->dropColumn([
				'user_id',
				'event_id'
			]);
		});

		Schema::table('role_permissions', function (Blueprint $table) {
			$table->dropForeign('permissions_role_fk');
			$table->dropForeign('permissions_event_fk');
			$table->dropColumn([
				'role_id',
				'event_id'
			]);
		});

		Schema::table('user_event_roles', function (Blueprint $table) {
			$table->dropForeign('event_roles_permissions_fk');
			$table->dropForeign('event_roles_user_fk');
			$table->dropColumn([
				'role_permission_id',
				'user_id'
			]);
		});
	}
};
