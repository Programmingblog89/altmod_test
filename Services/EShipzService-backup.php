<?php
namespace Services;

class EShipzService {

    private const API_BASE  = 'https://app.eshipz.com';
    private const API_TOKEN = '6a1fca47db8bfeb671ff7909';
    private const VENDOR_ID = '6442380247';
    private const SLUG      = 'bluedart';

    // Fixed AltMod pickup address
    private const PICKUP = [
        'contact_name' => 'AltMod Fashion',
        'company_name' => 'AltMod Fashion',
        'street1'      => 'IDT Campus, Bela Road, Mithanpura Chowk',
        'street2'      => 'Mithanpura',
        'city'         => 'Muzaffarpur',
        'state'        => 'BR',
        'postal_code'  => '842002',
        'phone'        => '9229261113',
        'email'        => 'web.altmod@gmail.com',
        'country'      => 'IN',
        'type'         => 'residential',
        'lat'          => '',
        'lng'          => '',
        'what3words'   => '',
        'id'           => '',
    ];

    private const SERVICE_MAP = [
        'cod'    => 'eTailCODAir',
        'online' => 'eTailPrePaidAir',
    ];

    private const STATE_CODES = [
        'Andhra Pradesh'   => 'AP', 'Arunachal Pradesh' => 'AR',
        'Assam'            => 'AS', 'Bihar'             => 'BR',
        'Chhattisgarh'     => 'CG', 'Goa'              => 'GA',
        'Gujarat'          => 'GJ', 'Haryana'           => 'HR',
        'Himachal Pradesh' => 'HP', 'Jharkhand'         => 'JH',
        'Karnataka'        => 'KA', 'Kerala'            => 'KL',
        'Madhya Pradesh'   => 'MP', 'Maharashtra'       => 'MH',
        'Manipur'          => 'MN', 'Meghalaya'         => 'ML',
        'Mizoram'          => 'MZ', 'Nagaland'          => 'NL',
        'Odisha'           => 'OD', 'Punjab'            => 'PB',
        'Rajasthan'        => 'RJ', 'Sikkim'            => 'SK',
        'Tamil Nadu'       => 'TN', 'Telangana'         => 'TS',
        'Tripura'          => 'TR', 'Uttar Pradesh'     => 'UP',
        'Uttarakhand'      => 'UK', 'West Bengal'       => 'WB',
        'Delhi'            => 'DL', 'Jammu and Kashmir' => 'JK',
        'Ladakh'           => 'LA', 'Chandigarh'        => 'CH',
        'Puducherry'       => 'PY',
    ];

    // =========================================================================
    // PUBLIC — Create Shipment
    // =========================================================================

