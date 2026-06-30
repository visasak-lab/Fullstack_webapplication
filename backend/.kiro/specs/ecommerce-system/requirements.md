# Requirements Document

## Introduction

This document defines the requirements for a full-stack e-commerce system built with Laravel 12 (backend API + Blade-based Admin Panel) and Vue.js (customer-facing SPA frontend). Authentication is handled via Laravel Sanctum token-based auth. The system supports two distinct user roles: **Admin** (manages the store via a Blade panel) and **Customer** (browses and shops via the Vue.js frontend). The backend exposes both public and protected RESTful API endpoints consumed by the Vue.js frontend.

---

## Glossary

- **System**: The full e-commerce application (backend + frontend combined)
- **API**: The Laravel RESTful API layer serving JSON responses
- **Admin_Panel**: The server-side Blade-rendered admin interface accessible only to admin users
- **Vue_Frontend**: The Vue.js single-page application used by customers
- **Auth_Service**: The Laravel Sanctum authentication service
- **Product_Catalog**: The collection of products and categories available in the store
- **Cart_Service**: The service managing a customer's in-session shopping cart
- **Wishlist_Service**: The service managing a customer's saved/favourited products
- **Order_Service**: The service responsible for creating and tracking customer orders
- **Review_Service**: The service managing customer reviews for products
- **Profile_Service**: The service managing customer account profile and password
- **Admin**: A privileged user who manages the store through the Admin_Panel
- **Customer**: An authenticated or unauthenticated end-user browsing and purchasing via the Vue_Frontend
- **Guest**: An unauthenticated Customer
- **Product**: A sellable item with a name, description, price, stock quantity, category, and one or more images
- **Category**: A named grouping that organises Products
- **Order**: A record of a Customer's confirmed purchase, containing one or more Order_Items
- **Order_Item**: A single line in an Order representing a Product, its quantity, and its unit price at time of purchase
- **Cart_Item**: A Product held temporarily in a Customer's Cart_Service before checkout
- **Wishlist_Item**: A Product saved by a Customer in the Wishlist_Service
- **Review**: A star rating (1–5) and optional text comment left by a Customer on a Product
- **Sanctum_Token**: A personal access token issued by Auth_Service upon successful login
- **Pagination**: Server-side result splitting into fixed-size pages with metadata (current page, total, per-page count)
- **Order_Status**: The lifecycle state of an Order — one of: `pending`, `processing`, `completed`, `cancelled`

---

## Requirements

### Requirement 1: Backend Project Setup and Configuration

**User Story:** As a developer, I want the Laravel backend correctly configured with Sanctum and the database, so that all API and admin features can be built on a solid foundation.

#### Acceptance Criteria

1. THE System SHALL use Laravel 12 with PHP 8.2 or higher as the backend runtime.
2. THE System SHALL install and configure Laravel Sanctum for token-based API authentication.
3. THE System SHALL define database migrations for all entities: users, categories, products, product_images, orders, order_items, carts, cart_items, wishlists, wishlist_items, and reviews.
4. WHEN a migration is run, THE System SHALL create all required tables with correct columns, data types, foreign key constraints, and indexes.
5. THE System SHALL serve all API responses in JSON format with consistent structure: `{ "data": ..., "message": ..., "status": ... }`.
6. IF a request is made to a protected API endpoint without a valid Sanctum_Token, THEN THE API SHALL return an HTTP 401 response with a descriptive error message.
7. IF a request is made to an admin-only route by a non-admin user, THEN THE Admin_Panel SHALL return an HTTP 403 response.

---

### Requirement 2: Admin Authentication (Blade)

**User Story:** As an Admin, I want to log in to the Admin_Panel securely, so that I can manage the store without exposing admin routes to customers.

#### Acceptance Criteria

1. THE Admin_Panel SHALL provide a login page accessible at `/admin/login`.
2. WHEN an Admin submits valid credentials (email and password), THE Admin_Panel SHALL create an authenticated session and redirect the Admin to the dashboard.
3. IF an Admin submits invalid credentials, THEN THE Admin_Panel SHALL display a descriptive validation error message on the login page.
4. WHILE an Admin is authenticated, THE Admin_Panel SHALL protect all admin routes using session-based middleware.
5. WHEN an Admin clicks logout, THE Admin_Panel SHALL destroy the session and redirect to the login page.
6. THE Admin_Panel SHALL prevent access to all `/admin/*` routes for unauthenticated users by redirecting them to `/admin/login`.

