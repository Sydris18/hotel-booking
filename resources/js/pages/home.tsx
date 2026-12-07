import { Head, Link } from '@inertiajs/react';
import { BedDouble, MapPin } from 'lucide-react';
import SearchForm from '@/components/search-form';
import { formatPrice, pluralize } from '@/lib/format';
import { home } from '@/routes';
import { show } from '@/routes/hotels';
import type { Hotel, Search } from '@/types';

type Props = {
    hotels: Hotel[];
    cities: string[];
    search: Search;
};

export default function Home({ hotels, cities, search }: Props) {
    const stayQuery = {
        check_in: search.check_in,
        check_out: search.check_out,
        guests: search.guests,
    };

    return (
        <>
            <Head title="Find a hotel" />

            <section className="mb-10 space-y-6">
                <div className="max-w-2xl space-y-2">
                    <h1 className="text-3xl font-semibold tracking-tight">
                        Find your next stay
                    </h1>
                    <p className="text-muted-foreground">
                        Pick your dates, compare room types and book in a couple
                        of clicks.
                    </p>
                </div>

                <SearchForm search={search} action={home} cities={cities} />
            </section>

            <section>
                <h2 className="mb-4 text-lg font-medium">
                    {search.city
                        ? `Hotels in ${search.city}`
                        : 'All our hotels'}
                </h2>

                {hotels.length === 0 ? (
                    <p className="text-muted-foreground">
                        No hotel matches your search.
                    </p>
                ) : (
                    <div className="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                        {hotels.map((hotel) => (
                            <Link
                                key={hotel.id}
                                href={show(hotel.slug, { query: stayQuery })}
                                className="group overflow-hidden rounded-xl border bg-card transition hover:shadow-md"
                            >
                                <div className="flex h-36 items-end bg-gradient-to-br from-slate-700 to-slate-500 p-4 text-white dark:from-slate-800 dark:to-slate-600">
                                    <span className="flex items-center gap-1 text-sm font-medium">
                                        <MapPin className="size-4" />
                                        {hotel.city}
                                    </span>
                                </div>
                                <div className="space-y-2 p-4">
                                    <h3 className="font-semibold group-hover:underline">
                                        {hotel.name}
                                    </h3>
                                    <p className="line-clamp-2 text-sm text-muted-foreground">
                                        {hotel.description}
                                    </p>
                                    <div className="flex items-center justify-between pt-2 text-sm">
                                        <span className="flex items-center gap-1 text-muted-foreground">
                                            <BedDouble className="size-4" />
                                            {pluralize(
                                                hotel.rooms_count ?? 0,
                                                'room',
                                            )}
                                        </span>
                                        {hotel.min_price !== undefined && (
                                            <span>
                                                from{' '}
                                                <strong>
                                                    {formatPrice(
                                                        hotel.min_price,
                                                    )}
                                                </strong>{' '}
                                                / night
                                            </span>
                                        )}
                                    </div>
                                </div>
                            </Link>
                        ))}
                    </div>
                )}
            </section>
        </>
    );
}