    public function createShipment(
        array $order,
        array $items,
        float $weightKg = 0.5
    ): array {
        $isCod       = ($order['payment_method'] === 'cod');
        $serviceType = self::SERVICE_MAP[$order['payment_method']] ?? 'eTailPrePaidAir';
        $weightKg    = max(0.1, round($weightKg, 2));

        $invoiceValue = 0;
        foreach ($items as $item) {
            $invoiceValue += (float)($item['final_price'] ?? 0) * (int)($item['quantity'] ?? 1);
        }
        $invoiceValue = max(1, round($invoiceValue, 2));

        $payload = [
            'billing'             => ['paid_by' => 'shipper'],
            'vendor_id'           => self::VENDOR_ID,
            'description'         => 'BlueDart',
            'slug'                => self::SLUG,
            'purpose'             => 'commercial',
            'order_source'        => 'api',
            'parcel_contents'     => $this->buildParcelContents($items),
            'is_document'         => false,
            'service_type'        => $serviceType,
            'invoice_number'      => $order['order_number'],
            'invoice_date'        => date('d/m/Y'),
            'charged_weight'      => ['unit' => 'KG', 'value' => $weightKg],
            'customer_reference'  => $order['order_number'],
            'is_cod'              => $isCod,
            'collect_on_delivery' => [
                'amount'   => $isCod ? round((float)$order['total_amount'], 2) : 0,
                'currency' => 'INR',
            ],
            'shipment' => [
                'ship_from'  => self::PICKUP,
                'ship_to'    => $this->buildShipTo($order),
                'return_to'  => self::PICKUP,
                'is_reverse' => false,
                'is_to_pay'  => false,
                'parcels'    => $this->buildParcels($items, $weightKg, $invoiceValue),
            ],
            'gst_invoices' => [],
        ];

        error_log('[eShipz] Creating shipment for order: ' . $order['order_number']);
        error_log('[eShipz] Payload: ' . json_encode($payload));

        $response = $this->post('/api/v1/create-shipments', $payload);

        error_log('[eShipz] Create response HTTP=' . ($response['http_code'] ?? '?') .
                  ' Body=' . json_encode($response['data'] ?? $response));

        if (!$response['success']) {
            return [
                'success' => false,
                'message' => $response['message'] ?? 'Failed to create shipment on eShipz',
            ];
        }

        // ── Parse create response ─────────────────────────────────────────
        $outerData    = $response['data'];
        $shipmentData = $outerData['data'] ?? $outerData;

        // eShipz internal order ID e.g. "EZ8419483846"
        $eshipzOrderId = $shipmentData['order_id']
                      ?? $shipmentData['id']
                      ?? $shipmentData['shipment_id']
                      ?? null;

        // Try to get AWB directly from create response
        $awbNumber   = $this->extractAwbFromData($shipmentData);
        $labelUrl    = $this->extractLabelUrl($shipmentData);
        $trackingUrl = !empty($shipmentData['tracking_link']) ? $shipmentData['tracking_link'] : null;
        $status      = $shipmentData['status'] ?? 'created';

        error_log('[eShipz] After create: eshipzOrderId=' . ($eshipzOrderId ?? 'NULL') .
                  ' awb=' . ($awbNumber ?? 'NULL'));

        // ── AWB not in create response — fetch it ─────────────────────────
        // BlueDart processes AWB asynchronously — wait then fetch
        if (!$awbNumber) {
            error_log('[eShipz] AWB missing — waiting 5s then fetching...');
            sleep(5);

            // Try 1: fetch by eShipz order_id
            if ($eshipzOrderId) {
                $fetched = $this->getShipmentByOrderId($eshipzOrderId);
                error_log('[eShipz] Fetch by order_id result: ' . json_encode($fetched));

                if (!empty($fetched['awb_number'])) {
                    $awbNumber   = $fetched['awb_number'];
                    $labelUrl    = $fetched['label_url']    ?? $labelUrl;
                    $trackingUrl = $fetched['tracking_url'] ?? $trackingUrl;
                    $status      = $fetched['status']       ?? $status;
                    error_log('[eShipz] Got AWB from order_id fetch: ' . $awbNumber);
                }
            }

            // Try 2: fetch by customer_reference
            if (!$awbNumber) {
                error_log('[eShipz] Still no AWB — fetching by customer_reference...');
                $fetched2 = $this->getShipmentByReference($order['order_number']);
                error_log('[eShipz] Fetch by reference result: ' . json_encode($fetched2));

                if (!empty($fetched2['awb_number'])) {
                    $awbNumber     = $fetched2['awb_number'];
                    $labelUrl      = $fetched2['label_url']    ?? $labelUrl;
                    $trackingUrl   = $fetched2['tracking_url'] ?? $trackingUrl;
                    $status        = $fetched2['status']       ?? $status;
                    $eshipzOrderId = $eshipzOrderId ?? ($fetched2['eshipz_order_id'] ?? null);
                    error_log('[eShipz] Got AWB from reference fetch: ' . $awbNumber);
                }
            }

            // Try 3: one more retry after extra wait
            if (!$awbNumber) {
                error_log('[eShipz] Retry — waiting 5s more...');
                sleep(5);

                if ($eshipzOrderId) {
                    $fetched3 = $this->getShipmentByOrderId($eshipzOrderId);
                    if (!empty($fetched3['awb_number'])) {
                        $awbNumber   = $fetched3['awb_number'];
                        $labelUrl    = $fetched3['label_url']    ?? $labelUrl;
                        $trackingUrl = $fetched3['tracking_url'] ?? $trackingUrl;
                        $status      = $fetched3['status']       ?? $status;
                        error_log('[eShipz] Got AWB on retry: ' . $awbNumber);
                    }
                }

                if (!$awbNumber) {
                    $fetched4 = $this->getShipmentByReference($order['order_number']);
                    if (!empty($fetched4['awb_number'])) {
                        $awbNumber     = $fetched4['awb_number'];
                        $labelUrl      = $fetched4['label_url']    ?? $labelUrl;
                        $trackingUrl   = $fetched4['tracking_url'] ?? $trackingUrl;
                        $status        = $fetched4['status']       ?? $status;
                        $eshipzOrderId = $eshipzOrderId ?? ($fetched4['eshipz_order_id'] ?? null);
                        error_log('[eShipz] Got AWB on retry by reference: ' . $awbNumber);
                    }
                }
            }
        }

        if ($awbNumber && !$trackingUrl) {
            $trackingUrl = 'https://www.bluedart.com/web/guest/trackdartresult?trackFor=0&trackNum=' . $awbNumber;
        }

        if (!$awbNumber) {
            error_log('[eShipz] WARNING: Shipment created (eshipzId=' . ($eshipzOrderId ?? 'N/A') .
                      ') but AWB not retrieved. Order: ' . $order['order_number']);
        } else {
            error_log('[eShipz] SUCCESS — AWB: ' . $awbNumber . ' eshipzId: ' . ($eshipzOrderId ?? 'N/A'));
        }

        return [
            'success'            => true,
            'message'            => 'Shipment created successfully',
            'awb_number'         => $awbNumber,
            'eshipz_shipment_id' => $eshipzOrderId,
            'label_url'          => $labelUrl,
            'tracking_url'       => $trackingUrl,
            'service_type'       => $serviceType,
            'is_cod'             => $isCod,
            'status'             => $status,
            'raw'                => $shipmentData,
        ];
    }

