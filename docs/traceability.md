# Traceability — Week 1 (Digital Wallet)

- Branch: week-01
- Tests: tests/Feature/WebhookCharacterizationTest.php
- Status: PASS / FAIL / NO TEST

## Receive Money

| ID | Requirement | Test | Status | Notes |
|----|-------------|------|--------|-------|
| RM-FR1 | Parse the transaction line and import it into the DB | stores paytech webhook from the brief | FAIL | 422: request validation wants JSON key webhook_url |
| RM-FR2 | Attach the transaction to the client | — | NO TEST | Blocked on business question 1 (client id) |
| RM-FR3 | Duplicate transaction has no effect | — | NO TEST | Needs a test |
| RM-FR4 | Accept the bank body as it is | stores paytech webhook from the brief; paytech with no key value pairs; keeps a note that contains a slash | FAIL | Raw text/plain body is rejected with 422 |
| RM-FR5 | Multiple transactions in one call | — | NO TEST | Needs a test |
| RM-FR6 | Parse amount, reference, date, key/value pairs | stores paytech webhook from the brief; paytech with no key value pairs; keeps a note that contains a slash | FAIL | Fails at 422 before parsing. Acme line has no test |
| RM-FR7 | Save the original request | — | NO TEST | Needs a test |
| RM-FR8 | Save money as integer | stores paytech webhook from the brief | FAIL | Test expects 156.50; amount column is float |
| RM-NFR1 | 1000 transactions in ~2 seconds | — | NO TEST | Needs a test |
| RM-NFR2 | Stop processing without dropping webhooks | — | NO TEST | |
| RM-NFR3 | Automated tests | — | NO TEST | 4 tests exist, none passing yet |

## Sending Money

| ID | Requirement | Test | Status | Notes |
|----|-------------|------|--------|-------|
| SM-FR1 | Build XML for a transfer request | — | NO TEST | |
| SM-FR2 | XML has date, amount, reference, notes | — | NO TEST | |
| SM-FR3 | ChargeDetails only when not SHA | — | NO TEST | |
| SM-FR4 | PaymentType only when not 99 | — | NO TEST | |
| SM-FR5 | No Notes tag when no notes | — | NO TEST | |
| SM-FR6 | Transfer request body fields (ASSUMED) | — | NO TEST | |
| SM-NFR1 | Covered by automated tests | — | NO TEST | |
| SM-NFR2 | Clean code, no dd or dump | — | NO TEST | Check by review, not a test |

## Tests with no requirement

| Test | Status | Notes |
|------|--------|-------|
| malformed line | PASS (false) | Passes only because every raw body gets 422 before parsing |

## Summary

- Total requirements: 19
- PASS: 0
- FAIL: 4
- NO TEST: 15
