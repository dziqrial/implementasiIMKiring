# BeanBelt Coffee Shop — Laravel Web App

## Project Overview

**BeanBelt** adalah aplikasi coffee shop berbasis web (mobile-first) menggunakan Laravel. Terinspirasi dari desain Figma yang sudah ada. Fitur utama: order kopi, loyalty program, pick-up store, real-time order tracking.

**Stack:**
- Backend: Laravel 11 (PHP 8.2+)
- Frontend: Blade + Tailwind CSS (mobile-first, ~390px)
- Database: MySQL
- Auth: Laravel Breeze (session-based)
- Real-time: Laravel Echo + Pusher (order status)
- Payment: Midtrans / Stripe (simulasi)
- Map: Leaflet.js (open source, no API key needed)
- Queue: Laravel Queue (database driver)

---

## Color Palette & Design Tokens

```css
--color-primary:     #C49A2A;   /* gold/amber — CTA buttons */
--color-dark:        #3B2F2F;   /* dark brown — header, navbar */
--color-surface:     #5C4A32;   /* medium brown — cards */
--color-bg:          #F5F0E8;   /* cream — page background */
--color-text:        #1A1A1A;   /* near-black */
--color-text-muted:  #7A6A5A;   /* muted brown */
--color-success:     #4CAF77;   /* green — order received */
--color-white:       #FFFFFF;
```

Font: `Inter` (Google Fonts), fallback `sans-serif`.

---

## Database Schema

### Migrations (urutan pembuatan — ikuti urutan ini!)

```
1. users
2. categories
3. products
4. product_customizations  (size, sweetness, shot, syrup, milk, topping)
5. stores
6. loyalty_cards
7. orders
8. order_items
9. order_item_customizations
10. payment_methods
11. promotions
12. inbox_messages
```

### Detail Tabel

#### `users`
```php
$table->id();
$table->string('name');
$table->string('email')->unique();
$table->string('password');
$table->string('phone')->nullable();
$table->string('avatar')->nullable();
$table->integer('bean_points')->default(0);      // loyalty points
$table->timestamps();
```

#### `categories`
```php
$table->id();
$table->string('name');          // Coffee, Otherdrinks, Food, Bean
$table->string('slug')->unique();
$table->string('icon')->nullable();
$table->integer('sort_order')->default(0);
$table->timestamps();
```

#### `products`
```php
$table->id();
$table->foreignId('category_id')->constrained()->cascadeOnDelete();
$table->string('name');
$table->string('slug')->unique();
$table->text('description')->nullable();
$table->string('image')->nullable();
$table->decimal('base_price', 8, 2);
$table->boolean('is_available')->default(true);
$table->boolean('is_recommended')->default(false);
$table->integer('sort_order')->default(0);
$table->timestamps();
```

#### `product_customizations`
```php
$table->id();
$table->foreignId('product_id')->constrained()->cascadeOnDelete();
$table->enum('type', ['size', 'sweetness', 'shot', 'syrup', 'milk', 'topping']);
$table->string('label');         // e.g. "S", "M", "L" / "Non", "Less", "Medium", "Sweet"
$table->decimal('price_add', 8, 2)->default(0);
$table->boolean('is_default')->default(false);
$table->integer('sort_order')->default(0);
$table->timestamps();
```

#### `stores`
```php
$table->id();
$table->string('name');
$table->string('address');
$table->string('city');
$table->decimal('latitude', 10, 8);
$table->decimal('longitude', 11, 8);
$table->time('open_time');       // 06:30
$table->time('close_time');      // 20:00
$table->boolean('is_active')->default(true);
$table->string('phone')->nullable();
$table->string('image')->nullable();
$table->timestamps();
```

#### `loyalty_cards`
```php
$table->id();
$table->foreignId('user_id')->constrained()->cascadeOnDelete();
$table->integer('total_beans')->default(0);   // accumulated total
$table->integer('free_drinks_claimed')->default(0);
$table->timestamps();
```

