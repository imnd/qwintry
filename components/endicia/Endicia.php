<?php
namespace app\components\endicia;

use Yii;
use yii\base\Component;
use app\models\Outgoing;
use yii\helpers\Url;
use app\models\Item;
use app\helpers\UnitsHelper;

class Endicia extends Component
{
    public $accountId = '951502';
    public $requesterId = 'lqwi';
    public $testMode = true;
    public $passphrase = 'ghbdtnltkfdth';

    public $fromName = 'Pavel Sobol';
    public $fromCompany = 'Banderolka.com - QWINTRY LLC';
    public $fromAddrLine1 = '825 Dawson Dr';
    public $fromAddrLine2 = 'Ste12';
    public $fromCity = 'Newark';
    public $fromState = 'DE';
    public $fromZip = '19712';
    public $fromPhone = '8586336353';

    public $dumpRequest = false;
    public $dumpReply = false;

    public $labelDir = 'usps_labels';
    public $imgDir = 'labels_img';
    public $imgExt = 'jpg';

    const HOST = 'https://LabelServer.Endicia.com/LabelService/EwsLabelService.asmx/';

    public function getEndiciaMethodName($method, $countryCode)
    {
        if ($countryCode == 'US') {
            $methods = [
                'express' => 'PriorityExpress',
                'priority' => 'Priority'
            ];
        } else {
            $methods = [
                'express' => 'PriorityMailExpressInternational',
                'priority' => 'PriorityMailInternational',
            ];
        }

        return $methods[$method];
    }

    public function getRate($params)
    {
        $url = self::HOST . 'CalculatePostageRateXML';
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
//        curl_setopt($ch, CURLOPT_HEADER, 1);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

        $mailClass = $this->getEndiciaMethodName($params['method'], $params['country_code']);

        $reqData = [
            'RequesterID' => $this->requesterId,
            'CertifiedIntermediary' => [
                'AccountID' => $this->accountId,
                'PassPhrase' => $this->passphrase,
            ],
            'MailClass' => $mailClass,
            'WeightOz' => UnitsHelper::lb2oz($params['weight']),
            'MailpieceShape' => 'Parcel',
            //'Machinable' => 'True',
            'Services' => [
                '@attributes' => [
                    'DeliveryConfirmation' => 'OFF',
                    'SignatureConfirmation' => 'OFF',
                ]
            ],
            'FromPostalCode' => $this->fromZip,
        ];

        if (!empty($params['pricing'])) {
            $reqData['Pricing'] = $params['pricing'];
        }

        if (!empty($params['dest_zip'])) {
            $reqData['ToPostalCode'] = $params['dest_zip'];
        }

        if (!empty($params['country_code'])) {
            $reqData['ToCountryCode'] = $params['country_code'];
        }

        $reqData['ResponseOptions'] = [
            '@attributes' => [
                'PostagePrice' => 'TRUE'
            ],
        ];

        $xml = \app\components\Array2XML::createXML('PostageRateRequest', $reqData);
        $xml = 'postageRateRequestXML=' . $xml->saveXML();

        curl_setopt($ch, CURLOPT_POSTFIELDS, $xml);

        if (false===$result = curl_exec($ch))
            return [
                'result' => false,
                'errorMessage' => curl_error($ch)
            ];

        libxml_use_internal_errors(true);
        if (!$node = simplexml_load_string($result))
            return [
                'result' => false,
                'errorMessage' => implode('; ', libxml_get_errors())
            ];

        if (empty($node->PostagePrice))
            return [
                'result' => false,
                'errorMessage' => $node->Status . ': ' . $node->ErrorMessage
            ];

        return ['result' => (float)$node->PostagePrice->attributes()['TotalAmount']];
    }

