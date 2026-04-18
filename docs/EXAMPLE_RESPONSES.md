# Example API Responses

All responses follow the standard envelope:

```json
{ "success": true, "message": "string", "data": {} }
```

## POST /api/auth/register

```json
{
  "success": true,
  "message": "Registered successfully",
  "data": {
    "user": {
      "id": 1, "name": "John", "email": "john@example.com",
      "phone": null, "avatar": null, "is_active": true,
      "email_verified_at": null, "roles": ["customer"],
      "created_at": "2025-01-01T10:00:00Z"
    },
    "token": "1|abcdef..."
  }
}
```

## GET /api/products?search=phone&min_price=100&sort=price_low

```json
{
  "success": true,
  "message": "OK",
  "data": {
    "data": [
      {
        "id": 2, "name": "Smartphone Pro X", "slug": "smartphone-pro-x-1",
        "sku": "SKU-XYZ-1", "price": 799, "compare_price": 958.8,
        "stock": 25, "rating": 4.5, "reviews_count": 123,
        "is_active": true, "is_featured": true,
        "category": { "id": 1, "name": "Phones", "slug": "electronics-phones" },
        "images": [{ "id": 2, "url": "https://...", "alt": "Smartphone Pro X", "position": 0 }],
        "variants": []
      }
    ],
    "links": { "first": "...", "last": "...", "prev": null, "next": "..." },
    "meta": { "current_page": 1, "per_page": 15, "total": 42, "last_page": 3 }
  }
}
```

## POST /api/cart

Body: `{ "product_id": 2, "quantity": 1 }`

```json
{
  "success": true,
  "message": "Item added to cart",
  "data": {
    "id": 7,
    "items": [
      { "id": 12, "product_id": 2, "variant_id": null, "name": "Smartphone Pro X",
        "image": "https://...", "quantity": 1, "unit_price": 799, "line_total": 799 }
    ],
    "subtotal": 799
  }
}
```

## POST /api/orders

Body: `{ "address_id": 1, "shipping_method_id": 1, "coupon_code": "WELCOME10" }`

```json
{
  "success": true,
  "message": "Order placed",
  "data": {
    "id": 5, "order_number": "ORD-AB12CD34EF",
    "status": "processing",
    "subtotal": 799, "discount": 79.9, "shipping_cost": 0, "tax": 0, "total": 719.10,
    "placed_at": "2025-01-01T10:05:00Z",
    "items": [
      { "id": 11, "product_id": 2, "name": "Smartphone Pro X",
        "sku": "SKU-XYZ-1", "quantity": 1, "unit_price": 799, "line_total": 799 }
    ],
    "shipping_address": { "full_name": "Customer Demo", "city": "Los Angeles", "...": "..." }
  }
}
```

## GET /api/orders/{id}/invoice

```json
{
  "success": true,
  "message": "OK",
  "data": {
    "invoice_number": "INV-ORD-AB12CD34EF",
    "issued_at": "2025-01-01T10:05:00Z",
    "order": { "number": "ORD-AB12CD34EF", "status": "processing" },
    "customer": { "name": "Customer", "email": "customer@example.com" },
    "items": [{ "name": "Smartphone Pro X", "sku": "SKU-XYZ-1", "quantity": 1, "unit_price": 799, "line_total": 799 }],
    "totals": { "subtotal": 799, "discount": 79.9, "shipping_cost": 0, "tax": 0, "total": 719.10 },
    "payment": { "gateway": "mock", "transaction_id": "MOCK-...", "status": "succeeded", "amount": 719.10, "currency": "USD" }
  }
}
```

## GET /api/admin/dashboard

```json
{
  "success": true,
  "message": "OK",
  "data": {
    "totals": { "users": 3, "products": 8, "orders": 1, "revenue": 719.10, "paid_revenue": 719.10 },
    "orders_by_status": { "processing": 1 },
    "recent_orders": [/* ... */],
    "top_products": [/* ... */]
  }
}
```

## Errors

```json
{ "success": false, "message": "Validation failed", "errors": { "email": ["The email field is required."] } }
```
