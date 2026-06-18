# cPanel Deployment Guide - Active HRM

এই গাইড অনুসরণ করে cPanel-এ deploy করলে সব image এবং file ঠিকমতো দেখাবে।

## 📋 প্রয়োজনীয় Steps

### 1. **File Upload (cPanel File Manager বা FTP)**

- সব project files cPanel-এর `public_html` (বা subdomain-এর folder) এ upload করো
- `.env` file upload করো (নতুন `.env` তৈরি করলে database credentials দিয়ে update করো)

### 2. **Storage Symlink তৈরি করা (খুবই গুরুত্বপূর্ণ!)**

Laravel-এ `storage/app/public` থেকে `public/storage` এ symlink করতে হবে যাতে uploaded files access করা যায়।

#### **Method 1: cPanel File Manager দিয়ে (সবচেয়ে সহজ)**

1. cPanel → **File Manager** খোলো
2. `public_html` (বা তোমার project folder) এ যাও
3. `public` folder খোলো
4. **"+ Link"** বা **"Create Symbolic Link"** option খুঁজো
   - যদি না পাও, তাহলে **Terminal/SSH** ব্যবহার করো (Method 2)
5. Link name: `storage`
6. Link target: `../storage/app/public` (relative path)
7. Create করো

#### **Method 2: SSH/Terminal দিয়ে (যদি File Manager এ option না থাকে)**

```bash
# SSH দিয়ে cPanel server এ connect করো
cd public_html  # বা তোমার project folder
cd public
ln -s ../storage/app/public storage
```

#### **Method 3: Laravel Artisan Command (যদি SSH access থাকে)**

```bash
cd public_html  # বা তোমার project folder
php artisan storage:link
```

### 3. **File Permissions সেট করা**

cPanel File Manager দিয়ে এই permissions set করো:

```
storage/                    → 755 (drwxr-xr-x)
storage/app/                → 755
storage/app/public/          → 755
storage/app/public/*         → 644 (files), 755 (folders)
storage/framework/           → 755
storage/framework/cache/      → 775
storage/framework/sessions/   → 775
storage/framework/views/      → 775
storage/logs/                 → 775
bootstrap/cache/              → 775
```

**Quick Fix (SSH দিয়ে):**
```bash
cd public_html  # বা তোমার project folder
chmod -R 755 storage
chmod -R 775 storage/framework
chmod -R 775 storage/logs
chmod -R 775 bootstrap/cache
```

### 4. **Database Setup**

1. cPanel → **MySQL Databases** → নতুন database তৈরি করো
2. `.env` file এ database credentials update করো:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=localhost
   DB_PORT=3306
   DB_DATABASE=your_database_name
   DB_USERNAME=your_database_user
   DB_PASSWORD=your_database_password
   ```

3. Database import করো:
   - cPanel → **phpMyAdmin** → তোমার database select করো → **Import** → `activeforce_hrm.sql` file upload করো

   **অথবা SSH দিয়ে:**
   ```bash
   mysql -u your_db_user -p your_database_name < activeforce_hrm.sql
   ```

### 5. **Composer Dependencies Install**

SSH দিয়ে:
```bash
cd public_html  # বা তোমার project folder
composer install --optimize-autoloader --no-dev
```

**যদি SSH না থাকে:**
- cPanel → **Terminal** (যদি available থাকে)
- অথবা local এ `composer install` করে `vendor` folder upload করো

### 6. **Environment Configuration**

`.env` file এ এই settings check করো:
```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com  # তোমার actual domain

# Cache & Session
CACHE_DRIVER=file
SESSION_DRIVER=file
QUEUE_CONNECTION=sync
```

### 7. **Laravel Optimization (Optional কিন্তু Recommended)**

SSH দিয়ে:
```bash
cd public_html  # বা তোমার project folder
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### 8. **Verify Storage Symlink**

Browser এ check করো:
- `https://yourdomain.com/storage/` → যদি folder structure দেখায়, তাহলে symlink ঠিক আছে ✅
- যদি 404 error আসে, তাহলে symlink ঠিকমতো create হয়নি ❌

## ✅ Checklist

- [ ] সব files upload হয়েছে
- [ ] `.env` file properly configured
- [ ] Database import হয়েছে
- [ ] **Storage symlink তৈরি হয়েছে** (`public_html/storage` → `../storage/app/public`)
- [ ] File permissions সেট করা হয়েছে (storage folders → 755/775)
- [ ] Composer dependencies install হয়েছে
- [ ] `APP_URL` correct domain দিয়ে set করা হয়েছে (e.g., `https://yourdomain.com`)

## 📁 cPanel File Structure (public_html)

cPanel-এ upload করার পর structure হবে:

