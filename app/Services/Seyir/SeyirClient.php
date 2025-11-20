<?php

namespace App\Services\Seyir;

use GuzzleHttp\Client;

class SeyirClient
{

    protected $client;
    protected string $username;
    protected string $password;
    protected string $url;


    public function __construct()
    {
        $this->client = new Client ([
            'timeout' => 10, // to prevent SOAP hang the app
        ]);

        $this->username = env('SEYIR_USERNAME');
        $this->password = env('SEYIR_PASSWORD');
        $this->url = env('SEYIR_URL');
    }

    public function getActualLocations(): array
    {
        $xmlBody = $this->buildSoapEnvelope();

        $response = $this->client->post($this->url, [
            'headers' => [
                'Content-Type' => 'application/soap+xml; charset=utf-8',
            ],
            'body' => $xmlBody,
        ]);

        $xml = (string)$response->getBody();

        return $this->parseSoapResponse($xml);
    }

    private function buildSoapEnvelope()
    {
        return <<<XML
<soap:Envelope xmlns:soap="http://www.w3.org/2003/05/soap-envelope"
               xmlns:tem="http://tempuri.org/">
  <soap:Header/>
  <soap:Body>
    <tem:GetActualLocations>
      <tem:user_name>{$this->username}</tem:user_name>
      <tem:password>{$this->password}</tem:password>
    </tem:GetActualLocations>
  </soap:Body>
</soap:Envelope>
XML;
    }


    /**
     * Converts the SOAP XML to a PHP array.
     */
    private function parseSoapResponse(string $xml)
    {
        // 1. Convert XML → SimpleXMLElement
        $xmlObject = simplexml_load_string($xml, "SimpleXMLElement", LIBXML_NOCDATA);

        // 2. Convert XML → JSON → array (trick)
        $json = json_encode($xmlObject);
        $array = json_decode($json, true);

        // Seyir SOAP format: Envelope → Body → GetActualLocationsResponse → GetActualLocationsResult → NewDataSet → Table
        return $array['soap:Body']['GetActualLocationsResponse']['GetActualLocationsResult']['NewDataSet']['Table'] ?? [];
    }

}