    // =========================================================================
    // PUBLIC wrappers — for ShipmentController::syncAwb()
    // =========================================================================

    public function fetchAwbPublic(string $eshipzOrderId): array {
        return $this->getShipmentByOrderId($eshipzOrderId);
    }

    public function fetchAwbByReferencePublic(string $orderNumber): array {
        return $this->getShipmentByReference($orderNumber);
    }

    // =========================================================================
    // PRIVATE — GET /api/v1/get-shipments?order_id=EZ...
    // Per eShipz docs: order_id is a direct query parameter filter
    // =========================================================================

    private function getShipmentByOrderId(string $eshipzOrderId): array {
        // Method 1: order_id as direct query param (per docs)
        $url = self::API_BASE . '/api/v1/get-shipments?' . http_build_query([
            'order_id' => $eshipzOrderId,
            'page'     => 1,
            'limit'    => 5,
        ]);

        error_log('[eShipz] GET by order_id: ' . $url);
        $response = $this->rawGet($url);
        $result   = $this->parseGetShipmentsResponse($response);

        if (!empty($result['awb_number'])) {
            return $result;
        }

        // Method 2: db_filters with $in operator
        $dbFilters = urlencode(json_encode(['order_id' => ['$in' => [$eshipzOrderId]]]));
        $url2 = self::API_BASE . '/api/v1/get-shipments?page=1&limit=5&db_filters=' . $dbFilters;

        error_log('[eShipz] GET by order_id (db_filters): ' . $url2);
        $response2 = $this->rawGet($url2);
        return $this->parseGetShipmentsResponse($response2);
    }

    // =========================================================================
    // PRIVATE — GET /api/v1/get-shipments by customer_reference
    // =========================================================================

