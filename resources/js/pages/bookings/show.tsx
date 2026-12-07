import { Form, Head, Link, usePage } from '@inertiajs/react';
import { ArrowLeft } from 'lucide-react';
import BookingStatusBadge from '@/components/booking-status-badge';
import { Button } from '@/components/ui/button';
import { formatDate, formatPrice } from '@/lib/format';
import { t, tc } from '@/lib/i18n';
import { cancel, index } from '@/routes/bookings';
import type { Booking } from '@/types';

export default function ShowBooking({ booking }: { booking: Booking }) {
    const { auth } = usePage().props;

    return (
        <>
            <Head
                title={t('Booking :reference', {
                    reference: booking.reference,
                })}
            />

            <Link
                href={index()}
                className="mb-6 inline-flex items-center gap-1 text-sm text-muted-foreground hover:text-foreground"
            >
                <ArrowLeft className="size-4" />
                {t('My bookings')}
            </Link>

            <div className="mb-8 flex flex-wrap items-center gap-3">
                <h1 className="text-2xl font-semibold tracking-tight">
                    {t('Booking :reference', { reference: booking.reference })}
                </h1>
                <BookingStatusBadge booking={booking} />
            </div>

            <div className="grid gap-8 lg:grid-cols-[1fr_22rem]">
                <section className="space-y-6 rounded-xl border bg-card p-6">
                    <div>
                        <h2 className="text-lg font-semibold">
                            {booking.hotel?.name}
                        </h2>
                        <p className="text-sm text-muted-foreground">
                            {booking.hotel?.address}, {booking.hotel?.city}
                        </p>
                    </div>

                    <dl className="grid gap-4 text-sm sm:grid-cols-2">
                        <Detail label={t('Room')} value={booking.room_type} />
                        {auth.user.is_admin && (
                            <Detail
                                label={t('Assigned room')}
                                value={t('No. :number', {
                                    number: booking.room ?? '',
                                })}
                            />
                        )}
                        <Detail
                            label={t('Check-in')}
                            value={formatDate(booking.check_in)}
                        />
                        <Detail
                            label={t('Check-out')}
                            value={formatDate(booking.check_out)}
                        />
                        <Detail
                            label={t('Guests')}
                            value={tc(
                                booking.guests,
                                ':count guest',
                                ':count guests',
                            )}
                        />
                        <Detail
                            label={t('Booked for')}
                            value={`${booking.guest_name} (${booking.guest_email})`}
                        />
                    </dl>

                    {booking.can_cancel && (
                        <Form
                            {...cancel.form(booking.reference)}
                            onBefore={() =>
                                confirm(
                                    t(
                                        'Cancel this booking? This cannot be undone.',
                                    ),
                                )
                            }
                            className="border-t pt-6"
                        >
                            {({ processing }) => (
                                <Button
                                    type="submit"
                                    variant="destructive"
                                    disabled={processing}
                                >
                                    {t('Cancel booking')}
                                </Button>
                            )}
                        </Form>
                    )}
                </section>

                <aside className="h-fit space-y-1 rounded-xl border bg-muted/40 p-6 text-sm">
                    <h2 className="mb-3 font-medium">{t('Price details')}</h2>
                    {booking.price_breakdown?.map((night) => (
                        <div key={night.date} className="flex justify-between">
                            <span className="text-muted-foreground">
                                {t('Night of :date', {
                                    date: formatDate(night.date, {
                                        weekday: 'short',
                                        day: 'numeric',
                                        month: 'short',
                                    }),
                                })}
                            </span>
                            <span>{formatPrice(night.price)}</span>
                        </div>
                    ))}
                    <div className="mt-3 flex justify-between border-t pt-3 text-base font-semibold">
                        <span>{t('Total')}</span>
                        <span>{formatPrice(booking.total_price)}</span>
                    </div>
                </aside>
            </div>
        </>
    );
}

function Detail({ label, value }: { label: string; value?: string }) {
    return (
        <div>
            <dt className="text-muted-foreground">{label}</dt>
            <dd className="font-medium">{value}</dd>
        </div>
    );
}