---

### Requirement 3: Admin Dashboard

**User Story:** As an Admin, I want a dashboard with key store statistics, so that I can monitor the health of the business at a glance.

#### Acceptance Criteria

1. THE Admin_Panel SHALL display the total number of registered Customers on the dashboard.
2. THE Admin_Panel SHALL display the total number of Orders and the count of Orders grouped by each Order_Status on the dashboard.
3. THE Admin_Panel SHALL display the total number of Products currently listed in the store.
4. THE Admin_Panel SHALL display a chart of Order counts grouped by day for the last 30 days, including today as day 1 of the 30-day window (days 0–29 relative to today).
5. THE Admin_Panel SHALL display total revenue (sum of all completed Order totals) on the dashboard.

---

### Requirement 4: Category Management (Admin CRUD)

**User Story:** As an Admin, I want to create, read, update, and delete product categories, so that products can be organised for customers to browse.

#### Acceptance Criteria

1. THE Admin_Panel SHALL display a paginated list of all Categories with their name and product count.
2. WHEN an Admin submits a valid new category name, THE Admin_Panel SHALL persist the Category to the database and display a success message.
3. IF an Admin submits a category name that is empty or exceeds 255 characters, THEN THE Admin_Panel SHALL display a descriptive validation error and not persist the Category.
4. IF an Admin submits a category name that already exists (case-insensitive), THEN THE Admin_Panel SHALL display a uniqueness validation error.
5. WHEN an Admin submits an update for a Category with a valid name, THE Admin_Panel SHALL persist the updated name and display a success message.
6. IF an Admin submits an update for a Category with an invalid name (empty or exceeds 255 characters), THEN THE Admin_Panel SHALL display a descriptive validation error and not persist the update.
7. WHEN an Admin deletes a Category that has no Products assigned to it, THE Admin_Panel SHALL remove the Category from the database and display a success message.
8. IF an Admin attempts to delete a Category that has one or more Products assigned to it, THEN THE Admin_Panel SHALL display an error message and not delete the Category.

---

### Requirement 5: Product Management (Admin CRUD)

**User Story:** As an Admin, I want to create, read, update, and delete products with images, so that the product catalog is always up to date.

#### Acceptance Criteria

1. THE Admin_Panel SHALL display a paginated list of all Products showing name, category, price, stock quantity, and primary image thumbnail.
2. WHEN an Admin submits a valid new product (name, description, price ≥ 0, stock ≥ 0, category, at least one image), THE Admin_Panel SHALL persist the Product and its images, then display a success message.
3. IF an Admin submits a product with a missing required field (name, price, stock, or category), THEN THE Admin_Panel SHALL display a descriptive validation error for each missing field.
4. THE Admin_Panel SHALL accept product image uploads in JPEG, PNG, or WebP format with a maximum file size of 5 MB per image and a maximum of 10 images per Product.
5. IF an Admin uploads an image file that exceeds 5 MB or is not in an accepted format, THEN THE Admin_Panel SHALL display a descriptive validation error and not persist the image.
6. WHEN an Admin updates a Product, THE Admin_Panel SHALL persist only the changed fields and display a success message.
7. WHEN an Admin deletes a Product, THE Admin_Panel SHALL remove the Product and all associated images from storage and the database.
8. THE Admin_Panel SHALL allow an Admin to mark a Product as active or inactive, controlling its visibility in the Vue_Frontend.

---

### Requirement 6: Order and User Management (Admin View)

**User Story:** As an Admin, I want to view all orders and customers, so that I can monitor purchases and manage users.

#### Acceptance Criteria

1. THE Admin_Panel SHALL display a paginated list of all Orders showing order ID, customer name, total amount, Order_Status, and creation date.
2. WHEN an Admin views an Order, THE Admin_Panel SHALL display the full list of Order_Items with product name, quantity, and unit price.
3. WHEN an Admin updates the Order_Status of an Order to a valid status value, THE Admin_Panel SHALL persist the new status.
4. IF an Admin attempts to set an Order_Status to a value outside the allowed set (`pending`, `processing`, `completed`, `cancelled`), THEN THE Admin_Panel SHALL reject the update with a validation error.
5. THE Admin_Panel SHALL display a paginated list of all registered Customers showing name, email, and registration date.

