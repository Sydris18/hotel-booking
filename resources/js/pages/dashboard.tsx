import { Head, Link } from '@inertiajs/react';
import { formatDate, formatPrice } from '@/lib/format';
import { dashboard } from '@/routes';
import { show } from '@/routes/bookings';
import type { Booking } from '@/types';

type Props = {
    stats: {
        arrivals: number;
        departures: number;
        occupied: number;
        rooms: number;
        occupancy: number;
        revenue_next_30_days: number;
    };
    upcomingArrivals: Booking[];
};

export default function Dashboard({ stats, upcomingArrivals }: Props) {
    return (
        <>
            <Head title="Dashboard" />

            <div className="flex flex-1 flex-col gap-6 p-4">
                <div className="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                    <StatCard label="Arrivals today" value={stats.arrivals} />
                    <StatCard
                        label="Departures today"
                        value={stats.departures}
                    />
                    <StatCard
                        label="Occupancy tonight"
                        value={`${stats.occupancy}%`}
                        hint={`${stats.occupied} of ${stats.rooms} rooms`}
                    />
                    <StatCard
                        label="Revenue, next 30 days"
                        value={formatPrice(stats.revenue_next_30_days)}
                        hint="confirmed bookings only"
                    />
                </div>

                <section className="rounded-xl border">
                    <h2 className="border-b px-4 py-3 font-medium">
                        Arrivals in the next 7 days
                    </h2>
                    {upcomingArrivals.length === 0 ? (
                        <p className="p-4 text-sm text-muted-foreground">
                            No arrival planned.
                        </p>
                    ) : (
                        <div className="overflow-x-auto">
                            <table className="w-full text-sm">
                                <thead className="text-left text-muted-foreground">
                                    <tr className="border-b">
                                        <th className="px-4 py-2 font-medium">
                                            Arrival
                                        </th>
                                        <th className="px-4 py-2 font-medium">
                                            Guest
                                        </th>
                                        <th className="px-4 py-2 font-medium">
                                            Hotel
                                        </th>
                                        <th className="px-4 py-2 font-medium">
                                            Room
                                        </th>
                                        <th className="px-4 py-2 font-medium">
                                            Nights
                                        </th>
                                        <th className="px-4 py-2 font-medium">
                                            Reference
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {upcomingArrivals.map((booking) => (
                                        <tr
                                            key={booking.reference}
                                            className="border-b last:border-0"
                                        >
                                            <td className="px-4 py-2">
                                                {formatDate(booking.check_in)}
                                            </td>
                                            <td className="px-4 py-2">
                                                {booking.guest_name}
                                            </td>
                                            <td className="px-4 py-2">
                                                {booking.hotel?.name}
                                            </td>
                                            <td className="px-4 py-2">
                                                {booking.room} &middot;{' '}
                                                {booking.room_type}
                                            </td>
                                            <td className="px-4 py-2">
                                                {booking.nights}
                                            </td>
                                            <td className="px-4 py-2">
                                                <Link
                                                    href={show(
                                                        booking.reference,
                                                    )}
                                                    className="underline-offset-4 hover:underline"
                                                >
                                                    {booking.reference}
                                                </Link>
                                            </td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>
                    )}
                </section>
            </div>
        </>
    );
}

function StatCard({
    label,
    value,
    hint,
}: {
    label: string;
    value: string | number;
    hint?: string;
}) {
    return (
        <div className="rounded-xl border p-4">
            <p className="text-sm text-muted-foreground">{label}</p>
            <p className="mt-1 text-2xl font-semibold">{value}</p>
            {hint && <p className="text-xs text-muted-foreground">{hint}</p>}
        </div>
    );
}

Dashboard.layout = {
    breadcrumbs: [
        {
            title: 'Dashboard',
            href: dashboard(),
        },
    ],
};
