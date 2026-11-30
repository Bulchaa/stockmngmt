# 🎬 Episode 09 — Creating a New Order (Walk-in Customer)

| | |
|---|---|
| **Series** | Yero Printing OMS — Video User Manual |
| **Runtime target** | 11 minutes |
| **Audience** | Counter / sales staff — THE most important episode for daily work |
| **Prerequisite videos** | 01, 05, 08 |
| **Login used** | Admin (or Selam / Counter Sales) |
| **Demo data needed** | Customer Abebe Kebede saved; products Business Card (250), A4 Brochure (35); Company S-Charge 0 %, VAT 0 % |

## What this lesson teaches

- Starting an order for a walk-in customer
- Filling customer details fast (including typing a new name without saving a customer)
- Order item rows: Product, Size Width, Size Height, Kaaree, Qty, Rate, Amount
- The money calculation: Gross → S-Charge → VAT → Discount → Net
- Payment at the counter: Paid Amount, Paid Status, Paid in (Cash) and Due Amount
- Saving and what happens next (receipt + possible automatic SMS)

> **KEY MATH, SAID SIMPLY:** Kaaree = Width × Height. Amount = Kaaree × Qty × Rate.
> For small items, Width = 1 and Height = 1 (so Kaaree = 1) and the amount is just Qty × Rate.

---

## SCRIPT

### Scene 0 — Intro card · 0:00 – 0:20

**SAY**
> "This is the video that pays the bills — literally. Taking an order at the counter,
> from the customer's name to the money in the till. We will go slowly: the customer,
> the items, the calculation, the payment, and the final click. If you learn one video
> from this series, learn this one."

**OVERLAY** `09 · Create Order — the heart of the system`

---

### Scene 1 — Opening Add Order · 0:20 – 0:50

**SCREEN** — Dashboard → **ትዕዘዝ/Orders** → **አዲስ ትዕዛዝ/Add Order**.

**SAY**
> "From the left menu, open ትዕዘዝ — Orders. Inside, click አዲስ ትዕዛዝ — Add Order.
> A form opens. Do not be afraid of its length — we fill it left to right, top to
> bottom, exactly like a paper order slip. Let's go."

**OVERLAY** `Top → bottom, like a paper slip`

---

### Scene 2 — Date, time and the customer · 0:50 – 2:20

**SCREEN** — Top of the Add Order form.

**DO** — Point at Date & Time (today, auto-filled). Type in Customer Name: `Abebe Kebede` (the browser may suggest the saved customer — do not click it, type freely). Type Address: `Chiro, Kebele 01`. Type Phone: `0911223344`.

**SAY**
> "The top row is already done for us: Date and Time — today, right now, filled by the
> system. We never type time by hand; it is always correct.
>
> Now the customer. Customer Name: type the name as the customer wants it on the
> bill — Abebe Kebede. Notice something important: we type freely here. If this were
> a brand-new walk-in, we could just write the name and continue — no need to go and
> register them first. If you had opened the list, saved customers are also suggested —
> very handy for regulars, and we will use that in a later video.
>
> Customer Address: where the work will be picked up or delivered — Chiro, Kebele 01.
>
> Customer Phone: zero nine one one, two two, three three, four four. This number
> matters twice: for calling the customer when the job is ready, and — if the owner has
> switched on SMS — for the automatic 'order received' message. Now, the items."

**OVERLAY** `Name · Address · Phone — the three essentials`

---

### Scene 3 — The first item row & the Kaaree magic · 2:20 – 4:40

**SCREEN** — Item table with first empty row.

**DO** — Click the **Product** box, choose **A4 Brochure**. Leave Width 1 and Height 1 (simple items). Qty: 10. Rate: 35. Pause — show the Amount becoming 350. Zoom the Amount cell.

