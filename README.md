# Car Availability Checker

## Overview

This project calculates car availability for a selected month.

A car is considered **free** on a specific day if there is at least **9 continuous hours of availability** within the interval **09:00–21:00**.

The application consists of:

* Laravel 12 backend
* MySQL 8 database
* Vue 3 frontend
* Docker Compose environment

---

## Business Rules

### Car selection

Only cars matching the following conditions are included:

```sql
company_id = 1
status = 1
is_deleted != 1
```

### Booking selection

Only bookings matching:

```sql
status = 1
```

are taken into account.

### Service bookings

Bookings with:

```sql
source = 'car-service'
```

are counted separately as service days.

### Working window

Only the period:

```text
09:00 - 21:00
```

is evaluated.

Time outside this window is ignored.

---

## Availability Algorithm

For each car and for each day of the selected month:

1. All bookings intersecting the day are selected.
2. Booking intervals are clipped to the working window (09:00–21:00).
3. Overlapping intervals are merged.
4. Continuous free gaps between merged intervals are calculated.
5. The largest free gap is determined.

Decision rules:

```text
largest free gap >= 9 hours
    => FREE

largest free gap < 9 hours
    => BUSY

if a service booking exists on that day
    => SERVICE
```

### Example

Working window:

```text
09:00 - 21:00
```

Booking:

```text
10:00 - 13:00
```

Free intervals:

```text
09:00 - 10:00  = 1 hour
13:00 - 21:00  = 8 hours
```

Largest free interval:

```text
8 hours
```

Result:

```text
BUSY
```

---

Booking:

```text
12:00 - 15:00
```

Free intervals:

```text
09:00 - 12:00 = 3 hours
15:00 - 21:00 = 6 hours
```

Largest free interval:

```text
6 hours
```

Result:

```text
BUSY
```

---

Booking:

```text
18:00 - 21:00
```

Free interval:

```text
09:00 - 18:00 = 9 hours
```

Result:

```text
FREE
```

---

## API

### Endpoint

```http
GET /api/availability
```

### Parameters

| Parameter | Type    | Example |
| --------- | ------- | ------- |
| year      | integer | 2023    |
| month     | integer | 1       |

Example:

```http
GET /api/availability?year=2023&month=1
```

### Response

```json
[
  {
    "car_id": 3714,
    "registration_number": "S53259",
    "free": 19,
    "service": 0,
    "busy": 12,
    "all": 31
  }
]
```

---

## Installation

### Requirements

* Docker
* Docker Compose

### Clone project

```bash
git clone <repository-url>
cd car-availability-checker
```

### Start containers

```bash
docker compose up -d
```

### Verify containers

```bash
docker compose ps
```

Expected services:

* app
* mysql
* frontend

---

## Access URLs

Backend:

```text
http://localhost:8000
```

API:

```text
http://localhost:8000/api/availability?year=2023&month=1
```

Frontend:

```text
http://localhost:15173
```

---

## Project Structure

```text
app/
 ├── Http/
 │    └── Controllers/
 ├── Services/
 │    └── AvailabilityCalculator.php
 └── Models/

frontend/
 ├── src/
 │    ├── components/
 │    ├── api/
 │    └── App.vue

docker-compose.yml
```

---

## Notes

The implementation follows the business requirement exactly:

> A car is considered free if it has at least 9 continuous free hours between 09:00 and 21:00.

The calculation is based on booking intervals stored in the provided database and does not rely on any precomputed availability values.
