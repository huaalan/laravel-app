import { Breadcrumbs } from '@/components/breadcrumbs';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, Link } from '@inertiajs/react';
import { Button } from '@/components/ui/button';
import { Field, FieldLabel } from '@/components/ui/field';
import { Separator } from '@/components/ui/separator';


export default function EventView({ event, breadcrumbs }) {

	return (
		<AuthenticatedLayout
			header={
				<h2>
					<Breadcrumbs breadcrumbs={breadcrumbs} />
				</h2>
			}
		>
			<Head title="Event" />

			<div className="py-12 scrollbar-gutter-stable">
				<div className="mx-auto max-w-7xl sm:px-6 lg:px-8">
					<div className="flex w-full justify-between p-1 bg-card">
						<div className="flex gap-1">
							<Button asChild variant="outline">
								<Link href={route('events.create')}>Create</Link>
							</Button>
						</div>
						<div>
							<Button asChild variant="outline">
								<Link href={route('events.edit', { event: event })}>Edit</Link>
							</Button>
							<Button type="button" variant="destructive">Delete</Button>
						</div>
					</div>
					<div className="overflow-hidden bg-secondary shadow-sm">
						<div className="p-4 text-secondary-foreground">
							<h1 className="text-3xl">
								{event.name}
							</h1>
							<ul className="my-7 space-y-5">
								<li className="flex space-x-3">
									<Field>
										<FieldLabel htmlFor="start" className="text-muted-foreground">
											Start
										</FieldLabel>
										{event.start}
									</Field>
									<Separator orientation='vertical' />
									<Field>
										<FieldLabel htmlFor="end" className="text-muted-foreground">
											End
										</FieldLabel>
										{event.end}
									</Field>
								</li>
								<li className="flex space-x-3">
									<Field>
										<FieldLabel htmlFor="locationName" className="text-muted-foreground">
											Location
										</FieldLabel>
										{event.location_name}
									</Field>
								</li>
								<li className="flex space-x-3">
									<Field>
										<FieldLabel htmlFor="streetAddress" className="text-muted-foreground">
											Street Address
										</FieldLabel>
										{event.street_address}
									</Field>
								</li>
								<li className="flex space-x-3">
									<Field>
										<FieldLabel htmlFor="cityName" className="text-muted-foreground">
											City
										</FieldLabel>
										{event.city.name}
									</Field>
									<Separator orientation='vertical' />
									<Field>
										<FieldLabel htmlFor="stateName" className="text-muted-foreground">
											State
										</FieldLabel>
										{event.state.name}
									</Field>
									<Separator orientation='vertical' />
									<Field>
										<FieldLabel htmlFor="countryName" className="text-muted-foreground">
											Country
										</FieldLabel>
										{event.country.name}
									</Field>
								</li>
							</ul>
						</div>
					</div>
				</div>
			</div>
		</AuthenticatedLayout>
	);
}