    private function getShipmentByReference(string $orderNumber): array {
        // Method 1: direct query param
        $url = self::API_BASE . '/api/v1/get-shipments?' . http_build_query([
            'customer_reference' => $orderNumber,
            'page'               => 1,
            'limit'              => 5,
        ]);

        error_log('[eShipz] GET by customer_reference: ' . $url);
        $response = $this->rawGet($url);
        $result   = $this->parseGetShipmentsResponse($response);

        if (!empty($result['awb_number'])) {
            return $result;
        }

        // Method 2: db_filters
        $dbFilters = urlencode(json_encode(['customer_reference' => ['$in' => [$orderNumber]]]));
        $url2 = self::API_BASE . '/api/v1/get-shipments?page=1&limit=5&db_filters=' . $dbFilters;

        error_log('[eShipz] GET by customer_reference (db_filters): ' . $url2);
        $response2 = $this->rawGet($url2);
        return $this->parseGetShipmentsResponse($response2);
    }

    // =========================================================================
    // PRIVATE — Parse GET /api/v1/get-shipments response
    // Handles all known eShipz response structures
    // =========================================================================

    private function parseGetShipmentsResponse(array $response): array {
        $empty = [
            'awb_number'      => null,
            'eshipz_order_id' => null,
            'label_url'       => null,
            'tracking_url'    => null,
            'status'          => null,
        ];

        if (empty($response['body'])) {
            return $empty;
        }

        $body = $response['body']; // raw decoded JSON from eShipz

        error_log('[eShipz] parseGetShipmentsResponse body keys: ' . implode(', ', array_keys($body)));

        // eShipz list response structures:
        // A) { "data": [ {...shipment...}, ... ], "meta": {...} }
        // B) { "data": { "data": [...] }, "meta": {...} }
        // C) [ {...shipment...}, ... ]  (direct array)

        $shipments = [];

        if (isset($body['data'])) {
            if (is_array($body['data']) && array_key_exists(0, $body['data'])) {
                // Structure A: data is a numeric array
                $shipments = $body['data'];
            } elseif (isset($body['data']['data']) && is_array($body['data']['data'])) {
                // Structure B: nested
                $shipments = $body['data']['data'];
            } elseif (is_array($body['data']) && !empty($body['data'])) {
                // data is associative — might be a single shipment
                // check if it has shipment-like keys
                if (isset($body['data']['order_id']) || isset($body['data']['tracking_numbers'])) {
                    $shipments = [$body['data']];
                }
            }
        } elseif (isset($body[0]) && is_array($body[0])) {
            // Structure C
            $shipments = $body;
        }

        error_log('[eShipz] Shipments found: ' . count($shipments));

        if (empty($shipments)) {
            error_log('[eShipz] No shipments in response. Full body: ' . json_encode($body));
            return $empty;
        }

        $s = $shipments[0];
        error_log('[eShipz] First shipment keys: ' . implode(', ', array_keys($s)));
        error_log('[eShipz] First shipment data: ' . json_encode($s));

        $awb   = $this->extractAwbFromData($s);
        $label = $this->extractLabelUrl($s);
        $track = !empty($s['tracking_link']) ? $s['tracking_link'] : null;

        if ($awb && !$track) {
            $track = 'https://www.bluedart.com/web/guest/trackdartresult?trackFor=0&trackNum=' . $awb;
        }

        return [
            'awb_number'      => $awb,
            'eshipz_order_id' => $s['order_id'] ?? $s['id'] ?? null,
            'label_url'       => $label,
            'tracking_url'    => $track,
            'status'          => $s['status'] ?? null,
        ];
    }

    // =========================================================================
    // PRIVATE — Extract AWB from ANY eShipz shipment data object
    // Checks every known location where AWB can appear
    // =========================================================================

