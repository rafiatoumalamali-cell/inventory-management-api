# Inventory API - Testing Guide

This document provides detailed testing instructions for all CRUD operations.

## Prerequisites

- API deployed at: `http://169.239.251.102:280/~rafiatou.ali/inventory_api/actions/`
- Database imported and configured
- curl or Postman installed

## Testing with curl

### 1. Read All Items

**Command:**
```bash
curl http://169.239.251.102:280/~rafiatou.ali/inventory_api/actions/read_all.php
```

**Expected Response:**
```json
{
  "success": true,
  "data": [
    {"id": 1, "name": "Laptop Dell XPS 15", "category": "Electronics", "quantity": 50, "price": "1200.00", "supplier": "Tech Supplies Inc"},
    {"id": 2, "name": "Office Chair Ergonomic", "category": "Furniture", "quantity": 100, "price": "150.00", "supplier": "Furniture World"}
  ]
}
```

---

### 2. Create New Item

**Command:**
```bash
curl -X POST http://169.239.251.102:280/~rafiatou.ali/inventory_api/actions/create.php \
  -d "name=Gaming Mouse" \
  -d "category=Electronics" \
  -d "quantity=75" \
  -d "price=45.99" \
  -d "supplier=Tech Supplies Inc"
```

**Expected Response:**
```json
{
  "success": true,
  "data": {
    "id": 9
  }
}
```

**Verification:** Run Read All again to see the new item
```bash
curl http://169.239.251.102:280/~rafiatou.ali/inventory_api/actions/read_all.php
```

---

### 3. Read One Item

**Command:**
```bash
curl "http://169.239.251.102:280/~rafiatou.ali/inventory_api/actions/read_one.php?id=1"
```

**Expected Response:**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "name": "Laptop Dell XPS 15",
    "category": "Electronics",
    "quantity": 50,
    "price": "1200.00",
    "supplier": "Tech Supplies Inc"
  }
}
```

**Test Not Found:**
```bash
curl "http://169.239.251.102:280/~rafiatou.ali/inventory_api/actions/read_one.php?id=9999"
```

**Expected Response:**
```json
{
  "success": false,
  "error": "not found"
}
```

---

### 4. Update Item

**Command:**
```bash
curl -X POST http://169.239.251.102:280/~rafiatou.ali/inventory_api/actions/update.php \
  -d "id=9" \
  -d "name=Gaming Mouse RGB" \
  -d "category=Electronics" \
  -d "quantity=100" \
  -d "price=49.99" \
  -d "supplier=Gaming Gear Co"
```

**Expected Response:**
```json
{
  "success": true
}
```

**Verification:** Read the updated item
```bash
curl "http://169.239.251.102:280/~rafiatou.ali/inventory_api/actions/read_one.php?id=9"
```

---

### 5. Delete Item

**Command:**
```bash
curl -X POST http://169.239.251.102:280/~rafiatou.ali/inventory_api/actions/delete.php \
  -d "id=9"
```

**Expected Response:**
```json
{
  "success": true
}
```

**Verification:** Try to read the deleted item
```bash
curl "http://169.239.251.102:280/~rafiatou.ali/inventory_api/actions/read_one.php?id=9"
```

**Expected Response:**
```json
{
  "success": false,
  "error": "not found"
}
```

---

## Testing with Postman

### Setup
1. Open Postman
2. Create a new collection called "Inventory API"

### 1. Read All Items
- **Method:** GET
- **URL:** `http://169.239.251.102:280/~rafiatou.ali/inventory_api/actions/read_all.php`
- Click **Send**
- Screenshot the response

### 2. Create Item
- **Method:** POST
- **URL:** `http://169.239.251.102:280/~rafiatou.ali/inventory_api/actions/create.php`
- **Body:** Select `x-www-form-urlencoded`
- Add parameters:
  - name: `Test Product`
  - category: `Electronics`
  - quantity: `50`
  - price: `299.99`
  - supplier: `Test Supplier`
- Click **Send**
- Screenshot the response (note the ID)
- Run Read All again and screenshot to verify

### 3. Read One Item
- **Method:** GET
- **URL:** `http://169.239.251.102:280/~rafiatou.ali/inventory_api/actions/read_one.php?id=1`
- Click **Send**
- Screenshot the response

### 4. Update Item
- **Method:** POST
- **URL:** `http://169.239.251.102:280/~rafiatou.ali/inventory_api/actions/update.php`
- **Body:** Select `x-www-form-urlencoded`
- Add parameters (use ID from Create step):
  - id: `9`
  - name: `Updated Product`
  - category: `Office Supplies`
  - quantity: `75`
  - price: `349.99`
  - supplier: `Updated Supplier`
- Click **Send**
- Screenshot the response
- Run Read One again and screenshot to verify

### 5. Delete Item
- **Method:** POST
- **URL:** `http://169.239.251.102:280/~rafiatou.ali/inventory_api/actions/delete.php`
- **Body:** Select `x-www-form-urlencoded`
- Add parameter:
  - id: `9`
- Click **Send**
- Screenshot the response
- Run Read All again and screenshot to verify deletion

---

## PDF Report Checklist

Your PDF should include screenshots showing:

1. ✅ **Read All** - Initial list of items
2. ✅ **Create** - Request with parameters + Success response with new ID
3. ✅ **Read All (after Create)** - Verification showing new item in list
4. ✅ **Read One** - Single item details
5. ✅ **Update** - Request with parameters + Success response
6. ✅ **Read All (after Update)** - Verification showing updated item
7. ✅ **Delete** - Request with ID + Success response
8. ✅ **Read All (after Delete)** - Verification showing item removed

---

## Error Testing (Optional)

Test error handling by:

1. **Missing parameters:**
   ```bash
   curl -X POST http://169.239.251.102:280/~rafiatou.ali/inventory_api/actions/create.php \
     -d "name=Test"
   ```
   Expected: `{"success": false, "error": "Missing required fields"}`

2. **Invalid ID:**
   ```bash
   curl "http://169.239.251.102:280/~rafiatou.ali/inventory_api/actions/read_one.php?id=9999"
   ```
   Expected: `{"success": false, "error": "not found"}`

3. **Wrong method:**
   ```bash
   curl http://169.239.251.102:280/~rafiatou.ali/inventory_api/actions/create.php
   ```
   Expected: `{"success": false, "error": "Method not allowed. Use POST."}`
