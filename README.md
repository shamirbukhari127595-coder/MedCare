# MedCare

MedCare is a Laravel app for billing and stock management at a pharmacy counter. Receive medicines by batch, ring up a sale with keyboard shortcuts, then print or share the receipt. Prices are in Indian rupees (₹). Sale dates and expiry checks use Asia/Kolkata time.

[Run locally](#run-locally) · [Try a sale](#try-a-sale) · [Keyboard shortcuts](#keyboard-shortcuts) · [Stock](#stock-and-expiry) · [Receipts](#receipts-and-whatsapp)

![MedCare dashboard showing ₹295 today from ₹185 by card and ₹110 in cash, with an older ₹165 UPI invoice in sales records](docs/images/dashboard.png)

## Dashboard

The sample dashboard shows two bills today. Card sales of ₹185 and cash sales of ₹110 add up to **₹295**. The earlier ₹165 UPI sale appears in the history. Select a date to review that day’s totals. The **Today’s sales** bar follows the current day and refreshes at midnight in India, including when you return to a sleeping tab.

Use **All fields** to search by invoice, medicine or customer. Choose **Customer name** to find a person’s bills, then select the invoice number to view or reprint a receipt. The date controls the overview cards. Searching narrows the table while the cards keep the full day’s figures.

## Run locally

You need Git, PHP 8.3 or later compatible with the lockfile, Composer 2, and SQLite support in PHP (PDO SQLite and SQLite3). The current pages load CSS and JavaScript directly, so you can run the counter without an npm build.

### 1. Download the project

~~~sh
git clone https://github.com/shamirbukhari127595-coder/MedCare.git
cd MedCare
composer install
~~~

### 2. Prepare the local database

Run these commands once on a fresh clone. They work in PowerShell, Command Prompt, macOS and Linux. The first two commands preserve existing files.

~~~sh
php -r "if (!file_exists('.env')) copy('.env.example', '.env');"
php -r "if (!file_exists('database/database.sqlite')) touch('database/database.sqlite');"
php artisan key:generate
php artisan migrate
~~~

Keep the generated application key when updating an existing installation. The default database is SQLite. The screenshots use fictional records and your new database starts empty.

### 3. Start the counter

~~~sh
php artisan serve --host=127.0.0.1 --port=8048
~~~

Open [MedCare](http://127.0.0.1:8048/) and keep the terminal open. Press **Ctrl+C** to stop. For subsequent starts, run just the server command from the project folder. If port 8048 is busy, change the port in both the command and the browser address.

| Problem | What to check |
|---|---|
| PHP or Composer command unavailable | Install the missing tool, add it to PATH and reopen the terminal. |
| Missing PHP extension or SQLite driver | Run `php --ini` to find the active configuration and `php -m` to list extensions. Enable the extensions Composer requests and PDO SQLite. |
| Missing tables | Check that the SQLite file exists and run `php artisan migrate`. |
| Settings changes do not appear | Run `php artisan config:clear` and restart the local server. |

## Try a sale

Use these sample items to reproduce the cash receipt. Enter a future expiry for each batch and choose a reorder threshold of 5.

| Product | Batch | Units received | Unit price | Units to sell |
|---|---|---:|---:|---:|
| Adhesive bandages · 10 pack | AB-216 | 20 | ₹45 | 2 |
| Sterile gauze 10 × 10 cm | SG-109 | 7 | ₹30 | 1 |

1. Open [Stock](http://127.0.0.1:8048/stock) and receive both batches from the table. Use the same unit when receiving and selling.
2. Open [New sale](http://127.0.0.1:8048/sales/create). Enter a customer name or press **F4** for a walk-in. Check the generated invoice number and sale date.
3. Search for bandages, confirm the batch on the pack and set quantity to 2. Add 1 gauze. Enter a ₹10 discount.
4. Choose **Cash** and tap **₹200**. The subtotal is ₹120, the amount due is ₹110 and the change is ₹90.
5. Save the sale. Reopen Stock to see 18 packs of bandages and 6 units of gauze. Search the dashboard by customer name to reopen the invoice.

![Two-item invoice with a discount, cash payment and change calculation](docs/images/checkout.png)

## Keyboard shortcuts

These shortcuts work on the new sale page. Some laptop keyboards require the **Fn** key.

| Key | Action |
|---|---|
| Enter in customer name | Move to medicine search |
| F4 | Skip the name for a walk-in and focus search |
| F3 | Find a medicine or batch |
| ↑ / ↓ then Enter | Choose a result and fill the name and price |
| Esc | Close the results and clear the search |
| + / − in quantity | Increase or decrease units |
| Enter in quantity | Find the next medicine |
| F2 | Focus payment selection or the cash field |
| F8 | Save and view the receipt |
| Shift + F8 | Save and open the browser print dialog |

## Billing and sales records

- **Invoices.** Add up to 50 lines, remove extra lines and review the running total. Selecting the same batch again increases its quantity. An unfinished search blocks checkout.
- **Customers.** Enter a name for later lookup or explicitly choose walk-in. Add an optional prescription reference. The invoice number must be unique.
- **Payment.** Record Cash, UPI or Card. Apply a flat rupee discount. Cash shortcuts include Exact, ₹100, ₹200 and ₹500. The counter shows change or a shortfall. Staff confirm electronic payments separately.
- **Sales history.** Review daily sales, invoice counts, units sold and payment totals. The sales table opens with all dates and shows 15 invoices per page.

## Stock and expiry

![Batch register showing selling prices, reorder status and an expiry warning](docs/images/stock.png)

- Record medicine name, strength and pack, batch number, expiry, incoming units, selling price and reorder threshold. Use a consistent selling unit for stock and billing.
- Receiving the same medicine and batch adds stock and updates the price and threshold for that batch. A conflicting expiry is rejected.
- Search the register by medicine or batch. Review reorder warnings and expired or upcoming batches within 90 days.
- Billing lists available batches by earliest expiry. Check the selected batch against the physical pack. The server checks stock, price and expiry before saving. Stock deductions and invoice creation share one transaction.
- **Manual entry** is untracked. It contributes to sales totals and bypasses batch stock deductions.

## Receipts and WhatsApp

![Saved cash receipt with batch details, expiry dates, subtotal, discount, change and sharing controls](docs/images/receipt.png)

Use **Print** to print or save a PDF. **New sale** starts another invoice. The WhatsApp panel is excluded from the printout.

For manual sharing, open **Share receipt on WhatsApp**, enter the international number, verify the recipient and obtain consent. Review the medicine list, copy the text, open the chat, paste and send.

For optional direct text sending, set these values in your local `.env` file and clear the configuration cache.

| Variable | Value |
|---|---|
| `WHATSAPP_TOKEN` | WhatsApp Business access token |
| `WHATSAPP_PHONE_NUMBER_ID` | Sender phone number ID |
| `WHATSAPP_GRAPH_VERSION` | Graph API version in vX.Y format |
| `WHATSAPP_COUNTER_PIN` | Private PIN for staff to authorize sending |

Direct sending uses a free-form text message. The business account must be eligible to send that message to the recipient. Acknowledgement means the provider accepted the request. Delivery remains pending. The app limits repeated attempts for the same invoice and number for one minute. For a long receipt, save a PDF and attach it manually.

## Updating an existing installation

Stop the server with **Ctrl+C** and back up the database before updating. From the project folder, run these commands with your existing application key.

~~~sh
git pull --ff-only
composer install
php artisan migrate
php artisan config:clear
php artisan serve --host=127.0.0.1 --port=8048
~~~

## Project files

| File or folder | Purpose |
|---|---|
| [routes/web.php](routes/web.php) | Dashboard, sale, stock, receipt and WhatsApp routes |
| [Controllers](app/Http/Controllers) | Billing calculations, validation, stock updates and messaging |
| [Views](resources/views) | Dashboard, checkout, receipts and keyboard controls |
| [Database migrations](database/migrations) | Sales, additional invoice fields and inventory tables |
| [Stylesheet](public/css/style.css) | Desktop, mobile and print layouts |

## Data and operating limits

MedCare runs locally with Laravel 13 and SQLite. The controllers handle stock receipts, invoice validation and WhatsApp sharing. Blade templates and plain JavaScript render the counter. Back up `database/database.sqlite` when the app is stopped. Keep backups and `.env` private. The app has no staff sign-in or role permissions. Keep the server on loopback and restrict access to the counter computer. The WhatsApp PIN protects only direct sending.

The included receipt is a sales summary. The app does not calculate GST, process payments, handle returns or verify prescriptions.
