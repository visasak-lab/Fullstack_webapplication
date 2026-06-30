# Design Document: Vue.js Frontend SPA — E-Commerce System

## Overview

This document describes the technical design for the **Vue.js 3 customer-facing SPA** of the e-commerce system. The frontend is a standalone Vite-built application living in a separate `frontend/` directory. It communicates exclusively with the Laravel API at `http://localhost:8000/api` and covers every customer-facing page: home, product listing, product detail, register/login, wishlist, cart, checkout, order history, and profile.

The frontend uses **Vue 3 Composition API**, **Vue Router 4** (with navigation guards), **Pinia** (state management), **Axios** (API layer with automatic Bearer-token injection), and **Tailwind CSS** (styling). Authentication state persists across page refreshes via a token stored in `localStorage`.

---

## Architecture

```mermaid
graph TD
    subgraph Browser
        Router[Vue Router 4]
        Pages[Page Components]
        Shared[Shared / Layout Components]
        Stores[Pinia Stores]
        AxiosInst[Axios Instance]
    end

    Router --> Pages
    Pages --> Shared
    Pages --> Stores
    Stores --> AxiosInst
    AxiosInst -->|HTTP / Bearer token| API[Laravel API :8000/api]
```

---

## Project Structure

```
frontend/
├── index.html
├── vite.config.js
├── tailwind.config.js
├── postcss.config.js
├── package.json
└── src/
    ├── main.js                  # App bootstrap
    ├── App.vue                  # Root component + RouterView
    ├── router/
    │   └── index.js             # Route definitions + navigation guard
    ├── stores/
    │   ├── auth.js              # Pinia: auth state & actions
    │   ├── cart.js              # Pinia: cart state & actions
    │   ├── wishlist.js          # Pinia: wishlist state & actions
    │   ├── products.js          # Pinia: product/category state
    │   └── orders.js            # Pinia: order history state
    ├── api/
    │   └── axios.js             # Axios instance + interceptors
    ├── pages/
    │   ├── HomePage.vue
    │   ├── ProductListPage.vue
    │   ├── ProductDetailPage.vue
    │   ├── LoginPage.vue
    │   ├── RegisterPage.vue
    │   ├── WishlistPage.vue
    │   ├── CartPage.vue
    │   ├── CheckoutPage.vue
    │   ├── OrderHistoryPage.vue
    │   ├── OrderDetailPage.vue
    │   └── ProfilePage.vue
    ├── components/
    │   ├── layout/
    │   │   ├── NavBar.vue
    │   │   └── Footer.vue
    │   ├── common/
    │   │   ├── AppButton.vue
    │   │   ├── AppInput.vue
    │   │   ├── AppPagination.vue
    │   │   ├── AppNotification.vue
    │   │   └── AppSpinner.vue
    │   ├── product/
    │   │   ├── ProductCard.vue
    │   │   ├── ProductGrid.vue
    │   │   ├── ProductFilters.vue
    │   │   └── ProductImageGallery.vue
    │   ├── cart/
    │   │   ├── CartItem.vue
    │   │   └── CartSummary.vue
    │   ├── order/
    │   │   ├── OrderCard.vue
    │   │   └── OrderItemRow.vue
    │   └── review/
    │       ├── ReviewList.vue
    │       ├── ReviewCard.vue
    │       └── ReviewForm.vue
    └── composables/
        ├── useNotification.js
        └── useDebounce.js
```

---

## Components and Interfaces

### Component Hierarchy

