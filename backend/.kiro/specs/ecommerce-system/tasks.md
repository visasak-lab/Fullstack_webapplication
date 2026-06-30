# Implementation Plan: E-Commerce System — Vue.js Frontend SPA

## Overview

This plan builds the Vue.js 3 customer-facing SPA incrementally, starting with the project scaffold and shared infrastructure, then layering in Pinia stores, the Axios API client, pages and components in dependency order, and finally wiring everything together. Each task builds directly on previous tasks. All code lives in a `frontend/` directory alongside the existing Laravel backend.

---

## Tasks

- [ ] 1. Scaffold the frontend project and configure tooling
  - Initialise a new Vite + Vue 3 project inside `frontend/`
  - Install dependencies: `vue-router@4`, `pinia`, `axios`, `tailwindcss`, `postcss`, `autoprefixer`
  - Create `tailwind.config.js` and `postcss.config.js` with content paths covering `src/**/*.{vue,js}`
  - Create `vite.config.js` with `@vitejs/plugin-vue` and a proxy rule forwarding `/api` to `http://localhost:8000/api`
  - Scaffold the directory tree: `src/api/`, `src/stores/`, `src/router/`, `src/pages/`, `src/components/layout/`, `src/components/common/`, `src/components/product/`, `src/components/cart/`, `src/components/order/`, `src/components/review/`, `src/composables/`
  - _Requirements: 15.1, 15.2_

- [ ] 2. Implement the Axios instance and API layer
  - [ ] 2.1 Create `src/api/axios.js` with a configured Axios instance
    - Set `baseURL` to `/api` (resolved via Vite proxy)
    - Add a request interceptor that reads the token from `localStorage` and attaches `Authorization: Bearer <token>` when present
    - Add a response interceptor that normalises errors into a consistent `{ message, errors }` shape
    - _Requirements: 15.2_

  - [ ]* 2.2 Write unit tests for the Axios interceptors
    - Test that the request interceptor attaches the Bearer token when `localStorage` has a token
    - Test that the request interceptor sends no Authorization header when no token is stored
    - Test that the response interceptor normalises 422 and 401 error shapes
    - _Requirements: 15.2_

- [ ] 3. Implement Pinia stores
  - [ ] 3.1 Create `src/stores/auth.js` — authentication state and actions
    - State: `user` (nullable `User`), `token` (string | null)
    - Getters: `isLoggedIn` (boolean)
    - Actions: `login(credentials)`, `register(data)`, `logout()`, `fetchProfile()`
    - `login` and `register` persist token to `localStorage`; `logout` removes token and resets state
    - _Requirements: 8.1, 8.4, 8.6, 8.7, 15.2, 15.7_

  - [ ] 3.2 Create `src/stores/products.js` — product and category state
    - State: `products` (array), `categories` (array), `currentProduct` (nullable `ProductDetail`), `pagination` (`PaginationMeta`), `filters` (`currentFilters` object), `loading` (boolean)
    - Actions: `fetchCategories()`, `fetchProducts(params?)`, `fetchProduct(id)`
    - _Requirements: 7.1, 7.2, 7.3, 7.5, 7.6, 7.7, 7.8, 15.3, 15.4_

  - [ ] 3.3 Create `src/stores/cart.js` — cart state and actions
    - State: `items` (array of `CartItem`), `cart_total` (number), `loading` (boolean)
    - Actions: `fetchCart()`, `addItem(productId, quantity)`, `updateItem(cartItemId, quantity)`, `removeItem(cartItemId)`, `clearCart()`
    - _Requirements: 10.1, 10.3, 10.5, 10.6, 15.5_

  - [ ] 3.4 Create `src/stores/wishlist.js` — wishlist state and actions
    - State: `items` (array of `WishlistItem`), `loading` (boolean)
    - Actions: `fetchWishlist()`, `addItem(productId)`, `removeItem(productId)`
    - _Requirements: 9.1, 9.3, 9.5_

  - [ ] 3.5 Create `src/stores/orders.js` — order history state and actions
    - State: `orders` (array of `Order`), `currentOrder` (nullable `OrderDetail`), `pagination` (`PaginationMeta`), `loading` (boolean)
    - Actions: `fetchOrders(page?)`, `fetchOrder(orderId)`, `placeOrder()`
    - _Requirements: 11.1, 12.1, 12.2_

