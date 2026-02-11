# GitHub Repository Setup Guide

## Step-by-Step Guide to Create and Push Your Repository

---

## Step 1: Install Git (if not already installed)

### Check if Git is installed:
```powershell
git --version
```

### If not installed, download from:
https://git-scm.com/download/win

---

## Step 2: Configure Git (First Time Only)

```powershell
git config --global user.name "Your Name"
git config --global user.email "your.email@example.com"
```

---

## Step 3: Initialize Git Repository

### Open PowerShell in your project directory:

```powershell
# Navigate to project folder
cd C:\laragon\www\inventory_api

# Initialize git repository
git init

# Verify .gitignore exists (it should already be there)
cat .gitignore
```

---

## Step 4: Stage and Commit Files

```powershell
# Add all files to staging
git add .

# Check what will be committed
git status

# Commit with message
git commit -m "Initial commit: Inventory Management CRUD API"
```

---

## Step 5: Create GitHub Repository

### Option A: Via GitHub Website (Recommended)

1. **Go to GitHub:**
   - Visit: https://github.com
   - Login to your account

2. **Create New Repository:**
   - Click the "+" icon (top right) → "New repository"
   - Repository name: `inventory-management-api`
   - Description: `Database-backed CRUD API for inventory management using PHP and MySQL`
   - Visibility: **Public** (required for submission)
   - **DO NOT** initialize with README, .gitignore, or license
   - Click "Create repository"

3. **Copy Repository URL:**
   - You'll see: `https://github.com/your-username/inventory-management-api.git`
   - Copy this URL

### Option B: Via GitHub CLI (if installed)

```powershell
gh repo create inventory-management-api --public --source=. --remote=origin
```

---

## Step 6: Connect Local Repository to GitHub

```powershell
# Add remote origin (replace YOUR-USERNAME with your GitHub username)
git remote add origin https://github.com/YOUR-USERNAME/inventory-management-api.git

# Verify remote was added
git remote -v
```

---

## Step 7: Push to GitHub

```powershell
# Push to main branch
git branch -M main
git push -u origin main
```

### If prompted for credentials:
- **Username:** Your GitHub username
- **Password:** Use a Personal Access Token (not your GitHub password)

### To create a Personal Access Token:
1. GitHub → Settings → Developer settings → Personal access tokens → Tokens (classic)
2. Generate new token → Select `repo` scope → Generate
3. Copy the token and use it as password

---

## Step 8: Verify Repository on GitHub

1. Go to: `https://github.com/YOUR-USERNAME/inventory-management-api`
2. Verify all files are present:
   - ✅ `actions/` folder with 5 PHP files
   - ✅ `config/database.php`
   - ✅ `includes/functions.php`
   - ✅ `database.sql`
   - ✅ `README.md`
   - ✅ `TESTING.md`
   - ✅ `.gitignore`

---

## Step 9: Update README.md with Deployment URL

### Edit README.md to add your deployed API link:

```powershell
# Open README.md in your editor
notepad README.md
```

### Update the deployment URL section:

```markdown
**Deployment URL:** `http://169.239.251.102:280/~rafiatou.ali/inventory_api/actions/`
```

### Commit and push the change:

```powershell
git add README.md
git commit -m "Update deployment URL"
git push
```

---

## Step 10: Add Repository Description and Topics

On GitHub repository page:

1. **Add Description:**
   - Click "⚙️" next to "About"
   - Description: `Database-backed CRUD API for inventory management`
   - Website: `http://169.239.251.102:280/~rafiatou.ali/inventory_api/actions/`

2. **Add Topics:**
   - `php`
   - `mysql`
   - `rest-api`
   - `crud`
   - `api`
   - `pdo`

---

## Your GitHub Repository URL for Submission

```
https://github.com/YOUR-USERNAME/inventory-management-api
```

**Replace `YOUR-USERNAME` with your actual GitHub username**

---

## Common Issues & Solutions

### Issue: "Permission denied (publickey)"
**Solution:** Use HTTPS instead of SSH, or set up SSH keys

### Issue: "Updates were rejected"
**Solution:** 
```powershell
git pull origin main --rebase
git push origin main
```

### Issue: "Authentication failed"
**Solution:** Use Personal Access Token instead of password

### Issue: Large files rejected
**Solution:** Already handled by `.gitignore` - no large files should be committed

---

## Repository Checklist

- [ ] Git initialized in project folder
- [ ] All files committed
- [ ] GitHub repository created (public)
- [ ] Local repository connected to GitHub
- [ ] Code pushed to GitHub
- [ ] README.md displays correctly
- [ ] Deployment URL added to README
- [ ] Repository description and topics added
- [ ] Repository URL ready for submission

---

## Next Steps

1. ✅ Repository created and pushed
2. 📸 Prepare PDF report with screenshots
3. 📤 Submit assignment with:
   - GitHub link
   - Deployed API link
   - PDF report