```
App.vue
└── NavBar.vue
└── RouterView
    ├── HomePage.vue
    │   ├── ProductGrid.vue → ProductCard.vue (×n)
    │   └── CategoryStrip (inline list)
    ├── ProductListPage.vue
    │   ├── ProductFilters.vue
    │   ├── ProductGrid.vue → ProductCard.vue (×n)
    │   └── AppPagination.vue
    ├── ProductDetailPage.vue
    │   ├── ProductImageGallery.vue
    │   ├── ReviewList.vue → ReviewCard.vue (×n)
    │   └── ReviewForm.vue   (auth only)
    ├── LoginPage.vue
    │   └── AppInput.vue (×2)
    ├── RegisterPage.vue
    │   └── AppInput.vue (×3)
    ├── WishlistPage.vue
    │   └── ProductCard.vue (×n, with remove button)
    ├── CartPage.vue
    │   ├── CartItem.vue (×n)
    │   └── CartSummary.vue
    ├── CheckoutPage.vue
    │   └── CartSummary.vue (read-only)
    ├── OrderHistoryPage.vue
    │   ├── OrderCard.vue (×n)
    │   └── AppPagination.vue
    ├── OrderDetailPage.vue
    │   └── OrderItemRow.vue (×n)
    └── ProfilePage.vue
        └── AppInput.vue (×n)
└── Footer.vue
└── AppNotification.vue (global toast overlay via Teleport)
```

### `AppInput.vue`

**Purpose**: Reusable form field with label and inline error display.

**Interface**:
```typescript
interface AppInputProps {
  modelValue: string
  label: string
  type?: string          // default 'text'
  error?: string         // per-field validation error message
  placeholder?: string
}
// Emits: 'update:modelValue'
```

**Responsibilities**:
- Renders label, input element, and an error span below when `error` is non-empty
- Supports `v-model` via `modelValue` + `update:modelValue`

### `AppPagination.vue`

**Purpose**: Generic pagination control used on product list and order history pages.

**Interface**:
```typescript
interface AppPaginationProps {
  currentPage: number
  lastPage: number
}
// Emits: 'page-change' (newPage: number)
```

**Responsibilities**:
- Renders prev/next buttons and numbered page buttons
- Disables prev on page 1, next on last page
- Emits `page-change` without mutating store directly

### `ProductCard.vue`

**Purpose**: Compact product display used in grids and wishlist.

**Interface**:
```typescript
interface ProductCardProps {
  product: {
    id: number
    name: string
    price: number
    primary_image_url: string
    average_rating: number
  }
  showRemoveButton?: boolean  // for wishlist view
}
// Emits: 'add-to-cart' (productId: number), 'remove' (productId: number)
```

### `ProductFilters.vue`

**Purpose**: Search, category, and price-range filter controls.

**Interface**:
```typescript
interface ProductFiltersProps {
  categories: Array<{ id: number; name: string }>
  currentFilters: {
    search: string
    category_id: number | null
    min_price: number | null
    max_price: number | null
  }
}
// Emits: 'filter-change' ({ key: string, value: any })
```

### `CartItem.vue`

**Purpose**: Single row in the cart showing product info, quantity stepper, subtotal.

**Interface**:
```typescript
interface CartItemProps {
  item: {
    id: number          // cart_item_id
    product_id: number
    name: string
    price: number
    quantity: number
    subtotal: number
    primary_image_url: string
  }
}
// Emits: 'update-quantity' (cartItemId, qty), 'remove' (cartItemId)
```

### `ReviewForm.vue`

**Purpose**: Star-rating selector + optional comment textarea for submitting reviews.

**Interface**:
```typescript
interface ReviewFormProps {
  productId: number
}
// Emits: 'submitted' ()
```

---

## Data Models

These are the client-side data shapes used in Pinia stores and component props. They mirror the API response structure.

### `Product` (list view)
```typescript
interface Product {
  id: number
  name: string
  price: number            // decimal, 2 decimal places
  category: { id: number; name: string }
  primary_image_url: string
  average_rating: number   // 0–5
}
```

### `ProductDetail` (detail view — extends Product)
```typescript
interface ProductDetail extends Product {
  description: string
  stock: number
  images: Array<{ id: number; url: string }>
  reviews: Review[]
}
```

### `CartItem`
```typescript
interface CartItem {
  id: number              // cart_item_id
  product_id: number
  name: string
  price: number
  quantity: number
  subtotal: number        // price × quantity
  primary_image_url: string
}
```

### `CartState`
```typescript
interface CartState {
  items: CartItem[]
  cart_total: number
}
```

### `WishlistItem`
```typescript
interface WishlistItem {
  product_id: number
  name: string
  price: number
  primary_image_url: string
}
```