- [ ] 4. Implement shared composables
  - [ ] 4.1 Create `src/composables/useNotification.js`
    - Expose reactive `notification` state (message, type: `'success'|'error'|'info'`) and `show(message, type)` / `dismiss()` helpers
    - Auto-dismiss after 4 seconds
    - _Requirements: 15.5, 15.6_

  - [ ] 4.2 Create `src/composables/useDebounce.js`
    - Export a `useDebounce(value, delay)` composable returning a debounced ref, used for live search input on the product listing page
    - _Requirements: 15.4_

- [ ] 5. Build shared UI components
  - [ ] 5.1 Implement `src/components/common/AppInput.vue`
    - Props: `modelValue`, `label`, `type` (default `'text'`), `error`, `placeholder`
    - Emits `update:modelValue` to support `v-model`
    - Renders label, input, and an error `<span>` when `error` is non-empty
    - _Requirements: 15.9_

  - [ ] 5.2 Implement `src/components/common/AppButton.vue`
    - Props: `loading` (boolean), `disabled` (boolean), `variant` (`'primary'|'secondary'|'danger'`)
    - Shows a spinner icon when `loading` is true
    - _Requirements: 15.3, 15.5_

  - [ ] 5.3 Implement `src/components/common/AppPagination.vue`
    - Props: `currentPage`, `lastPage`
    - Emits `page-change` (newPage) without mutating any store
    - Disables prev button on page 1 and next button on the last page
    - _Requirements: 15.8_

  - [ ] 5.4 Implement `src/components/common/AppNotification.vue`
    - Reads notification state from `useNotification` composable
    - Rendered via `<Teleport to="body">` as a global toast overlay
    - _Requirements: 15.4, 15.5, 15.6_

  - [ ] 5.5 Implement `src/components/common/AppSpinner.vue`
    - Simple accessible loading spinner component used across async operations
    - _Requirements: 15.3, 15.4_

  - [ ]* 5.6 Write unit tests for shared components
    - Test `AppInput` renders error message when `error` prop is set; test `v-model` binding works
    - Test `AppPagination` disables prev on page 1 and next on last page; test `page-change` emit
    - _Requirements: 15.8, 15.9_

- [ ] 6. Build layout components
  - [ ] 6.1 Implement `src/components/layout/NavBar.vue`
    - Renders navigation links: Home, Products, Cart (with item count badge), Wishlist, Orders, Profile (auth only), Login/Register (guest only), Logout button
    - Reads `isLoggedIn` from `auth` store; calls `auth.logout()` on logout click
    - _Requirements: 15.1, 15.7_

  - [ ] 6.2 Implement `src/components/layout/Footer.vue`
    - Simple static footer component
    - _Requirements: 15.1_

- [ ] 7. Implement Vue Router with navigation guards
  - Create `src/router/index.js` with all routes from the route table in the design
  - Set `meta.requiresAuth = true` on `/wishlist`, `/cart`, `/checkout`, `/orders`, `/orders/:id`, `/profile`
  - Set `meta.guestOnly = true` on `/login` and `/register`
  - Implement `router.beforeEach` guard: redirect unauthenticated users to `/login?redirect=<intended>` for auth-required routes; redirect logged-in users to `/` for guest-only routes
  - Add a catch-all route that redirects to `/`
  - _Requirements: 15.1_

- [ ] 8. Build product-related components
  - [ ] 8.1 Implement `src/components/product/ProductCard.vue`
    - Props: `product` (`{ id, name, price, primary_image_url, average_rating }`), `showRemoveButton` (boolean)
    - Emits `add-to-cart` (productId) and `remove` (productId)
    - _Requirements: 7.2, 9.5, 15.5_

  - [ ] 8.2 Implement `src/components/product/ProductGrid.vue`
    - Accepts an array of products and renders a responsive grid of `ProductCard` components
    - Forwards `add-to-cart` and `remove` events to the parent
    - _Requirements: 7.2, 15.3_

  - [ ] 8.3 Implement `src/components/product/ProductFilters.vue`
    - Props: `categories`, `currentFilters`
    - Renders search input (debounced via `useDebounce`), category dropdown, min/max price inputs
    - Emits `filter-change` with `{ key, value }` for each changed filter
    - _Requirements: 7.5, 7.6, 7.7, 15.4_

  - [ ] 8.4 Implement `src/components/product/ProductImageGallery.vue`
    - Accepts an array of image objects; renders a main large image and clickable thumbnails
    - _Requirements: 7.3, 16.3_

