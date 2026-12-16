Μπορείτε να δοκιμάσετε την εφαρμογή online μέσω του Render. Σε περίπτωση αδράνειας, ενδέχεται να χρειαστούν περίπου 50 δευτερόλεπτα για την εκκίνησή της. Εναλλακτικά, μπορείτε να την εκτελέσετε τοπικά ακολουθώντας τα παρακάτω βήματα.

**Online Demo (Render)**

[https://wattly-0bfx.onrender.com/](https://wattly-0bfx.onrender.com/)

## Requirements

- PHP 8.3+
- Composer
- Node.js and npm
- SQLite
- Google Gemini API Key

## Installation

**1. Clone the repository**

```bash
git clone https://github.com/Gskar/wattly
cd wattly
```

**2. Install PHP dependencies**

```bash
composer install
```

**3. Create environment file and application key**

```bash
cp .env.example .env
php artisan key:generate
```

**4. Configure Gemini API**

Στο αρχείο `.env` προσθέστε:

```env
GEMINI_API_KEY=your_gemini_api_key
GEMINI_MODEL=gemini-3.5-flash-lite
```

**5. Create database and run migrations**

```bash
touch database/database.sqlite
php artisan migrate
```

**6. Install frontend dependencies and build assets**

```bash
npm install
npm run build
```

## Running the Application

```bash
php artisan serve
```

Ανοίξτε στον browser:

```text
http://localhost:8000
```

AI Provider: Google Gemini API

Η εφαρμογή χρησιμοποιεί το Gemini API για την εξαγωγή πληροφοριών από τους λογαριασμούς. Κατά την ανάπτυξη και αξιολόγηση του project χρησιμοποιήθηκε το Free Tier του API, ώστε να περιοριστεί το κόστος χωρίς να απαιτείται πληρωμένη συνδρομή.
