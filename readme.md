# Acme Widgets Basket — (PoC)

A proof‑of‑concept basket and pricing engine written in **PHP 8.2**. It models a simple e‑commerce scenario with products, promotional offers, and tiered delivery rules.

---

## 📦 How It Works

- **Domain Layer**: Core business rules are framework‑agnostic. This includes `Product`, `Money`, `Basket`, and `LineItem`.
- **Offers**: Implement the `Offer` interface. Example: *Buy One Red Widget, Get the Second Half Price*.
- **Delivery Rules**: Implement the `DeliveryRule` interface. Example: tiered fees depending on basket total.
- **Totaller Service**: Combines subtotal, discounts, and delivery fees into a final total.
- **Demo CLI (`bin/demo`)**: Lets you pass product codes and prints the final basket total.
- **Unit Tests**: Validate all example scenarios using PHPUnit.

---

## 🗂 Project Structure
```
acme-basket/
├── composer.json        # Composer dependencies
├── phpunit.xml          # PHPUnit configuration
├── README.md            # This file
├── bin/demo             # CLI demo script
├── src/                 # Source code
│   ├── Domain/          # Core domain models (Money, Product, Basket, etc.)
│   ├── Pricing/         # Offers and delivery pricing rules
│   └── Services/        # Totaller service
└── tests/               # PHPUnit tests
```

---

## 🚀 Usage

### 1. Install dependencies
```bash
composer install
```

### 2. Run the demo
```bash
chmod +x bin/demo

./bin/demo B01 G01            # → $37.85
./bin/demo R01 R01            # → $54.37
./bin/demo R01 G01            # → $60.85
./bin/demo B01 B01 R01 R01 R01 # → $98.27
```

### 3. Run tests
```bash
composer test
```
Expected output:
```
OK (1 test, 4 assertions)
```

---

## 🔑 Assumptions
- **Products**: Only three products exist, matching the specification:
  - Red Widget (R01): $32.95
  - Green Widget (G01): $24.95
  - Blue Widget (B01): $7.95
- **Offer**: Only one promotion exists — buy one Red Widget, get the second at half price. The half price is calculated with **HALF_UP rounding per pair** (e.g., $32.95 ÷ 2 = $16.475 → $16.48).
- **Delivery Fees**: Based on **post‑discount subtotal**:
  - < $50 → $4.95
  - < $90 → $2.95
  - ≥ $90 → Free delivery
- **Money Handling**: All prices are stored as integer cents to avoid floating‑point errors.
- **Extensibility**: Adding new offers or delivery rules only requires creating new classes that implement the appropriate interfaces.

---

## 🧩 Extending
- Add new **products** to `Catalog`.
- Create new **offers** by implementing `Acme\Domain\Contracts\Offer`.
- Modify **delivery logic** by implementing `Acme\Domain\Contracts\DeliveryRule`.
- Wrap the core in a Laravel/Symfony controller or microservice if you want to expose an API.

---

## ✅ Example Outputs
```
Basket: B01, G01                  → $37.85
Basket: R01, R01                  → $54.37
Basket: R01, G01                  → $60.85
Basket: B01, B01, R01, R01, R01   → $98.27
```

---

## 📖 Notes
- Architecture follows **Clean Code** and **SOLID** principles.
- Fully testable without a framework.
- Ready to be integrated into Laravel or Symfony by adding controllers/routes.

