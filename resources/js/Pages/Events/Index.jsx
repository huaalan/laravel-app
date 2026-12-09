import { Breadcrumbs } from '@/components/breadcrumbs';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, Link } from '@inertiajs/react';
import {
	Table,
	TableBody,
	TableCell,
	TableHeader,
	TableHead,
	TableRow,
} from '@/components/ui/table'
import { Button } from '@/components/ui/button';

export default function EventList({ events, breadcrumbs }) {
	return (
		<AuthenticatedLayout
			header={
				<h2>
					<Breadcrumbs breadcrumbs={breadcrumbs} />
				</h2>
			}
		>
			<Head title="Events List" />

			<div className="py-6">

				<div className="mx-auto max-w-7xl sm:p-4 lg:p-6 bg-card">
					<div className="flex w-full justify-between p-1 bg-card">
						<div className="flex gap-1">
						</div>
						<div>
							<Button asChild variant="outline">
								<Link href={route('events.create')}>Create</Link>
							</Button>
						</div>
					</div>
					<Table className="w-full">
						<TableHeader className="bg-primary">
							<TableRow >
								<TableHead className="text-primary-foreground border-x">Event Name</TableHead>
								<TableHead className="text-primary-foreground border-x">Start</TableHead>
								<TableHead className="text-primary-foreground border-x">End</TableHead>
								<TableHead className="text-primary-foreground border-x">Location</TableHead>
								<TableHead className="text-primary-foreground border-x">
									<span className="sr-only">Edit</span>
								</TableHead>
							</TableRow>
						</TableHeader>
						<TableBody className="divide-y">
							{events.map((event) => (
								<TableRow
									key={event.id}
									className="bg-secondary"
								>
									<TableCell className="whitespace-nowrap font-medium text-secondary-foreground">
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
		</AuthenticatedLayout>
	);
}
