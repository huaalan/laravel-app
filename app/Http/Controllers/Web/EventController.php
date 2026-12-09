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

		$breadcrumbs = session('app_breadcrumbs', []);

		return Inertia::render('Events/Index', [
			'events' => $events->map(
				function ($event) {
					$event->view_url = route('events.show', $event);
					return $event;
				}
			),
			'breadcrumbs' => $breadcrumbs
		]);
	}


	/**
	 * Show the form for creating a new resource.
	 */
	public function create()
	{
		return Inertia::render('Events/Create');
	}


	/**
	 * Store a newly created resource in storage.
	 */
	public function store(Request $request)
	{
		$validated = $request->validate([
		]);

		$event = Event::create($validated);

		return redirect()->route('events.show', ['event' => $event])
			->with('message', 'Event created successfully.');
	}


	/**
	 * Display the specified resource.
	 */
	public function show(Event $event)
	{
		$event->loadMissing(['city', 'state', 'country']);

		// set breadcrumb title to event name
		$breadcrumbs = session('app_breadcrumbs', []);
		$last = &$breadcrumbs[array_key_last($breadcrumbs)];
		$last[ 'title' ] = $event->name;

		return Inertia::render('Events/Show', [
			'event' => $event,
			'breadcrumbs' => $breadcrumbs
		]);
	}


	/**
	 * Show the form for editing the specified resource.
	 */
	public function edit(Event $event)
	{
		$event->loadMissing(['city', 'state', 'country']);
		return Inertia::render('Events/Edit', ['event' => $event]);
	}


	/**
	 * Update the specified resource in storage.
	 */
	public function update(Request $request, Event $event)
	{
		$validated = $request->validate([
		]);

		$event->update($validated);

		return redirect()->route('events.show', ['event' => $event])
			->with('message', 'Event updated successfully.');
	}


	/**
	 * Remove the specified resource from storage.
	 */
	public function destroy(Event $event)
	{
		return redirect()->route('events.index');
	}
}




/**
 * 
public function show(Product $product)
{
		$history = session()->get('breadcrumb_history', []);

		if (!empty($history)) {
				// Find the last element (current page) and update its title with model data
				$lastKey = array_key_last($history);
				if ($history[$lastKey]['name'] === 'products.show') {
						$history[$lastKey]['title'] = $product->name;
						session()->put('breadcrumb_history', $history);
				}
		}

		return view('products.show', compact('product'));
}
 * 
 */