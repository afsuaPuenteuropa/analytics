export type Category = {
    id: number;
    name: string;
    slug: string;
    description: string | null;
    icon: string | null;
    products_count?: number;
};

export type Product = {
    id: number;
    name: string;
    artist: string;
    record_label: string | null;
    release_year: number | null;
    format: string;
    condition: string;
    slug: string;
    sku: string;
    description: string;
    price: string;
    compare_price: string | null;
    stock: number;
    accent_color: string;
    icon: string;
    cover_image_url: string | null;
    is_active: boolean;
    is_featured: boolean;
    category_id: number | null;
    category?: Category | null;
    created_at: string;
};

export type CartItem = {
    id: number;
    quantity: number;
    unit_price: string;
    product: Product;
};

export type OrderItem = {
    id: number;
    product_name: string;
    product_sku: string;
    unit_price: string;
    quantity: number;
    subtotal: string;
    product?: Product | null;
};

export type Order = {
    id: number;
    number: string;
    status: string;
    status_label?: string;
    subtotal: string;
    shipping_cost: string;
    total: string;
    shipping_name: string;
    shipping_email: string;
    shipping_address: string;
    shipping_city: string;
    shipping_postal_code: string;
    shipping_country: string;
    tracking_number?: string | null;
    carrier?: string | null;
    created_at: string;
    placed_at: string | null;
    items?: OrderItem[];
    items_count?: number;
};

export type Paginated<T> = {
    data: T[];
    current_page: number;
    last_page: number;
    from: number | null;
    to: number | null;
    total: number;
    links: { url: string | null; label: string; active: boolean }[];
};

export type Analytic = {
    id: number;
    key: string;
    session_id: string | null;
    metadata: Record<string, unknown> | null;
    path: string | null;
    created_at: string;
    product?: Product | null;
    order?: Order | null;
};
