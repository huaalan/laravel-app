import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head } from '@inertiajs/react';
import {
	Table,
	TableBody,
	TableCell,
	TableHead,
	TableHeadCell,
	TableRow,
	createTheme,
	ThemeProvider,
} from 'flowbite-react';

const customTheme = createTheme({
	"root": {
    "base": "w-full text-left text-sm text-gray-500 dark:text-gray-400",
    "shadow": "absolute left-0 top-0 -z-10 h-full w-full rounded-lg bg-white drop-shadow-md dark:bg-black",
    "wrapper": "relative"
  },
  "body": {
    "base": "group/body",
    "cell": {
      "base": "px-6 py-4 group-first/body:group-first/row:first:rounded-tl-lg group-first/body:group-first/row:last:rounded-tr-lg group-last/body:group-last/row:first:rounded-bl-lg group-last/body:group-last/row:last:rounded-br-lg"
    }
  },
  "head": {
    "base": "group/head text-xs uppercase text-gray-700 dark:text-gray-400",
    "cell": {
      "base": "bg-gray-50 px-6 py-3 group-first/head:first:rounded-tl-lg group-first/head:last:rounded-tr-lg dark:bg-gray-700"
    }
  },
  "row": {
    "base": "group/row",
    "hovered": "hover:bg-gray-50 dark:hover:bg-gray-600",
    "striped": "odd:bg-white even:bg-gray-50 odd:dark:bg-gray-800 even:dark:bg-gray-700"
  }
});

export default function EventList({ events }) {
	return (
		<AuthenticatedLayout
			header={
				<h2 className="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
					Events
				</h2>
			}
		>
			<Head title="Events" />
			<ThemeProvider theme={customTheme}>
				<div className="overflow-x-auto py-12">
					<div className="mx-auto max-w-7xl sm:px-6 lg:px-8">
						<Table hoverable>
							<TableHead>
								<TableRow>
									<TableHeadCell>Event Name</TableHeadCell>
									<TableHeadCell>Start</TableHeadCell>
									<TableHeadCell>End</TableHeadCell>
									<TableHeadCell>Location</TableHeadCell>
									<TableHeadCell>
										<span className="sr-only">Edit</span>
									</TableHeadCell>
								</TableRow>
							</TableHead>
							<TableBody className="divide-y">
								{events.map((event) => (
									<TableRow
										key={event.id}
										className="bg-white dark:border-gray-700 dark:bg-gray-800"
									>
										<TableCell className="whitespace-nowrap font-medium text-gray-900 dark:text-white">
											{event.name}
										</TableCell>
										<TableCell>{event.start}</TableCell>
										<TableCell>{event.end}</TableCell>
										<TableCell>
											{event.location_name}
										</TableCell>
										<TableCell>
											<a
												href={event.view_url}
												className="text-primary-600 dark:text-primary-500 font-medium hover:underline"
											>
												View
											</a>
										</TableCell>
									</TableRow>
								))}
							</TableBody>
						</Table>
					</div>
				</div>
			</ThemeProvider>
		</AuthenticatedLayout>
	);
}