#### `orders`
```php
$table->id();
$table->string('order_number')->unique();    // #101, #102, ...
$table->foreignId('user_id')->constrained();
$table->foreignId('store_id')->constrained();
$table->foreignId('payment_method_id')->nullable()->constrained();
$table->enum('status', ['received', 'making', 'ready', 'completed', 'cancelled'])->default('received');
$table->datetime('pickup_time')->nullable();
$table->decimal('subtotal', 10, 2);
$table->decimal('discount', 10, 2)->default(0);
$table->decimal('total', 10, 2);
$table->text('comment')->nullable();
$table->timestamps();
```

#### `order_items`
```php
$table->id();
$table->foreignId('order_id')->constrained()->cascadeOnDelete();
$table->foreignId('product_id')->constrained();
$table->string('product_name');    // snapshot nama produk
$table->string('product_image')->nullable();
$table->integer('quantity')->default(1);
$table->decimal('unit_price', 8, 2);
$table->decimal('total_price', 8, 2);
$table->timestamps();
```

#### `order_item_customizations`
```php
$table->id();
$table->foreignId('order_item_id')->constrained()->cascadeOnDelete();
$table->string('type');           // size, sweetness, shot, syrup, milk, topping
$table->string('label');          // S, Non, Shot+1, Vanilla, ...
$table->decimal('price_add', 8, 2)->default(0);
$table->timestamps();
```

#### `payment_methods`
```php
$table->id();
$table->foreignId('user_id')->constrained()->cascadeOnDelete();
$table->enum('type', ['visa', 'mastercard', 'promptpay', 'truemoney']);
$table->string('card_number_last4')->nullable();
$table->string('card_holder')->nullable();
$table->string('card_expiry')->nullable();   // MM/YY
$table->boolean('is_default')->default(false);
$table->timestamps();
```

#### `promotions`
```php
$table->id();
$table->string('title');
$table->text('description')->nullable();
$table->string('image')->nullable();
$table->string('store_name')->nullable();
$table->string('store_address')->nullable();
$table->date('start_date');
$table->date('end_date');
$table->boolean('is_active')->default(true);
$table->timestamps();
```

#### `inbox_messages`
```php
$table->id();
$table->foreignId('user_id')->constrained()->cascadeOnDelete();
$table->string('title');
$table->text('body');
$table->boolean('is_read')->default(false);
$table->enum('type', ['promo', 'order', 'system'])->default('system');
$table->timestamps();
```

---

## Routes Structure

```
/                           → HomeController@index        (guest: landing, auth: dashboard)
/sign-in                    → AuthController@showLogin
/sign-up                    → AuthController@showRegister
/logout                     → AuthController@logout

/menu                       → MenuController@index
/menu/{slug}                → MenuController@show         (product detail)

/stores                     → StoreController@index       (map + list)
/stores/{id}                → StoreController@show

/order                      → OrderController@index       (review order / menu)
/order/store                → OrderController@selectStore
/order/basket               → OrderController@basket
/order/checkout             → OrderController@checkout
/order/{id}/confirmation    → OrderController@confirmation
/order/{id}/status          → OrderController@status

/payment                    → PaymentController@index
/payment/add                → PaymentController@add
/payment/{id}/delete        → PaymentController@destroy

/loyalty                    → LoyaltyController@index

/inbox                      → InboxController@index
/inbox/{id}                 → InboxController@show

/profile                    → ProfileController@index
/profile/edit               → ProfileController@edit

--- Admin Routes (/admin) ---
/admin                      → Admin\DashboardController
/admin/products             → Admin\ProductController (CRUD)
/admin/categories           → Admin\CategoryController (CRUD)
/admin/stores               → Admin\StoreController (CRUD)
/admin/orders               → Admin\OrderController (list + update status)
/admin/promotions           → Admin\PromotionController (CRUD)
/admin/users                → Admin\UserController (list)
```

---

## Pages & Features

### 1. Home Page (`/`)

**Guest state:**
- Header: hamburger menu (kiri)
- Hero card kiri: "Hello! enjoy your day with our coffee."
- Hero card kanan (dark): "Collect your benefit by Pay & Pick-up" + tombol **Join now** → `/sign-up`
- Tombol **Find store** → `/stores`
- Carousel promotions/new stores (swipeable, dots indicator)
- Section **Menu** — 3 item preview + "See all" → `/menu`
- Bottom navbar: Home, Payment, Order, Inbox

