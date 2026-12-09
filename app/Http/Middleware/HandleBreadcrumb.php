<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class HandleBreadcrumb
{
	/**
	 * Handle an incoming request.
	 *
	 * @param  Closure(Request): (Response)  $next
	 */
	public function handle(Request $request, Closure $next): Response
	{
		if ($request->isMethod('GET')) {

			// get breadcrumb history
			$breadcrumbs = session()->get('app_breadcrumbs', []);

			// no breadcrumb for homepage
			if ($request->getPathInfo() === '/') {

				$breadcrumbs = [];

			} else {

				// get current page name and url
				$routeCrumb = $request->route('crumb');
				if ($routeCrumb) {
					// what do if route name is missing
					$currentBreadcrumb = [
						'title' => $routeCrumb[ 'title' ],
						'href' => $request->fullUrl()
					];

					$existingIndex = collect($breadcrumbs)->search(fn($item) => $item[ 'href' ] === $currentBreadcrumb[ 'href' ]);

					if ($existingIndex !== false) {
						$breadcrumbs = array_slice($breadcrumbs, 0, $existingIndex + 1);
					} else {
						$breadcrumbs[] = $currentBreadcrumb;
					}

					// remove crumbs if user goes back
					// optional max breadcrumb size
					// save chain to session
				}
			}
			session()->put('app_breadcrumbs', $breadcrumbs);
		}
		return $next($request);
	}
}

/**
 *  
// 1. Define your default/fallback breadcrumb structure
$defaultBreadcrumbs = [
		['name' => 'Home', 'url' => url('/')]
];

// 2. Fetch historical breadcrumbs from Session, fallback to default
$breadcrumbs = session()->get('app_breadcrumbs', $defaultBreadcrumbs);

// 3. Optional: Get readable name from route (e.g. metadata or route name)
// Laravel 13 allows route metadata or fallback to standard route name
$routeName = $request->route()?->getName() 
		? ucwords(str_replace('.', ' ', $request->route()->getName())) 
		: ucwords(trim($request->getPathInfo(), '/'));

// Fallback name if it's the root URL
if ($request->getPathInfo() === '/') {
		$routeName = 'Home';
}

$currentBreadcrumb = [
		'name' => $routeName ?: 'Home',
		'url' => $request->fullUrl(),
];

// 4. Update the breadcrumbs array tracking history
if ($request->getPathInfo() === '/') {
		// Reset trail if user navigates back to Home
		$breadcrumbs = $defaultBreadcrumbs;
} else {
		// Find if this URL already exists in history to truncate loops
		$existingIndex = collect($breadcrumbs)->search(fn($item) => $item['url'] === $currentBreadcrumb['url']);

		if ($existingIndex !== false) {
				// Truncate forward history if backtracking
				$breadcrumbs = array_slice($breadcrumbs, 0, $existingIndex + 1);
		} else {
				// Append new breadcrumb item
				$breadcrumbs[] = $currentBreadcrumb;
		}
}

// Limit trail depth history to prevent bloated sessions (e.g., max 5 elements)
if (count($breadcrumbs) > 5) {
		array_splice($breadcrumbs, 1, 1); // Remove the oldest item after Home
}

// 5. Commit trail updates back to Session
session()->put('app_breadcrumbs', $breadcrumbs);

// Share variable natively globally with all Blade views
view()->share('breadcrumbs', $breadcrumbs);

return $next($request);



#######



public function handle(Request $request, Closure $next): Response
		{
				// Only track successful, named, standard GET requests
				if ($request->isMethod('get') && !$request->ajax() && $request->route()?->getName()) {
						$this->updateBreadcrumbHistory($request);
				}

				return $next($request);
		}

		protected function updateBreadcrumbHistory(Request $request): void
		{
				$routeName = $request->route()->getName();

				// Skip common utility routes if necessary (e.g., logout, debugging tools)
				if (in_array($routeName, ['logout'])) {
						return;
				}

				// Try to fetch a human-readable title from custom Route Metadata (Laravel 13 feature)
				$title = $request->route()->getMetadata('title') ?? ucwords(str_replace(['.', '-'], ' ', $routeName));

				$history = session()->get('breadcrumb_history', []);

				$newCrumb = [
						'name' => $routeName,
						'title' => $title,
						'url' => $request->fullUrl(),
				];

				// Check if the route already exists in history to clear cyclical backtracking loops
				$existingIndex = collect($history)->search(fn($item) => $item['name'] === $routeName);

				if ($existingIndex !== false) {
						// Slice the trail back to the previous visit of this page
						$history = array_slice($history, 0, $existingIndex + 1);
						// Update the URL in case parameters or queries changed
						$history[$existingIndex]['url'] = $request->fullUrl();
				} else {
						// Otherwise, append the new step to the breadcrumb trail
						$history[] = $newCrumb;
				}

				// Limit maximum depth to avoid bloating the session data
				if (count($history) > 5) {
						array_shift($history);
				}

				session()->put('breadcrumb_history', $history);
		}


 * 
 * 
 */