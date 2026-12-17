# Arrow Consultancy - Laravel Backend with Filament Admin Panel

## 📂 Project Overview
This is the Laravel backend powering **Arrow Consultancy**. It provides an administrative panel powered by **Filament** to manage all content dynamically across the application.

---

## 🛠️ Requirements
- PHP >= 8.2 (with `pdo_mysql`, `pdo_sqlite`, `fileinfo`, `intl` extensions)
- Composer
- MySQL or SQLite

---

## 🗄️ Database Configuration
Default connection in `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=arrow_consultancy
DB_USERNAME=root
DB_PASSWORD=
```
*(Tip: SQLite is pre-seeded and fully ready right out of the box for immediate testing. When your MySQL server is running, just run `php artisan migrate:fresh --seed`)*

---

## 🔐 Admin Panel Access
- **URL**: `http://localhost:8000/admin`
- **Email**: `admin@arrowconsultancy.com`
- **Password**: `password123`

---

## 📋 6 Dynamic Modules in Filament

### 1. Home Page Hero Slides (`HeroSlide`)
- **Title, Subtitle & Tagline** (e.g. *"Astra Global"*, *"Designing Stronger Tomorrow"*)
- **Location**
- **Slide Background Image** (with file upload & image cropping)
- **Video URL**
- **Call-to-Action Text & Link**
- **Sort Order & Active Toggle**

### 2. Our Projects (`Project`)
- **Title & Subtitle** (e.g. *"RESIDENTIAL CARE"*, *"PROJECT IN GIFT CITY"*)
- **Category** (e.g. `ARCHITECTURE`, `COMMERCIAL`, `INDUSTRIAL`)
- **Location**
- **Project Image**
- **Full Description & Client Name**
- **Home Page Feature Toggle** (`is_featured_home`)
- **Active & Sort Order**

### 3. Clients & Trusted Partners (`Client`)
- **Client / Company Name** (e.g. `SHILP GROUP`, `ADANI REALTY`, `TORRENT PHARMA`)
- **Category / Industry** (e.g. `Real Estate Developers`, `Cleanroom Plants`)
- **Logo Upload & Icon Name** (Lucide icons: `Building2`, `Landmark`, `Layers`, `Factory`, etc.)
- **Website URL**
- **Row Position** (Row 1 / Row 2 for marquee tickers)
- **Show on Home Page & Sort Order**

### 4. Testimonials (`Testimonial`)
- **Client Name, Role & Company** (e.g. *"Lester Walsh"*, *"Project Director"*, *"Shilp Infrastructure"*)
- **Avatar Image**
- **Star Rating** (1 to 5)
- **Quote / Feedback Content**
- **Home Page Display Toggle & Sort Order**

### 5. Career Jobs & Applications
- **Career Jobs (`CareerJob`)**:
  - Job Title, Slug, Department, Job Type (Full-Time, Contract, etc.)
  - Workplace Type (On-Site, Hybrid, Remote)
  - Experience Required & Salary Range
  - Responsibilities & Requirements lists
  - Application Deadline & Active status
- **Job Applications (`JobApplication`)**:
  - Applicant Name, Email, Phone, Experience, Current Company
  - LinkedIn & Portfolio URLs
  - Resume / CV file upload & direct download
  - Application Status (`Pending`, `Reviewing`, `Shortlisted`, `Rejected`, `Hired`)
  - Recruiter / Internal Notes

### 6. Contact Us Inquiries & Consultations (`ContactInquiry`)
- **Type**: Consultation Session Booking or General Inquiry
- **Name, Email, Phone & Project Type**
- **Preferred Consultation Date & Time**
- **Message Content**
- **Inquiry Status** (`New`, `Contacted`, `In-Progress`, `Closed`)
- **Internal Admin Notes**

---

## 🚀 How to Run Backend
```bash
cd backend
php artisan serve
```
Then visit `http://localhost:8000/admin` to manage the content.