    private function extractAwbFromData(array $s): ?string {
        // Location 1: tracking_numbers array (confirmed in docs)
        if (!empty($s['tracking_numbers']) && is_array($s['tracking_numbers'])) {
            $awb = $s['tracking_numbers'][0] ?? null;
            if ($awb && $awb !== '') {
                error_log('[eShipz] AWB from tracking_numbers[0]: ' . $awb);
                return (string)$awb;
            }
        }

        // Location 2: files.label.label_meta.awb (confirmed in docs response)
        $awb = $s['files']['label']['label_meta']['awb'] ?? null;
        if ($awb && $awb !== '') {
            error_log('[eShipz] AWB from files.label.label_meta.awb: ' . $awb);
            return (string)$awb;
        }

        // Location 3-6: direct fields
        foreach (['awb_number', 'awb', 'tracking_number', 'docket_number'] as $field) {
            if (!empty($s[$field])) {
                error_log('[eShipz] AWB from field "' . $field . '": ' . $s[$field]);
                return (string)$s[$field];
            }
        }

        // Location 7: references array
        if (!empty($s['references']) && is_array($s['references'])) {
            $ref = $s['references'][0] ?? null;
            if ($ref && $ref !== '') {
                error_log('[eShipz] AWB from references[0]: ' . $ref);
                return (string)$ref;
            }
        }

        // Location 8: order_details.tracking_numbers
        if (!empty($s['order_details']['tracking_numbers'])) {
            $awb = $s['order_details']['tracking_numbers'][0] ?? null;
            if ($awb) {
                error_log('[eShipz] AWB from order_details.tracking_numbers[0]: ' . $awb);
                return (string)$awb;
            }
        }

        error_log('[eShipz] AWB NOT FOUND in: ' . json_encode(array_keys($s)));
        return null;
    }

    private function extractLabelUrl(array $s): ?string {
        return $s['files']['label']['label_meta']['url']
            ?? $s['files']['label']['label_meta']['contents']
            ?? $s['label_url']
            ?? $s['label']
            ?? null;
    }

    // =========================================================================
    // PUBLIC — Service Availability Check
    // =========================================================================

    public function checkPincode(string $originPin, string $destinationPin): array {
        $originPin      = '842002'; // always fixed AltMod pincode
        $destinationPin = preg_replace('/\s+/', '', trim($destinationPin));

        if (!preg_match('/^\d{6}$/', $destinationPin)) {
            return ['success' => false, 'serviceable' => true, 'message' => 'Invalid pincode.', 'carriers' => []];
        }

        $payload = [
            'is_document' => false,
            'shipment'    => [
                'is_reverse'          => false,
                'purpose'             => 'commercial',
                'is_cod'              => false,
                'collect_on_delivery' => ['amount' => 0, 'currency' => 'INR'],
                'ship_from'           => self::PICKUP,
                'ship_to' => [
                    'contact_name' => 'Customer',
                    'company_name' => '',
                    'street1'      => 'Delivery Address',
                    'city'         => 'Destination City',
                    'state'        => 'BR',
                    'postal_code'  => $destinationPin,
                    'country'      => 'IN',
                    'type'         => 'residential',
                    'phone'        => '9999999999',
                    'email'        => 'customer@altmod.in',
                ],
                'return_to' => self::PICKUP,
                'parcels' => [[
                    'description' => 'Fashion Product',
                    'box_type'    => 'custom',
                    'weight'      => ['value' => 0.5, 'unit' => 'kg'],
                    'dimension'   => ['width' => 20, 'height' => 10, 'length' => 20, 'unit' => 'cm'],
                    'items'       => [[
                        'description'    => 'Fashion Product',
                        'origin_country' => 'IN',
                        'quantity'       => 1,
                        'price'          => ['amount' => 500, 'currency' => 'INR'],
                        'weight'         => ['value' => 0.5, 'unit' => 'kg'],
                    ]],
                ]],
            ],
        ];

        $response = $this->post('/api/v2/services', $payload);

        error_log('[eShipz checkPincode] 842002→' . $destinationPin .
                  ' HTTP=' . ($response['http_code'] ?? '?') .
                  ' Response=' . json_encode($response['data'] ?? $response));

        if (!$response['success']) {
            return ['success' => false, 'serviceable' => true, 'message' => 'Serviceability check unavailable.', 'carriers' => []];
        }

        $data              = $response['data'] ?? [];
        $carriers          = $this->extractCarriers($data);
        $bluedartAvailable = $this->isBluedartAvailable($carriers, $data);

        return [
            'success'     => true,
            'serviceable' => $bluedartAvailable,
            'message'     => $bluedartAvailable
                ? 'BlueDart delivers to pincode ' . $destinationPin
                : 'BlueDart does not deliver to pincode ' . $destinationPin,
            'carriers'    => $carriers,
        ];
    }

