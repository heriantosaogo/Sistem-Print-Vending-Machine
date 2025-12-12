# 📊 System Architecture & Flow Diagrams

## 1️⃣ Complete Application Flow

```
┌─────────────────────────────────────────────────────────────────────┐
│                          PRINTNOW - Complete Flow                   │
└─────────────────────────────────────────────────────────────────────┘

FLOW A: Desktop Upload (Normal)
════════════════════════════════════

  1. UPLOAD
     ┌─────────────┐
     │ GET /upload │
     └────────┬────┘
              │ User selects files
              ▼
     ┌──────────────────┐
     │ POST /upload     │
     │ Store files in:  │
     │ storage/app/     │
     │ public/temp_...  │
     └────────┬─────────┘
              │
  2. PREVIEW
     ┌──────────────────┐
     │ GET /preview     │
     │ Show:            │
     │ - Files          │
     │ - Page count     │
     └────────┬─────────┘
              │ User selects settings
              ▼
     ┌──────────────────┐
     │ POST /preview    │
     │ Save to session: │
     │ - paper_size     │
     │ - color_mode     │
     └────────┬─────────┘
              │
  3. CHECKOUT
     ┌──────────────────┐
     │ GET /payment     │
     │ Create:          │
     │ - Order          │
     │ - Calculate $    │
     └────────┬─────────┘
              │ User fills customer info
              ▼
     ┌──────────────────┐
     │ POST /payment    │
     │ Create:          │
     │ - Payment record │
     │ - Set status:    │
     │   pending        │
     └────────┬─────────┘
              │
  4. PAYMENT PROCESSING
     ┌──────────────────┐
     │ Show processing  │
     │ page with:       │
     │ - Spinner        │
     │ - Polling        │
     │   /payment/      │
     │   status (2sec)  │
     └────────┬─────────┘
              │
              ▼
     ┌──────────────────┐
     │ WEBHOOK:         │
     │ /payment/        │
     │ callback         │
     │ - Update to:     │
     │   success/failed │
     └────────┬─────────┘
              │
  5. RECEIPT
     ┌──────────────────┐
     │ GET /payment/    │
     │ receipt          │
     │ Show:            │
     │ - Order #        │
     │ - Total $        │
     │ - Customer info  │
     │ - Print option   │
     └──────────────────┘


FLOW B: Mobile QR Upload
════════════════════════════════════

  HOST SIDE                      MOBILE SIDE
  ══════════════════════════════════════════════

  1. START
  GET /qr
  ├─ Generate QrSession
  │  ├─ token = random(48)
  │  ├─ is_used = false
  │  ├─ expires_at = now + 10min
  │  └─ metadata = {}
  ├─ Render QR Code
  │  └─ URL: /qr/scan?token=XXX
  └─ Show polling UI
     └─ polling /qr/status

                           2. SCAN
                           ─────────────────
                           Mobile scans QR
                           │
                           ▼
                      GET /qr/scan?token=XXX
                      │
                      ├─ Check token valid
                      ├─ Check not expired
                      ├─ Check not used (is_used=false)
                      └─ Show upload form

                           3. UPLOAD
                           ─────────────────
                           User selects files
                           │
                           ▼
                      POST /qr/upload
                      ├─ Validate token
                      ├─ Store files
                      ├─ Save metadata
                      ├─ Mark is_used=true
                      └─ Show success page

  4. POLLING (Back on Host)
  ──────────────────────────
  setInterval( () => {
    fetch(/qr/status?token=XXX)
  }, 2500)

  On success:
  ├─ is_used = true (from mobile upload)
  ├─ metadata.files = [file list]
  └─ Display "File diterima"


DATABASE RELATIONSHIPS
════════════════════════════════════

Order Table                Payment Table
┌──────────────────┐     ┌──────────────────┐
│ id               │────▶│ id               │
│ order_number     │ 1:1 │ order_id    (FK) │
│ total_pages      │     │ transaction_id   │
│ total_price      │     │ payment_method   │
│ paper_size       │     │ amount           │
│ color_mode       │     │ status           │
│ files (JSON)     │     │ gateway_response │
│ status           │     │ paid_at          │
│ customer_name    │     │ created_at       │
│ customer_phone   │     └──────────────────┘
│ customer_email   │
│ created_at       │
└──────────────────┘

QrSession Table
┌──────────────────┐
│ id               │
│ token            │
│ machine_id       │
│ is_used          │
│ expires_at       │
│ metadata (JSON)  │
│ created_at       │
└──────────────────┘
```

---

## 2️⃣ Pricing Calculation Flow

