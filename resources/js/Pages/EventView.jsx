import { Breadcrumbs } from '@/components/breadcrumbs';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head } from '@inertiajs/react';
import { List, ListItem, Button, Card, createTheme, ThemeProvider } from 'flowbite-react';

const customTheme = createTheme({
	list: {
		color: {
			primary: "text-gray-900 dark:text-white"
		}
	}
});

export default function EventView({ event, breadcrumbs }) {

	return (
		<ThemeProvider theme={customTheme}>
			<AuthenticatedLayout
				header={
					<h2 className="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
						<Breadcrumbs breadcrumbs={breadcrumbs} />
					</h2>
				}
			>
				<Head title="Event" />
				<div className="py-12 scrollbar-gutter-stable">
					<div className="mx-auto max-w-7xl sm:px-6 lg:px-8">
						<div className="overflow-hidden bg-white shadow-sm sm:rounded-lg dark:bg-gray-800">
							<div className="p-6 text-gray-900 dark:text-gray-100">
								<h2 className="text-gray-900 dark:text-white">
									{event.name}
								</h2>
								<List className="my-7 space-y-5">
									<ListItem color="primary" className="flex space-x-3">
										{event.start}
									</ListItem>
									<ListItem color="primary" className="flex space-x-3">
										{event.end}
									</ListItem>
									<ListItem color="primary" className="flex space-x-3">
										{event.location_name}
									</ListItem>
									<ListItem color="primary" className="flex space-x-3">
										{event.street_address}
									</ListItem>
									<ListItem color="primary" className="flex space-x-3">
										{event.city.name}
									</ListItem>
									<ListItem color="primary" className="flex space-x-3">
										{event.state.name}
									</ListItem>
									<ListItem color="primary" className="flex space-x-3">
										{event.country.name}
									</ListItem>
								</List>
								<Button type="button">Edit</Button>
							</div>
						</div>
					</div>
				</div>
			</AuthenticatedLayout>
		</ThemeProvider>
	);
}
