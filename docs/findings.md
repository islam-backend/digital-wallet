# Findings: Week 1 (Digital Wallet)

Branch: week-01
Format per finding: What happened / Root cause / Fix in week 5

---

## F1: Raw bank body is rejected with 422
Requirements: RM-FR4, RM-FR1, RM-FR6
Tests: stores paytech webhook from the brief, paytech with no key value pairs, keeps a note that contains a slash

**What happened**
Sending the brief's PayTech line as raw text/plain to POST /api/v1/webhook returns 422 with "webhook_url is required". Nothing is saved.

**Root cause**
The endpoint was built for our own JSON format, not the bank's format. The request validation requires a JSON key "webhook_url", and the DTO reads the body from that key. The bank controls the body and sends plain lines, so the request never reaches the parser.
The field name "url" is also wrong: it holds the bank's body, not a URL, which hid the mistake.

**Fix in week 5**
Stop validating the body as JSON. Read the raw body from the request, rename the DTO field to "body", and reject only an empty body. Checking each line moves to the parser, where a bad line is marked failed without blocking the good ones.

---

## F2: Date is saved as 20250615, not 2025-06-15
Requirement: RM-FR6
Test: stores paytech webhook from the brief

**What happened**
The parser takes the first 8 characters of the line and saves them as is. The test expects 2025-06-15.

**Root cause**
The code never turns "20250615" into a real date. The app runs on MySQL, which converts it by luck, but the tests run on SQLite, which saves it as raw text, so the test fails once F1 is fixed.

**Fix in week 5**
Turn "20250615" into a real date before saving it, and check that it is a valid date.

---

## F3: PayTech line with no key/value pairs crashes
Requirement: RM-FR6 ("key/value pairs if exists")
Test: paytech with no key value pairs

**What happened**
When nothing comes after the last "#", the code crashes instead of saving the transaction.

**Root cause**
The code assumed there is always at least one key/value pair after "#". When there are none, explode returns one empty item, not an empty array, so the loop tries to read a value that doesn't exist and throws.

**Fix in week 5**
Check if there is anything after "#". If not, skip the key/value parsing and save the transaction normally with empty meta data.

---

## F4: Note that contains "/" is split wrong
Requirement: RM-FR6
Test: keeps a note that contains a slash

**What happened**
A note like "paid 1/2 of march" is split at every "/", so the keys and values get mixed up, the last part has no value, and the code crashes.

**Root cause**
The code assumed every "/" separates a key from its value. But "/" can also appear inside a value, so the format can't always be read in one way.

**Fix in week 5**
Count the parts after splitting. If the count is odd, a key has no value, so the line is marked failed instead of crashing.
Limits: a note that contains "/" still can't be saved correctly, and some lines with an even count may still be read wrong. Open question to the bank: can a value contain "/", and how is it written?

---

## F5: "malformed line" passes for the wrong reason
Test: malformed line (no requirement)

**What happened**
The test passes only because F1 rejects every raw body with 422 before parsing, so nothing is saved. It is not checking bad lines at all.

**Root cause**
The code never checks that a line matches a known bank format. Any line without "#" is treated as Acme, so after F1 is fixed, a bad line will be parsed and saved as a transaction.

**Fix in week 5**
Check each line against the known bank formats. A line that doesn't match is marked failed and not saved, while the good lines in the same webhook are still saved (see F8).

---

## F6: Bank is guessed from the line's content
Requirement: RM-FR4

**What happened**
Any line with "#" is treated as PayTech, and everything else as Acme.

**Root cause**
The code decides the bank from the line's content. That is a guess, not a fact, so any line without "#" becomes Acme, even a bad line or a line from a new bank.

**Fix in week 5**
Identify the bank from the request, not the content. Options: a header from the bank, or a different URL for each bank. A different URL is the simplest, since we give the bank its URL.

---

## F7: Duplicates are checked by reference only, with no DB guard
Requirement: RM-FR3 (NO TEST)

**What happened**
The code looks for an existing transaction by reference only, and the transactions table has no unique index.

**Root cause**
There is no database guard, and duplicates are checked by reference only. Two banks can send the same reference (the brief's PayTech and Acme lines both use 202506159000001), so a real transaction can be skipped.

**Fix in week 5**
Add a unique index on (bank, reference), and check by both in the code. Write the test first: the same line sent twice gives 1 row, and the brief's PayTech and Acme lines give 2 rows.

---

## F8: One bad line rolls back the whole webhook
Requirement: RM-FR5 (NO TEST)

**What happened**
All lines of a webhook are saved inside one database transaction. If one line fails, the rollback removes the good lines too, and nothing is saved.

**Root cause**
The code treats the whole webhook as one unit of work, but each line is a separate payment for a separate client. One bad line should not block the others, and the bank already got 202, so it thinks everything arrived.

**Fix in week 5**
Process each line on its own. Save the good lines, and mark only the bad line's webhook row as failed, with the error.
Write the test first: 2 good lines and 1 bad line give 2 rows and 1 failed webhook row.

---

## F9: Money is stored as float
Requirement: RM-FR8

**What happened**
The amount column is a float.

**Root cause**
A float keeps decimal values only approximately (0.1 + 0.2 is not exactly 0.3), so small errors appear, and they add up when many transactions are summed.

**Fix in week 5**
Store money as an integer in halalas (156,50 becomes 15650). Convert the bank's amount straight from the string, without going through float.

---

## F10: Raw bank payload is not saved
Requirements: RM-FR7, RM-NFR2

**What happened**
The webhooks table saves only a pending status. The lines are passed in but never stored, and the body lives only inside the queued job.

**Root cause**
The code never saves the bank's body. So if the job fails, or processing is paused, the original request is lost and can't be processed again.

**Fix in week 5**
Save the raw body (and the bank) in the webhooks table first, before any parsing. The job then gets only the webhook id and reads the body from the database. This also lets processing be paused and resumed (RM-NFR2).

---

## F11: Transaction is not attached to a client
Requirement: RM-FR2 (NO TEST)

**What happened**
Every transaction is saved without a client.

**Root cause**
Nothing in the bank line says which client the transaction belongs to.

**Fix in week 5**
This can't be solved before business question 1 is answered. Until then, transactions are saved without a client, and this is written as an assumption in assumptions.md.