### `Order` (list view)
```typescript
interface Order {
  id: number
  total_amount: number
  status: 'pending' | 'processing' | 'completed' | 'cancelled'
  created_at: string      // ISO 8601
}
```

### `OrderDetail` (extends Order)
```typescript
interface OrderDetail extends Order {
  items: Array<{
    product_id: number
    name: string
    quantity: number
    unit_price: number
    subtotal: number
  }>
}
```

### `Review`
```typescript
interface Review {
  id: number
  reviewer_name: string
  rating: number           // 1–5
  comment: string | null
  created_at: string
}
```

### `PaginationMeta`
```typescript
interface PaginationMeta {
  current_page: number
  last_page: number
  per_page: number
  total: number
}
```

### `User`
```typescript
interface User {
  id: number
  name: string
  email: string
  created_at: string
}
```

---

## Vue Router 4 — Routes & Navigation Guard

### Route Table

| Path | Component | `meta.requiresAuth` | `meta.guestOnly` |
|------|-----------|:---:|:---:|
| `/` | `HomePage` | — | — |
| `/products` | `ProductListPage` | — | — |
| `/products/:id` | `ProductDetailPage` | — | — |
| `/login` | `LoginPage` | — | ✓ |
| `/register` | `RegisterPage` | — | ✓ |
| `/wishlist` | `WishlistPage` | ✓ | — |
| `/cart` | `CartPage` | ✓ | — |
| `/checkout` | `CheckoutPage` | ✓ | — |
| `/orders` | `OrderHistoryPage` | ✓ | — |
| `/orders/:id` | `OrderDetailPage` | ✓ | — |
| `/profile` | `ProfilePage` | ✓ | — |
| `/:pathMatch(.*)` | redirect → `/` | — | — |

### Navigation Guard (`src/router/index.js`)

```javascript
router.beforeEach((to, _from) => {
  const auth = useAuthStore()

  if (to.meta.requiresAuth && !auth.isLoggedIn) {
    // Save intended destination for post-login redirect
    return { path: '/login', query: { redirect: to.fullPath } }
  }

  if (to.meta.guestOnly && auth.isLoggedIn) {
    return { path: '/' }
  }
})
```

---

## Axios Instance Configuration (`src/api/axios.js`)

```javascript
import axios from 'axios'

const api = axios.create({
  baseURL: 'http://localhost:8000/api',
  headers: {
    'Content-Type': 'application/json',
    Accept: 'application/json',
  },
})

// ── Request interceptor: inject Bearer token ──────────────────────────────
api.interceptors.request.use((config) => {
  const token = localStorage.getItem('sanctum_token')
  if (token) {
    config.headers.Authorization = `Bearer ${token}`
  }
  return config
})

// ── Response interceptor: handle token expiry globally ───────────────────
api.interceptors.response.use(
  (response) => response,
  (error) => {
    if (error.response?.status === 401) {
      localStorage.removeItem('sanctum_token')
      // Hard redirect to avoid Vue Router import-cycle issues during setup
      window.location.href = '/login'
    }
    return Promise.reject(error)
  }
)

export default api
```

All stores import `api` from this module. No component or composable calls `axios` directly.

---

## Pinia Store Modules

### `stores/auth.js`

```javascript
export const useAuthStore = defineStore('auth', () => {
  // ── State ──────────────────────────────────────────────
  const token = ref(localStorage.getItem('sanctum_token') ?? null)
  const user  = ref(null)

  // ── Getters ────────────────────────────────────────────
  const isLoggedIn = computed(() => !!token.value)

  // ── Actions ────────────────────────────────────────────
  async function login(credentials) {
    const { data } = await api.post('/login', credentials)
    token.value = data.data.token
    user.value  = data.data.user
    localStorage.setItem('sanctum_token', token.value)
  }

  async function register(payload) {
    const { data } = await api.post('/register', payload)
    token.value = data.data.token
    user.value  = data.data.user
    localStorage.setItem('sanctum_token', token.value)
  }

  async function logout() {
    await api.post('/logout').catch(() => {})  // best-effort
    token.value = null
    user.value  = null
    localStorage.removeItem('sanctum_token')
  }

  async function fetchProfile() {
    const { data } = await api.get('/profile')
    user.value = data.data
  }

  async function updateProfile(payload) {
    const { data } = await api.put('/profile', payload)
    user.value = data.data
  }

  async function changePassword(payload) {
    await api.post('/profile/change-password', payload)
  }

  return { token, user, isLoggedIn, login, register, logout, fetchProfile, updateProfile, changePassword }
})
```