---

### Requirement 7: Public Product Catalog API

**User Story:** As a Guest or Customer, I want to browse categories and products without logging in, so that I can explore the store freely.

#### Acceptance Criteria

1. WHEN a GET request is made to `/api/categories`, THE API SHALL return a list of all active Categories with their `id` and `name`.
2. WHEN a GET request is made to `/api/products`, THE API SHALL return a paginated list of active Products with `id`, `name`, `price`, `category`, `primary_image_url`, and `average_rating`.
3. WHEN a GET request is made to `/api/products/{id}` for a valid product ID, THE API SHALL return the full Product details including all images, description, stock quantity, category, and all approved Reviews.
4. IF a GET request is made to `/api/products/{id}` for a non-existent product ID, THEN THE API SHALL return an HTTP 404 response.
5. WHEN a GET request to `/api/products` includes a `search` query parameter, THE API SHALL return only Products whose name or description contains the search term (case-insensitive).
6. WHEN a GET request to `/api/products` includes a `category_id` query parameter, THE API SHALL return only Products belonging to that Category.
7. WHEN a GET request to `/api/products` includes `min_price` and/or `max_price` query parameters, THE API SHALL return only Products whose price falls within the specified range.
8. THE API SHALL apply Pagination to all product list responses, defaulting to 15 items per page, and include `current_page`, `total`, `per_page`, and `last_page` in the response.

---

### Requirement 8: Customer Authentication API (Sanctum)

**User Story:** As a Guest, I want to register and log in, so that I can access protected features like cart, wishlist, and orders.

#### Acceptance Criteria

1. WHEN a POST request is made to `/api/register` with a unique email, a name, and a password of at least 8 characters, THE Auth_Service SHALL create a new Customer account and return a Sanctum_Token.
2. IF a POST request to `/api/register` contains an email that already exists, THEN THE Auth_Service SHALL return an HTTP 422 response with a descriptive error.
3. IF a POST request to `/api/register` contains a password shorter than 8 characters, THEN THE Auth_Service SHALL return an HTTP 422 response with a descriptive validation error.
4. WHEN a POST request is made to `/api/login` with valid credentials, THE Auth_Service SHALL return a Sanctum_Token and the Customer's profile data.
5. IF a POST request is made to `/api/login` with invalid credentials, THEN THE Auth_Service SHALL return an HTTP 401 response with a descriptive error message.
6. WHEN a POST request is made to `/api/logout` with a valid Sanctum_Token, THE Auth_Service SHALL revoke the token and return an HTTP 200 response.
7. WHEN a GET request is made to `/api/profile` with a valid Sanctum_Token, THE Auth_Service SHALL return the authenticated Customer's `name`, `email`, and `created_at`.

---

### Requirement 9: Wishlist Feature

**User Story:** As an authenticated Customer, I want to add and remove products from my wishlist, so that I can save items I intend to purchase later.

#### Acceptance Criteria

1. WHEN a POST request is made to `/api/wishlist/{product_id}` with a valid Sanctum_Token, THE Wishlist_Service SHALL add the Product to the Customer's wishlist if the Product is not already present.
2. IF a POST request is made to `/api/wishlist/{product_id}` and the Product is already in the Customer's wishlist, THEN THE Wishlist_Service SHALL return an HTTP 409 response indicating a duplicate and not add the item again.
3. WHEN a DELETE request is made to `/api/wishlist/{product_id}` with a valid Sanctum_Token, THE Wishlist_Service SHALL remove the Product from the Customer's wishlist.
4. IF a DELETE request is made to `/api/wishlist/{product_id}` for a Product not in the Customer's wishlist, THEN THE Wishlist_Service SHALL return an HTTP 404 response.
5. WHEN a GET request is made to `/api/wishlist` with a valid Sanctum_Token, THE Wishlist_Service SHALL return the list of all Wishlist_Items for the authenticated Customer, including Product `id`, `name`, `price`, and `primary_image_url`.

---

### Requirement 10: Cart System

**User Story:** As an authenticated Customer, I want to manage items in my shopping cart, so that I can control what I purchase at checkout.

#### Acceptance Criteria

