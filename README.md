# AdmitSpark — Online Student Application & Registration Portal

VTU **Web Technology Lab (BCSL504)** Assignment — Project 1  
Submitted by **Sanjukumar Rathod (1MV24CS175)**, Dept. of CSE, Sir M. Visvesvaraya Institute of Technology (Sir MVIT), Bengaluru.

## Features
- 3-step session-guided workflow (`index.php` → `personal-details.php` → `academic-details.php` → `confirmation.php`)
- Dual-layer validation (jQuery 3.7.1 client-side + PHP 8.2 server-side)
- CSRF token protection, output escaping (`htmlspecialchars`), and session route guards
- Optional document upload (PDF/JPG/JPEG/PNG up to 2 MB) with server-side `finfo` MIME validation and execution-blocked `uploads/` directory
- Printable confirmation receipt with unique `AS-YYYY-XXXXXX-NNN` reference number

## Deployment
Because this application uses **PHP 8.2 + Apache**, it cannot run on GitHub Pages (which only serves static files). Deploy it with Docker on **Render** using the included `Dockerfile` and `render.yaml`, or run locally:

```bash
docker build -t admitspark .
docker run -p 8080:80 admitspark
```
