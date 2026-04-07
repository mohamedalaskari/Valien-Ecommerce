<soap:Envelope xmlns:soap="http://www.w3.org/2003/05/soap-envelope">
  <soap:Header/>
  <soap:Body>
    <RequestPickup>
      <ClientInfo>
        <AccountNumber>{{ $accountNumber }}</AccountNumber>
        <UserName>{{ $username }}</UserName>
        <Password>{{ $password }}</Password>
      </ClientInfo>
      <Pickup>
        <PickupDate>{{ $pickupDetails['date'] }}</PickupDate>
        <PickupLocation>{{ $pickupDetails['location'] }}</PickupLocation>
        <ContactName>{{ $pickupDetails['contact_name'] }}</ContactName>
        <PhoneNumber>{{ $pickupDetails['phone'] }}</PhoneNumber>
      </Pickup>
      <Shipment>
        <Weight>{{ $shipmentDetails['weight'] }}</Weight>
        <NumberOfPieces>{{ $shipmentDetails['pieces'] }}</NumberOfPieces>
      </Shipment>
    </RequestPickup>
  </soap:Body>
</soap:Envelope>
