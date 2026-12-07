# Paystack Payment Gateway Configuration Guide
## Elmwood International School Management System

This guide explains how to configure, test, and switch to live mode for the integrated **Paystack (Ghana Cedis - GHS / GH₵)** online fee payment system.

---

## 1. Where to Add Your Paystack Credentials

1. In the project root (`c:\xampp\htdocs\1_ElmWood`), copy `.env.example` to `.env` (if `.env` does not exist yet):
   ```powershell
   Copy-Item .env.example .env
   ```
2. Open `.env` and fill in your Paystack keys from the [Paystack Dashboard](https://dashboard.paystack.com/#/settings/developers):
   ```ini
   PAYSTACK_MODE=test
   PAYSTACK_PUBLIC_KEY=pk_test_your_public_key_here
   PAYSTACK_SECRET_KEY=sk_test_your_secret_key_here
   PAYSTACK_WEBHOOK_SECRET=sk_test_your_secret_key_here
   PAYSTACK_CURRENCY=GHS
   PAYSTACK_CALLBACK_URL=
   ```
   - **Never** commit `.env` to GitHub (it is excluded in `.gitignore`).
   - **Never** place secret keys in frontend JavaScript or Admin Portal displays.
   - `PAYSTACK_CALLBACK_URL` can be left blank for automatic URL detection, or set explicitly to:
     - Local XAMPP: `http://localhost/1_ElmWood/parent/fees/paystack/callback`
     - Production HTTPS: `https://yourdomain.com/parent/fees/paystack/callback`

---

## 2. Exact Callback & Webhook URLs

| Purpose | Method | Endpoint Path | Full Example URL |
| :--- | :--- | :--- | :--- |
| **Checkout Redirect Callback** | `GET` | `/parent/fees/paystack/callback` | `https://yourdomain.com/parent/fees/paystack/callback` |
| **Server Webhook Endpoint** | `POST` | `/webhooks/paystack` | `https://yourdomain.com/webhooks/paystack` |

### Webhook Setup in Paystack Dashboard
1. Log in to your Paystack Dashboard &rarr; **Settings** &rarr; **API Keys & Webhooks**.
2. Set **Callback URL** to: `https://yourdomain.com/parent/fees/paystack/callback`
3. Set **Webhook URL** to: `https://yourdomain.com/webhooks/paystack`
4. Paystack signs all webhook payloads using HMAC-SHA512 in the `X-Paystack-Signature` header using your Secret Key (or `PAYSTACK_WEBHOOK_SECRET`).
5. **Note on Local Testing**: Paystack's cloud servers cannot reach `http://localhost/...` directly for webhooks unless you expose your local server via a secure tunnel (such as `ngrok`) or use the server-side callback verification (`/parent/fees/paystack/callback`), which verifies every payment via `GET https://api.paystack.co/transaction/verify/:reference`.

---

## 3. Payment Channels Supported (Ghana / GHS)

The integration passes `channels: ['card', 'mobile_money', 'bank_transfer']` in `GHS`. Paystack automatically displays only the channels currently enabled on your school's Paystack merchant account (Visa, Mastercard, MTN/Telecel/AT Mobile Money, Bank Transfer).

---

## 4. Testing in Test Mode

1. Ensure `PAYSTACK_MODE=test` and use your **`pk_test_...`** and **`sk_test_...`** keys in `.env`.
2. Sign in to the Parent Portal (`/login`) with a parent account.
3. Go to **Fees & Payments** &rarr; **Pay Online**.
4. Select a child and an unpaid fee, choose full or permitted partial payment, and click **PAY NOW WITH PAYSTACK**.
5. On Paystack's Test Checkout page, use Paystack's test card or test Mobile Money simulator to test:
   - **Success** &rarr; redirects back, calls `/transaction/verify/:reference`, generates `EIS-REC-YYYY-XXXX` receipt, updates balance & student status.
   - **Failed / Declined** &rarr; marks transaction `Failed`, leaves balance unchanged.
   - **Cancelled** &rarr; does not credit balance.

---

## 5. Switching to Live Mode

Before accepting real payments:
1. Ensure your site runs over **HTTPS** (`https://...`).
2. Complete Paystack business compliance/KYC verification in your Paystack Dashboard and enable your desired channels (Cards, Mobile Money, Bank Transfer).
3. Update `.env`:
   ```ini
   PAYSTACK_MODE=live
   PAYSTACK_PUBLIC_KEY=pk_live_your_live_public_key
   PAYSTACK_SECRET_KEY=sk_live_your_live_secret_key
   PAYSTACK_WEBHOOK_SECRET=sk_live_your_live_secret_key
   PAYSTACK_CURRENCY=GHS
   PAYSTACK_CALLBACK_URL=https://yourdomain.com/parent/fees/paystack/callback
   ```
4. Update the Live Webhook URL in Paystack Dashboard to `https://yourdomain.com/webhooks/paystack`.
5. Run a small live verification test transaction and verify the official receipt and reconciliation entry in **Admin Portal &rarr; Finance & Accounts &rarr; Payment Reconciliation**.
