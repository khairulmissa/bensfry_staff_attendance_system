# BEN'S FRY Staff Attendance System

A staff attendance web app built for **Ben's Fry**, a fried chicken restaurant in Pasir Gudang, Johor. It is **in daily use by the restaurant's staff**.

Staff clock in and out from their own phones, but only when they are physically at the restaurant. The owner sees who is working, who was late and how many hours everyone worked, and can export the records for payroll.

Built with **Laravel 12, PHP 8.2+, MySQL and Bootstrap 5**, and installable on phones as a **Progressive Web App**. The interface is in Malay, for the restaurant's staff.

> Screenshots below use **demo data**. The names and records are made up.

| Staff: clock in | Staff: attendance history |
|---|---|
| <img src="docs/screenshots/staff-clock-in.jpg" alt="Staff clock-in screen" width="300"> | <img src="docs/screenshots/staff-history.jpg" alt="Staff monthly attendance calendar" width="300"> |

**Owner: monthly report**

![Owner monthly attendance report](docs/screenshots/owner-monthly-report.jpg)

**Owner: attendance records with CSV export**

![Owner attendance records](docs/screenshots/owner-attendance-records.jpg)

---

## Features

### For staff
- **One-tap Clock In / Clock Out** from a phone, with the current time and today's shift shown.
- **GPS geofence:** clock-in and clock-out only work within **100 m** of the restaurant.
- **Up to 2 sessions a day**, so staff can clock out for a break and clock back in.
- **Monthly history calendar** with days present, late days, total hours, and off days, leave and MC.
- **Installable as an app (PWA)**, with an offline page when there is no connection.

### For the owner
- **Dashboard** showing active staff, who is present today and who is working right now.
- **Attendance records** filtered by staff and date range, with the clock-in and clock-out locations.
- **Monthly report** per staff member: present, late, off day, leave, MC, absent, total hours and sessions not yet clocked out.
- **Excel-ready CSV export** (UTF-8 with BOM, so Excel shows special characters correctly).
- **Staff management:** add, edit and deactivate staff accounts.
- **Day-offs:** record off days, leave and MC.
- **Settings:** shift start and end times, and the late-arrival grace period.

---

## How it works

### Location check (geofence)
1. The browser sends the phone's latitude, longitude and GPS **accuracy**.
2. The server rejects the request if the accuracy is worse than the limit (default 100 m), so a weak, imprecise signal can't be used.
3. The server calculates the distance to the restaurant with the **Haversine formula** and rejects anything outside the allowed radius.

All checks run **on the server**, not in the browser.

### Late detection
- The owner sets the shift start time and a **grace period** (for example 20 minutes).
- A clock-in at or after *shift start + grace period* is marked late, and the late minutes are saved.
- Only the **first session** of the day can be late. Coming back from a break is never counted as late.

### Reliable records
- The clock-in time comes from the **server clock**, not the phone, so it can't be faked by changing the phone's time.
- Each clock-in and clock-out runs in a **database transaction** that **locks the staff member's row** (`lockForUpdate`). Two taps at the same moment can't create duplicate sessions.

### Security
- **Role-based access:** owner pages and staff pages are separated by middleware. The owner can't clock in, and staff can't open owner pages.
- **Login throttling:** 5 attempts per minute.
- **Deactivated staff** are logged out on their next request.
- **Password changes** log the user out of their other devices. When the owner resets a staff password, that staff member is logged out everywhere.
- New staff can't be given the owner role through the staff form, and the owner account can't be edited from staff management.

---

## Tech stack

| Area | Tools |
|---|---|
| Backend | Laravel 12, PHP 8.2+ |
| Database | MySQL (SQLite for quick local runs) |
| Frontend | Blade, Bootstrap 5, Bootstrap Icons, Vite |
| Mobile | Progressive Web App (manifest and service worker), browser Geolocation API |
| Testing | PHPUnit (37 feature tests) |

---

## Project structure

```
app/
├── Http/Controllers/
│   ├── AttendanceController.php        # clock in / clock out (staff)
│   ├── Staff*Controller.php            # staff dashboard and history
│   └── Owner*Controller.php            # dashboard, records, reports, staff, day-offs, settings
├── Http/Middleware/
│   ├── EnsureUserHasRole.php           # owner / staff access
│   └── EnsureUserIsActive.php          # logs out deactivated accounts
├── Models/                             # User, Attendance, DayOff, Setting
└── Services/
    ├── GeofenceService.php             # Haversine distance and GPS accuracy limits
    ├── ShiftService.php                # shift times and late detection
    └── AttendanceCalendarService.php   # monthly calendar and report totals
config/attendance.php                   # restaurant location, radius, accuracy
public/manifest.webmanifest, public/sw.js  # PWA
tests/Feature/                          # PHPUnit feature tests
```

---

## Getting started

**Requirements:** PHP 8.2+, Composer, Node.js and MySQL.

```bash
git clone https://github.com/khairulmissa/bensfry_staff_attendance_system.git
cd bensfry_staff_attendance_system

composer install
npm install
npm run build

cp .env.example .env
php artisan key:generate
```

Edit `.env` with your database and restaurant location (see **Configuration** below), then:

```bash
php artisan migrate
php artisan db:seed      # asks for the owner's name, username and password
php artisan serve
```

Open <http://127.0.0.1:8000> and log in with the owner account. Add staff from the **Staff** page.

> Location access only works on **HTTPS** or `localhost`, so deploy the app behind HTTPS.

### Configuration

| Variable | What it does | Default |
|---|---|---|
| `RESTAURANT_LATITUDE` | Latitude of the restaurant (centre of the geofence) | – |
| `RESTAURANT_LONGITUDE` | Longitude of the restaurant | – |
| `ATTENDANCE_RADIUS_METERS` | How far from the restaurant staff can clock in | `100` |
| `ATTENDANCE_MAX_ACCURACY_METERS` | Weakest GPS accuracy still accepted | `100` |

Shift times and the late grace period are set by the owner on the **Settings** page.

---

## Running the tests

The tests run against a separate MySQL database. As a safety check, they refuse to run unless the database name ends with `_test`, so they can never wipe real data.

```bash
mysql -u root -p -e "CREATE DATABASE bensfry_attendance_test"
php artisan test
```

The **37 feature tests** cover:
- clock-in inside and outside the geofence, weak GPS accuracy and missing location
- server-side clock-in time, duplicate clock-ins and the 2-sessions-per-day limit
- late detection, the grace period and breaks
- owner and staff access, guests and deactivated accounts
- login throttling and password security

---

## Author

**Muhammad Khairulmissa Miswany**, freelance developer for Ben's Fry
Portfolio: [khairulmissa.github.io](https://khairulmissa.github.io) · GitHub: [@khairulmissa](https://github.com/khairulmissa)
