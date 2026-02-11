# Laragon Setup Guide - Inventory API

## Quick Setup Steps

### 1. Import Database

Open **HeidiSQL** (included with Laragon) or use command line:

```bash
# Using HeidiSQL:
# 1. Open HeidiSQL
# 2. Connect to localhost (root, no password)
# 3. File > Run SQL file > Select database.sql
# 4. Execute

# OR using command line:
cd C:\laragon\bin\mysql\mysql-8.0.30\bin
.\mysql.exe -u root -p < "C:\laragon\www\inventory_api\database.sql"
# Press Enter when prompted for password (no password)
```

### 2. Verify Database

In HeidiSQL:
- You should see `inventory_db` database
- Table `inventory` with 8 sample items

### 3. Start Laragon

- Open Laragon
- Click **Start All**
- Verify Apache and MySQL are running (green indicators)

### 4. Test the API

Your API is now available at:
```
http://localhost/inventory_api/actions/
```

#### Test Read All:
Open browser or use curl:
```bash
curl http://localhost/inventory_api/actions/read_all.php
```

Expected: JSON array with 8 inventory items

#### Test Read One:
```bash
curl "http://localhost/inventory_api/actions/read_one.php?id=1"
```

#### Test Create:
```bash
curl -X POST http://localhost/inventory_api/actions/create.php -d "name=Test Item" -d "category=Electronics" -d "quantity=25" -d "price=500.00" -d "supplier=Test Supplier"
```

#### Test Update:
```bash
curl -X POST http://localhost/inventory_api/actions/update.php -d "id=9" -d "name=Updated Item" -d "category=Office Supplies" -d "quantity=50" -d "price=750.00" -d "supplier=New Supplier"
```

#### Test Delete:
```bash
curl -X POST http://localhost/inventory_api/actions/delete.php -d "id=9"
```

### 5. Using Postman

1. Open Postman
2. Create new collection "Inventory API - Local"
3. Use base URL: `http://localhost/inventory_api/actions/`
4. Follow the examples in [TESTING.md](TESTING.md), replacing the deployment URL with `http://localhost/inventory_api/actions/`

## Troubleshooting

### Database Connection Error
- Verify MySQL is running in Laragon
- Check credentials in `config/database.php` (should be: host=localhost, user=root, password=empty)
- Ensure `inventory_db` database exists

### 404 Not Found
- Verify Laragon Apache is running
- Check that files are in `C:\laragon\www\inventory_api\`
- Ensure URL is: `http://localhost/inventory_api/actions/read_all.php`

### Empty Response
- Check PHP error logs in Laragon
- Verify database has data (run: `SELECT * FROM inventory_db.inventory;` in HeidiSQL)

## Next Steps

Once local testing is complete:
1. ✅ Test all 5 CRUD operations locally
2. 📤 Deploy to server: `http://169.239.251.102:280/~rafiatou.ali/inventory_api/`
3. 📸 Create screenshots for PDF report
4. 🚀 Push to GitHub repository

## Database Configuration

Current settings in `config/database.php`:
- **Host:** localhost
- **Database:** inventory_db
- **User:** root
- **Password:** (empty)

These are the default Laragon settings and should work without modification.
