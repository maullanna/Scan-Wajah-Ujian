# 📁 Multi-Folder Services Guide

## **Struktur Folder yang Diharapkan:**

```
c:\laragon\www\
├── cbt.ac.id-main\          ← CBT System (Port 8001)
│   ├── start_all_services.bat
│   ├── start_pmb_only.bat
│   ├── start_python_only.bat
│   └── stop_all_services.bat
└── pmb\                     ← PMB System (Port 8000)
    ├── artisan
    ├── .env
    └── ...

C:\Users\DELL\Downloads\About AKTI\PROJECT\
└── pyhton_cbt_client\       ← Python Face API (Port 5001)
    ├── face_verification_api.py
    ├── requirements.txt
    └── ...
```

## **🚀 Cara Menjalankan Services:**

### **1. Start Semua Services Sekaligus:**

```bash
# Dari folder CBT (cbt.ac.id-main)
double click: start_all_services.bat
```

### **2. Start Services Individual:**

#### **Start PMB Saja:**

```bash
# Dari folder CBT
double click: start_pmb_only.bat
```

#### **Start Python API Saja:**

```bash
# Dari folder CBT
double click: start_python_only.bat
```

#### **Start CBT + Vite Saja:**

```bash
# Dari folder CBT
php artisan serve --port=8001 --host=127.0.0.1
npm run dev
```

### **3. Manual Start dari Folder Berbeda:**

#### **PMB Server (Port 8000):**

```bash
# Buka terminal baru
cd c:\laragon\www\pmb
php artisan serve --port=8000 --host=127.0.0.1
```

#### **Python Face API (Port 5001):**

```bash
# Buka terminal baru
cd "C:\Users\DELL\Downloads\About AKTI\PROJECT\pyhton_cbt_client"
python face_verification_api.py
```

#### **CBT System (Port 8001):**

```bash
# Buka terminal baru
cd c:\laragon\www\cbt.ac.id-main
php artisan serve --port=8001 --host=127.0.0.1
```

#### **Vite Dev Server (Port 5173):**

```bash
# Buka terminal baru
cd c:\laragon\www\cbt.ac.id-main
npm run dev
```

## **🔧 Troubleshooting:**

### **Jika Folder Tidak Ditemukan:**

#### **PMB Folder Missing:**

```bash
# Buat folder PMB
mkdir c:\laragon\www\pmb
cd c:\laragon\www\pmb
# Install Laravel PMB project
```

#### **Python Folder Missing:**

```bash
# Check if Python folder exists
dir "C:\Users\DELL\Downloads\About AKTI\PROJECT\pyhton_cbt_client"

# If not exists, create it
mkdir "C:\Users\DELL\Downloads\About AKTI\PROJECT\pyhton_cbt_client"
cd "C:\Users\DELL\Downloads\About AKTI\PROJECT\pyhton_cbt_client"
# Copy face_verification_api.py ke sini
```

### **Jika Port Sudah Digunakan:**

```bash
# Check port usage
netstat -ano | findstr :8000
netstat -ano | findstr :8001
netstat -ano | findstr :5001
netstat -ano | findstr :5173

# Kill process yang menggunakan port
taskkill /PID [PID_NUMBER] /F
```

### **Jika Services Tidak Start:**

#### **PMB Issues:**

```bash
cd c:\laragon\www\pmb
php artisan config:clear
php artisan cache:clear
php artisan serve --port=8000
```

#### **Python Issues:**

```bash
cd "C:\Users\DELL\Downloads\About AKTI\PROJECT\pyhton_cbt_client"
pip install -r requirements.txt
python face_verification_api.py
```

#### **CBT Issues:**

```bash
cd c:\laragon\www\cbt.ac.id-main
php artisan config:clear
php artisan cache:clear
php artisan serve --port=8001
```

## **📊 Port Mapping:**

| Service    | Port | Folder                                                         | URL                   |
| ---------- | ---- | -------------------------------------------------------------- | --------------------- |
| PMB System | 8000 | `c:\laragon\www\pmb`                                           | http://127.0.0.1:8000 |
| CBT System | 8001 | `c:\laragon\www\cbt.ac.id-main`                                | http://127.0.0.1:8001 |
| Python API | 5001 | `C:\Users\DELL\Downloads\About AKTI\PROJECT\pyhton_cbt_client` | http://127.0.0.1:5001 |
| Vite Dev   | 5173 | `c:\laragon\www\cbt.ac.id-main`                                | http://127.0.0.1:5173 |

## **🎯 Best Practices:**

### **Development Workflow:**

1. **Start PMB** → `start_pmb_only.bat`
2. **Start Python API** → `start_python_only.bat`
3. **Start CBT + Vite** → Manual atau `start_all_services.bat`

### **Testing:**

1. **Test PMB:** http://127.0.0.1:8000
2. **Test CBT:** http://127.0.0.1:8001
3. **Test Python API:** http://127.0.0.1:5001/health

### **Monitoring:**

```bash
# Check all services
tasklist | findstr php
tasklist | findstr node
tasklist | findstr python

# Check ports
netstat -ano | findstr :8000
netstat -ano | findstr :8001
netstat -ano | findstr :5001
```

## **🚨 Emergency Stop:**

### **Stop Semua Services:**

```bash
# Dari folder CBT
double click: stop_all_services.bat
```

### **Stop Individual Services:**

```bash
# Stop PHP processes
taskkill /f /im php.exe

# Stop Node processes
taskkill /f /im node.exe

# Stop Python processes
taskkill /f /im python.exe
```

---

**💡 Tips:** Selalu pastikan struktur folder sesuai sebelum menjalankan script!