### `stores/products.js`

```javascript
// State shape
{
  products: Product[],
  categories: Category[],
  currentProduct: ProductDetail | null,
  pagination: PaginationMeta,
  filters: { search, category_id, min_price, max_price, page },
  loading: boolean,
  error: string | null,
}

// Key actions
fetchCategories()                   // GET /api/categories
fetchProducts(filters?)             // GET /api/products?...
fetchProductById(id)                // GET /api/products/:id
setFilter(key, value)               // mutate filters → re-fetch (page reset to 1)
setPage(page)                       // mutate page → re-fetch
submitReview(productId, payload)    // POST /api/products/:id/reviews
```

### `stores/cart.js`

```javascript
// State shape
{ items: CartItem[], cartTotal: number, loading: boolean }

// Key actions
fetchCart()                         // GET    /api/cart
addItem(productId, quantity)        // POST   /api/cart
updateItem(cartItemId, quantity)    // PUT    /api/cart/:id
removeItem(cartItemId)              // DELETE /api/cart/:id
clearLocalCart()                    // reset state without API call (called on logout)
```

### `stores/wishlist.js`

```javascript
// State shape
{ items: WishlistItem[], loading: boolean }

// Key actions
fetchWishlist()                     // GET    /api/wishlist
addItem(productId)                  // POST   /api/wishlist/:product_id
removeItem(productId)               // DELETE /api/wishlist/:product_id
isInWishlist(productId)             // computed: boolean
```

### `stores/orders.js`

```javascript
// State shape
{
  orders: Order[],
  currentOrder: OrderDetail | null,
  pagination: PaginationMeta,
  loading: boolean,
}

// Key actions
fetchOrders(page)                   // GET  /api/orders?page=
fetchOrderById(id)                  // GET  /api/orders/:id
checkout()                          // POST /api/checkout → returns { order_id }
```

---

## API Endpoint Mapping

| Page / Feature | Method | Endpoint | Auth Required |
|---|---|---|:---:|
| Home — categories | GET | `/api/categories` | No |
| Home — featured products | GET | `/api/products?page=1` | No |
| Product List — filtered | GET | `/api/products?search=&category_id=&min_price=&max_price=&page=` | No |
| Product Detail | GET | `/api/products/:id` | No |
| Product Reviews | GET | `/api/products/:id/reviews?page=` | No |
| Submit Review | POST | `/api/products/:id/reviews` | Yes |
| Register | POST | `/api/register` | No |
| Login | POST | `/api/login` | No |
| Logout | POST | `/api/logout` | Yes |
| Get Profile | GET | `/api/profile` | Yes |
| Update Profile | PUT | `/api/profile` | Yes |
| Change Password | POST | `/api/profile/change-password` | Yes |
| Get Wishlist | GET | `/api/wishlist` | Yes |
| Add to Wishlist | POST | `/api/wishlist/:product_id` | Yes |
| Remove from Wishlist | DELETE | `/api/wishlist/:product_id` | Yes |
| Get Cart | GET | `/api/cart` | Yes |
| Add to Cart | POST | `/api/cart` | Yes |
| Update Cart Item | PUT | `/api/cart/:cart_item_id` | Yes |
| Remove Cart Item | DELETE | `/api/cart/:cart_item_id` | Yes |
| Checkout | POST | `/api/checkout` | Yes |
| Order History | GET | `/api/orders?page=` | Yes |
| Order Detail | GET | `/api/orders/:id` | Yes |

---

## Key Data Flows

### 1. Login Flow

