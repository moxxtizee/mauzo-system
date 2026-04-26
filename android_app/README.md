# Sales & Profit System - Android WebView App

This is a professional Android WebView wrapper for the Sales & Profit System.

## Prerequisites
1. **Android Studio** installed on your computer.
2. The Laravel system must be running (e.g., `php artisan serve`).

## Setup Instructions

### 1. Open the Project
- Open Android Studio.
- Select **Open** and browse to the `android_app` folder located in your Laravel project directory.

### 2. Add your Logo
- Copy your logo image (PNG format).
- Rename it to `logo.png`.
- Paste it into the folder: `app/src/main/res/drawable/`.
  *(If the folder doesn't exist, create it or right-click `res` in Android Studio and select New > Android Resource Directory > Resource type: drawable)*.

### 3. Configure URL
- Open `app/src/main/java/com/system/salesprofit/MainActivity.kt`.
- Locate the `BASE_URL` variable:
  ```kotlin
  private val BASE_URL = "http://10.0.2.2:8000"
  ```
- **Local Testing**: Keep `10.0.2.2:8000` if you are using the Android Emulator.
- **Production**: Change this to your live website URL (e.g., `https://yourdomain.com`).

### 4. Build and Run
- Connect your Android phone or start an Emulator.
- Click the **Run** button (Green Play Icon) in Android Studio.
- To generate a final APK:
  - Go to **Build** > **Build Bundle(s) / APK(s)** > **Build APK(s)**.
  - The APK will be generated in `app/build/outputs/apk/debug/app-debug.apk`.

## Security Features
- **HTTPS Only**: The app is configured to prefer secure connections.
- **Navigation Lock**: The app prevents users from navigating to domains outside of your system.
- **No Browser UI**: Real full-screen immersion without address bars or menu buttons.