**Logged-in state:**
- Hero kiri: "Hello! [Nama]" + subtitle
- Hero kanan (dark): loyalty widget — "Collect X more beans to get 1 free drink" + bean icons (filled/empty) + tombol **Order Now**
- Sisa sama seperti guest
- **Active Order Banner** (muncul jika ada order aktif): "Beanbelt [Store] — Pick up in [time]" + "See Status"

### 2. Sign In (`/sign-in`)

- Field: Email, Password
- Checkbox: Remember me
- Link: Forget password? (→ `/forgot-password`)
- Tombol: **Sign in** (gold, full width)
- Divider: OR
- Tombol: Sign up with Google / Facebook / Apple (outline)
- Footer: "Don't have account? **Sign up**"

### 3. Sign Up (`/sign-up`)

- Field: Name, Email, Password, Confirm Password, Phone (optional)
- Tombol: **Create Account**
- Divider: OR
- Tombol: Sign up with Google / Facebook / Apple

### 4. Menu Page (`/menu`)

- Header: "Review Order" / "Menu"
- Quick actions: **Order again** (outline) + **Favorite** (outline)
- Section **Recommended** — horizontal scroll 3 cards + "See all"
- Category tabs: Coffee | Otherdrinks | Food | Bean (pill tabs, gold active)
- Sub-section per category (Espresso, Drip, dll) — 3 columns grid
- Sticky bottom bar: store info kiri + **Basket** button kanan (badge count)

### 5. Product Detail (`/menu/{slug}`)

**Info screen** (first load):
- Full dark background
- Gambar produk besar (center)
- Nama produk
- Divider
- Deskripsi produk

**Order screen** (scroll down / tap):
- Toggle: **Hot** | **Ice**
- Size selector: S / M / L (dengan harga & icon gelas)
- Sweetness: Non / Less / Medium / Sweet (icon kotak gula)
- Dropdown: Shot / Syrub / Milk / Topping
- Tombol: **Add to Basket** (sticky bottom, gold)
- Harga total real-time update

### 6. Pick-up Store (`/order/store`)

- Header: "Pick-up Store"
- Map (Leaflet.js) — full width ~40% height, pin toko
- Search bar: "Select Store"
- List toko di bawah: nama, jarak, alamat, status OPEN/CLOSED, jam buka

### 7. Basket / Review Order (`/order/basket`)

- Section **Pick up at**: store name + Change button
- Section **Pick up time**: time picker
- Section **Order summary**: item card (gambar, nama, customizations, harga per line item, Edit)
- Tombol **Add item** → kembali ke menu
- Section **Payment**: dropdown pilih payment method
- Section **Comment**: textarea (opsional)
- Footer: Total harga + **Check out** button (gold)

### 8. Order Confirmation (`/order/{id}/confirmation`)

- Halaman kosong putih
- Icon centang hijau (lingkaran)
- Teks: "Your order has been received"
- Tombol: **Check status** → `/order/{id}/status`

### 9. Order Status (`/order/{id}/status`)

- Header: "Status"
- Map (Leaflet.js) — route dari user ke toko
- Card info: Store name, Pick-up time, jam
- Progress stepper: **Received** → **Making** → **Ready** (icon centang saat selesai)
- Order detail: Order #XXX, item list, customizations, harga per line
- Auto-refresh status setiap 10 detik (polling atau pusher)

### 10. Payment (`/payment`)

- Header: "Payment"
- Kartu kredit visual (dark card dengan logo VISA/MC, nomor, nama, expiry)
- Tombol: **Edit** (top right kartu)
- Tombol: **+ Add New Card** (gold, full width)
- List semua kartu user

### 11. Stores (`/stores`)

- Header: "Store"
- Map (Leaflet.js) — full top half, pin semua toko
- Tooltip toko aktif di map
- Search bar: "Select Store"
- List toko: nama, jarak, alamat, OPEN/CLOSED, jam operasional

### 12. Inbox (`/inbox`)

- Header: "Inbox"
- List pesan: icon (promo/order/system), judul, preview body, timestamp, badge unread
- Tap → detail pesan

