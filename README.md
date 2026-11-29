# Eastern Trading House (Pvt) Ltd — ETHS.LK E-Commerce System

Online storefront and order management platform for **Eastern Trading House (Pvt) Ltd** (`eths.lk`), supplying poultry farming, livestock, agricultural, electrical, animal fencing, and food processing equipment across Sri Lanka.

## Company & Project Details

- **Company Name:** Eastern Trading House (Pvt) Ltd
- **Brand / Storefront:** ETHS.LK
- **Domain:** `eths.lk`
- **Email:** `etnpvt@gmail.com`
- **Telephone:** `0772093737` / `0743363739`
- **WhatsApp:** `0743363739` (`https://wa.me/94743363739`)
- **Address:** 243/1, Old Harbor Road, Neithal Nagar, Mutur-01

## Brand Color System

Anchored to the Eastern Trading House (Pvt) Ltd logo:
- **Navy Blue (Headers, Footer, Sidebar, Headings):** `#0A1D37` / `#0F2C52`
- **Logo Blue (Primary Actions, Links, Focus States):** `#1B78A0`
- **Logo Green (Category Accents, Secondary CTAs, Highlights):** `#187848`
- **Soft Surfaces & Borders:** `#F3F8FC`, `#E6F2FA`, `#DCEFE5`, `#CFE3F0`

## Main Categories & Subcategories

1. **Poultry Farming**
   - Egg Incubators & Hatchers, Poultry Feeders, Poultry Drinkers, Brooder Equipment, Egg Trays & Accessories, Poultry Cages, Ventilation Fans, Poultry Farm Equipment, Poultry Farm Supplies
2. **Animal Farming**
   - Cattle Farming Equipment, Goat & Sheep Farming, Pig Farming Equipment, Dairy Farming Equipment, Animal Feeders & Drinkers, Milking Equipment, Livestock Handling Equipment, Animal Farm Accessories
3. **Agriculture & Gardening**
   - Agricultural Machinery, Grass Chaff Cutters, Water Pumps, Irrigation Systems, Agricultural Sprayers, Gardening Tools, Greenhouse Equipment, Seeds & Planting Accessories, Fertilizer & Farm Supplies
4. **Electronics & Electrical Accessories**
   - Temperature Controllers, Humidity Controllers, Sensors & Probes, Timers & Relays, Motors & Actuators, Fans & Blowers, Pumps, Power Supplies, Cables & Connectors, Electronic Components
5. **Animal Fencing & Security**
   - Galvanized Wire, Electric Fence Systems, Insulator, Fence Accessories, Gate spring
6. **Food Processing & Equipment**
   - Food Dehydrators, Yogurt Incubators, Food Processing Machines, Drying Equipment, Packaging Machines, Stainless Steel Equipment

## Database & Setup

- **Database Name:** `eths_db` (configured in `config/database.php`)
- **Schema & Catalog Seed:** `database/setup.sql` (creates all tables, default settings, admin user, 6 main categories, and 47 subcategories)
- **Web Setup Helper:** `admin/setup.php` (creates the default admin account if missing and seeds all 6 categories & 47 subcategories)

## Admin Login

- **Email:** `etnpvt@gmail.com`
- **Password:** `Admin@123` (change immediately after first login)

## Tech Stack

- PHP 8.x (Vanilla MVC: `config/`, `dal/`, `bll/`, `controllers/`, `views/`, `admin/`, `helpers/`, `services/`)
- MySQL (`eths_db`, PDO)
- HTML5 / CSS3 / Vanilla JS + Hotwired Turbo
- PHPMailer (transactional emails), FPDF (PDF invoices), Notify.lk / ShoutOUT (SMS)

## Key Features

- Full 6-category & 47-subcategory catalog with mega-menu navigation and shop filtering
- Product variations, stock tracking, restock alerts, and wishlist
- Shopping cart, coupons, multi-gateway checkout (COD, WhatsApp Order, DirectPay, PayHere, Payzy, PayKoko)
- Order tracking, warranty registration & warranty claims
- Customer accounts, live chat support & automated chatbot
- Admin dashboard (products, categories, subcategories, orders, invoices, banners, mega deals, SMS campaigns, site settings)
