import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, useForm } from '@inertiajs/react';
import { Button } from '@/components/ui/button';
import { Field, FieldLabel } from '@/components/ui/field';
import { Separator } from '@/components/ui/separator';


export default function EventEdit({ event }) {

	const { data, setData, post, processing, errors } = useForm({
		name: event.name || '',
		start: event.start,
		end: event.end,
		location_name: event.location_name || '',
		street_address: event.street_address || '',
		city: event.city.name || '',
		state: event.state.name || '',
		country: event.country.name || ''
	});

	const handleSubmit = (e) => {
		e.preventDefault();
		post(route('events.update', event.id));
	};


	return (
		<AuthenticatedLayout
			header={
				<h2 className="text-sm">
					Edit Event
				</h2>
			}
		>
			<Head title="Event" />

			<div className="py-12 scrollbar-gutter-stable">
				<div className="mx-auto max-w-7xl sm:px-6 lg:px-8">
					<div className="flex w-full justify-between p-1 bg-card">
						<div className="flex gap-1">
						</div>
						<div>
							<Button type="submit" variant="primary" disabled={processing}>
								{processing ? 'Saving...' : 'Save'}
							</Button>
							<Button type="button" variant="secondary" onClick={() => window.history.back()}>Cancel</Button>
						</div>
					</div>
					<div className="overflow-hidden bg-secondary shadow-sm">
						<div className="p-4 text-secondary-foreground">
							<h1 className="text-3xl">
								{data.name}
							</h1>
							<ul className="my-7 space-y-5">
								<li className="flex space-x-3">
									<Field>
										<FieldLabel htmlFor="start" className="text-muted-foreground">
											Start
										</FieldLabel>
										{data.start}
									</Field>
									<Separator orientation='vertical' />
									<Field>
										<FieldLabel htmlFor="end" className="text-muted-foreground">
											End
										</FieldLabel>
										{data.end}
									</Field>
								</li>
								<li className="flex space-x-3">
									<Field>
										<FieldLabel htmlFor="locationName" className="text-muted-foreground">
											Location
										</FieldLabel>
										{data.location_name}
									</Field>
								</li>
								<li className="flex space-x-3">
									<Field>
										<FieldLabel htmlFor="streetAddress" className="text-muted-foreground">
											Street Address
										</FieldLabel>
										{data.street_address}
									</Field>
								</li>
								<li className="flex space-x-3">
									<Field>
										<FieldLabel htmlFor="cityName" className="text-muted-foreground">
											City
										</FieldLabel>
										{data.city}
									</Field>
									<Separator orientation='vertical' />
									<Field>
										<FieldLabel htmlFor="stateName" className="text-muted-foreground">
											State
										</FieldLabel>
										{data.state}
									</Field>
									<Separator orientation='vertical' />
									<Field>
										<FieldLabel htmlFor="countryName" className="text-muted-foreground">
											Country
										</FieldLabel>
										{data.country}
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