### 13. Loyalty (`/loyalty`)

- Header: "My Rewards"
- Card loyalty: nama user, total beans
- Bean tracker: 5 beans = 1 free drink, visualisasi progress (icon kopi)
- History redeem
- CTA: **Order Now**

### 14. Profile (`/profile`)

- Avatar + nama + email
- Bean points summary
- Menu list: Edit Profile, My Orders, Payment Methods, Loyalty Card, Help & Support, Logout

### 15. My Orders (`/profile/orders`)

- Tabs: Active | History
- List order card: order number, store, tanggal, items, total, status badge
- Tap → detail / status

---

## Admin Panel

### Dashboard
- Stats: Total orders hari ini, Revenue, Active orders, Registered users
- Recent orders table
- Popular products chart (bar)

### Product Management
- CRUD produk dengan upload gambar
- Manage customizations per produk
- Toggle available/unavailable

### Order Management
- List semua order dengan filter status
- Update status: received → making → ready → completed
- Detail order lengkap

### Store Management
- CRUD toko
- Set koordinat map (klik peta atau input manual)

### Promotion Management
- CRUD promo / banner carousel home

---

## Business Logic

### Loyalty (Bean Points)
- Setiap order: +1 bean
- 5 beans = 1 free drink (otomatis discount saat checkout)
- Bean ditambah di `LoyaltyObserver` saat order status → `completed`

### Order Number
- Format: `#` + 3 digit angka urut per store per hari
- Generate di `OrderService::generateOrderNumber()`

### Basket (Session)
- Basket disimpan di session: `session('basket')`
- Structure:
```php
[
  'store_id' => 1,
  'items' => [
    [
      'product_id' => 5,
      'product_name' => 'Americano',
      'product_image' => 'americano.jpg',
      'temperature' => 'ice',
      'customizations' => [
        ['type' => 'size', 'label' => 'S', 'price_add' => 0],
        ['type' => 'sweetness', 'label' => 'None', 'price_add' => 0],
        ['type' => 'shot', 'label' => 'Shot+1', 'price_add' => 20],
        ['type' => 'syrup', 'label' => 'Vanilla', 'price_add' => 15],
      ],
      'unit_price' => 80,
      'total_price' => 115,
      'quantity' => 1,
    ]
  ],
  'total' => 115,
]
```

### Price Calculation
```php
// OrderService::calculateItemPrice()
$base = $product->base_price;
$sizeVariant = customization size yang dipilih → base price sudah include size
// S = base_price, M = base_price + 15, L = base_price + 30
$customAdd = sum semua price_add selain size
$total = $sizePrice + $customAdd;
```

---

## Seeder Data

### Categories
- Coffee (slug: coffee)
- Otherdrinks (slug: otherdrinks)
- Food (slug: food)
- Bean (slug: bean)

### Products (Espresso)
| Name | Base Price | Recommended |
|------|-----------|-------------|
| Latte | 80 | yes |
| Americano | 80 | yes |
| Cappuccino | 90 | no |
| Caramel Cold Foam | 110 | yes |
| Coffee Brown Sugar | 105 | yes |
| Cold Brew Malt | 100 | yes |

### Products (Drip)
| Name | Base Price |
|------|-----------|
| Cold Foam | 90 |
| Pour Over | 95 |
| Cold Brew | 85 |

### Stores
| Name | Address | Lat | Lng | Open | Close |
|------|---------|-----|-----|------|-------|
| Beanbelt Bang Yai Store | 54/2 Bang Yai, Nonthaburi 11140 | 13.8621 | 100.4200 | 06:30 | 20:00 |
| Beanbelt JAS Bang Bua Thong | 99/1 Bang Bua Thong, Nonthaburi 11110 | 13.9021 | 100.4280 | 06:30 | 20:00 |
| Beanbelt Coffee Store at Siam | 991 Rama 1 Road, Pathumwan, Bangkok 10330 | 13.7466 | 100.5347 | 07:00 | 21:00 |

