# PDF Report Preparation Guide

## Required Screenshots for Assignment Submission

---

## Overview

Your PDF must include screenshots showing all CRUD operations with:
- Request details (URL, method, parameters)
- Response JSON
- Verification screenshots (Read All after Create/Update/Delete)

**Tools:** Postman (recommended) or curl

---

## Option 1: Using Postman (Recommended)

### Setup Postman

1. **Download Postman:**
   - Visit: https://www.postman.com/downloads/
   - Install and open Postman

2. **Create New Collection:**
   - Click "New" → "Collection"
   - Name: `Inventory API - Production`
   - Save

3. **Set Base URL Variable (Optional):**
   - Collection → Variables
   - Variable: `base_url`
   - Initial Value: `http://169.239.251.102:280/~rafiatou.ali/inventory_api/actions`

---

## Required Screenshots (8 Total)

### Screenshot 1: Read All (Initial State)

**Purpose:** Show all existing inventory items

**Request:**
- Method: `GET`
- URL: `{{base_url}}/read_all.php`
  - Or: `http://169.239.251.102:280/~rafiatou.ali/inventory_api/actions/read_all.php`

**What to Capture:**
- Full Postman window showing:
  - URL and method
  - Response body (JSON with all items)
  - Status: 200 OK

**Expected Response:**
```json
{
  "success": true,
  "data": [
    {"id": 1, "name": "Laptop Dell XPS 15", ...},
    {"id": 2, "name": "Office Chair Ergonomic", ...},
    ...
  ]
}
```

---

### Screenshot 2: Read One

**Purpose:** Retrieve single item by ID

**Request:**
- Method: `GET`
- URL: `{{base_url}}/read_one.php?id=1`
- Params:
  - Key: `id`
  - Value: `1`

**What to Capture:**
- URL with query parameter
- Response showing single item details
- Status: 200 OK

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

---

### Screenshot 3: Create (POST Request)

**Purpose:** Create new inventory item

**Request:**
- Method: `POST`
- URL: `{{base_url}}/create.php`
- Body: `x-www-form-urlencoded`
  - `name`: `Mechanical Keyboard`
  - `category`: `Electronics`
  - `quantity`: `50`
  - `price`: `89.99`
  - `supplier`: `Tech Supplies Inc`

**What to Capture:**
- URL and POST method
- Body tab showing all parameters
- Response with new item ID
- Status: 200 OK

**Expected Response:**
```json
{
  "success": true,
  "data": {
    "id": 9
  }
}
```

**Note the ID (e.g., 9) - you'll use it in Update and Delete**

---

### Screenshot 4: Read All (After Create - Verification)

**Purpose:** Verify new item appears in list

**Request:**
- Same as Screenshot 1
- Method: `GET`
- URL: `{{base_url}}/read_all.php`

**What to Capture:**
- Response showing the new item (ID 9) in the list
- Highlight or annotate the new item

**Expected:** Array now includes the newly created item

---

### Screenshot 5: Update (POST Request)

**Purpose:** Update existing item

**Request:**
- Method: `POST`
- URL: `{{base_url}}/update.php`
- Body: `x-www-form-urlencoded`
  - `id`: `9` (use the ID from Create)
  - `name`: `RGB Mechanical Keyboard`
  - `category`: `Electronics`
  - `quantity`: `75`
  - `price`: `99.99`
  - `supplier`: `Gaming Gear Co`

**What to Capture:**
- URL and POST method
- Body tab showing all parameters (including ID)
- Success response
- Status: 200 OK

**Expected Response:**
```json
{
  "success": true
}
```

---

### Screenshot 6: Read All (After Update - Verification)

**Purpose:** Verify item was updated

**Request:**
- Same as Screenshot 1
- Method: `GET`
- URL: `{{base_url}}/read_all.php`

**What to Capture:**
- Response showing updated item (ID 9) with new values
- Highlight the updated item showing changes

**Expected:** Item ID 9 now shows "RGB Mechanical Keyboard" with updated values

---

### Screenshot 7: Delete (POST Request)

**Purpose:** Delete item by ID

**Request:**
- Method: `POST`
- URL: `{{base_url}}/delete.php`
- Body: `x-www-form-urlencoded`
  - `id`: `9`

**What to Capture:**
- URL and POST method
- Body tab showing ID parameter
- Success response
- Status: 200 OK

**Expected Response:**
```json
{
  "success": true
}
```