```
INPUT FILES
│
├─ File 1: 5 pages × PDF
├─ File 2: 3 pages × PDF
└─ File 3: 2 pages × DOCX
    │
    └─ Total: 10 pages ✓

USER SETTINGS
│
├─ Paper Size: A4 ✓
└─ Color Mode: BW ✓

PRICING CALCULATION
│
├─ Check color_mode
│  ├─ if 'color' → Rp. 1.000 per page
│  └─ if 'bw' → Rp. 500 per page
│
├─ Multiply: 10 pages × 500 = Rp. 5.000
│
└─ OUTPUT
   └─ Total Price: Rp. 5.000 ✓

EXAMPLES
═════════════════════
10 pages × BW:
  10 × 500 = Rp. 5.000

10 pages × Color:
  10 × 1.000 = Rp. 10.000

100 pages × Color:
  100 × 1.000 = Rp. 100.000
```

---

## 3️⃣ Payment Gateway Integration

```
SYSTEM FLOW (WITH PAYMENT GATEWAY)
════════════════════════════════════

PrintNow App                 Payment Gateway (Midtrans)
     │                              │
     │ 1. POST checkout data        │
     ├──────────────────────────────▶
     │    (amount, customer, etc)   │
     │                              │
     │◀──────────────────────────────┤ 2. Return snap token
     │    (snap_token)              │
     │                              │
     │ 3. Redirect to gateway UI    │
     ├──────────────────────────────▶
     │    (user enters payment)     │
     │                              │
     │                    User inputs payment
     │                         │
     │                         ▼
     │                   Payment processed
     │                         │
     │◀──────────────────────────────┤ 4. Webhook notification
     │    POST /payment/callback     │
     │    (status: success/failed)   │
     │                              │
     │ 5. Update database           │
     │    Order.status = paid       │
     │    Payment.status = success  │
     │                              │
     └─ Show receipt to user


WEBHOOK FLOW (BACKGROUND)
════════════════════════════════════

Midtrans (Payment Gateway)
        │
        ├─ User completes payment
        │
        ▼
Payment processing
        │
        ├─ Success: POST to webhook
        │
        ▼
PrintNow: POST /payment/callback
        │
        ├─ Verify signature
        ├─ Update Payment.status = success
        ├─ Update Order.status = paid
        ├─ Mark is_used = true
        │
        ▼
Send confirmation email
        │
        └─ Queue print job (optional)
```

---

## 4️⃣ Error Handling Flow

```
User Action
    │
    ▼
Validation Layer
    │
    ├─ ❌ Failed?
    │  ├─ Validate customer email
    │  ├─ Validate file MIME type
    │  ├─ Validate token exists
    │  └─ Return error message
    │
    ▼
Database Operations
    │
    ├─ ❌ Failed?
    │  ├─ Log error
    │  ├─ Rollback transaction
    │  └─ Show "Something went wrong"
    │
    ▼
Payment Gateway
    │
    ├─ ❌ Failed?
    │  ├─ Catch exception
    │  ├─ Log gateway response
    │  ├─ Mark payment as failed
    │  └─ Suggest retry
    │
    ▼
✅ Success
    └─ Complete flow
```

---

## 5️⃣ Session Management Timeline

```
USER JOURNEY                SESSION DATA
═══════════════════════════════════════════════════

1. Open homepage
   │
   └─ session = {}

2. Upload files
   │
   └─ session = {
        uploaded_files: [...]
      }

3. Go to preview
   │
   ├─ review files
   │
   └─ session = {
        uploaded_files: [...],
        paper_size: 'a4',
        color_mode: 'bw'
      }

4. Click "Go to Checkout"
   │
   ├─ create Order
   ├─ create Payment
   │
   └─ session = {
        uploaded_files: [...],
        paper_size: 'a4',
        color_mode: 'bw',
        order_id: 1,
        payment_id: 1
      }

5. Fill checkout form
   │
   └─ session unchanged

6. Click "Process Payment"
   │
   └─ session unchanged

7. Payment webhook callback
   │
   ├─ Update Payment.status
   ├─ Update Order.status
   │
   └─ session unchanged

8. View receipt
   │
   └─ Show Order from DB
      (using session[order_id])

9. Complete / Leave
   │
   └─ session cleared (optional)
```

---

## 6️⃣ Security & Validation Pipeline

```
INPUT DATA
    │
    ▼
┌─────────────────────────┐
│ SERVER-SIDE VALIDATION  │
├─────────────────────────┤
│ ✓ Email format check    │
│ ✓ Phone number format   │
│ ✓ Token format check    │
│ ✓ File MIME type check  │
│ ✓ File size limit       │
│ ✓ Required fields check │
└──────────┬──────────────┘
           │
    ❌ Fail? → Return error
           │
    ✅ Pass
           │
           ▼
┌─────────────────────────┐
│ DATABASE OPERATIONS     │
├─────────────────────────┤
│ ✓ Check token validity  │
│ ✓ Check token expiry    │
│ ✓ Check single-use flag │
│ ✓ Check Order exists    │
│ ✓ Transaction rollback  │
└──────────┬──────────────┘
           │
    ❌ Fail? → Rollback & error
           │
    ✅ Pass
           │
           ▼
┌─────────────────────────┐
│ PAYMENT PROCESSING      │
├─────────────────────────┤
│ ✓ Verify amount         │
│ ✓ Verify customer data  │
│ ✓ Verify payment method │
│ ✓ Verify callback sig   │
└──────────┬──────────────┘
           │
    ❌ Fail? → Mark failed, alert
           │
    ✅ Pass → Mark success
```

