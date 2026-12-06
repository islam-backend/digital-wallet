<?xml version="1.0" encoding="utf-8"?>
    <PaymentRequestMessage>
        <TransferInfo>
            <Reference>{{ $webhookData['transaction']['reference'] }}</Reference>
            <Date>{{ $webhookData['transaction']['date'] }}</Date>
            <Amount>{{ $webhookData['transaction']['amount'] }}</Amount>
            <!-- <Currency>{{ $webhookData['transaction']['currency'] }}</Currency> -->
        </TransferInfo>
        <!-- <SenderInfo>
            <AccountNumber>SA6980000204608016212908</AccountNumber>
        </SenderInfo> -->
        <!-- <ReceiverInfo>
            <BankCode>FDCSSARI</BankCode>
            <AccountNumber>SA6980000204608016211111</AccountNumber>
            <BeneficiaryName>Jane Doe</BeneficiaryName>
        </ReceiverInfo> -->
        @if (!empty($webhookData['transaction']['meta_data']))
            <Notes>
                @foreach ($webhookData['transaction']['meta_data'] as $key => $value)
                    <Note>
                        <Key>{{ $key }}</Key>
                        <Value>{{ $value }}</Value>
                    </Note>
                @endforeach
            </Notes>
        @endif
        @if ($webhookData['transaction']['amount'] != 99)
            <PaymentType>{{ $webhookData['transaction']['amount'] }}</PaymentType>
        @endif
    </PaymentRequestMessage>

