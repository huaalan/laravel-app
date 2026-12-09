import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, useForm } from '@inertiajs/react';
import { Button } from '@/components/ui/button';
import InputField from '@/Components/InputField';
export default function EventCreate() {

	const { data, setData, post, processing, errors } = useForm({
		name: '',
		start: '',
		end: '',
		location_name: '',
		street_address: '',
		city_id: null,
		state_id: null,
		country_id: null,
	});

	const handleSubmit = (e) => {
		e.preventDefault();
		post(route('events.store'));
	};

	return (
		<AuthenticatedLayout
			header={
				<h2 className="text-sm">
					Create Event
				</h2>
			}
		>
			<Head title="Create Event" />

			<div className="py-12 scrollbar-gutter-stable">
				<div className="mx-auto max-w-7xl sm:px-6 lg:px-8">

					<form onSubmit={handleSubmit}>

						<div className="flex w-full justify-between p-1 bg-card">
							<div className="flex gap-1">
							</div>
							<div>
								<Button type="submit" variant="primary">Save</Button>
								<Button type="button" variant="secondary" onClick={() => window.history.back()}>Cancel</Button>
							</div>
						</div>

						<div className="overflow-hidden bg-secondary shadow-sm">
							<div className="p-4 text-secondary-foreground">

								<InputField
									name="name"
									label="Name"
									type="text"
									value={data.name}
									onChange={(e) => setData('name', e.target.value)}
									required
								/>

								<ul className="my-7 space-y-5">

									<li className="flex space-x-3">
										<InputField
											name="start"
											label="Start Time"
											type="datetime-local"
											value={data.start}
											onChange={(e) => setData('start', e.target.value)}
											required
										/>

										<InputField
											name="end"
											label="End Time"
											type="datetime-local"
											value={data.end}
											onChange={(e) => setData('end', e.target.value)}
											required
										/>
									</li>

									<li>
										<InputField
											name="location_name"
											label="Location Name"
											type="text"
											value={data.location_name}
											onChange={(e) => setData('location_name', e.target.value)}
											required
										/>
									</li>

									<li>
										<InputField
											name="street_address"
											label="Street Address"
											type="text"
											value={data.street_address}
											onChange={(e) => setData('street_address', e.target.value)}
											required
										/>
									</li>

									<li>
										{/* Add dropdowns for city, state, and country */}
										<div className="mb-4">
											<label htmlFor="city_id" className="block text-sm font-medium leading-6 text-gray-900 mb-1">City</label>
											<select
												value={data.city_id}
												onChange={(e) => setData('city_id', e.target.value)}
												className="border p-2 rounded-md py-1.5 text-gray-900 ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6"
											>
												{/* Options for cities */}
											</select>
										</div>
										<div className="mb-4">
											<label htmlFor="state_id" className="block text-sm font-medium leading-6 text-gray-900 mb-1">State</label>
											<select
												value={data.state_id}
												onChange={(e) => setData('state_id', e.target.value)}
												className="border p-2 rounded-md py-1.5 text-gray-900 ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6"
											>
												{/* Options for states */}
											</select>
										</div>

										<div className="mb-4">
											<label htmlFor="country_id" className="block text-sm font-medium leading-6 text-gray-900 mb-1">Country</label>
											<select
												value={data.country_id}
												onChange={(e) => setData('country_id', e.target.value)}
												className="border p-2 rounded-md py-1.5 text-gray-900 ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6"
											>
												{/* Options for countries */}
											</select>
										</div>
									</li>
								</ul>
							</div>
						</div>

					</form>

				</div>
			</div>
		</AuthenticatedLayout>
	);
}