---

## 7️⃣ Polling Mechanism

```
Desktop Browser (Host)           Mobile Browser (User)
════════════════════════════════════════════════════════

GET /qr
│
├─ Generate QrSession
│  (token, expiry, etc)
│
├─ Render QR code
│
└─ Start polling
   │
   setInterval(() => {
     fetch('/qr/status?token=XXX')
   }, 2500ms)

   ├─ Every 2.5 seconds:
   │  ├─ Query QrSession
   │  ├─ Check is_used
   │  ├─ Check expires_at
   │  └─ Return JSON
   │
   ├─ Response: not used yet
   │  └─ Display "Waiting..."
   │
   └─ Response: is_used = true
      ├─ STOP polling
      ├─ Get metadata.files
      └─ Display "File received"
                                    │
                                    ├─ Scan QR code
                                    │
                                    GET /qr/scan?token=XXX
                                    │
                                    ├─ Check token valid
                                    ├─ Render upload form
                                    │
                                    ├─ User selects file
                                    │
                                    POST /qr/upload
                                    │
                                    ├─ Validate token
                                    ├─ Store file
                                    ├─ Mark is_used=true
                                    │
                                    └─ Show success page
```

---

## 8️⃣ Database Query Examples

```php
// Create new order
$order = Order::create([
    'order_number' => 'ORD-20251130-ABC123',
    'total_pages' => 10,
    'total_price' => 5000,
    'paper_size' => 'a4',
    'color_mode' => 'bw',
]);

// Create payment for order
$payment = Payment::create([
    'order_id' => $order->id,
    'amount' => 5000,
    'status' => 'pending',
]);

// Mark payment as paid
$payment->markSuccess('TXN-123456', 'bank_transfer');

// Get order with payment
$order = Order::with('payment')->find(1);
$order->isPaid(); // true/false

// Get all pending payments
$pending = Payment::where('status', 'pending')->get();

// Get paid orders today
$today = Order::where('status', 'paid')
    ->whereDate('created_at', today())
    ->get();
```

---

## 9️⃣ Timing & Delays

```
NORMAL FLOW TIMINGS
═════════════════════

1. Upload file        → 1-5 seconds (depends on file size)
2. Preview page       → instant (<100ms)
3. Checkout form      → instant (<100ms)
4. Process checkout   → <1 second
5. Payment processing → 5 seconds (demo auto-success)
6. Receipt page       → instant (<100ms)

TOTAL: ~10-20 seconds

QR POLLING TIMINGS
═════════════════════

Host polling interval: 2,500ms (2.5 seconds)
QR token expiry: 10 minutes (600 seconds)
Max polls before expiry: 600 / 2.5 = 240 polls

Mobile upload: <5 seconds
Host detection: +2.5 seconds (one poll cycle)
Total: ~7.5 seconds
```

---

## 🔟 Status Transition Diagram

```
ORDER STATUS FLOW
═════════════════

    ┌─────────┐
    │ pending │◀──────────────┐
    └────┬────┘               │
         │                    │
         ├─ Payment success   │
         │       │            │
         │       ▼            │
         │    ┌─────┐         │
         │    │ paid│         │
         │    └─────┘         │
         │                    │
         ├─ Payment failed    │
         │       │            │
         │       ▼            │
         │   ┌────────┐       │
         │   │ failed │───────┘ Retry
         │   └────────┘
         │
         └─ 10+ min timeout
                │
                ▼
           ┌─────────┐
           │ expired │
           └─────────┘


PAYMENT STATUS FLOW
═════════════════════

    ┌─────────┐
    │ pending │
    └────┬────┘
         │
         ├─ Payment confirmed
         │       │
         │       ▼
         │   ┌─────────┐
         │   │ success │
         │   └─────────┘
         │
         ├─ Payment failed
         │       │
         │       ▼
         │   ┌────────┐
         │   │ failed │
         │   └────────┘
         │
         └─ User cancels
                 │
                 ▼
            ┌──────────┐
            │cancelled │
            └──────────┘
```

---

**Visual Guide Version:** 1.0  
**Last Updated:** 30 Nov 2025  
**Purpose:** Architecture reference for developers
