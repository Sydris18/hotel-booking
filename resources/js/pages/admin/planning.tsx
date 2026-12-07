import { Head, Link, router } from '@inertiajs/react';
import { ChevronLeft, ChevronRight } from 'lucide-react';
import { Button } from '@/components/ui/button';
import { addDays, daysBetween, formatDate, parseDate } from '@/lib/format';
import { t, tc } from '@/lib/i18n';
import { cn } from '@/lib/utils';
import { show } from '@/routes/bookings';
import { planning } from '@/routes/admin';

type PlanningBooking = {
    reference: string;
    room_id: number;
    guest_name: string;
    guests: number;
    check_in: string;
    check_out: string;
};

type Props = {
    hotels: { id: number; name: string }[];
    hotelId: number | null;
    from: string;
    days: string[];
    rooms: { id: number; number: string; room_type: string }[];
    bookings: PlanningBooking[];
};

const ROOM_COLUMN = '8rem';

export default function Planning({
    hotels,
    hotelId,
    from,
    days,
    rooms,
    bookings,
}: Props) {
    const today = new Date().toISOString().slice(0, 10);

    function visit(query: { hotel?: number | null; from?: string }) {
        router.get(
            planning({
                query: {
                    hotel: query.hotel ?? hotelId ?? '',
                    from: query.from ?? from,
                },
            }).url,
            {},
            { preserveScroll: true },
        );
    }

    const gridTemplateColumns = `${ROOM_COLUMN} repeat(${days.length}, minmax(3rem, 1fr))`;

    return (
        <>
            <Head title={t('Planning')} />

            <div className="flex flex-col gap-4 p-4">
                <div className="flex flex-wrap items-center gap-2">
                    <select
                        aria-label={t('Hotel')}
                        value={hotelId ?? ''}
                        onChange={(e) =>
                            visit({ hotel: Number(e.target.value) })
                        }
                        className="h-9 rounded-md border border-input bg-transparent px-3 text-sm shadow-xs"
                    >
                        {hotels.map((hotel) => (
                            <option key={hotel.id} value={hotel.id}>
                                {hotel.name}
                            </option>
                        ))}
                    </select>

                    <div className="ml-auto flex items-center gap-2">
                        <Button
                            variant="outline"
                            size="icon"
                            aria-label={t('Previous week')}
                            onClick={() => visit({ from: addDays(from, -7) })}
                        >
                            <ChevronLeft />
                        </Button>
                        <Button
                            variant="outline"
                            onClick={() => visit({ from: today })}
                        >
                            {t('Today')}
                        </Button>
                        <Button
                            variant="outline"
                            size="icon"
                            aria-label={t('Next week')}
                            onClick={() => visit({ from: addDays(from, 7) })}
                        >
                            <ChevronRight />
                        </Button>
                    </div>
                </div>

                <div className="overflow-x-auto rounded-xl border">
                    <div
                        className="grid min-w-[56rem] text-xs"
                        style={{ gridTemplateColumns }}
                    >
                        <div className="sticky left-0 z-10 border-b bg-background p-2 font-medium">
                            {t('Room')}
                        </div>
                        {days.map((day) => {
                            const weekday = parseDate(day).getUTCDay();

                            return (
                                <div
                                    key={day}
                                    className={cn(
                                        'border-b border-l p-2 text-center',
                                        (weekday === 0 || weekday === 6) &&
                                            'bg-muted/60',
                                        day === today &&
                                            'font-semibold text-primary',
                                    )}
                                >
                                    {formatDate(day, { weekday: 'short' })}
                                    <span className="block text-sm">
                                        {formatDate(day, {
                                            day: 'numeric',
                                            month: 'short',
                                        })}
                                    </span>
                                </div>
                            );
                        })}

                        {rooms.map((room, index) => {
                            const row = index + 2;

                            return [
                                <div
                                    key={`room-${room.id}`}
                                    style={{ gridRow: row, gridColumn: 1 }}
                                    className="sticky left-0 z-10 border-b bg-background p-2"
                                >
                                    <span className="font-medium">
                                        {room.number}
                                    </span>
                                    <span className="block truncate text-muted-foreground">
                                        {room.room_type}
                                    </span>
                                </div>,
                                ...days.map((day, column) => (
                                    <div
                                        key={`cell-${room.id}-${day}`}
                                        style={{
                                            gridRow: row,
                                            gridColumn: column + 2,
                                        }}
                                        className="border-b border-l"
                                    />
                                )),
                                ...bookings
                                    .filter(
                                        (booking) =>
                                            booking.room_id === room.id,
                                    )
                                    .map((booking) => (
                                        <BookingBar
                                            key={booking.reference}
                                            booking={booking}
                                            row={row}
                                            from={from}
                                            dayCount={days.length}
                                        />
                                    )),
                            ];
                        })}
                    </div>
                </div>

                {rooms.length === 0 && (
                    <p className="text-sm text-muted-foreground">
                        {t('This hotel has no room yet.')}
                    </p>
                )}
            </div>
        </>
    );
}

function BookingBar({
    booking,
    row,
    from,
    dayCount,
}: {
    booking: PlanningBooking;
    row: number;
    from: string;
    dayCount: number;
}) {
    const start = Math.max(0, daysBetween(from, booking.check_in));
    const end = Math.min(dayCount, daysBetween(from, booking.check_out));
    const startsBefore = booking.check_in < from;
    const endsAfter = daysBetween(from, booking.check_out) > dayCount;

    return (
        <Link
            href={show(booking.reference)}
            title={`${booking.guest_name}, ${tc(booking.guests, ':count guest', ':count guests')}, ${booking.reference}`}
            style={{ gridRow: row, gridColumn: `${start + 2} / ${end + 2}` }}
            className={cn(
                'z-0 my-1.5 flex items-center truncate rounded-md bg-sky-600 px-2 font-medium text-white hover:bg-sky-700',
                startsBefore && 'rounded-l-none',
                endsAfter && 'rounded-r-none',
            )}
        >
            {booking.guest_name}
        </Link>
    );
}

Planning.layout = {
    breadcrumbs: [
        {
            title: 'Planning',
            href: planning(),
        },
    ],
};