**SAY**
> "Here is the item table. One row per different thing being ordered — a brochure row,
> a banner row, a card row. Click the Product box and choose the item: A4 Brochure.
> Now the interesting part — the size boxes. Size Width and Size Height are measured
> in metres, and they are the secret of printing prices, because printing is priced
> by area.
>
> The system multiplies Width times Height for you — that result is the Kaaree.
> Then: Amount equals Kaaree times Qty times Rate.
>
> For an A4 brochure, the paper is small and we sell by the piece — so we keep the
> width and height at 1 and 1. That makes Kaaree 1, and the amount is simply
> quantity times rate: ten brochures, at 35 birr… 350 birr. Watch the Amount fill
> itself — no calculator in your hand.
>
> For a banner, everything changes: two metres wide, one metre high. Kaaree becomes
> two. Quantity 1, rate 350 per square metre… 700 birr. The system does honest
> printing math — per square metre, exactly like the trade works."

**OVERLAY** `Width × Height = Kaaree · Kaaree × Qty × Rate = Amount`

**DO (cont.)** — Add a second row via the **+** button. Choose **Business Card**, Qty `2`, Rate `250` → Amount shows 500. Point at the small **×** (remove row) at the line's end.

**SAY**
> "Let's add the second item — click the small plus at the end of the table. Business
> Card: quantity 2 packs, rate 250 each… 500 birr.
> And if a row was added by mistake? The small x at the end of the line removes it.
> Adding and removing rows is safe while we are still filling the form."

**OVERLAY** `+ adds a row · × removes a row`

---

### Scene 4 — The money summary · 4:40 – 6:10

**SCREEN** — Money summary block: Gross Amount, S-Charge %, Vat %, Discount, Net Amount.

**DO** — Zoom Gross → 850. Point at S-Charge (0 %) — explain real shop may set it. Point at Vat (0 %). Type Discount: `50`. Show **Net Amount** updating to 800.

**SAY**
> "Now look down — the system has already summed the rows. Gross Amount: 850 birr —
> the plain sum of all the lines.
>
> Then two percentage boxes. S-Charge — the service charge percentage — currently
> zero percent in our demo. Your owner may set, say, five percent here once in
> Settings, and it will appear automatically on every order.
> Vat — the government tax percentage, also zero in our demo; set once, calculated
> forever.
>
> Discount: this one you type when the owner agrees a small cut for a good customer.
> I give Abebe fifty birr off. Type fifty… and look: Net Amount, the final payable,
> drops from 850 to 800 birr. Net Amount is the number that matters — it is what the
> customer pays and what all your reports count."

**OVERLAY** `Net Amount = what the customer actually pays 💰`

**TIP**
> "Never shout numbers from the middle of the form — always read the Net Amount line
> aloud to the customer before payment. One glance, zero arguments."

---

### Scene 5 — The payment at the counter · 6:10 – 8:40

**SCREEN** — Payment block: Paid Amount in ETB · Paid Status · Paid in · Due Amount in ETB.

**DO** — In **Paid Amount in ETB** type `800`. Show **Done/Paid** state. Point at **Paid Status → Full Payment**. Point at **Paid in → Cash** and the other two options (Transfer, Telebirr) — for this order keep **Cash**. Show **Due Amount in ETB**: 0.

**SAY**
> "The customer is standing with the money. Bottom of the form.
>
> Paid Amount in ETB: how much cash is being received right now. Abebe pays the full
> 800 — I type 800. And see: Due Amount in ETB — what still remains — calculates
> itself: zero. The math is never ours to do.
>
> Paid Status — three choices, three real-life situations.
> Full Payment: paid everything today. That is Abebe's case.
> Advance Payment: paid part now, the rest later — half now, half at pickup, for
> example. This is very common and totally normal.
> Loan: paid nothing yet — usually for offices that pay by bank later. Use it honestly;
> a Loan order is exactly what your Reports chase.
>
> Paid in — how the money arrives: Cash at the till, Bank Transfer, or Telebirr
> mobile money. Today: Cash. When you choose Transfer or Telebirr, two extra boxes
> appear below — bank account and a transaction number — we will meet those in the
> very next video.
>
> I said Abebe pays 800 — but let me show advance first, because it is the most useful
> pattern. Suppose he pays 400 now. I type 400… Due Amount shows 400 automatically.
> Now I set Paid Status to Advance Payment. Everything matches. For the final take,
> I put 800 back and choose Full Payment."

