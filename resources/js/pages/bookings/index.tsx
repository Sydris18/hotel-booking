import { Head, Link } from '@inertiajs/react';
import BookingStatusBadge from '@/components/booking-status-badge';
import { Button } from '@/components/ui/button';
import { formatDate, formatPrice } from '@/lib/format';
import { t, tc } from '@/lib/i18n';
import { home } from '@/routes';
import { show } from '@/routes/bookings';
import type { Booking } from '@/types';

export default function MyBookings({ bookings }: { bookings: Booking[] }) {
    const today = new Date().toISOString().slice(0, 10);
    const upcoming = bookings
        .filter((booking) => booking.check_out >= today)
        .reverse();
    const past = bookings.filter((booking) => booking.check_out < today);

    return (
        <>
            <Head title={t('My bookings')} />

            <h1 className="mb-8 text-2xl font-semibold tracking-tight">
                {t('My bookings')}
            </h1>

            {bookings.length === 0 && (
                <div className="rounded-xl border border-dashed p-10 text-center">
                    <p className="mb-4 text-muted-foreground">
                        {t('You have no booking yet.')}
                    </p>
                    <Button asChild>
                        <Link href={home()}>{t('Find a hotel')}</Link>
                    </Button>
                </div>
            )}

            <BookingList title={t('Upcoming')} bookings={upcoming} />
            <BookingList title={t('Past stays')} bookings={past} />
        </>
    );
}

function BookingList({
    title,
    bookings,
}: {
    title: string;
    bookings: Booking[];
}) {
    if (bookings.length === 0) {
        return null;
    }

    return (
        <section className="mb-10">
            <h2 className="mb-3 text-lg font-medium">{title}</h2>
            <ul className="divide-y rounded-xl border bg-card">
                {bookings.map((booking) => (
                    <li key={booking.reference}>
                        <Link
                            href={show(booking.reference)}
                            className="flex flex-col gap-2 p-4 hover:bg-muted/50 sm:flex-row sm:items-center sm:justify-between"
                        >
                            <div>
                                <p className="font-medium">
                                    {booking.hotel?.name}{' '}
                                    <span className="font-normal text-muted-foreground">
                                        &middot; {booking.room_type}
                                    </span>
                                </p>
                                <p className="text-sm text-muted-foreground">
                                    {formatDate(booking.check_in)} &rarr;{' '}
                                    {formatDate(booking.check_out)} (
                                    {tc(
                                        booking.nights,
                                        ':count night',
                                        ':count nights',
                                    )}
                                    )
                                </p>
                            </div>
                            <div className="flex items-center gap-4">
                                <span className="text-sm text-muted-foreground">
                                    {booking.reference}
                                </span>
                                <span className="font-medium">
                                    {formatPrice(booking.total_price)}
                                </span>
                                <BookingStatusBadge booking={booking} />
                            </div>
                        </Link>
                    </li>
                ))}
            </ul>
        </section>
    );
}