```mermaid
sequenceDiagram
    participant U as User
    participant LP as LoginPage
    participant Auth as authStore
    participant API as Axios / API

    U->>LP: Fill email + password, click Login
    LP->>Auth: login({ email, password })
    Auth->>API: POST /api/login
    API-->>Auth: { data: { token, user } }
    Auth->>Auth: localStorage.setItem('sanctum_token', token)
    Auth->>Auth: state.token = token; state.user = user
    Auth-->>LP: resolved
    LP->>Router: push(redirect || '/')
```

On 401/422: `authStore.login()` rejects; `LoginPage` maps `error.response.data.errors` to per-field messages.

---

### 2. Add-to-Cart Flow

```mermaid
sequenceDiagram
    participant U as User
    participant PC as ProductCard / DetailPage
    participant Cart as cartStore
    participant API as Axios / API
    participant Toast as AppNotification

    U->>PC: Click "Add to Cart"
    PC->>Cart: addItem(productId, quantity)
    Cart->>API: POST /api/cart { product_id, quantity }
    API-->>Cart: { data: { items, cart_total } }
    Cart->>Cart: state.items = items; state.cartTotal = cart_total
    Cart-->>PC: resolved
    PC->>Toast: notify("Added to cart", "success")
```

On 422 stock error: `ProductCard` displays the API error message inline.

---

### 3. Checkout Flow

```mermaid
sequenceDiagram
    participant U as User
    participant CK as CheckoutPage
    participant Ord as ordersStore
    participant Cart as cartStore
    participant API as Axios / API

    U->>CK: Click "Place Order"
    CK->>Ord: checkout()
    Ord->>API: POST /api/checkout
    API-->>Ord: { data: { id, total_amount, status } }
    Ord->>Cart: clearLocalCart()
    Ord-->>CK: { orderId }
    CK->>CK: Show success: "Your order #42 has been placed!"
    Note over CK: After 2 s, router.push('/orders/42')
```

On 422 (stock / empty cart): `CheckoutPage` renders the error list from the API response.

---

### 4. Logout Flow

```mermaid
sequenceDiagram
    participant U as User
    participant Nav as NavBar
    participant Auth as authStore
    participant Cart as cartStore
    participant Wish as wishlistStore
    participant Router as Vue Router

    U->>Nav: Click "Logout"
    Nav->>Auth: logout()
    Auth->>API: POST /api/logout (best-effort)
    Auth->>Auth: localStorage.removeItem('sanctum_token')
    Auth->>Auth: token = null; user = null
    Auth->>Cart: clearLocalCart()
    Auth->>Wish: items = []
    Auth-->>Nav: resolved
    Nav->>Router: push('/')
```

---

### 5. Product Filtering Flow

```mermaid
sequenceDiagram
    participant U as User
    participant PF as ProductFilters
    participant Prod as productsStore
    participant API as Axios / API

    U->>PF: Type in search box (debounced 400 ms)
    PF->>Prod: setFilter('search', term)
    Prod->>Prod: filters.search = term; filters.page = 1
    Prod->>API: GET /api/products?search=term&page=1
    API-->>Prod: { data: { data: products[], meta: pagination } }
    Prod->>Prod: state.products = products; state.pagination = meta
    Prod-->>PF: reactive update → ProductGrid re-renders
```

Category and price-range filters follow the same pattern, merged into one request.

---

## Page-Level Design Details

### HomePage

- On `onMounted`, dispatches `fetchCategories()` and `fetchProducts({ page: 1 })` in parallel via `Promise.all`.
- Renders a hero banner, a horizontal category strip (each category links to `/products?category_id=X`), and a `ProductGrid` of the first page of products.
- "View All Products" button navigates to `/products`.
- No authentication required.

### ProductListPage

- Reads initial filter values from URL query string on mount (supports bookmark/share links).
- `ProductFilters` emits `filter-change`; the page calls `productsStore.setFilter()` which resets page to 1.
- Search input is debounced (400 ms) via `useDebounce` composable.
- `AppPagination` fetches new page via `productsStore.setPage(n)`.
- On API error, displays an inline error banner without reloading.

### ProductDetailPage