**OVERLAY** `Full = all today · Advance = part now · Loan = pay later`

**DO** — Demonstrate: 400 → Advance (show Due 400) → then set back to 800 → Full Payment → Due 0. Hold.

---

### Scene 6 — Create Order & what happens next · 8:40 – 10:10

**SCREEN** — Bottom buttons: **Create Order**, **Back**.

**SAY**
> "Deep breath. The customer is waiting; the form is complete. Click Create Order.
>
> The system saves the order, gives it a bill number — 0004 and counting — and…
> watch: it opens the order again in edit view. That is not an error — it lets you
> print the receipt right away or fix a tiny detail immediately.
>
> Two automatic things just happened. First, if SMS sending is switched on and the
> customer has a phone number, an 'order received' text message may leave for Abebe's
> phone — you will see every one of these in the SMS log video. Second, the order now
> appears in Manage Orders with a coloured Paid Status — green Paid, yellow Advance,
> red Loan. Colours you will learn to read like traffic lights.
>
> And the receipt? Click Print — on this page or from the orders list — and the small
> bill appears, ready for the printer next to the till. Hand it to the customer with
> a smile."

**OVERLAY** `Bill number assigned · receipt ready · SMS sent ✅`

**DO** — Click **Create Order**. Let the edit page load. Pause 3 s. Do NOT print yet (printing is Episode 12's demonstration if you prefer). If your setup prints instantly, let it — it is impressive.

**TIP**
> "If something looks wrong on the saved order — a wrong quantity, wrong price — stay
> calm. Everything on an order can be corrected later, as the next videos show."

---

### Scene 7 — Recap against a paper slip · 10:10 – 10:50

**SCREEN** — Editor: side-by-side of the form and a simple paper-slip graphic (Customer / Items / Total / Paid).

**SAY**
> "Look how similar this was to a paper order slip. Customer, top. Items, middle —
> with the size math done for you. Total, below. Payment, bottom. Four sections, same
> as paper — only faster, safer, and impossible to lose.
> Tomorrow at the counter, your sequence is always: name and phone… items… read the
> Net Amount aloud… payment… Create Order… print… done."

**OVERLAY** `Same as paper — only faster 📄→💻`

---

### Scene 8 — Outro card · 10:50 – 11:10

**SAY**
> "You created a complete order: a walk-in customer, two items, a discount, a full
> cash payment and a printed receipt.
> Practice: write a paper order for a friend — any three items — then enter it into
> the system exactly. Then delete your practice order, since it never happened.
> Next video: the two payment doors — bank transfer and Telebirr — and recording
> money that arrives later. Thank you for watching."

**OVERLAY** `Practice: enter one paper order, then remove it ▶`

---

## Production notes for the editor

- NUMBER SEQUENCE: make a numbered overlay card for the 5 sections as they are filled: 1️⃣ Date/Time 2️⃣ Customer 3️⃣ Items 4️⃣ Money 5️⃣ Payment.
- Stay zoomed on the Amount and Net Amount cells when the math updates — a small "pop" animation on changed numbers helps viewers see the computation.
- Say numbers aloud in full ("eight hundred birr") — many viewers follow the audio more than the screen.
- Add a soft cash-register sound at "Create Order" — memorable and satisfying.

## Common questions viewers will ask

1. **"What if the customer name loses the saved record?"** → Typing fresh is fine; the order still records the name and phone you type. For offices, the next episodes show the special organisation orders.
2. **"The customer pays later — what do I choose?"** → Paid Status: Loan (nothing paid) or Advance Payment (part paid) — then record the rest from Manage Orders when the money arrives (Episodes 10 & 12).
3. **"I made a mistake and saved."** → Open the order from Manage Orders with the pencil and fix it — corrections are normal and recorded.