    public function setPassphrase()
    {
        $url = self::HOST . 'ChangePassPhraseXML';
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_HEADER, 1);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_POST, 1);

        $request = 'changePassPhraseRequestXML=<ChangePassPhraseRequest>
    <RequesterID>lqwi</RequesterID>
    <RequestID>lqwi</RequestID>
    <CertifiedIntermediary>
      <AccountID>894417</AccountID>
      <PassPhrase>ITlLR108:AS@Q</PassPhrase>
    </CertifiedIntermediary>
    <NewPassPhrase>jnghfdktybt1</NewPassPhrase>
    </ChangePassPhraseRequest>';

        curl_setopt($ch, CURLOPT_POSTFIELDS, $request);
        $result = curl_exec($ch);
        dpm($result);
    }

    public function getLabelAndSave($outgoingId)
    {
        $imgDir = \Yii::getAlias(Yii::$app->params['publicFileDir']) . '/' . $this->imgDir;
        if (!is_dir($imgDir)) {
            $created = mkdir($imgDir, 0666, true);
            if (!$created) {
                throw new Exception('couldnt create ' . $imgDir . ' dir for label images!');
            }
        }

        $labelDir = \Yii::getAlias(Yii::$app->params['privateFileDir']) . '/' . $this->labelDir;
        if (!is_dir($labelDir)) {
            $created = mkdir($labelDir, 0666, true);
            if (!$created) {
                throw new Exception('couldnt create ' . $labelDir . ' dir for labels!');
            }
        }

        $result = $this->getLabel($outgoingId);
        $files = [];

        if (!empty($result['trackingNumber'])) {
            foreach ($result['images'] as $k => $img) {
                $file = $imgDir . '/' . $outgoingId . '_' . $k . '.' . $this->imgExt;
                file_put_contents($file, base64_decode($img));
                //$files[] = $this->imgDir . '/'. $outgoingId . '_' . $k . '.' . $this->imgExt;
                $files[] = Url::to(\Yii::getAlias(Yii::$app->params['publicFileUrl']) . '/' . $this->imgDir . '/' . $outgoingId . '_' . $k . '.' . $this->imgExt, true);
            }

            $mpdf = new \mPDF('', 'a4');

            $out = '';
            foreach ($files as $f) {
                $out .= '<img src="' . Url::to($f, true) . '" />';
            }

            $out = '<style>@page { margin: 15px 5px 7px 24px; } </style>
      <body style="margin-left:-15px; margin-top:-30px; margin-bottom:-90px; margin-right: -30px; padding:0">' . $out . '</body>';
            $mpdf->WriteHTML($out);

            //$labelFileRealPath = $labelDir . '/' . $outgoingId . '.pdf';
            $labelFile = Yii::$app->params['privateFileDir'] . '/' . $this->labelDir . '/' . $outgoingId . '.pdf';
            //var_dump($labelFile);die();
            $mpdf->Output(Yii::getAlias($labelFile), 'F');

            $result['file'] = $labelFile;
        }

        return $result;
    }

    public function safeString($str)
    {
        return strtr($str, array('&' => ' and ', '<' => ' ', '>' => ' '));
    }

    public function getLabel($outgoingId)
    {
        $request = $this->generateLabelXml($outgoingId);
        $url = self::HOST . 'GetPostageLabelXML';
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_HEADER, 1);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $request);
        $result = curl_exec($ch);

        $data['trackingNumber'] = '';
        $data['postageCost'] = 0;
        $data['images'] = [];

        if (strpos($result, 'ErrorMessage')) {
            $status = substr($result, strpos($result, '<Status>') + 8);
            $status = substr($status, 0, strpos($status, '</Status>'));
            $result = substr($result, strpos($result, '<ErrorMessage>') + 14);
            //$data['errorStatus'] = $status;
            //$data['errorMessage'] = substr($result, 0, strpos($result, '</ErrorMessage>'));

            $msg = substr($result, 0, strpos($result, '</ErrorMessage>'));
            throw new \Exception($msg, $status);
        } else {

            $m = array();

            preg_match('/<TrackingNumber>(.*)<\/TrackingNumber>/', $result, $m);

            if (empty($m[1])) {
                throw new \Exception("Error response from endicia! " . htmlspecialchars($result));
            }
            $data['trackingNumber'] = $m[1];

            $m = array();
            preg_match('/<FinalPostage>(.*)<\/FinalPostage>/', $result, $m);
            $data['postageCost'] = $m[1];

            $shipment = Outgoing::findOne($outgoingId);

            $isDomestic = ($shipment->address->country == 'US');

            if (!$isDomestic) {
                $images_count = substr_count($result, '<Image PartNumber=');
                for ($i = 1; $i <= $images_count; $i++) {
                    if (strpos($result, '<Image PartNumber=')) {
                        $result = substr($result, strpos($result, '<Image PartNumber=') + 22);
                        $images[$i] = substr($result, 0, strpos($result, '</Image>'));
                    }
                }
            } else {
                $m = array();
                preg_match('/<Base64LabelImage>(.*)<\/Base64LabelImage>/', $result, $m);
                $images[] = $m[1];
            }

            $data['images'] = $images;
        }

        return $data;
    }

    /**
     * Receives array [
     * 'orderId' => 'xxx',
     * 'toPhone' => 'xxx',
     * 'toName' => '',
     * 'toAddress1' => ''
     * 'toAddress2' => ''
     * 'toCity' => ''
     * 'toState' => ''
     * ]
     *
     */
    public function generateLabelXml($outgoingId)
    {
        $outgoing = Outgoing::findOne($outgoingId);
        $addr = $outgoing->address;

        $items = [];
        $totalValue = 0;
        $totalItemsWeight = 0;

        if ($outgoing->type == Outgoing::TYPE_INVENTORY) {
            $qty = $outgoing->getInventoryQty()->all();
            foreach ($qty as $qtyItem) {
                $items[] = [
                    'Description' => $qtyItem->inventoryItem->title,
                    'Quantity' => $qtyItem->quantity,
                    'Weight' => 2,
                    'Value' => $qtyItem->inventoryItem->cost
                ];
                $totalValue += ($qtyItem->inventoryItem->cost * $qtyItem->quantity);
            }
        } else {
            // incoming
            $itemsDb = Declaration::getItemsByOwnerId($outgoingId, Declaration::OWNER_TYPE_OUTGOING);
            foreach ($itemsDb as $item) {
                $lineWeight = empty($item->totalWeight) ? round($outgoing->weight / count($itemsDb), 2) - 0.03 : $item->totalWeight;
                $items[] = [
                    'Description' => $this->safeString($item->descr),
                    'Quantity' => $item->quantity,
                    'Weight' => UnitsHelper::lb2oz($lineWeight),
                    'Value' => $item->totalValue
                ];
                $totalValue += $item->totalValue;
                $totalItemsWeight += $lineWeight;
            }
        }

        $isDomestic = ($addr->country == 'US');

        $mailClass = $this->getEndiciaMethodName($outgoing->method, $addr->country);

        $toState = '';
        if ($isDomestic) {
            if (strlen($addr->state) > 2) {
                throw new \Exception("Please put two-digit state to region field before label printing!");
            }
            $toState = $addr->state;
        }

        $labelData = [
            '@attributes' => [
                'Test' => $this->testMode ? 'YES' : 'NO',
                'LabelType' => $isDomestic ? 'Default' : 'International',
                'LabelSubtype' => 'Integrated',
                'ImageFormat' => 'JPEG',
                'ImageResolution' => '300'
            ],
            'RequesterID' => $this->requesterId,
            'AccountID' => $this->accountId,
            'PassPhrase' => $this->passphrase,
            'MailClass' => $mailClass,
            'MailpieceShape' => 'PARCEL',
            'DateAdvance' => 0,
            'WeightOz' => UnitsHelper::lb2oz($outgoing->weight),
            'CostCenter' => 0,
            'Value' => $totalValue,
            'Services' => [
                '@attributes' => [
                    'CertifiedMail' => 'OFF',
                    'COD' => 'OFF',
                    'DeliveryConfirmation' => 'OFF',
                    'ElectronicReturnReceipt' => 'OFF',
                    'InsuredMail' => 'OFF',
                    'RegisteredMail' => 'OFF',
                    'RestrictedDelivery' => 'OFF',
                    'ReturnReceipt' => 'OFF',
                    'SignatureConfirmation' => 'OFF'
                ]
            ],
            'Description' => 'International Label with Continuation Page',
            'PartnerCustomerID' => $this->requesterId,
            'PartnerTransactionID' => $outgoingId,
            'ResponseOptions' => ['PostagePrice' => 'true'],
            'FromName' => $this->fromName,
            'FromCompany' => $outgoing->store->name,
            'ReturnAddress1' => $this->fromAddrLine1 . ' ' . $this->fromAddrLine2,
            'FromCity' => $this->fromCity,
            'FromState' => $this->fromState,
            'FromPostalCode' => $this->fromZip,
            'FromPhone' => $this->fromPhone,
            'ToName' => $addr->firstName . ' ' . $addr->lastName,
            'ToCompany' => '',
            'ToAddress1' => $addr->line1,
            'ToAddress2' => $addr->line2,
            'ToCity' => $addr->city,
            'ToState' => $toState,
            'ToPostalCode' => $addr->zip,
            'ToCountryCode' => $addr->country,
            'ToPhone' => $addr->phone,
            'IntegratedFormType' => 'FORM2976A',
            'CustomsInfo' => [
                'ContentsType' => 'merchandise',
                'RestrictionType' => 'NONE',
                'RestrictionCommments' => '',
                'SendersCustomsReference' => 'Senders Ref',
                'ImportersCustomsReference' => 'Importers Ref',
                'InvoiceNumber' => 'Invoice ' . $outgoingId,
                'NonDeliveryOption' => 'RETURN',
                'EelPfc' => 'NOEEI 30.37(a)',
                'CustomsItems' => [
                    'CustomsItem' => $items
                ]
            ],
        ];
        if ($isDomestic) {
            unset($labelData['@attributes']['LabelSubtype']);
        }
        $xml = \app\components\Array2XML::createXML('LabelRequest', $labelData);
        return 'labelRequestXML=' . $xml->saveXML();
    }
}