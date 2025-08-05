# 🚀 CBT System Performance Optimization Guide

## **Masalah yang Diatasi:**

-   Sistem menjadi berat dengan 3 port berjalan
-   Not responding saat load tinggi
-   Memory usage tinggi
-   Response time lambat

## **Solusi Optimasi:**

### **1. 🎯 Laravel Optimizations (Port 8001)**

```bash
# Cache optimizations
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear

# Environment variables untuk optimasi
APP_ENV=local
CACHE_DRIVER=file
SESSION_DRIVER=file
QUEUE_DRIVER=sync
```

### **2. ⚡ Vite Optimizations (Port 5173)**

```javascript
// vite.config.js optimizations
server: {
    hmr: {
        overlay: false, // Disable error overlay
    },
    watch: {
        usePolling: false, // Disable polling
    },
},
build: {
    rollupOptions: {
        output: {
            manualChunks: {
                vendor: ['vue', 'inertia'],
            },
        },
    },
},
```

### **3. 🤖 Python API Optimizations (Port 5001)**

-   Memory management dengan garbage collection
-   Image resizing untuk processing lebih cepat
-   Face detection dengan model "hog" (lebih ringan)
-   Error handling yang robust
-   Logging untuk debugging

### **4. 🛠️ Startup Scripts**

#### **Start All Services:**

```bash
# Jalankan file: start_optimized.bat
# Atau manual:
php artisan serve --port=8001 --host=127.0.0.1
npm run dev
python face_verification_api.py
```

#### **Stop All Services:**

```bash
# Jalankan file: stop_all_services.bat
# Atau manual:
taskkill /f /im php.exe
taskkill /f /im node.exe
taskkill /f /im python.exe
```

## **📊 Performance Monitoring:**

### **Memory Usage Check:**

```bash
# Check memory usage
tasklist | findstr php
tasklist | findstr node
tasklist | findstr python
```

### **Port Status Check:**

```bash
# Check which ports are in use
netstat -ano | findstr :8001
netstat -ano | findstr :5173
netstat -ano | findstr :5001
```

## **🔧 Troubleshooting:**

### **Jika Sistem Not Responding:**

1. **Stop semua services** dengan `stop_all_services.bat`
2. **Clear cache** Laravel
3. **Restart services** dengan `start_optimized.bat`
4. **Monitor memory** usage

### **Jika Memory Tinggi:**

1. **Restart Python API** (face verification)
2. **Clear browser cache**
3. **Restart Vite dev server**
4. **Check for memory leaks**

### **Jika Response Time Lambat:**

1. **Optimize database queries**
2. **Enable Laravel caching**
3. **Reduce image size** untuk face verification
4. **Use CDN** untuk static assets

## **⚡ Best Practices:**

### **Development:**

-   Gunakan `APP_ENV=local` untuk debugging
-   Enable `APP_DEBUG=true` untuk error details
-   Monitor log files untuk issues

### **Production:**

-   Set `APP_ENV=production`
-   Disable `APP_DEBUG=false`
-   Use Redis untuk caching
-   Optimize database indexes

## **📈 Expected Performance:**

### **Before Optimization:**

-   Memory: ~200-300MB
-   Response Time: 2-5 seconds
-   CPU Usage: 60-80%

### **After Optimization:**

-   Memory: ~100-150MB
-   Response Time: 0.5-2 seconds
-   CPU Usage: 30-50%

## **🔄 Maintenance:**

### **Daily:**

-   Clear Laravel cache
-   Monitor log files
-   Check memory usage

### **Weekly:**

-   Update dependencies
-   Optimize database
-   Review performance metrics

### **Monthly:**

-   Security updates
-   Performance audit
-   Code optimization review

## **🚨 Emergency Procedures:**

### **System Crash:**

1. Stop all services immediately
2. Clear all caches
3. Restart services one by one
4. Monitor system resources

### **Memory Leak:**

1. Identify leaking process
2. Restart specific service
3. Check for infinite loops
4. Review recent changes

---

**💡 Tips:** Selalu monitor Task Manager untuk melihat resource usage dan stop services yang tidak digunakan.
