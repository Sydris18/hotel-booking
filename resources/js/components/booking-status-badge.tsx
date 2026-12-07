import { Badge } from '@/components/ui/badge';
import type { Booking } from '@/types';

export default function BookingStatusBadge({
    booking,
}: {
    booking: Pick<Booking, 'status' | 'status_label'>;
}) {
    return (
        <Badge
            variant={booking.status === 'confirmed' ? 'secondary' : 'outline'}
            className={
                booking.status === 'confirmed'
                    ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300'
                    : 'text-muted-foreground line-through'
            }
        >
            {booking.status_label}
        </Badge>
    );
}
