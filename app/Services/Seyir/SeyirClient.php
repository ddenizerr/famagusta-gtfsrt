<?php

namespace App\Services\Seyir;

use GuzzleHttp\Client;
use function Laravel\Prompts\table;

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

        $xmlObject = simplexml_load_string($xml, 'SimpleXMLElement', LIBXML_NOCDATA);

        // Register namespaces we care about
        $xmlObject->registerXPathNamespace('soap', 'http://www.w3.org/2003/05/soap-envelope');
        $xmlObject->registerXPathNamespace('diffgr', 'urn:schemas-microsoft-com:xml-diffgram-v1');

        $tables = $xmlObject->xpath('//diffgr:diffgram//NewDataSet//Table');

        $rows = [];

        foreach ($tables as $table) {

            $row = [];
            foreach ($table->children() as $key => $value) {
                $row[$key] = (string)$value;
            }

            $rows[] = $row;
        }

        dd($rows);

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
     * Converts the SOAP XML to a PHP array of rows.
     */
    private function parseSoapResponse(string $xml): array
    {
        $xmlObject = simplexml_load_string($xml);

        if ($xmlObject === false) {
            return [];
        }

        $namespaces = $xmlObject->getNamespaces(true);


        // soap:Body
        $soapNs = $namespaces['soap'] ?? null;
        $envelopeChildren = $soapNs
            ? $xmlObject->children($soapNs)
            : $xmlObject->children();

        $body = $envelopeChildren->Body ?? null;
        if (!$body) {
            return [];
        }

        // GetActualLocationsResponse (in tempuri.org / default namespace)
        $defaultNs = $namespaces[''] ?? null;
        $responseChildren = $defaultNs
            ? $body->children($defaultNs)
            : $body->children();

        $response = $responseChildren->GetActualLocationsResponse ?? null;
        if (!$response) {
            return [];
        }

        $result = $response->GetActualLocationsResult ?? null;
        if (!$result) {
            return [];
        }

        // diffgr:diffgram
        $diffgrNs = $namespaces['diffgr'] ?? null;
        $resultChildren = $diffgrNs
            ? $result->children($diffgrNs)
            : $result->children();

        $diffgram = $resultChildren->diffgram ?? null;
        if (!$diffgram) {
            return [];
        }

        $dataSet = $diffgram->NewDataSet ?? null;

        dd($dataSet);
        if (!$dataSet) {
            return [];
        }

        $rows = [];

        foreach ($dataSet->Table as $table) {
            $row = [];

            foreach ($table->children() as $key => $value) {
                $row[$key] = (string)$value;
            }

            $rows[] = $row;
        }

        return $rows;
    }

}