- [ ] 9. Build cart, order, and review components
  - [ ] 9.1 Implement `src/components/cart/CartItem.vue`
    - Props: `item` (`CartItem` shape)
    - Renders product image, name, price, quantity stepper (+/−), subtotal, and remove button
    - Emits `update-quantity` (cartItemId, qty) and `remove` (cartItemId)
    - _Requirements: 10.3, 10.5_

  - [ ] 9.2 Implement `src/components/cart/CartSummary.vue`
    - Displays the list of cart items with quantities, individual subtotals, and the cart grand total
    - Accepts a `readOnly` prop (used on `CheckoutPage`)
    - _Requirements: 10.6, 11.1_

  - [ ] 9.3 Implement `src/components/order/OrderCard.vue`
    - Displays order ID, status badge, total amount, and creation date
    - Links to the order detail page
    - _Requirements: 12.1_

  - [ ] 9.4 Implement `src/components/order/OrderItemRow.vue`
    - Displays a single order line: product name, unit price, quantity, and subtotal
    - _Requirements: 12.2_

  - [ ] 9.5 Implement `src/components/review/ReviewList.vue` and `src/components/review/ReviewCard.vue`
    - `ReviewList` receives an array of `Review` objects and renders each via `ReviewCard`
    - `ReviewCard` displays reviewer name, star rating (1–5), comment, and date
    - _Requirements: 14.4_

  - [ ] 9.6 Implement `src/components/review/ReviewForm.vue`
    - Props: `productId`
    - Renders a star-rating selector (1–5) and an optional comment `<textarea>`
    - On submit, calls `POST /api/products/{id}/reviews` via Axios; emits `submitted` on success; displays field-level API errors on failure
    - Only rendered when the user is authenticated
    - _Requirements: 14.1, 14.3_

- [ ] 10. Build page components — public pages
  - [ ] 10.1 Implement `src/pages/HomePage.vue`
    - On `onMounted`, fetches categories and the first page of products via the `products` store
    - Renders a category strip (click to filter) and a `ProductGrid`
    - Handles `add-to-cart` by calling `cart.addItem` and showing a success notification
    - _Requirements: 15.3, 15.5_

  - [ ] 10.2 Implement `src/pages/ProductListPage.vue`
    - Renders `ProductFilters`, `ProductGrid`, and `AppPagination`
    - Watches filter changes and debounced search input; re-fetches from the API on change
    - Handles page navigation via `AppPagination` `page-change` event
    - Displays API error messages when fetch fails without reloading the page
    - _Requirements: 7.5, 7.6, 7.7, 7.8, 15.4, 15.8_

  - [ ] 10.3 Implement `src/pages/ProductDetailPage.vue`
    - Reads `:id` route param; fetches full product details via `products.fetchProduct(id)` on mount
    - Renders `ProductImageGallery`, product info, Add-to-Cart button, `ReviewList`, and `ReviewForm` (auth users only)
    - Listens to `ReviewForm`'s `submitted` event and refreshes the product detail to show the new review
    - _Requirements: 7.3, 7.4, 14.4, 14.5_

  - [ ] 10.4 Implement `src/pages/LoginPage.vue`
    - Renders two `AppInput` fields (email, password) and a submit `AppButton`
    - On success, stores token (via `auth.login`), then redirects to the `redirect` query param or `/`
    - On API error, displays field-level validation messages from the 401/422 response
    - _Requirements: 8.4, 8.5, 15.2, 15.9_

  - [ ] 10.5 Implement `src/pages/RegisterPage.vue`
    - Renders three `AppInput` fields (name, email, password) and a submit `AppButton`
    - On success, stores token (via `auth.register`) and redirects to `/`
    - On API error, displays field-level validation messages from the 422 response
    - _Requirements: 8.1, 8.2, 8.3, 15.9_