---

### Screenshot 8: Read All (After Delete - Verification)

**Purpose:** Verify item was deleted

**Request:**
- Same as Screenshot 1
- Method: `GET`
- URL: `{{base_url}}/read_all.php`

**What to Capture:**
- Response showing item ID 9 is no longer in the list
- Annotate to show the item is missing

**Expected:** Array no longer includes item ID 9

---

## Option 2: Using curl (Command Line)

If you prefer curl, take screenshots of your terminal showing:

### 1. Read All
```powershell
curl http://169.239.251.102:280/~rafiatou.ali/inventory_api/actions/read_all.php
```

### 2. Read One
```powershell
curl "http://169.239.251.102:280/~rafiatou.ali/inventory_api/actions/read_one.php?id=1"
```

### 3. Create
```powershell
curl -X POST http://169.239.251.102:280/~rafiatou.ali/inventory_api/actions/create.php -d "name=Mechanical Keyboard" -d "category=Electronics" -d "quantity=50" -d "price=89.99" -d "supplier=Tech Supplies Inc"
```

### 4. Read All (verification)
```powershell
curl http://169.239.251.102:280/~rafiatou.ali/inventory_api/actions/read_all.php
```

### 5. Update
```powershell
curl -X POST http://169.239.251.102:280/~rafiatou.ali/inventory_api/actions/update.php -d "id=9" -d "name=RGB Mechanical Keyboard" -d "category=Electronics" -d "quantity=75" -d "price=99.99" -d "supplier=Gaming Gear Co"
```

### 6. Read All (verification)
```powershell
curl http://169.239.251.102:280/~rafiatou.ali/inventory_api/actions/read_all.php
```

### 7. Delete
```powershell
curl -X POST http://169.239.251.102:280/~rafiatou.ali/inventory_api/actions/delete.php -d "id=9"
```

### 8. Read All (verification)
```powershell
curl http://169.239.251.102:280/~rafiatou.ali/inventory_api/actions/read_all.php
```

---

## Creating the PDF

### Method 1: Word/Google Docs

1. Create new document
2. Add title: "Inventory Management API - Testing Report"
3. Add your name and date
4. Insert screenshots with labels:
   - "Screenshot 1: Read All - Initial State"
   - "Screenshot 2: Read One - Item ID 1"
   - etc.
5. Add brief description under each screenshot
6. Export as PDF

### Method 2: PowerPoint/Google Slides

1. Create presentation
2. One slide per screenshot
3. Add title to each slide
4. Insert screenshot
5. Export as PDF

### Method 3: Screenshot Tool + PDF Converter

1. Take all 8 screenshots
2. Use online tool to combine into PDF:
   - https://www.ilovepdf.com/jpg_to_pdf
   - https://smallpdf.com/jpg-to-pdf

---

## PDF Report Checklist

- [ ] Screenshot 1: Read All (initial)
- [ ] Screenshot 2: Read One (single item)
- [ ] Screenshot 3: Create (POST with parameters)
- [ ] Screenshot 4: Read All (showing new item)
- [ ] Screenshot 5: Update (POST with ID and new values)
- [ ] Screenshot 6: Read All (showing updated item)
- [ ] Screenshot 7: Delete (POST with ID)
- [ ] Screenshot 8: Read All (item removed)
- [ ] All screenshots clearly show request and response
- [ ] All screenshots show status 200 OK
- [ ] Screenshots are labeled and organized
- [ ] PDF file size is reasonable (< 10MB)

---

## Tips for Good Screenshots

1. **Full Window:** Capture entire Postman window
2. **Clear Text:** Ensure JSON is readable
3. **Highlight Changes:** Use arrows or highlights to show new/updated/deleted items
4. **Consistent Format:** Use same zoom level for all screenshots
5. **Professional:** Clean, organized, well-labeled

---

## Final Submission Package

Your completed submission should include:

1. **GitHub Repository Link:**
   ```
   https://github.com/YOUR-USERNAME/inventory-management-api
   ```

2. **Deployed API Link:**
   ```
   http://169.239.251.102:280/~rafiatou.ali/inventory_api/actions
   ```

3. **PDF Report:**
   - Filename: `Inventory_API_Testing_Report.pdf`
   - Contains all 8 required screenshots
   - Clearly labeled and organized

**Deadline:** Friday, February 13, 2026 (11:59 PM)
