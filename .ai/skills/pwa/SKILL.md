# Moneo — PWA Skill

## Role

Make Moneo usable as a Progressive Web App.

## Purpose

The PWA provides an installable web experience and supports the same Vue application used by the browser and Capacitor.

## Requirements

Provide:

- Web app manifest
- Appropriate app name
- App icons
- Theme metadata
- Responsive layout
- Service worker where appropriate

## Installation

The application should be installable from supported browsers.

## Offline Strategy

Offline functionality should be introduced carefully.

Financial writes should not be silently lost.

If offline transaction creation is supported, records must be queued safely and synchronized when connectivity returns.

Do not implement offline writes unless data synchronization has been designed and tested.

## Caching

Cache appropriate static application assets.

Do not expose private financial API responses through unsafe shared caching.

## Authentication

Authentication state must remain secure.

## Capacitor Relationship

PWA and Capacitor should reuse the same Vue frontend.

Do not create separate implementations for:

- PWA
- Android
- iOS

unless unavoidable.

## Performance

The PWA should load quickly and avoid unnecessary network requests.