- Fetches product by `:id` param. Displays an inline "Product not found" message on 404.
- `ProductImageGallery` shows a large main image and a thumbnail strip; clicking a thumbnail swaps the main image.
- "Add to Cart" wires to `cartStore.addItem(product.id, 1)`.
- Heart toggle wires to `wishlistStore.addItem` / `wishlistStore.removeItem`; icon state reflects `wishlistStore.isInWishlist(id)`.
- `ReviewForm` renders only when `authStore.isLoggedIn` is `true`.

### LoginPage / RegisterPage

- On 422, maps `error.response.data.errors` (Laravel validation bag) to per-field `AppInput` error props.
- On success, redirects to `route.query.redirect` or `/`.
- Already-authenticated users are redirected away from these pages by the `guestOnly` guard.

### WishlistPage

- `onMounted` → `wishlistStore.fetchWishlist()`.
- Each `ProductCard` renders a remove button; click calls `wishlistStore.removeItem(productId)`.
- Shows empty-state illustration when `wishlistStore.items.length === 0`.

### CartPage

- `onMounted` → `cartStore.fetchCart()`.
- Quantity stepper in `CartItem` is debounced 300 ms to batch rapid +/- taps into a single PUT request.
- `CartSummary` shows line subtotals and cart total from store state.
- "Proceed to Checkout" button navigates to `/checkout` (guard ensures auth).

### CheckoutPage

- Renders a read-only `CartSummary` showing what will be ordered.
- "Place Order" calls `ordersStore.checkout()`.
- On success: shows full-width confirmation with order ID; auto-navigates to `/orders/:id` after 2 seconds.
- On failure: renders the API error list (e.g., out-of-stock items) as a red alert.

### OrderHistoryPage

- `onMounted` → `ordersStore.fetchOrders(1)`.
- `OrderCard` rows are clickable links to `/orders/:id`.
- `AppPagination` at bottom fetches subsequent pages.

### OrderDetailPage

- Fetches order by `:id` param.
- Displays 403 message if order doesn't belong to current user; 404 message if order doesn't exist.
- Status badge uses color coding: `pending` → yellow, `processing` → blue, `completed` → green, `cancelled` → red.

### ProfilePage

- Two independent sections: **Account Info** (name, email) and **Change Password**.
- Each section has its own `loading` ref, error state, and submit button.
- Success toast appears on each successful save via `useNotification`.

---

## Error Handling

### Error Scenario 1: Unauthenticated Request (401)

**Condition**: API returns 401 (token expired or revoked).  
**Response**: Axios response interceptor clears `localStorage`, resets auth state, and hard-redirects to `/login`.  
**Recovery**: User logs in again; after login they are redirected to the originally intended route via `?redirect=` query param.

### Error Scenario 2: Form Validation Error (422)

**Condition**: User submits invalid form data (registration, login, profile, review).  
**Response**: Component catches the error, reads `error.response.data.errors`, and maps each field key to the corresponding `AppInput`'s `error` prop.  
**Recovery**: User corrects the fields and resubmits; error messages clear on the next successful submission.

### Error Scenario 3: Stock Conflict (422 on cart / checkout)

**Condition**: Requested quantity exceeds available stock.  
**Response**: Inline error message displayed near the "Add to Cart" button or in the checkout error block, listing affected products.  
**Recovery**: User adjusts quantity or removes out-of-stock items.

### Error Scenario 4: Duplicate Resource (409)

**Condition**: Adding a product already in wishlist, or submitting a duplicate review.  
**Response**: A toast notification with a warning message ("Already in wishlist").  
**Recovery**: No action needed; state remains unchanged.

### Error Scenario 5: Not Found (404) / Forbidden (403)

**Condition**: Navigating to a product/order that doesn't exist or doesn't belong to the user.  
**Response**: The page component displays an inline error card ("Not found" / "Access denied") instead of crashing.  
**Recovery**: User navigates back or to another page.

### Error Scenario 6: Server / Network Error (5xx / network)

**Condition**: API is unreachable or returns a server error.  
**Response**: `AppNotification` toast displays "Something went wrong. Please try again." or "Unable to connect."  
**Recovery**: User retries the action.

---

## Testing Strategy

### Unit Testing Approach

Use **Vitest** + **@vue/test-utils** for component and store unit tests.

