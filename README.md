# Inventory Management API

A complete CRUD (Create, Read, Update, Delete) API for managing inventory items, built with PHP and MySQL.

**Author:** rafiatou.ali  
**Deployment URL:** `http://169.239.251.102:280/~rafiatou.ali/inventory_api/actions/`

## Features

- ✅ Full CRUD operations (Create, Read All, Read One, Update, Delete)
- ✅ Database-backed with MySQL (no static data)
- ✅ JSON responses for all endpoints
- ✅ Input validation and sanitization
- ✅ Error handling with descriptive messages
- ✅ PDO-based database connections

## Project Structure

```
inventory_api/
├── actions/                    # API endpoints (required subfolder)
│   ├── read_all.php           # GET - Retrieve all items
│   ├── read_one.php           # GET - Retrieve one item by ID
│   ├── create.php             # POST - Create new item
│   ├── update.php             # POST - Update existing item
│   └── delete.php             # POST - Delete item by ID
├── config/
│   └── database.php           # Database connection configuration
├── includes/
│   └── functions.php          # Helper functions
├── database.sql               # Database schema and sample data
└── README.md                  # This file
```

## Database Setup

1. Import the database schema:
   ```bash
   mysql -u your_username -p < database.sql
   ```

2. Update database credentials in `config/database.php`:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'inventory_db');
   define('DB_USER', 'your_username');
   define('DB_PASS', 'your_password');
   ```

## API Endpoints

### 1. Read All Items
**Endpoint:** `GET /actions/read_all.php`

**Example:**
```bash
curl http://169.239.251.102:280/~rafiatou.ali/inventory_api/actions/read_all.php
```

**Response:**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "name": "Laptop Dell XPS 15",
      "category": "Electronics",
      "quantity": 50,
      "price": "1200.00",
      "supplier": "Tech Supplies Inc"
    }
  ]
}
```

### 2. Read One Item
**Endpoint:** `GET /actions/read_one.php?id={id}`

**Example:**
```bash
curl "http://169.239.251.102:280/~rafiatou.ali/inventory_api/actions/read_one.php?id=1"
```

**Response (Success):**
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

**Response (Not Found):**
```json
{
  "success": false,
  "error": "not found"
}
```

### 3. Create Item
**Endpoint:** `POST /actions/create.php`

**Parameters:** name, category, quantity, price, supplier (all required)

**Example:**
```bash
curl -X POST http://169.239.251.102:280/~rafiatou.ali/inventory_api/actions/create.php \
  -d "name=Test Item" \
  -d "category=Electronics" \
  -d "quantity=25" \
  -d "price=500.00" \
  -d "supplier=Test Supplier"
```

**Response:**
```json
{
  "success": true,
  "data": {
    "id": 9
  }
}
```

### 4. Update Item
**Endpoint:** `POST /actions/update.php`

**Parameters:** id, name, category, quantity, price, supplier (all required)

**Example:**
```bash
curl -X POST http://169.239.251.102:280/~rafiatou.ali/inventory_api/actions/update.php \
  -d "id=1" \
  -d "name=Updated Item" \
  -d "category=Office Supplies" \
  -d "quantity=50" \
  -d "price=750.00" \
  -d "supplier=New Supplier"
```

**Response:**
```json
{
  "success": true
}
```

### 5. Delete Item
**Endpoint:** `POST /actions/delete.php`

**Parameters:** id (required)

**Example:**
```bash
curl -X POST http://169.239.251.102:280/~rafiatou.ali/inventory_api/actions/delete.php \
  -d "id=1"
```

**Response:**
```json
{
  "success": true
}
```

## Testing

You can test the API using:
- **curl** (command line)
- **Postman** (GUI application)
- **Any HTTP client**

### Example Test Flow

1. **Read all items** to see current inventory
2. **Create a new item** and note the returned ID
3. **Read all items** again to verify the new item appears
4. **Update the item** using its ID
5. **Read all items** to verify the update
6. **Delete the item** using its ID
7. **Read all items** to verify deletion

## Error Handling

All endpoints return JSON responses with consistent structure:

**Success:**
```json
{
  "success": true,
  "data": { ... }
}
```

**Error:**
```json
{
  "success": false,
  "error": "Error message"
}
```

## Assignment Requirements Checklist

- ✅ **CRUD Support:** All operations implemented (Read All, Read One, Create, Update, Delete)
- ✅ **Database Required:** Uses MySQL database (no static data)
- ✅ **Folder Requirement:** All endpoints in `actions/` subfolder
- ✅ **JSON Everywhere:** All responses in JSON format (success and error)
- ✅ **Record ID:** All read operations include the record ID

## Deployment

1. Upload all files to your server directory: `~/inventory_api/`
2. Ensure the `actions/` folder is accessible
3. Import the database schema
4. Update database credentials in `config/database.php`
5. Test all endpoints using the provided curl commands

## License

Created for academic assignment purposes.
