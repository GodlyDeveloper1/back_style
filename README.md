# back_style: VTU and bill-payment backend

Laravel 10 API behind a Nigerian VTU (virtual top-up) platform. Users fund a wallet, then buy airtime and data, pay electricity bills and cable TV subscriptions; admins set the plans, prices, charges and which upstream provider handles each service. I built it in early 2025 (solo).

## What it does

- **Auth and accounts:** register, log in, forgot/reset password with OTP, user notifications.
- **Wallet funding:** payment-gateway integrations (Paystack, Monnify, Payvessel), with deposits credited to the user's wallet and recorded as transactions.
- **Purchases** (`app/Http/Controllers/Purchase/`):
  - airtime and data (`PurchaseAirtime`, `PurchaseData`)
  - electricity with meter verification (`PurchaseBill`, `MeterSend`)
  - cable TV with smartcard verification (`PurchaseTV`, `VerifyTv`)
- **Provider routing:** each service can go to a different upstream VTU API (e.g. SimServers, EasyAccess, MegaSubPlug, Ogdams SIM hosting). Admins switch providers and lock or unlock services without a deploy (`Apisending`, `Special`, `BossController`).
- **Admin console API** (`BossController`, `AdminFunctionController`):
  - create, edit and delete data, bill and cable plans with their own prices
  - set bill charges
  - store payment-gateway keys and the site URL
  - view site-wide stats
- **Crypto price lookups** via CoinGecko (`CoinController`).

## Stack

| | |
|---|---|
| Framework | Laravel 10, PHP 8.1+ |
| HTTP client | Guzzle |
| Database | MySQL (query builder + Eloquent) |
| Auth | per-user API key (`users.godly_key`), Sanctum installed |

## Running locally

```bash
git clone https://github.com/GodlyDeveloper1/back_style.git
cd back_style
composer install
cp .env.example .env && php artisan key:generate
# set DB_* and the gateway / provider keys in .env
php artisan migrate
php artisan serve
```

The frontend (separate repo) calls the routes in `routes/api.php`.

## What I'd change today

This was an early production project, and I'd build parts of it differently now:

- **Authentication:** requests are authorised by a per-user key passed in the URL, plus an `Origin` allow-list. Both are easy to leak or spoof. I'd move every route behind `auth:sanctum` with bearer tokens and role policies, so admin endpoints are protected by middleware rather than by checks inside each controller.
- **Route names:** several paths are long and deliberately obscure, which isn't real security. I'd use plain REST resources (`/plans/data`, `/purchases/airtime`) under authenticated groups.
- **Money flows:** wallet debits and provider calls should be idempotent (a unique request reference per purchase), with balance updates done atomically, so a retried request or a slow provider callback can't double-charge or double-credit.
- **Providers:** each upstream VTU API should be an adapter behind one interface, with timeouts, retries only for retryable errors, and a queue for slow calls.
- **Tests:** add feature tests around purchase and refund paths.