- Test each Pinia store action in isolation by mocking the Axios instance.
- Test navigation guard logic with a mock `useAuthStore`.
- Test `AppInput` error display, `AppPagination` emit, and `ProductFilters` emit with shallow mounts.
- Focus unit tests on: filter state transitions, auth token lifecycle, form error mapping.

### Property-Based Testing Approach

**Property Test Library**: `fast-check` (JavaScript)

Key properties to test:
- Token round-trip: any token stored in localStorage is exactly the value sent in the next Authorization header.
- Filter consistency: any combination of filter values produces a URL with exactly those query params.
- Cart sync: after any add/update/remove action, local cart state equals the server-returned state.
- Error mapping: for any 422 response shape, every key in `errors` maps to a visible field error.

### Integration Testing Approach

Use **Cypress** or **Playwright** for end-to-end flows:
- Full login → browse → add-to-cart → checkout flow against a real (test) Laravel instance.
- Auth guard: verify that navigating to `/cart` while logged out lands on `/login?redirect=/cart`.
- Filter interaction: type in search box and verify the product grid updates.

---

## Shared Components & Composables

### `AppNotification.vue`

Global toast system rendered via `<Teleport to="body">` so it sits above all page content. Controlled by the `useNotification` composable:

```javascript
// composables/useNotification.js
import { ref } from 'vue'

const notifications = ref([])

export function useNotification() {
  function notify(message, type = 'success', duration = 3000) {
    const id = Date.now()
    notifications.value.push({ id, message, type })
    setTimeout(() => {
      notifications.value = notifications.value.filter(n => n.id !== id)
    }, duration)
  }
  return { notifications, notify }
}
```

Types: `success` (green), `error` (red), `info` (blue), `warning` (yellow).

### `useDebounce.js`

```javascript
// composables/useDebounce.js
import { ref, watch } from 'vue'

export function useDebounce(sourceRef, delay = 400) {
  const debounced = ref(sourceRef.value)
  let timer
  watch(sourceRef, (val) => {
    clearTimeout(timer)
    timer = setTimeout(() => { debounced.value = val }, delay)
  })
  return debounced
}
```

Used in `ProductListPage` to debounce the search input before triggering `setFilter`.

---

## Authentication State Bootstrap (`src/main.js`)

On app start, before mounting, the auth store hydrates from `localStorage` and silently validates the token:

```javascript
import { createApp } from 'vue'
import { createPinia } from 'pinia'
import App from './App.vue'
import router from './router'
import { useAuthStore } from './stores/auth'

const app = createApp(App)
const pinia = createPinia()

app.use(pinia)
app.use(router)

// Hydrate auth state before first navigation guard runs
const auth = useAuthStore()
if (auth.token) {
  auth.fetchProfile().catch(() => auth.logout())
}

app.mount('#app')
```

This ensures `isLoggedIn` is correctly `true` before the router processes its first guard — preventing a flash-redirect to `/login` for already-authenticated users on hard refresh.

---

## Performance Considerations

- **Lazy-loaded routes**: Each page component is loaded via `() => import('./pages/XxxPage.vue')` so Vite code-splits them into separate chunks. Only the initially requested page's JS is downloaded on first load.
- **Debounced search**: 400 ms debounce on the search input reduces API requests while the user is typing.
- **Debounced quantity updates**: 300 ms debounce on cart quantity steppers avoids flooding PUT requests.
- **Parallel data fetching**: Home page fetches categories and products in `Promise.all` rather than sequentially.
- **Pagination**: Product and order lists are paginated (15 items/page by default) to keep response payloads small.

---

## Security Considerations

- The Bearer token is stored in `localStorage`. This is acceptable for this SPA but means XSS could expose the token. All user-generated content rendered in templates uses Vue's default HTML-escaping to mitigate XSS.
- The token is never logged or exposed in URL query strings.
- On logout, the token is both revoked server-side (POST `/api/logout`) and removed from `localStorage`.
- The Axios interceptor ensures the 401 path always clears the token and redirects, preventing a session in an invalid state.
- HTTPS should be enforced in production; the API base URL in `vite.config.js` must be updated to `https://` for the production build.

---