    // =========================================================================
    // PRIVATE — Payload Builders
    // =========================================================================

    private function buildShipTo(array $order): array {
        return [
            'contact_name' => trim($order['full_name']     ?? ''),
            'company_name' => '',
            'street1'      => trim($order['address_line1'] ?? ''),
            'street2'      => trim($order['address_line2'] ?? ''),
            'city'         => trim($order['city']          ?? ''),
            'state'        => $this->stateCode(trim($order['state'] ?? '')),
            'postal_code'  => preg_replace('/\s+/', '', trim($order['pincode'] ?? '')),
            'phone'        => $this->cleanPhone($order['phone'] ?? ''),
            'email'        => trim($order['email'] ?? ''),
            'country'      => 'IN',
            'type'         => 'residential',
            'lat'          => '',
            'lng'          => '',
            'what3words'   => '',
            'id'           => '',
        ];
    }

    private function buildParcels(array $items, float $totalWeightKg, float $totalInvoiceValue): array {
        $itemCount   = max(1, count($items));
        $weightSum   = 0;
        $parcelItems = [];

        foreach ($items as $i => $item) {
            $qty = (int)($item['quantity'] ?? 1);

            if ($i === $itemCount - 1) {
                $itemWeight = round(max(0.01, $totalWeightKg - $weightSum), 2);
            } else {
                $itemWeight  = round($totalWeightKg / $itemCount, 2);
                $weightSum  += $itemWeight;
            }

            $parcelItems[] = [
                'description'    => substr($item['product_name'] ?? 'Fashion Product', 0, 100),
                'origin_country' => 'IN',
                'sku'            => (string)($item['product_id'] ?? ''),
                'hs_code'        => '',
                'variant'        => $item['size_name'] ?? '',
                'quantity'       => $qty,
                'price'          => [
                    'amount'   => max(1, round((float)($item['final_price'] ?? 0), 2)),
                    'currency' => 'INR',
                ],
                'weight' => ['value' => $itemWeight, 'unit' => 'kg'],
            ];
        }

        return [[
            'description' => 'AltMod Fashion Products',
            'box_type'    => 'custom',
            'quantity'    => 1,
            'weight'      => ['value' => $totalWeightKg, 'unit' => 'kg'],
            'dimension'   => ['width' => 30, 'height' => 20, 'length' => 30, 'unit' => 'cm'],
            'items'       => $parcelItems,
        ]];
    }

    private function buildParcelContents(array $items): string {
        $names = array_unique(array_map(fn($i) => $i['product_name'] ?? 'Fashion Product', $items));
        return substr(implode(', ', array_slice($names, 0, 3)), 0, 100);
    }

    // =========================================================================
    // PRIVATE — Carrier helpers
    // =========================================================================

    private function extractCarriers(array $data): array {
        $carriers = [];

        if (isset($data['carriers']) && is_array($data['carriers'])) {
            foreach ($data['carriers'] as $c) {
                if (!empty($c['slug']))  $carriers[] = strtolower($c['slug']);
                if (!empty($c['name']))  $carriers[] = strtolower($c['name']);
                if (!empty($c['label'])) $carriers[] = strtolower($c['label']);
            }
            return array_unique(array_filter($carriers));
        }

        if (isset($data['data']['carriers']) && is_array($data['data']['carriers'])) {
            foreach ($data['data']['carriers'] as $c) {
                if (!empty($c['slug'])) $carriers[] = strtolower($c['slug']);
                if (!empty($c['name'])) $carriers[] = strtolower($c['name']);
            }
            return array_unique(array_filter($carriers));
        }

        if (isset($data['services']) && is_array($data['services'])) {
            foreach ($data['services'] as $s) {
                if (!empty($s['carrier'])) $carriers[] = strtolower($s['carrier']);
                if (!empty($s['slug']))    $carriers[] = strtolower($s['slug']);
                if (!empty($s['name']))    $carriers[] = strtolower($s['name']);
            }
            return array_unique(array_filter($carriers));
        }

        if (isset($data[0]) && is_array($data[0])) {
            foreach ($data as $item) {
                if (!empty($item['slug']))    $carriers[] = strtolower($item['slug']);
                if (!empty($item['carrier'])) $carriers[] = strtolower($item['carrier']);
            }
            return array_unique(array_filter($carriers));
        }

        return $carriers;
    }

