<?php

namespace App\Http\Controllers\Web;

use App\Services\EventService;
use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use Inertia\Inertia;

class EventController extends Controller
{
	public function __construct(protected EventService $eventService)
	{
	}
	/**
	 * Display a listing of the resource.
	 */
	public function index()
	{
		$events = $this->eventService->getAllEvents();
		return Inertia::render('EventList', [
			'events' => $events->map(function ($event) {
				$event->view_url = route('events.show', $event);
				return $event;
			})
		]);
	}

	/**
	 * Show the form for creating a new resource.
	 */
	public function create()
	{
		//
	}

	/**
	 * Store a newly created resource in storage.
	 */
	public function store(Request $request)
	{
		//
	}

	/**
	 * Display the specified resource.
	 */
	public function show(Event $event)
	{
		$event->loadMissing(['city', 'state', 'country']);
		return Inertia::render('EventView', [
			'event' => $event,
			'breadcrumbs' => [
			['title' => 'Dashboard', 'href' => route('dashboard')],
			['title' => 'Events', 'href' => route('events.index')],
			['title' => $event->name, 'href' => null], // Current page has no link
			]
		]);
	}

	/**
	 * Show the form for editing the specified resource.
	 */
	public function edit(Event $event)
	{
		//
	}

	/**
	 * Update the specified resource in storage.
	 */
	public function update(Request $request, Event $event)
	{
		//
		return redirect()->route('dashboard');
	}

	/**
	 * Remove the specified resource from storage.
	 */
	public function destroy(Event $event)
	{
		//
		return redirect()->route('dashboard');
	}
}
