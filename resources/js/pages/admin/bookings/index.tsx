import { Head, Link, router } from '@inertiajs/react';
import { useState } from 'react';
import type { FormEvent } from 'react';
import BookingStatusBadge from '@/components/booking-status-badge';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { formatDate, formatPrice } from '@/lib/format';
import { t } from '@/lib/i18n';
import { index } from '@/routes/admin/bookings';
import { show } from '@/routes/bookings';
import type { Booking, Paginated } from '@/types';

type Filters = {
    search: string;
    hotel: number | null;
    status: string | null;
};

type Props = {
    bookings: Paginated<Booking>;
    hotels: { id: number; name: string }[];
    filters: Filters;
};

const selectClass =
    'h-9 rounded-md border border-input bg-transparent px-3 text-sm shadow-xs';

export default function AdminBookings({ bookings, hotels, filters }: Props) {
    const [values, setValues] = useState(filters);

    function apply(next: Filters) {
        const query: Record<string, string | number> = {};

        if (next.search) {
            query.search = next.search;
        }

        if (next.hotel) {
            query.hotel = next.hotel;
        }

        if (next.status) {
            query.status = next.status;
        }

        router.get(index({ query }).url, {}, { preserveState: true });
    }

    function submit(event: FormEvent) {
        event.preventDefault();
        apply(values);
    }

    function change(next: Partial<Filters>) {
        const updated = { ...values, ...next };
        setValues(updated);
        apply(updated);
    }

    return (
        <>
            <Head title={t('Bookings')} />

            <div className="flex flex-col gap-4 p-4">
                <form onSubmit={submit} className="flex flex-wrap gap-2">
                    <Input
                        type="search"
                        placeholder={t('Reference, guest name or email')}
                        value={values.search}
                        onChange={(e) =>
                            setValues({ ...values, search: e.target.value })
                        }
                        className="w-72"
                    />
                    <select
                        aria-label={t('Hotel')}
                        value={values.hotel ?? ''}
                        onChange={(e) =>
                            change({
                                hotel: e.target.value
                                    ? Number(e.target.value)
                                    : null,
                            })
                        }
                        className={selectClass}
                    >
                        <option value="">{t('All hotels')}</option>
                        {hotels.map((hotel) => (
                            <option key={hotel.id} value={hotel.id}>
                                {hotel.name}
                            </option>
                        ))}
                    </select>
                    <select
                        aria-label={t('Status')}
                        value={values.status ?? ''}
                        onChange={(e) =>
                            change({ status: e.target.value || null })
                        }
                        className={selectClass}
                    >
                        <option value="">{t('All statuses')}</option>
                        <option value="confirmed">{t('Confirmed')}</option>
                        <option value="cancelled">{t('Cancelled')}</option>
                    </select>
                    <Button type="submit" variant="outline">
                        {t('Search')}
                    </Button>
                </form>

                <div className="overflow-x-auto rounded-xl border">
                    <table className="w-full text-sm">
                        <thead className="text-left text-muted-foreground">
                            <tr className="border-b">
                                <th className="px-4 py-2 font-medium">
                                    {t('Reference')}
                                </th>
                                <th className="px-4 py-2 font-medium">
                                    {t('Guest')}
                                </th>
                                <th className="px-4 py-2 font-medium">
                                    {t('Hotel')}
                                </th>
                                <th className="px-4 py-2 font-medium">
                                    {t('Room')}
                                </th>
                                <th className="px-4 py-2 font-medium">
                                    {t('Stay')}
                                </th>
                                <th className="px-4 py-2 text-right font-medium">
                                    {t('Total')}
                                </th>
                                <th className="px-4 py-2 font-medium">
                                    {t('Status')}
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            {bookings.data.map((booking) => (
                                <tr
                                    key={booking.reference}
                                    className="border-b last:border-0 hover:bg-muted/40"
                                >
                                    <td className="px-4 py-2 font-mono">
                                        <Link
                                            href={show(booking.reference)}
                                            className="underline-offset-4 hover:underline"
                                        >
                                            {booking.reference}
                                        </Link>
                                    </td>
                                    <td className="px-4 py-2">
                                        {booking.guest_name}
                                        <span className="block text-xs text-muted-foreground">
                                            {booking.guest_email}
                                        </span>
                                    </td>
                                    <td className="px-4 py-2">
                                        {booking.hotel?.name}
                                    </td>
                                    <td className="px-4 py-2">
                                        {booking.room}
                                        <span className="block text-xs text-muted-foreground">
                                            {booking.room_type}
                                        </span>
                                    </td>
                                    <td className="px-4 py-2 whitespace-nowrap">
                                        {formatDate(booking.check_in, {
                                            day: 'numeric',
                                            month: 'short',
                                        })}{' '}
                                        &rarr;{' '}
                                        {formatDate(booking.check_out, {
                                            day: 'numeric',
                                            month: 'short',
                                            year: 'numeric',
                                        })}
                                    </td>
                                    <td className="px-4 py-2 text-right">
                                        {formatPrice(booking.total_price)}
                                    </td>
                                    <td className="px-4 py-2">
                                        <BookingStatusBadge booking={booking} />
                                    </td>
                                </tr>
                            ))}
                            {bookings.data.length === 0 && (
                                <tr>
                                    <td
                                        colSpan={7}
                                        className="px-4 py-8 text-center text-muted-foreground"
                                    >
                                        {t('No booking found.')}
                                    </td>
                                </tr>
                            )}
                        </tbody>
                    </table>
                </div>

                <Pagination meta={bookings.meta} />
            </div>
        </>
    );
}

// Laravel pagination labels contain HTML entities ("&laquo; Previous").
function decodeLabel(label: string): string {
    return label.replace('&laquo;', '«').replace('&raquo;', '»');
}

function Pagination({ meta }: { meta: Paginated<Booking>['meta'] }) {
    if (meta.last_page <= 1) {
        return null;
    }

    return (
        <nav className="flex flex-wrap items-center justify-between gap-2 text-sm">
            <p className="text-muted-foreground">
                {t(':from–:to of :total', {
                    from: meta.from ?? 0,
                    to: meta.to ?? 0,
                    total: meta.total,
                })}
            </p>
            <div className="flex flex-wrap gap-1">
                {meta.links.map((link, i) =>
                    link.url ? (
                        <Button
                            key={i}
                            size="sm"
                            variant={link.active ? 'default' : 'outline'}
                            asChild
                        >
                            <Link href={link.url} preserveScroll>
                                {decodeLabel(link.label)}
                            </Link>
                        </Button>
                    ) : (
                        <Button key={i} size="sm" variant="outline" disabled>
                            {decodeLabel(link.label)}
                        </Button>
                    ),
                )}
            </div>
        </nav>
    );
}

AdminBookings.layout = {
    breadcrumbs: [
        {
            title: 'Bookings',
            href: index(),
        },
    ],
};
