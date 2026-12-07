# My Symptoms

My Symptoms is a native mobile app for searching the WHO ICD-11 classification. Search by condition or symptom, view condition details and related terms, and switch between English and Arabic.

The app is built with Laravel 13 and NativePHP Mobile. This repository contains the mobile app; the WHO ICD API backend is deployed separately and configured through `WHO_ICD_BACKEND_URL`.

## Screenshots

<table>
  <tr>
    <td align="center"><strong>Home</strong></td>
    <td align="center"><strong>Search (English)</strong></td>
    <td align="center"><strong>Search (Arabic)</strong></td>
  </tr>
  <tr>
    <td><img src="public/images/Screenshot%20iPhone%2017%2007-12-2026%20at%204.43.50%E2%80%AFPM.png" alt="My Symptoms home screen" width="250"></td>
    <td><img src="public/images/Screenshot%20iPhone%2017%2007-12-2026%20at%204.43.59%E2%80%AFPM.png" alt="English WHO ICD-11 search screen" width="250"></td>
    <td><img src="public/images/Screenshot%20iPhone%2017%2007-12-2026%20at%204.44.04%E2%80%AFPM.png" alt="Arabic WHO ICD-11 search screen" width="250"></td>
  </tr>
</table>

## Requirements

- PHP 8.3 or later
- Composer
- NativePHP Mobile development requirements for your target platform:
  - iOS: macOS with Xcode and an iOS simulator or device
  - Android: Android Studio and an emulator or device

## Setup

Install the PHP dependencies and prepare the local environment:

```sh
composer install
cp .env.example .env
php artisan key:generate
```

Set `NATIVEPHP_APP_ID` in `.env` to a reverse-domain identifier for your app, and verify `WHO_ICD_BACKEND_URL` points to the deployed WHO ICD backend. Then install the NativePHP platform projects and run migrations:

```sh
php artisan native:install both
php artisan migrate
```

Run the app on a booted iOS simulator or Android emulator:

```sh
php artisan native:run ios <SIMULATOR_UDID> --no-tty -n
php artisan native:run android <EMULATOR_SERIAL> --no-tty -n
```

Run the test suite with:

```sh
php artisan test
```

## Backend

The WHO ICD API backend is maintained separately from this repository. It handles WHO API credentials and requests; configure its public URL with `WHO_ICD_BACKEND_URL`. Do not put WHO credentials in the mobile app's `.env` or source code.