1. WHEN a POST request is made to `/api/cart` with a valid Sanctum_Token, a valid `product_id`, and a `quantity` ≥ 1, THE Cart_Service SHALL add the Cart_Item to the Customer's cart or increment its quantity if already present.
2. IF a POST request to `/api/checkout` specifies a `quantity` that would cause the Cart_Item quantity to exceed the Product's available stock, THEN THE Cart_Service SHALL return an HTTP 422 response with a descriptive stock error.
3. WHEN a PUT request is made to `/api/cart/{cart_item_id}` with a valid `quantity` ≥ 1, THE Cart_Service SHALL update the Cart_Item quantity.
4. IF a PUT request to `/api/cart/{cart_item_id}` specifies a `quantity` that exceeds the Product's available stock, THEN THE Cart_Service SHALL return an HTTP 422 response with a descriptive stock error.
5. WHEN a DELETE request is made to `/api/cart/{cart_item_id}` with a valid Sanctum_Token, THE Cart_Service SHALL remove the Cart_Item from the cart.
6. WHEN a GET request is made to `/api/cart` with a valid Sanctum_Token, THE Cart_Service SHALL return all Cart_Items for the Customer, including Product `name`, `price`, `quantity`, `subtotal`, and a `cart_total` summary.

---

### Requirement 11: Checkout and Order Creation

**User Story:** As an authenticated Customer, I want to check out my cart and place an order, so that I can purchase the items I have selected.

#### Acceptance Criteria

1. WHEN a POST request is made to `/api/checkout` with a valid Sanctum_Token and a non-empty cart, THE Order_Service SHALL create a new Order with status `pending`, copy all Cart_Items as Order_Items with the current product price, and clear the cart.
2. IF a POST request is made to `/api/checkout` and any Product in the cart has insufficient stock, THEN THE Order_Service SHALL return an HTTP 422 response listing the out-of-stock items and not create the Order.
3. WHEN an Order is successfully created, THE Order_Service SHALL decrement the stock quantity of each ordered Product by the purchased quantity only after the entire order creation succeeds.
4. IF a POST request is made to `/api/checkout` with an empty cart, THEN THE Order_Service SHALL return an HTTP 422 response with a descriptive error.
5. THE Order_Service SHALL record the unit price of each Product at the time of checkout in the Order_Item, independent of future price changes.

---

### Requirement 12: Order History

**User Story:** As an authenticated Customer, I want to view my order history, so that I can track past purchases and their statuses.

#### Acceptance Criteria

1. WHEN a GET request is made to `/api/orders` with a valid Sanctum_Token, THE Order_Service SHALL return a paginated list of the Customer's Orders showing `order_id`, `total_amount`, `status`, and `created_at`.
2. WHEN a GET request is made to `/api/orders/{order_id}` with a valid Sanctum_Token, THE Order_Service SHALL return the full Order details including all Order_Items with Product `name`, `quantity`, and `unit_price`.
3. IF a GET request is made to `/api/orders/{order_id}` for an Order that does not belong to the authenticated Customer, THEN THE Order_Service SHALL return an HTTP 403 response.
4. IF a GET request is made to `/api/orders/{order_id}` for a non-existent order ID, THEN THE Order_Service SHALL return an HTTP 404 response.

---

### Requirement 13: Profile Management

**User Story:** As an authenticated Customer, I want to update my profile and change my password, so that I can keep my account information current and secure.

#### Acceptance Criteria

1. WHEN a PUT request is made to `/api/profile` with a valid Sanctum_Token and a valid name and/or email, THE Profile_Service SHALL update the Customer's record and return the updated profile data.
2. IF a PUT request to `/api/profile` sets an email that is already used by another Customer, THEN THE Profile_Service SHALL return an HTTP 422 response with a uniqueness validation error.
3. WHEN a POST request is made to `/api/profile/change-password` with a valid Sanctum_Token, matching `current_password`, and a new `password` of at least 8 characters, THE Profile_Service SHALL update the Customer's password.
4. IF the `current_password` provided in a password change request does not match the Customer's stored password, THEN THE Profile_Service SHALL return an HTTP 422 response with a descriptive error.
5. IF the new `password` in a change-password request is shorter than 8 characters, THEN THE Profile_Service SHALL return an HTTP 422 response with a descriptive validation error.

---

### Requirement 14: Product Reviews

