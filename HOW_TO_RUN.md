# 🚀 How to Run Viatours - Step by Step

## ⚠️ Important: You Need 2 Terminals Running

Viatours requires **TWO separate terminals** to run:
1. **Terminal 1**: Vite (for CSS/JS compilation)
2. **Terminal 2**: Laravel Server (for the application)

---

## 📋 Every Time You Want to Run the Application

### Step 1: Start Vite (Terminal 1)
Open a terminal and run:
```bash
cd c:\xampp\htdocs\Tour_and_travel\viatours
npm run dev
```

**Keep this terminal running!** You should see:
```
VITE v7.1.12  ready in xxx ms
➜  Local:   http://localhost:5173/
LARAVEL v12.35.1  plugin v2.0.1
```

### Step 2: Start Laravel Server (Terminal 2)
Open a **NEW terminal** (don't close the first one) and run:
```bash
cd c:\xampp\htdocs\Tour_and_travel\viatours
php artisan serve
```

You should see:
```
INFO  Server running on [http://127.0.0.1:8000]
```

### Step 3: Open Your Browser
Visit: **http://localhost:8000**

---

## 🔐 Login Credentials

**Admin**:
- Email: `admin@gmail.com`
- Password: `123456789`
- Dashboard: http://localhost:8000/admin/dashboard

**Test Users**:
- john@example.com / password
- jane@example.com / password

---

## ❌ Common Error: "Vite manifest not found"

**Error Message**:
```
Vite manifest not found at: public\build/manifest.json
```

**Cause**: Vite is not running

**Solution**: 
1. Make sure Terminal 1 is running `npm run dev`
2. Keep it running while you use the application
3. Don't close this terminal

---

## 🛑 How to Stop the Application

1. **Stop Laravel Server** (Terminal 2): Press `Ctrl + C`
2. **Stop Vite** (Terminal 1): Press `Ctrl + C`

---

## 🔄 If You Restart Your Computer

You need to run both commands again:
1. Terminal 1: `npm run dev`
2. Terminal 2: `php artisan serve`

---

## 💡 Pro Tips

### Use VS Code Integrated Terminal
1. Open VS Code
2. Press `` Ctrl + ` `` to open terminal
3. Click the **+** icon to create a second terminal
4. Run `npm run dev` in Terminal 1
5. Run `php artisan serve` in Terminal 2

### Alternative: Use Two Command Prompt Windows
1. Open Command Prompt #1 → Run `npm run dev`
2. Open Command Prompt #2 → Run `php artisan serve`

---

## 📊 What Each Terminal Does

### Terminal 1 (npm run dev):
- Compiles Tailwind CSS with your custom colors
- Bundles JavaScript files
- Watches for file changes
- Creates the manifest.json file
- **Must stay running while developing**

### Terminal 2 (php artisan serve):
- Runs the Laravel application
- Handles all backend logic
- Serves your website
- **Must stay running to access the site**

---

## ✅ Verification

Your setup is correct when:
- ✅ Terminal 1 shows "VITE ready"
- ✅ Terminal 2 shows "Server running"
- ✅ http://localhost:8000 loads without errors
- ✅ Styles are applied correctly
- ✅ You can login and navigate

---

## 🐛 Troubleshooting

### "Port 5173 already in use"
**Solution**: Kill the existing Vite process
```bash
# Windows
netstat -ano | findstr :5173
taskkill /PID <PID_NUMBER> /F
```

### "Port 8000 already in use"
**Solution**: Use a different port
```bash
php artisan serve --port=8001
```
Then visit: http://localhost:8001

### "npm: command not found"
**Solution**: Install Node.js from https://nodejs.org/

### Changes not reflecting
**Solution**: 
1. Stop both terminals (Ctrl + C)
2. Clear cache: `php artisan config:clear`
3. Restart both: `npm run dev` and `php artisan serve`

---

## 📝 Quick Reference

**Start Everything**:
```bash
# Terminal 1
npm run dev

# Terminal 2 (new terminal)
php artisan serve
```

**Stop Everything**:
Press `Ctrl + C` in both terminals

**Visit Application**:
http://localhost:8000

**Admin Dashboard**:
http://localhost:8000/admin/dashboard

---

## 🎯 Remember

**ALWAYS keep both terminals running while using the application!**

If you see "Vite manifest not found" → Start Terminal 1 (`npm run dev`)
If you see "Connection refused" → Start Terminal 2 (`php artisan serve`)

---

**Happy Developing with Viatours!** 🌍✈️
