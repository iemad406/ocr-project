# Invoice OCR & Management System

A backend-focused invoice ingestion and OCR processing system built with **Laravel**, **Python**, and **MySQL**. Laravel handles request orchestration, file storage, and database persistence, while a Python service executes external API calls to **OCR.space** and returns extracted text payloads for downstream processing.

## Architecture Overview

```text
Client / API Consumer
        │
        ▼
┌───────────────────────────────┐
│        Laravel Backend        │
│  - Validation & File Upload   │
│  - SHA-256 Filename Hashing   │
│  - MySQL Billing Persistence  │
└───────────────┬───────────────┘
                │ HTTP Request
                ▼
┌───────────────────────────────┐
│        Python OCR Worker      │
│  - OCR.space API Integration  │
│  - Response Normalization     │
└───────────────┬───────────────┘
                │ JSON Result
                ▼
        OCR.space API
```

## Key Features

- **Cross-Service Orchestration:** Laravel dispatches invoice processing requests to a Python service and consumes structured OCR responses.
- **Safe File Handling:** Uploaded invoice images and PDFs are stored with **SHA-256** hashed filenames to prevent collisions and expose minimal metadata.
- **External OCR Integration:** Dedicated Python layer isolates third-party `OCR.space` request/response handling from core Laravel controllers.
- **Billing & Record Tracking:** Persists processed invoice records and extracted outputs in **MySQL** for auditing and retrieval.
- **Clean Separation of Concerns:** Keeps validation, persistence, and external API transport decoupled for easier testing and future containerization.

## Tech Stack

- **Backend & Orchestration:** PHP (Laravel), REST/HTTP client
- **OCR Integration Service:** Python (`requests` / HTTP service layer)
- **Database:** MySQL
- **External API:** OCR.space (`parse/image`)
- **Local Dev Environment:** Windows 10, MAMP, Postman, Git/GitHub

## Local Setup & Configuration

### 1. Clone the Repository

```bash
git clone [https://github.com/](https://github.com/)<your-username>/invoice-system.git
cd invoice-system
```

### 2. Configure Laravel

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Update `.env` with your MySQL credentials and the Python OCR service endpoint URL.

### 3. Run Database Migrations

```bash
php artisan migrate
```

### 4. Configure Python OCR Service

```bash
cd python-service
pip install -r requirements.txt
```

Set your `OCR_SPACE_API_KEY` in the environment before starting the service.

### 5. Local SSL Note (Windows / MAMP)

If local cURL requests fail with `cURL error 60: SSL certificate problem`, configure `curl.cainfo` and `openssl.cafile` in `php.ini` to point to a valid `cacert.pem` bundle rather than disabling SSL verification in production.

## Project Structure (Example)

```text
invoice-system/
├── app/                  # Laravel controllers, services, models
├── database/migrations/ # MySQL schema for invoices & OCR results
├── python-service/       # Python OCR.space client & response parser
├── routes/               # API & web endpoints
└── README.md
```

## Roadmap & Next Improvements

- Containerize both Laravel, Python, and MySQL with **Docker Compose**.
- Add structured confidence/line-item parsing and retry queues for transient OCR failures.
- Expose summary reporting endpoints for spend tracking and reconciliation.