**User Story:** As an authenticated Customer, I want to leave a review on a product I have purchased, so that I can share my experience with other shoppers.

#### Acceptance Criteria

1. WHEN a POST request is made to `/api/products/{id}/reviews` with a valid Sanctum_Token, a `rating` between 1 and 5, and an optional `comment`, THE Review_Service SHALL persist the Review and associate it with the Product and the Customer.
2. IF a Customer submits a POST request to `/api/products/{id}/reviews` for a Product they have already reviewed, THEN THE Review_Service SHALL return an HTTP 409 response and not persist the duplicate review.
3. IF a POST request to `/api/products/{id}/reviews` contains a `rating` outside the range 1–5, THEN THE Review_Service SHALL return an HTTP 422 response with a descriptive validation error, regardless of whether a duplicate review exists.
4. WHEN a GET request is made to `/api/products/{id}/reviews`, THE Review_Service SHALL return the paginated list of Reviews for the Product, including reviewer name, rating, comment, and review date.
5. THE Review_Service SHALL include the average rating across all Reviews when returning Product details via `/api/products/{id}`.

---

### Requirement 15: Vue.js Frontend Application

**User Story:** As a Customer, I want a responsive single-page application to browse and purchase products, so that I have a seamless shopping experience.

#### Acceptance Criteria

1. THE Vue_Frontend SHALL implement client-side routing with protected routes that redirect unauthenticated Customers to the login page when they attempt to access cart, wishlist, checkout, orders, or profile pages.
2. THE Vue_Frontend SHALL store the Sanctum_Token in `localStorage` and attach it as a `Bearer` token in the `Authorization` header of all protected API requests via Axios.
3. THE Vue_Frontend SHALL display featured products and categories on initial application load and whenever a Customer navigates to the home page, by fetching data from the API.
4. WHEN a Customer applies a search term, category filter, or price range filter on the product listing page, THE Vue_Frontend SHALL request filtered results from the API and update the product list without a full page reload; IF the API request fails, THE Vue_Frontend SHALL display a descriptive error message without reloading the page.
5. WHEN a Customer adds a Product to the cart from any page, THE Vue_Frontend SHALL send the add-to-cart request to the API and display a success notification.
6. WHEN a Customer completes the checkout form and submits, THE Vue_Frontend SHALL call `/api/checkout`, display a success confirmation with the new order ID on success, or display descriptive error messages on failure.
7. WHEN a Customer logs out, THE Vue_Frontend SHALL remove the Sanctum_Token from `localStorage`, clear any cached user state, and redirect to the home page.
8. THE Vue_Frontend SHALL display Pagination controls on all paginated list pages (products, orders) and fetch the appropriate page from the API when a Customer navigates to a different page.
9. WHEN a Customer submits the registration or login form with invalid data, THE Vue_Frontend SHALL display field-level validation error messages returned by the API.

---

### Requirement 16: Image Storage and Serving

**User Story:** As a developer, I want product images stored and served reliably, so that customers always see the correct product visuals.

#### Acceptance Criteria

1. THE System SHALL store uploaded product images in the `storage/app/public/products` directory and create a symbolic link so images are accessible under `/storage/products/{filename}`.
2. WHEN a Product is deleted, THE System SHALL immediately attempt to delete all image files associated with that Product from storage, even if the files may be shared or if individual file deletions fail due to permissions.
3. THE API SHALL include the full publicly accessible URL for each product image in all product API responses.
4. WHERE multiple images are uploaded for a Product, THE System SHALL designate the first uploaded image as the primary image used in list views.

---

### Requirement 17: Data Integrity and Round-Trip Serialization

**User Story:** As a developer, I want API data to be consistent and correctly serialized, so that the frontend always receives trustworthy data.

#### Acceptance Criteria

1. FOR ALL Product objects returned by the API, parsing the JSON response and re-serializing it SHALL produce an equivalent JSON object (round-trip property).
2. WHEN an Order is created from a cart, THE Order_Service SHALL preserve the exact `unit_price` from the Product at the time of checkout such that summing all `Order_Item.unit_price × quantity` values equals the recorded `Order.total_amount`.
3. THE API SHALL return all monetary values (price, total) as decimal numbers with exactly 2 decimal places.
4. THE API SHALL return all timestamps in ISO 8601 format (`YYYY-MM-DDTHH:MM:SSZ`).
