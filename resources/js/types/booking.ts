export type Hotel = {
    id: number;
    name: string;
    slug: string;
    city: string;
    address: string;
    description: string | null;
    min_price?: number;
    rooms_count?: number;
};

export type Search = {
    check_in: string;
    check_out: string;
    guests: number;
    city: string | null;
};

export type RoomOffer = {
    room_type_id: number;
    name: string;
    description: string | null;
    capacity: number;
    available_rooms: number;
    total: number;
};

export type BookingStatus = 'confirmed' | 'cancelled';

export type Booking = {
    reference: string;
    status: BookingStatus;
    status_label: string;
    check_in: string;
    check_out: string;
    nights: number;
    guests: number;
    guest_name: string;
    guest_email: string;
    total_price: number;
    can_cancel: boolean;
    cancelled_at: string | null;
    created_at: string | null;
    hotel?: Pick<Hotel, 'name' | 'slug' | 'city' | 'address'>;
    room_type?: string;
    room?: string;
    price_breakdown?: { date: string; price: number }[];
};

export type Paginated<T> = {
    data: T[];
    meta: {
        current_page: number;
        last_page: number;
        from: number | null;
        to: number | null;
        total: number;
        links: { url: string | null; label: string; active: boolean }[];
    };
};
