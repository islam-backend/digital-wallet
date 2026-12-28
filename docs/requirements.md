## Receive Money

- the bank will notify us with a webhook with a body format the bank controls.
- The webhook can contain multiple transactions in a single call
- the app should parse the transaction line and import it into the database
- attaching it to the client in the process
- the bank will sometimes report the same transaction twice or more which should have no effect on the final state of a
client's transactions list.
- the app must be able to stop processing webhooks (ingestion) without dropping the incoming webhooks.




# Functional Requirements
- RM-FR1: system should parse the transaction line and import it into the database (GIVEN)
- RM-FR2: system attach the transaction to the client in the process (GIVEN)
- RM-FR3: No effect on client transactions if the bank report the same transaction twice or more in any webhook (GIVEN)
- RM-FR4: system should accept the bank body as it is not in a known format  (GIVEN)
- RM-FR5: system should deal with the webhook that have multiple transactions in a single call (GIVEN)
- RM-FR6: system should parse the data (amount, reference, date, key/value pairs(if exists)) from webhook  (GIVEN)
    - PayTech Bank: 20250615156,50#202506159000001#note/debt payment march/internal_reference/A462JE81
    - Acme Bank: 156,50//202506159000001//20250615
- RM-FR7: system save the original request (Assumed)
- RM-FR8: save the money in integer (ASSUMED)

# Non-Functional Requirements
- RM-NFR1: system should be able to parse a webhook with 1000 transactions with acceptable (2 seconds (ASSUMED)) performance (GIVEN)
- RM-NFR2: system should be able to stop processing webhooks without dropping the incoming webhooks (GIVEN)
- RM-NFR3: attach the system with automated test (GIVEN)




## Sending Money

- you should build the XML accordingly.
- communication with the bank or tracking the transfer in the database (out of scope)
- XML sample
``` 
<?xml version="1.0" encoding="utf-8"?>
<PaymentRequestMessage>
<TransferInfo>
<Reference>e0f4763d-28ea-42d4-ac1c-c4013c242105</Reference>
<Date>2025-02-25 06:33:00+03</Date>
<Amount>177.39</Amount>
<Currency>SAR</Currency>
</TransferInfo>
<SenderInfo>
<AccountNumber>SA6980000204608016212908</AccountNumber>
</SenderInfo>
<ReceiverInfo>
<BankCode>FDCSSARI</BankCode>
<AccountNumber>SA6980000204608016211111</AccountNumber>
<BeneficiaryName>Jane Doe</BeneficiaryName>
</ReceiverInfo>
<Notes>
<Note>Lorem Epsum</Note>
<Note>Dolor Sit Amet</Note>
</Notes>
<PaymentType>421</PaymentType>
<ChargeDetails>RB</ChargeDetails>
</PaymentRequestMessage>

```

- The Notes tag must not be present if there are no notes.
- The PaymentType tag must only be present if its value is other than 99.
- The ChargeDetails tag must only be present if its value is other than SHA.



# Functional Requirements
- SM-FR1: system should build XML when the user want to transfer money  (GIVEN)
- SM-FR2: XML should have transfer request data like date, amount, reference and  notes if exists (GIVEN)
- SM-FR3: the ChargeDetails tag must only be present if its value is other than SHA (GIVEN)
- SM-FR4: the PaymentType tag must only be present if its value is other than 99 (GIVEN)
- SM-FR5: The Notes tag must not be present if there are no notes (GIVEN)
- SM-FR6: when the user request to transfer money the body should be currency, receiver account, beneficiary name, reference, date, sender account, receiver bank, charge details, payment type, amount, notes if he wants and bank code  (ASSUMED)


# Non-Functional Requirements
- SM-NFR1: solution should be covered by automated tests (GIVEN)
- SM-NFR2: clean code no dd or dump (GIVEN)



### 3 questions to business:
- how can i know the client id from the webhook as you want to attach the transaction to the client 
- how can i get fields like bankCode, payment type, charge details
- how can i know the bank type 
