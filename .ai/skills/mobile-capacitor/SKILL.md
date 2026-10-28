# Moneo — Mobile Capacitor Skill

## Role

Prepare the Moneo Vue application for Android and iOS using Capacitor.

## Architecture

```text
Vue
 ↓
Capacitor
 ↓
Android / iOS
```

Laravel remains the backend/API.

Do not create a separate mobile frontend unless explicitly required.

## Primary Goal

Allow the existing Vue application to become a distributable mobile application with minimal duplication.

## Mobile Features

Potential native capabilities:

- Camera
- Photo selection
- File access
- Notifications
- App lifecycle
- Secure storage where appropriate

## Goal Completion Images

Capacitor may be used to provide camera/photo functionality for goal completion images.

The application should still provide a fallback file/image picker.

## Mobile UI

The app must:

- respect safe areas
- work with touch
- handle keyboard appearance
- avoid tiny controls
- support mobile scrolling correctly
- handle device orientation appropriately

## Native vs Web

Use native APIs only when they provide meaningful value.

Do not use native functionality simply because it is available.

## Android

Prepare for:

- Android build
- application ID
- app icon
- splash screen
- signing
- release build

## iOS

Keep architecture compatible with iOS even if Android is the first release.

## Backend

The mobile app communicates with the Laravel backend through secure API requests.

Never embed private backend credentials in the mobile application.