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
