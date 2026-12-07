import { Head, Link } from '@inertiajs/react';
import { ArrowLeft, MapPin, Users } from 'lucide-react';
import SearchForm from '@/components/search-form';
import { Button } from '@/components/ui/button';
import { formatDate, formatPrice } from '@/lib/format';
import { t, tc } from '@/lib/i18n';
import { home } from '@/routes';
import { create } from '@/routes/bookings';
import { show } from '@/routes/hotels';
import type { Hotel, RoomOffer, Search } from '@/types';

type Props = {
    hotel: Hotel;
    search: Search;
    nights: number;
    offers: RoomOffer[];
};

export default function ShowHotel({ hotel, search, nights, offers }: Props) {
    return (
        <>
            <Head title={hotel.name} />

            <Link
                href={home()}
                className="mb-6 inline-flex items-center gap-1 text-sm text-muted-foreground hover:text-foreground"
            >
                <ArrowLeft className="size-4" />
                {t('All hotels')}
            </Link>

            <header className="mb-8 space-y-2">
                <h1 className="text-3xl font-semibold tracking-tight">
                    {hotel.name}
                </h1>
                <p className="flex items-center gap-1 text-muted-foreground">
                    <MapPin className="size-4" />
                    {hotel.address}, {hotel.city}
                </p>
                {hotel.description && (
                    <p className="max-w-2xl pt-2">{hotel.description}</p>
                )}
            </header>

            <SearchForm
                search={search}
                action={(options) => show(hotel.slug, options)}
            />

            <section className="mt-8">
                <h2 className="mb-1 text-lg font-medium">
                    {t('Available rooms')}
                </h2>
                <p className="mb-4 text-sm text-muted-foreground">
                    {formatDate(search.check_in)} &rarr;{' '}
                    {formatDate(search.check_out)} &middot;{' '}
                    {tc(nights, ':count night', ':count nights')} &middot;{' '}
                    {tc(search.guests, ':count guest', ':count guests')}
                </p>

                {offers.length === 0 && (
                    <p className="rounded-xl border border-dashed p-6 text-center text-muted-foreground">
                        {tc(
                            search.guests,
                            'No room in this hotel can host :count guest.',
                            'No room in this hotel can host :count guests.',
                        )}
                    </p>
                )}

                <div className="space-y-4">
                    {offers.map((offer) => (
                        <article
                            key={offer.room_type_id}
                            className="flex flex-col gap-4 rounded-xl border bg-card p-5 sm:flex-row sm:items-center sm:justify-between"
                        >
                            <div className="space-y-1">
                                <h3 className="font-semibold">{offer.name}</h3>
                                <p className="text-sm text-muted-foreground">
                                    {offer.description}
                                </p>
                                <p className="flex items-center gap-1 text-sm text-muted-foreground">
                                    <Users className="size-4" />
                                    {tc(
                                        offer.capacity,
                                        'Up to :count guest',
                                        'Up to :count guests',
                                    )}
                                </p>
                            </div>

                            <div className="flex items-center gap-6 sm:text-right">
                                <div>
                                    <p className="text-xl font-semibold">
                                        {formatPrice(offer.total)}
                                    </p>
                                    <p className="text-xs text-muted-foreground">
                                        {tc(
                                            nights,
                                            'total for :count night',
                                            'total for :count nights',
                                        )}
                                    </p>
                                    {offer.available_rooms > 0 &&
                                        offer.available_rooms <= 2 && (
                                            <p className="text-xs font-medium text-amber-600">
                                                {tc(
                                                    offer.available_rooms,
                                                    'Only :count room left',
                                                    'Only :count rooms left',
                                                )}
                                            </p>
                                        )}
                                </div>

                                {offer.available_rooms > 0 ? (
                                    <Button asChild>
                                        <Link
                                            href={create({
                                                query: {
                                                    room_type:
                                                        offer.room_type_id,
                                                    check_in: search.check_in,
                                                    check_out: search.check_out,
                                                    guests: search.guests,
                                                },
                                            })}
                                        >
                                            {t('Book')}
                                        </Link>
                                    </Button>
                                ) : (
                                    <Button disabled variant="outline">
                                        {t('Sold out')}
                                    </Button>
                                )}
                            </div>
                        </article>
                    ))}
                </div>
            </section>
        </>
    );
}
