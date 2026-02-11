# Server Deployment Guide

## Step-by-Step Deployment to Production Server

### Prerequisites
- FTP/SFTP client (FileZilla recommended)
- Server credentials
- SSH access (optional, for database import)

---

## Step 1: Prepare Files for Upload

### Files to Upload (from `C:\laragon\www\inventory_api\`)
```
inventory_api/
├── actions/
│   ├── create.php
│   ├── delete.php
│   ├── read_all.php
│   ├── read_one.php
│   └── update.php
├── config/
│   └── database.php
├── includes/
│   └── functions.php
└── database.sql
```

**DO NOT upload:**
- `.gitignore`
- `README.md` (optional, but not needed on server)
- `TESTING.md` (optional)
- `LARAGON_SETUP.md` (local only)
- `DEPLOYMENT_GUIDE.md` (this file)

---

## Step 2: Upload Files via FTP/SFTP

### Using FileZilla:

1. **Connect to Server:**
   - Host: `169.239.251.102`
   - Port: `21` (FTP) or `22` (SFTP)
   - Username: `rafiatou.ali`
   - Password: [your password]

2. **Navigate to Your Directory:**
   - Remote site: `/home/rafiatou.ali/` or `~/`
   - Create folder: `inventory_api`

3. **Upload Files:**
   - Drag and drop the entire `inventory_api` folder
   - Ensure folder structure is preserved
   - Verify all files uploaded successfully

### Using Command Line (if you have SSH access):

```bash
# From your local machine
scp -r C:\laragon\www\inventory_api rafiatou.ali@169.239.251.102:~/

# Or using rsync
rsync -avz C:\laragon\www\inventory_api/ rafiatou.ali@169.239.251.102:~/inventory_api/
```

---

## Step 3: Import Database on Server

### Option A: Using phpMyAdmin (Easiest)

1. **Access phpMyAdmin:**
   - URL: `http://169.239.251.102/phpmyadmin` (or similar)
   - Login with your MySQL credentials

2. **Create Database:**
   - Click "New" or "Databases"
   - Database name: `inventory_db`
   - Collation: `utf8mb4_general_ci`
   - Click "Create"

3. **Import SQL File:**
   - Select `inventory_db` database
   - Click "Import" tab
   - Choose file: `database.sql`
   - Click "Go"
   - Verify 8 rows inserted into `inventory` table

### Option B: Using SSH Command Line

```bash
# SSH into server
ssh rafiatou.ali@169.239.251.102

# Import database
mysql -u your_mysql_username -p < ~/inventory_api/database.sql

# Verify import
mysql -u your_mysql_username -p -e "USE inventory_db; SELECT COUNT(*) FROM inventory;"
# Should show: 8
```

---

## Step 4: Update Database Configuration

### Edit `config/database.php` on Server

**IMPORTANT:** Update these lines with your server's MySQL credentials:

```php
define('DB_HOST', 'localhost');           // Usually 'localhost'
define('DB_NAME', 'inventory_db');        // Keep as is
define('DB_USER', 'your_mysql_username'); // UPDATE THIS
define('DB_PASS', 'your_mysql_password'); // UPDATE THIS
```

### How to Edit on Server:

**Option 1: Via FTP/FileZilla**
- Download `config/database.php`
- Edit locally
- Upload back to server

**Option 2: Via SSH**
```bash
nano ~/inventory_api/config/database.php
# Edit the credentials
# Press Ctrl+X, then Y, then Enter to save
```

**Option 3: Via cPanel File Manager**
- Navigate to `inventory_api/config/`
- Right-click `database.php` → Edit
- Update credentials
- Save

---

## Step 5: Set File Permissions (if needed)

```bash
# SSH into server
ssh rafiatou.ali@169.239.251.102

# Set proper permissions
chmod 755 ~/inventory_api
chmod 755 ~/inventory_api/actions
chmod 644 ~/inventory_api/actions/*.php
chmod 644 ~/inventory_api/config/database.php
chmod 644 ~/inventory_api/includes/functions.php
```

---

## Step 6: Test Deployed API

### Your API Base URL:
```
http://169.239.251.102:280/~rafiatou.ali/inventory_api/actions/
```

### Test Commands:

#### 1. Test Read All
```bash
curl http://169.239.251.102:280/~rafiatou.ali/inventory_api/actions/read_all.php
```
**Expected:** JSON array with 8 inventory items

#### 2. Test Read One
```bash
curl "http://169.239.251.102:280/~rafiatou.ali/inventory_api/actions/read_one.php?id=1"
```
**Expected:** JSON object with item ID 1

#### 3. Test Create
```bash
curl -X POST http://169.239.251.102:280/~rafiatou.ali/inventory_api/actions/create.php \
  -d "name=Test Item" \
  -d "category=Electronics" \
  -d "quantity=25" \
  -d "price=500.00" \
  -d "supplier=Test Supplier"
```
**Expected:** `{"success":true,"data":{"id":9}}`

#### 4. Test Update
```bash
curl -X POST http://169.239.251.102:280/~rafiatou.ali/inventory_api/actions/update.php \
  -d "id=9" \
  -d "name=Updated Item" \
  -d "category=Office Supplies" \
  -d "quantity=50" \
  -d "price=750.00" \
  -d "supplier=New Supplier"
```
**Expected:** `{"success":true}`

#### 5. Test Delete
```bash
curl -X POST http://169.239.251.102:280/~rafiatou.ali/inventory_api/actions/delete.php \
  -d "id=9"
```
**Expected:** `{"success":true}`

---

## Troubleshooting

### Error: "Database connection failed"
- Check database credentials in `config/database.php`
- Verify database `inventory_db` exists
- Confirm MySQL user has proper permissions

### Error: 404 Not Found
- Verify folder structure: `~/inventory_api/actions/`
- Check file permissions (644 for PHP files)
- Ensure URL is correct: `/~rafiatou.ali/inventory_api/actions/`

### Error: 500 Internal Server Error
- Check PHP error logs on server
- Verify PHP version compatibility (PHP 7.4+)
- Check file permissions

### Error: "not found" for all Read One requests
- Database might be empty
- Re-import `database.sql`
- Verify table name is `inventory` (lowercase)

---

## Deployment Checklist

- [ ] Files uploaded to `~/inventory_api/`
- [ ] Folder structure preserved (`actions/`, `config/`, `includes/`)
- [ ] Database `inventory_db` created
- [ ] `database.sql` imported successfully
- [ ] 8 sample records exist in `inventory` table
- [ ] `config/database.php` updated with server credentials
- [ ] File permissions set correctly
- [ ] All 5 endpoints tested and working
- [ ] API URL confirmed: `http://169.239.251.102:280/~rafiatou.ali/inventory_api/actions/`

---

## Next Steps After Deployment

1. ✅ Test all endpoints thoroughly
2. 📸 Take screenshots for PDF report
3. 🚀 Create GitHub repository
4. 📤 Submit assignment (GitHub link + API link + PDF)
