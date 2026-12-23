### A1: Transactions are split by new line
- **Type:** ASSUMED
- **Code did:** splits the webhook body by "\n" and treats each line as one transaction.
- **Brief says:** a webhook can contain multiple transactions, but doesn't say how they are separated.
- **Risk if wrong:** if the bank uses another separator, the whole body is read as one broken transaction.

### A2: XML will be generated from saved transaction
- **Type:** ASSUMED
- **Code did:** take a saved transaction and generate from it an XML
- **Brief says:** when sending money the data(sender account, receiver account, bank code, amount, date, reference,...) should be in XML when generated to the bank
- **Risk if wrong:** misunderstand the feature of sending money behavior 

### A3: Preventing duplication of transaction of client list
- **Type:** ASSUMED
- **Code did:** by reference i prevent duplication of the transactions
- **Brief says:** to keep in mind is that the bank will sometimes report the same transaction twice or more
- **Risk if wrong:** two banks can send the same reference for different transactions to different users also
 the check is a query before insert with no unique index, so two jobs processing the same reference at the same time can both pass the check and insert it twice.


### A4: Parsing transaction
- **Type:** ASSUMED
- **Code did:** know bankType by # as it exists only in (PayTech) & splits the amount, reference and date from transaction
- **Brief says:** gave me the bank format and i extracted it from the format 
- **Risk if wrong:** scaling will be complicated and will need to refactor more than a function if another bank added

### A5: Bank Body
- **Type:** ASSUMED
- **Code did:** assume that the bank will send the webhook in a json format with webhook_url key
- **Brief says:** doesn't give a specific format but tell that the body format the bank controls 
- **Risk if wrong:** it will return error or doesn't even process

### A6: Money will be in float
- **Type:** ASSUMED
- **Code did:** money will be in float in database 
- **Brief says:** didn't specify the data type of money
- **Risk if wrong:** for more than transaction there will be cents that not saved so the money gone for nothing 

### A7: No need for the raw body
- **Type:** ASSUMED
- **Code did:** didn't save the raw body in database
- **Brief says:** doesn't say that, but it should be observed from developer eye
- **Risk if wrong:** if we want to return back to see the webhook it will not found

### A8: Comma is the decimal separator
- **Type:** ASSUMED
- **Code did:** replaces "," with "." in the amount before saving
- **Brief says:** the samples show 156,50, but doesn't say "," is always the decimal separator
- **Risk if wrong:** low, unless the bank adds a thousands separator like 1.560,50

### A9: All lines in a webhook are valid
- **Type:** ASSUMED
- **Code did:** processes the whole webhook in one DB transaction so if one line fails all lines are rolled back
- **Brief says:** doesn't say what happens to a broken line
- **Risk if wrong:** will get an error 

### A10: Date is always the first/last 8 characters
- **Type:** ASSUMED
- **Code did:** takes the first 8 characters (PayTech) or the last 8 characters (Acme) as the date, without validating it
- **Brief says:** the samples show the date as YYYYMMDD in those positions.
- **Risk if wrong:** the parsing will get error or save a wrong data

### A11: Metadata values never contain "/"
- **Type:** ASSUMED
- **Code did:** splits the metadata by "/" and takes every two parts as a key and a value.
- **Brief says:** shows key/value pairs separated by "/", but doesn't say a value can't contain "/".
- **Risk if wrong:** will save a wrong data

### A12: Transactions are not attached to a client yet
- **Type:** ASSUMED
- **Code did:** saves every transaction with no client (user_id is null).
- **Brief says:** the transaction should be attached to the client, but doesn't say what in the bank line identifies the client.
- **Risk if wrong:** transactions exist but no client can see them. Waits on business question 1.
