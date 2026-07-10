<?php

namespace App\Http\Controllers\Api;

use App\Models\Event;
use App\Services\EventService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use App\Http\Controllers\Controller;
use App\Http\Resources\EventResource;

class EventController extends Controller
{
	public function __construct(protected EventService $eventService){}
	/**
	 * Display a listing of the resource.
	 */
	public function index(): AnonymousResourceCollection
	{
		$events = $this->eventService->getAllEvents();
		return EventResource::collection($events);
	}

	/**
	 * Store a newly created resource in storage.
	 */
	public function store(Request $request): JsonResponse
	{
		$validated = $request->validate([
			'name' => 'required|string',
			'location_name' => 'string',
			'street_address' => 'string',
			'country_id' => 'required',
			'city_id' => 'required',
			'start' => 'required',
			'end' => 'required'
		]);
		$event = $this->eventService->createEvent($validated);
		return (new EventResource($event))
		->response()
		->setStatusCode(201);
	}

	/**
	 * Display the specified resource.
	 */
	public function show(Event $event): EventResource
	{
		return new EventResource($event);
	}

	/**
	 * Update the specified resource in storage.
	 */
	public function update(Request $request, Event $event): EventResource
	{
		$validated = $request->validate([]);
		$this->eventService->updateEvent($event, $validated);
		return new EventResource($event);
	}

	/**
	 * Remove the specified resource from storage.
	 */
	public function destroy(Event $event): JsonResponse
	{
		$this->eventService->deleteEvent($event);
		return response()->json([
			'message' => 'Event deleted'
		], 204);
	}
}