- [ ] 11. Build page components — authenticated pages
  - [ ] 11.1 Implement `src/pages/WishlistPage.vue`
    - Fetches wishlist on mount via `wishlist.fetchWishlist()`
    - Renders `ProductCard` with `showRemoveButton=true` for each item
    - Handles `remove` event by calling `wishlist.removeItem(productId)`
    - _Requirements: 9.3, 9.4, 9.5_

  - [ ] 11.2 Implement `src/pages/CartPage.vue`
    - Fetches cart on mount via `cart.fetchCart()`
    - Renders list of `CartItem` components and a `CartSummary`
    - Handles `update-quantity` and `remove` events; shows stock error messages inline
    - Provides a "Proceed to Checkout" link to `/checkout`
    - _Requirements: 10.3, 10.4, 10.5, 10.6_

  - [ ] 11.3 Implement `src/pages/CheckoutPage.vue`
    - Displays read-only `CartSummary`
    - On "Place Order" click, calls `orders.placeOrder()` → `POST /api/checkout`
    - On success, shows a confirmation message with the new order ID and clears cart
    - On failure (422), displays descriptive error messages including out-of-stock items
    - _Requirements: 11.1, 11.2, 11.4, 15.6_

  - [ ] 11.4 Implement `src/pages/OrderHistoryPage.vue`
    - Fetches paginated order list on mount via `orders.fetchOrders()`
    - Renders list of `OrderCard` components and `AppPagination`
    - Handles page navigation
    - _Requirements: 12.1, 15.8_

  - [ ] 11.5 Implement `src/pages/OrderDetailPage.vue`
    - Reads `:id` route param; fetches order via `orders.fetchOrder(id)` on mount
    - Renders order metadata and a list of `OrderItemRow` components
    - Displays 403 and 404 error messages appropriately
    - _Requirements: 12.2, 12.3, 12.4_

  - [ ] 11.6 Implement `src/pages/ProfilePage.vue`
    - Fetches current profile on mount via `auth.fetchProfile()`
    - Section 1 — Edit Profile: `AppInput` fields for name and email; calls `PUT /api/profile`; shows success/error notification
    - Section 2 — Change Password: `AppInput` fields for current password, new password; calls `POST /api/profile/change-password`; shows success/error notification
    - _Requirements: 13.1, 13.2, 13.3, 13.4, 13.5_

- [ ] 12. Wire App.vue, main.js, and run integration
  - [ ] 12.1 Bootstrap the application in `src/main.js` and `src/App.vue`
    - Create the Vue app instance, register Pinia and Vue Router as plugins
    - In `App.vue`, add `<NavBar>`, `<RouterView>`, `<Footer>`, and `<AppNotification>` (via Teleport)
    - On app startup, if a token is present in `localStorage`, call `auth.fetchProfile()` to restore user state
    - _Requirements: 15.1, 15.2, 15.7_

  - [ ] 12.2 Verify end-to-end integration by writing integration tests for key user flows
    - Test that the navigation guard redirects an unauthenticated user visiting `/cart` to `/login?redirect=/cart`
    - Test that after login, the guard redirects back to the originally intended route
    - Test that logout clears localStorage token and `auth.user`, and redirects to home
    - _Requirements: 15.1, 15.7_

- [ ] 13. Final checkpoint — Ensure all tests pass
  - Run the full test suite (`npm test -- --run`) and confirm zero failures
  - Verify the Vite dev build completes without errors (`npm run build`)
  - Ask the user if any questions arise before considering the implementation complete.

---

## Notes

- Tasks marked with `*` are optional and can be skipped for a faster MVP
- Each task references specific requirements for traceability
- The design has no Correctness Properties section, so all test tasks use unit or integration tests only
- The Vite dev proxy (`/api` → `http://localhost:8000/api`) means the frontend never hard-codes the API host
- Authentication token is stored in `localStorage` and automatically injected by the Axios interceptor — no component needs to handle auth headers manually
- Checkpoints ensure incremental validation at meaningful milestones

---

## Task Dependency Graph

```json
{
  "waves": [
    { "id": 0, "tasks": ["2.1", "4.1", "4.2"] },
    { "id": 1, "tasks": ["3.1", "3.2", "3.3", "3.4", "3.5", "2.2"] },
    { "id": 2, "tasks": ["5.1", "5.2", "5.3", "5.4", "5.5"] },
    { "id": 3, "tasks": ["6.1", "6.2", "5.6"] },
    { "id": 4, "tasks": ["8.1", "8.2", "8.3", "8.4", "9.1", "9.2", "9.3", "9.4", "9.5", "9.6"] },
    { "id": 5, "tasks": ["10.1", "10.2", "10.3", "10.4", "10.5"] },
    { "id": 6, "tasks": ["11.1", "11.2", "11.3", "11.4", "11.5", "11.6"] },
    { "id": 7, "tasks": ["12.1"] },
    { "id": 8, "tasks": ["12.2"] }
  ]
}
```
