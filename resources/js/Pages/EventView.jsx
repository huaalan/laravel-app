import { Breadcrumbs } from '@/components/breadcrumbs';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head } from '@inertiajs/react';
import { Button, Card, createTheme, ThemeProvider } from 'flowbite-react';

const customTheme = createTheme({
	"root": {
    "base": "flex rounded-lg border border-gray-200 bg-white shadow-md dark:border-gray-700 dark:bg-gray-800",
    "children": "flex h-full flex-col justify-center gap-4 p-6",
    "horizontal": {
      "off": "flex-col",
      "on": "flex-col md:max-w-xl md:flex-row"
    },
    "href": "hover:bg-gray-100 dark:hover:bg-gray-700"
  }
});

export default function EventView({ event, breadcrumbs }) {
	return (
		<AuthenticatedLayout
			header={
				<h2 className="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
					<Breadcrumbs breadcrumbs={breadcrumbs}/>
				</h2>
				
			}
		>
			<Head title="Event" />
			<ThemeProvider theme={customTheme}>
				<div className="overflow-x-auto py-12">
					<div className="mx-auto max-w-7xl sm:px-6 lg:px-8">
						<Card className="max-w-sm">
							<form className="flex flex-col gap-4">
								<div>
									<div className="mb-2 block">
										{event.name}
									</div>
									<div className="mb-2 block">
										{event.start}
									</div>
									<div className="mb-2 block">
										{event.end}
									</div>
									<div className="mb-2 block">
										{event.location_name}
									</div>
								</div>
								<div>
									<div className="mb-2 block">
										{event.street_address}
									</div>
									<div className="mb-2 block">
										{event.city.name}
									</div>
									<div className="mb-2 block">
										{event.state.name}
									</div>
									<div className="mb-2 block">
										{event.country.name}
									</div>
								</div>
								<Button type="submit">Edit</Button>
							</form>
						</Card>
					</div>
				</div>
			</ThemeProvider>
		</AuthenticatedLayout>
	);
}