    private function isBluedartAvailable(array $carriers, array $rawData): bool {
        if (empty($carriers)) {
            $msg = strtolower($rawData['message'] ?? $rawData['msg'] ?? '');
            if (str_contains($msg, 'error') || str_contains($msg, 'not found')) return false;
            return true;
        }

        foreach ($carriers as $carrier) {
            foreach (['bluedart', 'blue_dart', 'blue-dart', 'bdrt'] as $kw) {
                if (str_contains(strtolower($carrier), $kw)) return true;
            }
        }
        return false;
    }

    // =========================================================================
    // PRIVATE — HTTP helpers
    // =========================================================================

    private function post(string $endpoint, array $payload): array {
        $url  = self::API_BASE . $endpoint;
        $body = json_encode($payload);

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $body,
            CURLOPT_HTTPHEADER     => [
                'Content-Type: application/json',
                'X-API-TOKEN: ' . self::API_TOKEN,
            ],
            CURLOPT_TIMEOUT        => 30,
            CURLOPT_SSL_VERIFYPEER => true,
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlErr  = curl_error($ch);
        curl_close($ch);

        if ($curlErr) {
            error_log('EShipz POST cURL error [' . $endpoint . ']: ' . $curlErr);
            return ['success' => false, 'message' => 'Network error: ' . $curlErr, 'data' => [], 'http_code' => 0];
        }

        $decoded = json_decode($response, true);

        if ($httpCode >= 200 && $httpCode < 300) {
            return ['success' => true, 'data' => $decoded ?? [], 'http_code' => $httpCode];
        }

        $errMsg = $decoded['msg']
               ?? $decoded['message']
               ?? ($decoded['meta']['message'] ?? null)
               ?? 'eShipz API error (HTTP ' . $httpCode . ')';

        error_log('EShipz POST error [' . $endpoint . '] HTTP ' . $httpCode . ': ' . $response);

        return ['success' => false, 'message' => $errMsg, 'data' => $decoded ?? [], 'http_code' => $httpCode];
    }

    /**
     * Raw GET — takes a FULL URL already built with base + query string.
     * Returns ['body' => decoded_json, 'http_code' => int]
     */
    private function rawGet(string $url): array {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPGET        => true,
            CURLOPT_HTTPHEADER     => [
                'Content-Type: application/json',
                'X-API-TOKEN: ' . self::API_TOKEN,
            ],
            CURLOPT_TIMEOUT        => 30,
            CURLOPT_SSL_VERIFYPEER => true,
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlErr  = curl_error($ch);
        curl_close($ch);

        error_log('[eShipz] rawGet ' . $url . ' HTTP=' . $httpCode . ' Body=' . $response);

        if ($curlErr) {
            error_log('EShipz GET cURL error: ' . $curlErr);
            return ['body' => [], 'http_code' => 0];
        }

        $decoded = json_decode($response, true);

        if ($httpCode >= 200 && $httpCode < 300) {
            return ['body' => $decoded ?? [], 'http_code' => $httpCode];
        }

        error_log('EShipz GET error HTTP ' . $httpCode . ': ' . $response);
        return ['body' => $decoded ?? [], 'http_code' => $httpCode];
    }

    // =========================================================================
    // PRIVATE — Utility
    // =========================================================================

    private function stateCode(string $stateName): string {
        $stateName = trim($stateName);
        if (strlen($stateName) === 2) return strtoupper($stateName);
        return self::STATE_CODES[$stateName] ?? strtoupper(substr($stateName, 0, 2));
    }

    private function cleanPhone(string $phone): string {
        $phone = preg_replace('/[^0-9]/', '', $phone);
        if (strlen($phone) === 12 && str_starts_with($phone, '91')) {
            $phone = substr($phone, 2);
        }
        return $phone ?: '9999999999';
    }
}