## Vite Configuration (`vite.config.js`)

```javascript
import { defineConfig } from 'vite'
import vue from '@vitejs/plugin-vue'
import path from 'path'

export default defineConfig({
  plugins: [vue()],
  resolve: {
    alias: { '@': path.resolve(__dirname, 'src') },
  },
  server: {
    port: 5173,
    proxy: {
      // Proxy /api to Laravel dev server — avoids CORS in development
      '/api': {
        target: 'http://localhost:8000',
        changeOrigin: true,
      },
    },
  },
  build: {
    rollupOptions: {
      output: {
        manualChunks: {
          vendor: ['vue', 'vue-router', 'pinia', 'axios'],
        },
      },
    },
  },
})
```

---

## Dependencies

| Package | Version | Purpose |
|---|---|---|
| `vue` | ^3.4 | Core framework |
| `vue-router` | ^4.3 | Client-side routing |
| `pinia` | ^2.1 | State management |
| `axios` | ^1.7 | HTTP client |
| `tailwindcss` | ^3.4 | Utility CSS framework |
| `@vitejs/plugin-vue` | ^5.0 | Vite Vue plugin |
| `vite` | ^5.2 | Build tool & dev server |
| `postcss` | ^8.4 | CSS processing (Tailwind peer dep) |
| `autoprefixer` | ^10.4 | CSS vendor prefixes (Tailwind peer dep) |
| `vitest` | ^1.6 | Unit test runner |
| `@vue/test-utils` | ^2.4 | Vue component testing utilities |
| `fast-check` | ^3.19 | Property-based testing library |

---

## Correctness Properties

*A property is a characteristic or behavior that should hold true across all valid executions of a system — a formal statement about what the system should do. Properties serve as the bridge between human-readable specifications and machine-verifiable correctness guarantees.*

### Property 1: Auth guard completeness

*For any* protected route in the Vue Router configuration, if `authStore.isLoggedIn` is `false` at navigation time, the router SHALL redirect to `/login` and SHALL NOT render the target page component.

**Validates: Requirements 15.1**

### Property 2: Token round-trip persistence

*For any* successful login or register response, the token stored in `localStorage` under `sanctum_token` SHALL equal the token attached as `Authorization: Bearer <token>` in every subsequent protected API request until logout.

**Validates: Requirements 15.2**

### Property 3: Filter request consistency

*For any* combination of search term, category ID, min price, and max price set through `ProductFilters`, the URL query parameters in the resulting GET `/api/products` request SHALL contain exactly those filter values with no stale values from a prior filter state, and `page` SHALL be reset to 1.

**Validates: Requirements 15.4**

### Property 4: Cart state synchronisation

*For any* add-to-cart, update-quantity, or remove-from-cart action, the `cartStore.items` and `cartStore.cartTotal` after the action SHALL exactly reflect the server-returned values — not a client-side optimistic mutation.

**Validates: Requirements 15.5, 10.1, 10.5**

### Property 5: Checkout clears cart

*For any* successful checkout response, `cartStore.items` SHALL be empty and `cartStore.cartTotal` SHALL be zero before the confirmation message is displayed, so no subsequent page refresh can trigger a duplicate order.

**Validates: Requirements 15.6, 11.1**

### Property 6: Logout clears all auth-scoped state

*For any* logout action, after the action resolves: `authStore.token` SHALL be `null`, `localStorage` SHALL contain no `sanctum_token` key, `cartStore.items` SHALL be an empty array, and `wishlistStore.items` SHALL be an empty array.

**Validates: Requirements 15.7**

### Property 7: Pagination page-fetch correctness

*For any* paginated list (products, orders), clicking page number `n` SHALL result in exactly one API request containing `page=n` in the query string, and the rendered list SHALL reflect the response from that request only.

**Validates: Requirements 15.8**

### Property 8: Field-level error display completeness

*For any* form submission that receives an HTTP 422 response with an `errors` object, every key in `errors` that corresponds to a rendered form field SHALL have its error message displayed adjacent to that field, and no field error messages from any previous failed submission SHALL remain visible after a new submission attempt begins.

**Validates: Requirements 15.9**