```
public_html/                    (Laravel এর public/ folder)
├── index.php
├── .htaccess
├── storage/                    → symlink → ../storage/app/public
├── css/
├── js/
└── ...

(storage/ folder root level এ)
storage/
├── app/
│   ├── public/
│   │   ├── products/           (product images)
│   │   ├── employee-photos/   (employee photos)
│   │   ├── employee-documents/ (documents)
│   │   ├── logos/             (company logos)
│   │   ├── pdf-image/         (PDF backgrounds)
│   │   └── ...
│   └── private/
├── framework/
└── logs/
```

## 🔍 Path Verification (খুবই গুরুত্বপূর্ণ!)

### **1. Storage Symlink Check:**

Browser এ test করো:
```
https://yourdomain.com/storage/
```
- ✅ যদি folder structure দেখায় → Symlink ঠিক আছে
- ❌ যদি 404 error আসে → Symlink create করতে হবে

### **2. Image Path Check:**

`.env` file এ verify করো:
```env
APP_URL=https://yourdomain.com
```

**কেন গুরুত্বপূর্ণ:**
- `asset('storage/...')` Laravel automatically `APP_URL` prepend করে
- Example: `asset('storage/products/image.jpg')` → `https://yourdomain.com/storage/products/image.jpg`
- যদি `APP_URL` wrong থাকে, image paths ভুল হবে

### **3. Secure Routes (এইগুলো সবসময় কাজ করবে):**

আমাদের codebase-এ secure routes আছে যা Laravel controller দিয়ে serve করে, তাই symlink এর উপর depend করে না:

- ✅ `/hr/document/{id}/view` → Employee documents
- ✅ `/hr/document/{id}/download` → Document downloads
- ✅ `/store/product/{id}/image` → Product images
- ✅ `/hr/employee/{id}/profile-pdf` → Employee profile PDF

**এই routes সবসময় কাজ করবে**, symlink না থাকলেও!

### **4. Direct Asset Paths (Symlink লাগবে):**

এই paths এর জন্য symlink **অবশ্যই** লাগবে:

- `asset('storage/employee-photos/...')` → Employee photos in views
- `asset('storage/logos/...')` → Company logos
- `asset('storage/pdf-image/...')` → PDF backgrounds
- `asset('storage/products/...')` → Product images (if not using secure route)

## 🎯 Quick Test After Deployment

1. **Employee Photo Upload & View:**
   - Employee add/edit করো → Photo upload করো
   - Employee list/profile এ photo দেখাচ্ছে কিনা check করো

2. **Product Image Upload & View:**
   - Product add/edit করো → Image upload করো
   - Product list এ image দেখাচ্ছে কিনা check করো

3. **Document Upload & View:**
   - Employee document upload করো
   - Document view/download button click করো → কাজ করছে কিনা check করো

4. **PDF Generation:**
   - Employee Profile PDF generate করো
   - Background image (`AC Pad - Copy.jpg`) দেখাচ্ছে কিনা check করো

5. **Company Logo:**
   - Settings এ company logo upload করো
   - Dashboard/header এ logo দেখাচ্ছে কিনা check করো

## 🔧 Troubleshooting

### **Problem: Images/Files দেখাচ্ছে না (404 Error)**

**Solution:**
1. Storage symlink check করো: `public/storage` folder আছে কিনা
2. Symlink target check করো: `public/storage` → `../storage/app/public` point করছে কিনা
3. File permissions check করো: `storage/app/public` → 755
4. `.htaccess` file আছে কিনা `public` folder এ

### **Problem: Permission Denied Error**

**Solution:**
```bash
chmod -R 755 storage
chmod -R 775 storage/framework
chmod -R 775 storage/logs
```

### **Problem: Storage Route Not Working**

আমাদের codebase-এ আমরা secure routes ব্যবহার করি (`/hr/document/{document}/view`, `/store/product/{product}/image`), তাই direct `storage/` access না থাকলেও problem নেই। এই routes Laravel controller দিয়ে serve করবে।

## 📝 Important Notes

1. **Storage Symlink সবচেয়ে গুরুত্বপূর্ণ** - এটা না থাকলে uploaded files access করা যাবে না
2. cPanel-এ অনেক সময় symlink create করতে **SSH access** লাগে
3. যদি symlink create করতে না পারো, তাহলে `public/storage` folder manually create করে `storage/app/public` এর সব files copy করতে পারো (কিন্তু এটা recommended না, কারণ update করতে সমস্যা হবে)
4. Production environment এ `APP_DEBUG=false` রাখো

## 🚀 After Deployment

Deploy করার পর test করো:
- [ ] Employee photos upload & display
- [ ] Product images upload & display  
- [ ] Document upload & view/download
- [ ] PDF generation (Employee Profile, Bill, Invoice)
- [ ] All file uploads working correctly

---

**Need Help?** যদি কোনো step এ সমস্যা হয়, error message সহ জানাও!

