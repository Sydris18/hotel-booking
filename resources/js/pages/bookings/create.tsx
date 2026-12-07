import { Form, Head, Link, usePage } from '@inertiajs/react';
import { ArrowLeft } from 'lucide-react';
import InputError from '@/components/input-error';
import { Alert, AlertDescription } from '@/components/ui/alert';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { formatDate, formatPrice } from '@/lib/format';
import { t, tc } from '@/lib/i18n';
import { store } from '@/routes/bookings';
import { show } from '@/routes/hotels';
import type { Hotel, Search } from '@/types';

type Props = {
    hotel: Hotel;
    roomType: {
        id: number;
        name: string;
        capacity: number;
        description: string | null;
    };
    search: Search;
    available: boolean;
    prices: { date: string; price: number }[];
    total: number;
};

export default function CreateBooking({
    hotel,
    roomType,
    search,
    available,
    prices,
    total,
}: Props) {
    const { auth } = usePage().props;
    const tooManyGuests = search.guests > roomType.capacity;

    return (
        <>
            <Head title={t('Confirm your booking')} />

            <Link
                href={show(hotel.slug, {
                    query: {
                        check_in: search.check_in,
                        check_out: search.check_out,
                        guests: search.guests,
                    },
                })}
                className="mb-6 inline-flex items-center gap-1 text-sm text-muted-foreground hover:text-foreground"
            >
                <ArrowLeft className="size-4" />
                {t('Back to :hotel', { hotel: hotel.name })}
            </Link>

            <h1 className="mb-8 text-2xl font-semibold tracking-tight">
                {t('Confirm your booking')}
            </h1>

            <div className="grid gap-8 lg:grid-cols-[1fr_22rem]">
                <Form
                    {...store.form()}
                    className="space-y-6 rounded-xl border bg-card p-6"
                >
                    {({ errors, processing }) => (
                        <>
                            <input
                                type="hidden"
                                name="room_type_id"
                                value={roomType.id}
                            />
                            <input
                                type="hidden"
                                name="check_in"
                                value={search.check_in}
                            />
                            <input
                                type="hidden"
                                name="check_out"
                                value={search.check_out}
                            />
                            <input
                                type="hidden"
                                name="guests"
                                value={search.guests}
                            />

                            {(!available || errors.room_type_id) && (
                                <Alert variant="destructive">
                                    <AlertDescription>
                                        {errors.room_type_id ??
                                            t(
                                                'This room is no longer available for these dates. Please pick other dates.',
                                            )}
                                    </AlertDescription>
                                </Alert>
                            )}

                            {(errors.check_in ??
                                errors.check_out ??
                                errors.guests) && (
                                <Alert variant="destructive">
                                    <AlertDescription>
                                        {errors.check_in ??
                                            errors.check_out ??
                                            errors.guests}
                                    </AlertDescription>
                                </Alert>
                            )}

                            <div>
                                <h2 className="font-medium">
                                    {t('Guest details')}
                                </h2>
                                <p className="text-sm text-muted-foreground">
                                    {t(
                                        'The confirmation will be sent to this email address.',
                                    )}
                                </p>
                            </div>

                            <div className="grid gap-2">
                                <Label htmlFor="guest_name">
                                    {t('Full name')}
                                </Label>
                                <Input
                                    id="guest_name"
                                    name="guest_name"
                                    defaultValue={auth.user.name}
                                    autoComplete="name"
                                    required
                                />
                                <InputError message={errors.guest_name} />
                            </div>

                            <div className="grid gap-2">
                                <Label htmlFor="guest_email">
                                    {t('Email')}
                                </Label>
                                <Input
                                    id="guest_email"
                                    name="guest_email"
                                    type="email"
                                    defaultValue={auth.user.email}
                                    autoComplete="email"
                                    required
                                />
                                <InputError message={errors.guest_email} />
                            </div>

                            <Button
                                type="submit"
                                className="w-full"
                                disabled={
                                    processing || !available || tooManyGuests
                                }
                            >
                                {t('Confirm and book')} &middot;{' '}
                                {formatPrice(total)}
                            </Button>
                            <p className="text-center text-xs text-muted-foreground">
                                {t(
                                    'Free cancellation until the day before arrival.',
                                )}
                            </p>
                        </>
                    )}
                </Form>

                <aside className="h-fit space-y-4 rounded-xl border bg-muted/40 p-6">
                    <div>
                        <p className="text-sm text-muted-foreground">
                            {hotel.name}, {hotel.city}
                        </p>
                        <h2 className="text-lg font-semibold">
                            {roomType.name}
                        </h2>
                    </div>

                    <dl className="grid grid-cols-2 gap-y-2 text-sm">
                        <dt className="text-muted-foreground">
                            {t('Check-in')}
                        </dt>
                        <dd className="text-right">
                            {formatDate(search.check_in)}
                        </dd>
                        <dt className="text-muted-foreground">
                            {t('Check-out')}
                        </dt>
                        <dd className="text-right">
                            {formatDate(search.check_out)}
                        </dd>
                        <dt className="text-muted-foreground">{t('Guests')}</dt>
                        <dd className="text-right">
                            {search.guests}
                            {tooManyGuests && (
                                <span className="block text-xs text-destructive">
                                    {t('max :count for this room', {
                                        count: roomType.capacity,
                                    })}
                                </span>
                            )}
                        </dd>
                    </dl>

                    <div className="space-y-1 border-t pt-4 text-sm">
                        {prices.map((night) => (
                            <div
                                key={night.date}
                                className="flex justify-between"
                            >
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
                    </div>

                    <div className="flex justify-between border-t pt-4 font-semibold">
                        <span>
                            {t('Total')} (
                            {tc(prices.length, ':count night', ':count nights')}
                            )
                        </span>
                        <span>{formatPrice(total)}</span>
                    </div>
                </aside>
            </div>
        </>
    );
}