### Default Product Customizations (Americano)
```
size:      S(+0), M(+15), L(+30)
sweetness: Non(+0), Less(+0), Medium(+0), Sweet(+0)
shot:      Normal(+0), Shot+1(+20), Shot+2(+40)
syrup:     None(+0), Vanilla(+15), Caramel(+15), Hazelnut(+15)
milk:      None(+0), Oat(+20), Almond(+20), Full Cream(+10)
topping:   None(+0), Whipped Cream(+15), Coffee Jelly(+20)
```

---

## Artisan Commands to Run After Setup

```bash
php artisan migrate
php artisan db:seed
php artisan storage:link
php artisan queue:work --daemon   # untuk order status updates
```

---

## File Structure

```
app/
  Http/
    Controllers/
      AuthController.php
      HomeController.php
      MenuController.php
      StoreController.php
      OrderController.php
      PaymentController.php
      LoyaltyController.php
      InboxController.php
      ProfileController.php
      Admin/
        DashboardController.php
        ProductController.php
        CategoryController.php
        StoreController.php
        OrderController.php
        PromotionController.php
    Middleware/
      AdminMiddleware.php
  Models/
    User.php
    Category.php
    Product.php
    ProductCustomization.php
    Store.php
    LoyaltyCard.php
    Order.php
    OrderItem.php
    OrderItemCustomization.php
    PaymentMethod.php
    Promotion.php
    InboxMessage.php
  Services/
    OrderService.php       # createOrder, calculatePrice, generateNumber
    BasketService.php      # add, remove, clear, getTotal
    LoyaltyService.php     # addBean, checkReward, redeemReward
  Observers/
    OrderObserver.php      # trigger loyalty on complete
  Events/
    OrderStatusUpdated.php
  Listeners/
    SendOrderStatusNotification.php

resources/
  views/
    layouts/
      app.blade.php         # main layout (mobile-first, 390px max)
      admin.blade.php
    components/
      navbar-bottom.blade.php
      product-card.blade.php
      store-card.blade.php
      loyalty-widget.blade.php
      order-status-stepper.blade.php
    auth/
      login.blade.php
      register.blade.php
    home/
      index.blade.php
    menu/
      index.blade.php
      show.blade.php        # product detail
    stores/
      index.blade.php
    order/
      store.blade.php       # pick-up store selection
      basket.blade.php      # review & checkout
      confirmation.blade.php
      status.blade.php
    payment/
      index.blade.php
      add.blade.php
    loyalty/
      index.blade.php
    inbox/
      index.blade.php
      show.blade.php
    profile/
      index.blade.php
      edit.blade.php
      orders.blade.php
    admin/
      dashboard.blade.php
      products/
        index.blade.php
        create.blade.php
        edit.blade.php
      orders/
        index.blade.php
        show.blade.php
      stores/
        index.blade.php
      promotions/
        index.blade.php
```

---

## Key Implementation Notes

1. **Mobile-first layout**: semua page max-width 390px, centered di desktop dengan background abu-abu. Gunakan `mx-auto max-w-sm` di wrapper utama.

2. **Bottom navbar** selalu fixed di bawah, 4 icon: Home, Payment, Order, Inbox. Active state: icon gold.

3. **Map**: gunakan Leaflet.js (CDN), tidak perlu API key. Tile layer dari OpenStreetMap.

4. **Basket**: gunakan Laravel Session, bukan database. Hanya persist ke `orders` table saat checkout.

5. **Order status polling**: gunakan `setInterval` 10 detik fetch `/api/orders/{id}/status` → update DOM tanpa reload.

6. **Image upload**: simpan di `storage/app/public/products/` dan `storage/app/public/stores/`. Gunakan `Storage::disk('public')`.

7. **Admin middleware**: cek `user->is_admin` column di tabel users. Tambahkan `boolean('is_admin')->default(false)` ke migration users.

8. **Currency**: tampilkan sebagai `฿{amount}` (Baht Thailand, sesuai desain asli).

9. **Loyalty beans visual**: 5 icon kopi, filled = bean sudah dapat, empty = belum. `bean_points % 5` untuk progress saat ini.

10. **Carousel promotions**: gunakan pure CSS scroll snap atau Alpine.js carousel sederhana. Dots indicator klik untuk navigasi.
