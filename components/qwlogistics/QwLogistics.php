<?php
namespace app\components\qwlogistics;

use yii\base\Component;
use app\models\Outgoing;
use app\models\Logistics;
use app\helpers\UnitsHelper;

/**
 * Ecopost and Qwintry Air
 */
class QwLogistics extends Component
{
    public $testMode = false;
    public $apiKey;
    public $hubCode;

    const HOST_PRODUCTION = 'logistics.qwintry.com';
    const HOST_DEVELOPMENT = 'dev.logistics.qwintry.com';

    public function exportOrder(Outgoing $outgoing, $apiKey=null)
    {
        $result = $this->_request('package-create', [
            'postFields'=>http_build_query($this->_orderData($outgoing)),
            'respFormat'=>'object',
        ], $apiKey);
        return $result->tracking;
    }

    public function getCn23LabelPdf($tracking)
    {
        return $this->_request("package-cn23?tracking=$tracking", [
            'postFields'=>null,
            'respFormat'=>'vnd.ms-excel',
        ]);
    }

    public function getLabelPdf($tracking)
    {
        return $this->_request("package-label?tracking=$tracking", [
            'postFields'=>null,
            'respFormat'=>'application/pdf',
        ]);
    }

    /**
     * Returns list of delivery locations
     * @return array
     */
    public function getLocationsList()
    {
        return $this->_request('locations-list');
    }

    /**
     * Get shipment costs 
     * 
     * @param $params array
     * @param $apiKey string
     * @return string
     */
    public function getCost($params, $apiKey)
    {
        $params['retail_pricing'] = 0; // there is no fee on qwintry logistics
        $params['hub_code'] = $this->hubCode;
        $result = $this->_request('cost', [
            'postFields'=>http_build_query(compact('params')),
            'respFormat'=>'array',
        ], $apiKey);
        $result['shipping'] = $result['shipping_cost'];
        unset($result['shipping_cost']);
        return $result;
    }

    /**
     * Make request to API
     * 
     * @param $action string
     * @return string
     */
    private function _request($action, $params=[
        'postFields'=>null,
        'respFormat'=>'array',
    ], $apiKey=null)
    {
        $ch = $this->_prepareCurl($action, $params['postFields'], $apiKey);
        $response = curl_exec($ch);
        if (!in_array($params['respFormat'], ['array', 'object'])) {
            $check = (curl_getinfo($ch, CURLINFO_CONTENT_TYPE) == $params['respFormat'] && curl_getinfo($ch, CURLINFO_HTTP_CODE) == 200);
            curl_close($ch);

            if (!$check)
                throw new \Exception("Error downloading label: " . print_r($response, 1));
            return $response;
        } 
        curl_close($ch);

        $jsonAssoc = ($params['respFormat']==='array');
        $response = json_decode($response, $jsonAssoc);
        if (!$success = $this->_getParam($response, 'success')) {
            if (!$errorMessage = $this->_getParam($response, 'errorMessage')) {
                $errorMessage = print_r($response, 1);
            }
            throw new \Exception($errorMessage);
        }
        return $this->_getParam($response, 'result');
    }

    /**
     * Initialize a cURL session and set options
     * 
     * @param $action string
     * @param $postFields string
     * @return integer channel
     */
    private function _prepareCurl($action, $postFields=null, $apiKey=null)
    {
        $url = 'http://' . ($this->testMode ? self::HOST_DEVELOPMENT : self::HOST_PRODUCTION) . "/api/$action";
//        $url = 'http://' . self::HOST_PRODUCTION . "/api/$action";
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Authorization: Bearer ' . (is_null($apiKey) ? $this->apiKey : $apiKey)]);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
        if (!is_null($postFields)) {
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $postFields);
        }
        return $ch;
    }

    /**
     * builds array for api
     */
    private function _orderData(Outgoing $outgoing)
    {
        $addr = $outgoing->address;
        // weight of package in lb
        $weight = UnitsHelper::toLb($outgoing->weight);
        $data = array(
            'Shipment' => array(
                'method' => $outgoing->method,
                'test' => $this->testMode, // set to false when ready for production mode!
                'addr_line1' => $addr->line1,
                'addr_line2' => $addr->line2,
                'addr_zip' => $addr->zip,
                'addr_state' => $addr->state,
                'addr_city' => $addr->city,
                'addr_country' => $addr->country,
                'first_name' => $addr->firstName,
                'last_name' => $addr->lastName,
                //'patronymic' => $name[2], 
                'phone' => $addr->phone,
                'email' => $addr->email,
                'customer_notes' => '',
                'weight' => $weight,
                'dimensions' => $outgoing->dimensions, // shipment size in inches 
                'insurance' => $outgoing->insurance,
                'external_id' => $outgoing->id,
                'hub_code' => $this->hubCode, // Qwintry pickup hub that receives the package (DE1 for Delaware/OR1 for Oregon)
            )
        );

        if ($outgoing->method == Logistics::METHOD_QWAIR) {
            // collect delivery and passport data
            $data['Shipment'] = array_merge($data['Shipment'], [
                'delivery_pickup'=>$outgoing->deliveryPickup,
                'delivery_type'=>$outgoing->deliveryType,
                'passport_number'=>$addr->passportNumber,
                'passport_issue_date'=>$addr->passportIssueDate,
                'passport_issue_info'=>$addr->passportIssuerInfo,
                'passport_address'=>$addr->passportAddress,
            ]);

            
            if ($passportFiles = $outgoing->passportFiles) {
                $passportScans = [];
                foreach ($passportFiles as $file) {
                    $passportScans[] = [
                        'base64_data' => base64_encode(file_get_contents($file->getPath())),
                        'base64_extension' => $file->extension,
                    ];
                }
                $data['passport_scans'] = $passportScans;
            }
        }

        $items = $outgoing->items;
        if (count($items) == 0) {
            throw new \Exception("Declaration empty, cant print label!");
        }
        if (empty($items[0]->totalWeight)) {
            $equalizedLineWeight = $weight / count($items);
        }

        $declRows = [];
        foreach ($items as $item) {
            $row = [];
            $row['descr'] = $item->descr;
            if ($outgoing->method == Logistics::METHOD_QWAIR) {
                $row['descrLocal'] = $item->descrLocal;
            }
            $row['count'] = $item->quantity;
            $row['totalValue'] = $item->totalValue;
            $row['totalWeight'] = empty($item->totalWeight) ? $equalizedLineWeight : $item->totalWeight;
            $declRows[] = $row;
        }

        $data['items'] = $declRows;

        return $data;
    }

    /**
     * Extracts $param from $var
     * 
     * @param $var string | array 
     * @param $param string
     * @return mixed
     */
    private function _getParam($var, $param)
    {
        if (is_array($var))
            return isset($var[$param]) ? $var[$param] : null;
        else if (is_object($var))
            return !empty($var->$param) ? $var->$param : null;
    }
}