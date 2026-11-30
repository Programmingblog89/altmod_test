<?php


/*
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
        'type'         => 'commercial',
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

    // ─────────────────────────────────────────────────────────────────────────
    // Fashion garment dimensions — realistic small box
    // Volumetric weight = (L×W×H) / 5000
    // 25×20×5 = 2500 / 5000 = 0.5 KG volumetric — matches typical 0.3-0.5 KG actual
    // This prevents BlueDart from charging based on oversized volumetric weight
    // ─────────────────────────────────────────────────────────────────────────
    private const GARMENT_DIMENSION = [
        'width'  => 25,   // cm
        'height' => 5,    // cm  — flat folded garment
        'length' => 20,   // cm
        'unit'   => 'cm',
    ];

    // =========================================================================
    // PUBLIC — Create Shipment
    // =========================================================================

    public function createShipment(
        array $order,
        array $items,
        float $weightKg = 0.5,
        array $dimension = []   // admin-provided box dimensions; falls back to garment default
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
            'charged_weight'      => ['unit' => 'KG', 'value' => (float)$weightKg],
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
                'parcels'    => $this->buildParcels($items, $weightKg, $invoiceValue, $dimension),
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

        $outerData    = $response['data'];
        $shipmentData = $outerData['data'] ?? $outerData;

        $eshipzOrderId = $shipmentData['order_id']
                      ?? $shipmentData['id']
                      ?? $shipmentData['shipment_id']
                      ?? null;

        $awbNumber   = $this->extractAwbFromData($shipmentData);
        $labelUrl    = $this->extractLabelUrl($shipmentData);
        $trackingUrl = !empty($shipmentData['tracking_link']) ? $shipmentData['tracking_link'] : null;
        $status      = $shipmentData['status'] ?? 'created';

        error_log('[eShipz] After create: eshipzOrderId=' . ($eshipzOrderId ?? 'NULL') .
                  ' awb=' . ($awbNumber ?? 'NULL'));

        // ── Fetch AWB if not in create response ───────────────────────────
        if (!$awbNumber) {
            error_log('[eShipz] AWB missing — waiting 5s...');
            sleep(5);

            if ($eshipzOrderId) {
                $fetched = $this->getShipmentByOrderId($eshipzOrderId);
                error_log('[eShipz] Fetch by order_id: ' . json_encode($fetched));
                if (!empty($fetched['awb_number'])) {
                    $awbNumber     = $fetched['awb_number'];
                    $labelUrl      = $fetched['label_url']    ?? $labelUrl;
                    $trackingUrl   = $fetched['tracking_url'] ?? $trackingUrl;
                    $status        = $fetched['status']       ?? $status;
                }
            }

            if (!$awbNumber) {
                $fetched2 = $this->getShipmentByReference($order['order_number']);
                error_log('[eShipz] Fetch by reference: ' . json_encode($fetched2));
                if (!empty($fetched2['awb_number'])) {
                    $awbNumber     = $fetched2['awb_number'];
                    $labelUrl      = $fetched2['label_url']    ?? $labelUrl;
                    $trackingUrl   = $fetched2['tracking_url'] ?? $trackingUrl;
                    $status        = $fetched2['status']       ?? $status;
                    $eshipzOrderId = $eshipzOrderId ?? ($fetched2['eshipz_order_id'] ?? null);
                }
            }

            // Retry
            if (!$awbNumber) {
                error_log('[eShipz] Still no AWB — retry after 5s...');
                sleep(5);

                if ($eshipzOrderId) {
                    $fetched3 = $this->getShipmentByOrderId($eshipzOrderId);
                    if (!empty($fetched3['awb_number'])) {
                        $awbNumber   = $fetched3['awb_number'];
                        $labelUrl    = $fetched3['label_url']    ?? $labelUrl;
                        $trackingUrl = $fetched3['tracking_url'] ?? $trackingUrl;
                        $status      = $fetched3['status']       ?? $status;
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
            error_log('[eShipz] SUCCESS — AWB: ' . $awbNumber);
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
    // PUBLIC wrappers — ShipmentController::syncAwb()
    // =========================================================================

    public function fetchAwbPublic(string $eshipzOrderId): array {
        return $this->getShipmentByOrderId($eshipzOrderId);
    }

    public function fetchAwbByReferencePublic(string $orderNumber): array {
        return $this->getShipmentByReference($orderNumber);
    }

    // =========================================================================
    // PRIVATE — Fetch by eShipz order_id
    // =========================================================================

    private function getShipmentByOrderId(string $eshipzOrderId): array {
        // Method 1: direct query param
        $url = self::API_BASE . '/api/v1/get-shipments?' . http_build_query([
            'order_id' => $eshipzOrderId,
            'page'     => 1,
            'limit'    => 5,
        ]);
        error_log('[eShipz] GET order_id: ' . $url);
        $result = $this->parseGetShipmentsResponse($this->rawGet($url));
        if (!empty($result['awb_number'])) return $result;

        // Method 2: db_filters
        $dbFilters = urlencode(json_encode(['order_id' => ['$in' => [$eshipzOrderId]]]));
        $url2 = self::API_BASE . '/api/v1/get-shipments?page=1&limit=5&db_filters=' . $dbFilters;
        error_log('[eShipz] GET order_id db_filters: ' . $url2);
        return $this->parseGetShipmentsResponse($this->rawGet($url2));
    }

    // =========================================================================
    // PRIVATE — Fetch by customer_reference
    // =========================================================================

    private function getShipmentByReference(string $orderNumber): array {
        // Method 1: direct query param
        $url = self::API_BASE . '/api/v1/get-shipments?' . http_build_query([
            'customer_reference' => $orderNumber,
            'page'               => 1,
            'limit'              => 5,
        ]);
        error_log('[eShipz] GET reference: ' . $url);
        $result = $this->parseGetShipmentsResponse($this->rawGet($url));
        if (!empty($result['awb_number'])) return $result;

        // Method 2: db_filters
        $dbFilters = urlencode(json_encode(['customer_reference' => ['$in' => [$orderNumber]]]));
        $url2 = self::API_BASE . '/api/v1/get-shipments?page=1&limit=5&db_filters=' . $dbFilters;
        error_log('[eShipz] GET reference db_filters: ' . $url2);
        return $this->parseGetShipmentsResponse($this->rawGet($url2));
    }

    // =========================================================================
    // PRIVATE — Parse GET /api/v1/get-shipments response
    // =========================================================================

    private function parseGetShipmentsResponse(array $response): array {
        $empty = [
            'awb_number'      => null,
            'eshipz_order_id' => null,
            'label_url'       => null,
            'tracking_url'    => null,
            'status'          => null,
        ];

        if (empty($response['body'])) return $empty;

        $body = $response['body'];
        error_log('[eShipz] parseGetShipmentsResponse keys: ' . implode(', ', array_keys($body)));

        $shipments = [];

        if (isset($body['data'])) {
            if (is_array($body['data']) && array_key_exists(0, $body['data'])) {
                $shipments = $body['data'];
            } elseif (isset($body['data']['data']) && is_array($body['data']['data'])) {
                $shipments = $body['data']['data'];
            } elseif (is_array($body['data']) && !empty($body['data'])) {
                if (isset($body['data']['order_id']) || isset($body['data']['tracking_numbers'])) {
                    $shipments = [$body['data']];
                }
            }
        } elseif (isset($body[0]) && is_array($body[0])) {
            $shipments = $body;
        }

        error_log('[eShipz] Shipments found: ' . count($shipments));

        if (empty($shipments)) {
            error_log('[eShipz] No shipments. Body: ' . json_encode($body));
            return $empty;
        }

        $s = $shipments[0];
        error_log('[eShipz] Shipment[0]: ' . json_encode($s));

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
    // PRIVATE — Extract AWB from shipment object
    // =========================================================================

    private function extractAwbFromData(array $s): ?string {
        if (!empty($s['tracking_numbers']) && is_array($s['tracking_numbers'])) {
            $awb = $s['tracking_numbers'][0] ?? null;
            if ($awb && $awb !== '') { error_log('[eShipz] AWB from tracking_numbers[0]: ' . $awb); return (string)$awb; }
        }

        $awb = $s['files']['label']['label_meta']['awb'] ?? null;
        if ($awb && $awb !== '') { error_log('[eShipz] AWB from files.label.label_meta.awb: ' . $awb); return (string)$awb; }

        foreach (['awb_number', 'awb', 'tracking_number', 'docket_number'] as $field) {
            if (!empty($s[$field])) { error_log('[eShipz] AWB from field "' . $field . '": ' . $s[$field]); return (string)$s[$field]; }
        }

        if (!empty($s['references']) && is_array($s['references'])) {
            $ref = $s['references'][0] ?? null;
            if ($ref && $ref !== '') { error_log('[eShipz] AWB from references[0]: ' . $ref); return (string)$ref; }
        }

        if (!empty($s['order_details']['tracking_numbers'])) {
            $awb = $s['order_details']['tracking_numbers'][0] ?? null;
            if ($awb) { error_log('[eShipz] AWB from order_details.tracking_numbers[0]: ' . $awb); return (string)$awb; }
        }

        error_log('[eShipz] AWB NOT FOUND. Keys: ' . json_encode(array_keys($s)));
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
        $originPin      = '842002';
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
                    // Use admin-provided dimension if valid; otherwise garment default
            'dimension'   => (!empty($dimension['length']) && !empty($dimension['width']) && !empty($dimension['height']))
                ? ['length' => (float)$dimension['length'], 'width' => (float)$dimension['width'], 'height' => (float)$dimension['height'], 'unit' => 'cm']
                : self::GARMENT_DIMENSION,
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

   
    private function buildParcels(array $items, float $totalWeightKg, float $totalInvoiceValue, array $dimension = []): array {
        $itemCount   = max(1, count($items));
        $weightSum   = 0;
        $parcelItems = [];

        foreach ($items as $i => $item) {
            // Actual quantity ordered — critical for correct billing
            $qty = (int)($item['quantity'] ?? 1);

            // Distribute weight proportionally; last item absorbs remainder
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
                'quantity'       => $qty,  // actual quantity from order
                'price'          => [
                    'amount'   => max(1, round((float)($item['final_price'] ?? 0), 2)),
                    'currency' => 'INR',
                ],
                'weight' => ['value' => $itemWeight, 'unit' => 'kg'],
            ];
        }

        // Total quantity across all items for box count
        $totalQty = array_sum(array_column($items, 'quantity')) ?: 1;

        return [[
            'description' => 'AltMod Fashion Products',
            'box_type'    => 'custom',
            'quantity'    => 1,   // number of boxes — always 1 parcel
            // ── CORRECT GARMENT DIMENSIONS ────────────────────────────────
            // 25×20×5 cm → volumetric = 25×20×5/5000 = 0.5 KG
            // Matches actual garment weight — no volumetric surcharge
            'weight'      => ['value' => $totalWeightKg, 'unit' => 'kg'],
            // Use admin-provided dimension if valid; otherwise garment default
            'dimension'   => (!empty($dimension['length']) && !empty($dimension['width']) && !empty($dimension['height']))
                ? ['length' => (float)$dimension['length'], 'width' => (float)$dimension['width'], 'height' => (float)$dimension['height'], 'unit' => 'cm']
                : self::GARMENT_DIMENSION,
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
    // PRIVATE — HTTP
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


*/



namespace Services;

class EShipzService {

    private const API_BASE  = 'https://app.eshipz.com';
    private const API_TOKEN = '6a1fca47db8bfeb671ff7909';
    private const VENDOR_ID = '6442380247';
    private const SLUG      = 'bluedart';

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
        'lat'          => '', 'lng' => '', 'what3words' => '', 'id' => '',
    ];

    private const SERVICE_MAP = [
        'cod'    => 'eTailCODAir',
        'online' => 'eTailPrePaidAir',
    ];

    // Default garment dimensions — 25×20×5 cm → volumetric = 0.5 KG
    private const GARMENT_DIMENSION = [
        'length' => 25, 'width' => 20, 'height' => 5, 'unit' => 'cm',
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
        float $weightKg = 0.5,
        array $dimension = []
    ): array {
        $isCod       = ($order['payment_method'] === 'cod');
        $serviceType = self::SERVICE_MAP[$order['payment_method']] ?? 'eTailPrePaidAir';
        $weightKg    = max(0.001, $weightKg);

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
            'charged_weight'      => ['unit' => 'KG', 'value' => (float)$weightKg],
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
                'parcels'    => $this->buildParcels($items, $weightKg, $invoiceValue, $dimension),
            ],
            'gst_invoices' => [],
        ];

        error_log('[eShipz] Creating shipment for order: ' . $order['order_number']);
        error_log('[eShipz] Payload: ' . json_encode($payload));

        $response = $this->post('/api/v1/create-shipments', $payload);

        error_log('[eShipz] Create HTTP=' . ($response['http_code'] ?? '?') .
                  ' Body=' . json_encode($response['data'] ?? $response));

        if (!$response['success']) {
            return [
                'success' => false,
                'message' => $response['message'] ?? 'Failed to create shipment on eShipz',
            ];
        }

        $outerData    = $response['data'];
        $shipmentData = $outerData['data'] ?? $outerData;

        // eShipz internal order ID — e.g. "EZ4123120946"
        $eshipzOrderId = $shipmentData['order_id']
                      ?? $shipmentData['id']
                      ?? $shipmentData['shipment_id']
                      ?? null;

        $awbNumber   = $this->extractAwbFromData($shipmentData);
        $labelUrl    = $this->extractLabelUrl($shipmentData);
        $trackingUrl = !empty($shipmentData['tracking_link']) ? $shipmentData['tracking_link'] : null;
        $status      = $shipmentData['status'] ?? 'created';

        error_log('[eShipz] Created: eshipzOrderId=' . ($eshipzOrderId ?? 'NULL') .
                  ' AWB=' . ($awbNumber ?? 'NULL'));

        // ── If no eShipz order ID, the creation actually failed ───────────
        if (!$eshipzOrderId) {
            return [
                'success' => false,
                'message' => 'eShipz did not return a shipment ID. Shipment may not have been created.',
            ];
        }

        // ── Fetch AWB if not returned in create response ──────────────────
        if (!$awbNumber) {
            error_log('[eShipz] AWB not in create response — waiting 5s then fetching...');
            sleep(5);

            // IMPORTANT: only fetch by eShipz order ID — never by customer_reference here
            // Fetching by customer_reference at this point risks returning a PREVIOUS
            // shipment for the same order number if the order was re-shipped
            $fetched = $this->getShipmentByEshipzId($eshipzOrderId);
            error_log('[eShipz] Fetch by eshipzId result: ' . json_encode($fetched));

            if (!empty($fetched['awb_number'])) {
                $awbNumber   = $fetched['awb_number'];
                $labelUrl    = $fetched['label_url']    ?? $labelUrl;
                $trackingUrl = $fetched['tracking_url'] ?? $trackingUrl;
                $status      = $fetched['status']       ?? $status;
            } else {
                // One retry
                error_log('[eShipz] Retry after 4s...');
                sleep(4);
                $fetched2 = $this->getShipmentByEshipzId($eshipzOrderId);
                if (!empty($fetched2['awb_number'])) {
                    $awbNumber   = $fetched2['awb_number'];
                    $labelUrl    = $fetched2['label_url']    ?? $labelUrl;
                    $trackingUrl = $fetched2['tracking_url'] ?? $trackingUrl;
                    $status      = $fetched2['status']       ?? $status;
                }
            }
        }

        if ($awbNumber && !$trackingUrl) {
            $trackingUrl = 'https://www.bluedart.com/web/guest/trackdartresult?trackFor=0&trackNum=' . $awbNumber;
        }

        if (!$awbNumber) {
            error_log('[eShipz] AWB not retrieved yet. Will need sync. eShipzId=' . $eshipzOrderId);
        } else {
            error_log('[eShipz] SUCCESS — AWB: ' . $awbNumber);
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
    // PUBLIC wrappers — ShipmentController::syncAwb()
    // =========================================================================

    public function fetchAwbPublic(string $eshipzOrderId): array {
        return $this->getShipmentByEshipzId($eshipzOrderId);
    }

    public function fetchAwbByReferencePublic(string $orderNumber): array {
        return $this->getShipmentByReference($orderNumber);
    }

    // =========================================================================
    // PRIVATE — Fetch by eShipz order_id (SPECIFIC — no ambiguity)
    // Only returns a shipment matching this exact eShipz order ID
    // =========================================================================

    private function getShipmentByEshipzId(string $eshipzOrderId): array {
        // Method 1: order_id as direct query param
        $url = self::API_BASE . '/api/v1/get-shipments?' . http_build_query([
            'order_id' => $eshipzOrderId,
            'page'     => 1,
            'limit'    => 1,
        ]);
        error_log('[eShipz] GET by eshipzId (direct): ' . $url);
        $result = $this->parseGetShipmentsResponse($this->rawGet($url), $eshipzOrderId);
        if (!empty($result['awb_number'])) return $result;

        // Method 2: db_filters
        $dbFilters = urlencode(json_encode(['order_id' => ['$in' => [$eshipzOrderId]]]));
        $url2 = self::API_BASE . '/api/v1/get-shipments?page=1&limit=1&db_filters=' . $dbFilters;
        error_log('[eShipz] GET by eshipzId (db_filters): ' . $url2);
        return $this->parseGetShipmentsResponse($this->rawGet($url2), $eshipzOrderId);
    }

    // =========================================================================
    // PRIVATE — Fetch by customer_reference (used only for syncAwb, not create)
    // =========================================================================

    private function getShipmentByReference(string $orderNumber): array {
        $url = self::API_BASE . '/api/v1/get-shipments?' . http_build_query([
            'customer_reference' => $orderNumber,
            'page'               => 1,
            'limit'              => 5,
        ]);
        error_log('[eShipz] GET by reference: ' . $url);
        $result = $this->parseGetShipmentsResponse($this->rawGet($url), null);
        if (!empty($result['awb_number'])) return $result;

        $dbFilters = urlencode(json_encode(['customer_reference' => ['$in' => [$orderNumber]]]));
        $url2 = self::API_BASE . '/api/v1/get-shipments?page=1&limit=5&db_filters=' . $dbFilters;
        error_log('[eShipz] GET by reference (db_filters): ' . $url2);
        return $this->parseGetShipmentsResponse($this->rawGet($url2), null);
    }

    // =========================================================================
    // PRIVATE — Parse GET /api/v1/get-shipments response
    // $expectedEshipzId: if provided, ONLY return a match for this exact ID
    // This prevents returning a stale/previous shipment
    // =========================================================================

    private function parseGetShipmentsResponse(array $response, ?string $expectedEshipzId): array {
        $empty = [
            'awb_number'      => null,
            'eshipz_order_id' => null,
            'label_url'       => null,
            'tracking_url'    => null,
            'status'          => null,
        ];

        if (empty($response['body'])) return $empty;

        $body = $response['body'];
        error_log('[eShipz] parseGetShipmentsResponse, expectedId=' .
                  ($expectedEshipzId ?? 'any') . ' body keys: ' . implode(', ', array_keys($body)));

        $shipments = [];

        if (isset($body['data'])) {
            if (is_array($body['data']) && array_key_exists(0, $body['data'])) {
                $shipments = $body['data'];
            } elseif (isset($body['data']['data']) && is_array($body['data']['data'])) {
                $shipments = $body['data']['data'];
            } elseif (is_array($body['data']) && !empty($body['data'])) {
                if (isset($body['data']['order_id']) || isset($body['data']['tracking_numbers'])) {
                    $shipments = [$body['data']];
                }
            }
        } elseif (isset($body[0]) && is_array($body[0])) {
            $shipments = $body;
        }

        error_log('[eShipz] Shipments in response: ' . count($shipments));

        if (empty($shipments)) {
            error_log('[eShipz] No shipments found. Body: ' . json_encode($body));
            return $empty;
        }

        // If we expect a specific eShipz order ID, find that exact shipment
        if ($expectedEshipzId) {
            $matched = null;
            foreach ($shipments as $s) {
                $sid = $s['order_id'] ?? $s['id'] ?? $s['shipment_id'] ?? null;
                if ($sid === $expectedEshipzId) {
                    $matched = $s;
                    break;
                }
            }
            if (!$matched) {
                error_log('[eShipz] Expected eShipz ID ' . $expectedEshipzId .
                          ' not found in response. IDs returned: ' .
                          implode(', ', array_column($shipments, 'order_id')));
                // Return empty — don't use a wrong shipment
                return $empty;
            }
            $s = $matched;
        } else {
            $s = $shipments[0];
        }

        error_log('[eShipz] Matched shipment: ' . json_encode($s));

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
    // PRIVATE — Extract AWB from shipment object
    // =========================================================================

    private function extractAwbFromData(array $s): ?string {
        if (!empty($s['tracking_numbers']) && is_array($s['tracking_numbers'])) {
            $awb = $s['tracking_numbers'][0] ?? null;
            if ($awb && $awb !== '') { error_log('[eShipz] AWB from tracking_numbers[0]: ' . $awb); return (string)$awb; }
        }
        $awb = $s['files']['label']['label_meta']['awb'] ?? null;
        if ($awb && $awb !== '') { error_log('[eShipz] AWB from files.label.label_meta.awb: ' . $awb); return (string)$awb; }
        foreach (['awb_number', 'awb', 'tracking_number', 'docket_number'] as $f) {
            if (!empty($s[$f])) { error_log('[eShipz] AWB from field "' . $f . '": ' . $s[$f]); return (string)$s[$f]; }
        }
        if (!empty($s['references']) && is_array($s['references'])) {
            $ref = $s['references'][0] ?? null;
            if ($ref && $ref !== '') { error_log('[eShipz] AWB from references[0]: ' . $ref); return (string)$ref; }
        }
        error_log('[eShipz] AWB NOT FOUND in: ' . implode(', ', array_keys($s)));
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
        $originPin      = '842002';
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
                    'contact_name' => 'Customer', 'company_name' => '',
                    'street1'      => 'Delivery Address', 'city' => 'Destination City',
                    'state'        => 'BR', 'postal_code' => $destinationPin,
                    'country'      => 'IN', 'type' => 'residential',
                    'phone'        => '9999999999', 'email' => 'customer@altmod.in',
                ],
                'return_to' => self::PICKUP,
                'parcels' => [[
                    'description' => 'Fashion Product', 'box_type' => 'custom',
                    'weight'      => ['value' => 0.5, 'unit' => 'kg'],
                    'dimension'   => self::GARMENT_DIMENSION,
                    'items'       => [[
                        'description' => 'Fashion Product', 'origin_country' => 'IN',
                        'quantity' => 1, 'price' => ['amount' => 500, 'currency' => 'INR'],
                        'weight'   => ['value' => 0.5, 'unit' => 'kg'],
                    ]],
                ]],
            ],
        ];

        $response = $this->post('/api/v2/services', $payload);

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
    // PUBLIC — Schedule Pickup
    // API: POST /api/v1/pickup
    // $eshipzOrderId : the "EZ..." ID stored in shipments.eshipz_shipment_id
    // $pickupDatetime: format "2026-07-30T10:00:00" (ISO 8601, 24hr)
    // =========================================================================

    public function schedulePickup(string $eshipzOrderId, string $pickupDatetime): array {
        $payload = [
            'vendor_id'     => self::VENDOR_ID,
            'slug'          => self::SLUG,
            'order_id'      => [$eshipzOrderId],   // array — API expects array
            'pick_datetime' => $pickupDatetime,     // e.g. "2026-07-30T10:00:00"
        ];

        error_log('[eShipz] schedulePickup payload: ' . json_encode($payload));

        $response = $this->post('/api/v1/pickup', $payload);

        error_log('[eShipz] schedulePickup response HTTP=' . ($response['http_code'] ?? '?') .
                ' Body=' . json_encode($response['data'] ?? $response));

        if (!$response['success']) {
            return [
                'success' => false,
                'message' => $response['message'] ?? 'Failed to schedule pickup',
            ];
        }

        return [
            'success' => true,
            'message' => 'Pickup scheduled successfully for ' . $pickupDatetime,
            'data'    => $response['data'] ?? [],
        ];
    }


    // =========================================================================
    // PUBLIC — Cancel Shipment
    // API: POST /api/v1/cancel
    // $eshipzOrderId: the "EZ..." ID stored in shipments.eshipz_shipment_id
    // =========================================================================

    public function cancelShipment(string $eshipzOrderId): array {
        $payload = [
            'order_id' => [$eshipzOrderId],  // API expects array
        ];

        error_log('[eShipz] cancelShipment payload: ' . json_encode($payload));

        $response = $this->post('/api/v1/cancel', $payload);

        error_log('[eShipz] cancelShipment response HTTP=' . ($response['http_code'] ?? '?') .
                ' Body=' . json_encode($response['data'] ?? $response));

        if (!$response['success']) {
            return [
                'success' => false,
                'message' => $response['message'] ?? 'Failed to cancel shipment',
            ];
        }

        return [
            'success' => true,
            'message' => 'Shipment cancelled successfully on eShipz',
            'data'    => $response['data'] ?? [],
        ];
    }

//     // =========================================================================
// // PUBLIC — Schedule Reverse Pickup (Return with QC)
// // API: POST /api/v1/pickup
// // is_reverse: true — pickup from customer, deliver back to AltMod
// // with_qc: true — delivery man does quality check at customer location
// // =========================================================================

// public function scheduleReturnPickup(
//     string $eshipzOrderId,
//     string $pickupDatetime,
//     array  $customerAddress
// ): array {
//     // For reverse pickup, we create a new reverse shipment
//     $payload = [
//         'vendor_id'     => self::VENDOR_ID,
//         'slug'          => self::SLUG,
//         'order_id'      => [$eshipzOrderId],
//         'pick_datetime' => $pickupDatetime,
//         'is_reverse'    => true,
//         'with_qc'       => true,   // delivery man quality checks at customer site
//     ];

//     error_log('[eShipz] scheduleReturnPickup payload: ' . json_encode($payload));

//     $response = $this->post('/api/v1/pickup', $payload);

//     error_log('[eShipz] scheduleReturnPickup response HTTP=' . ($response['http_code'] ?? '?') .
//               ' Body=' . json_encode($response['data'] ?? $response));

//     if (!$response['success']) {
//         return [
//             'success' => false,
//             'message' => $response['message'] ?? 'Failed to schedule return pickup',
//         ];
//     }

//     return [
//         'success' => true,
//         'message' => 'Return pickup with QC scheduled for ' . $pickupDatetime,
//         'data'    => $response['data'] ?? [],
//     ];
// }




// ─────────────────────────────────────────────────────────────────
// ADD this method to EShipzService.php
// REPLACE the existing scheduleReturnPickup() method with this one.
// This actually creates a reverse shipment on eShipz with QC enabled,
// then schedules pickup — instead of just calling /api/v1/pickup.
// ─────────────────────────────────────────────────────────────────

    // =========================================================================
    // PUBLIC — Create Reverse Shipment with QC + Schedule Pickup
    //
    // Flow:
    //   1. POST /api/v1/create-shipments with is_reverse=true
    //      ship_from = customer address (they are the "sender" for return)
    //      ship_to   = AltMod warehouse (we receive the return)
    //   2. POST /api/v1/pickup to schedule pickup from customer
    //
    // $shipment      : the existing shipment row from DB (has ship_to_* fields
    //                  which are customer address, ship_from_* = AltMod)
    // $order         : order row (for order_number, total_amount, payment_method)
    // $pickupDatetime: "2026-07-30T10:00:00" format
    // =========================================================================

    public function scheduleReturnPickup(
        string $eshipzOrderId,
        string $pickupDatetime,
        array  $customerAddress  // ['name','address','city','state','pincode','phone']
    ): array {
        // ── STEP 1: Create reverse shipment ──────────────────────────────────
        // For a return, customer is ship_from and AltMod is ship_to
        $reversePayload = [
            'billing'            => ['paid_by' => 'shipper'],
            'vendor_id'          => self::VENDOR_ID,
            'description'        => 'BlueDart Return',
            'slug'               => self::SLUG,
            'purpose'            => 'commercial',
            'order_source'       => 'api',
            'parcel_contents'    => 'Fashion Product Return',
            'is_document'        => false,
            'service_type'       => 'eTailPrePaidAir',
            'invoice_number'     => 'RET-' . $eshipzOrderId,
            'invoice_date'       => date('d/m/Y'),
            'charged_weight'     => ['unit' => 'KG', 'value' => 0.5],
            'customer_reference' => 'RET-' . $eshipzOrderId,
            'is_cod'             => false,
            'collect_on_delivery'=> ['amount' => 0, 'currency' => 'INR'],
            'shipment' => [
                // For reverse: customer is the sender
                'ship_from' => [
                    'contact_name' => $customerAddress['name']    ?? 'Customer',
                    'company_name' => '',
                    'street1'      => $customerAddress['address'] ?? '',
                    'city'         => $customerAddress['city']    ?? '',
                    'state'        => $this->stateCode($customerAddress['state'] ?? ''),
                    'postal_code'  => $customerAddress['pincode'] ?? '',
                    'phone'        => $this->cleanPhone($customerAddress['phone'] ?? ''),
                    'email'        => 'customer@altmod.in',
                    'country'      => 'IN',
                    'type'         => 'residential',
                    'lat'          => '', 'lng' => '', 'what3words' => '', 'id' => '',
                ],
                // AltMod warehouse receives the return
                'ship_to'   => self::PICKUP,
                'return_to' => self::PICKUP,
                'is_reverse'=> true,   // ← this marks it as a reverse/return shipment
                'is_to_pay' => false,
                'parcels'   => [[
                    'description' => 'Fashion Product Return',
                    'box_type'    => 'custom',
                    'quantity'    => 1,
                    'weight'      => ['value' => 0.5, 'unit' => 'kg'],
                    'dimension'   => self::GARMENT_DIMENSION,
                    'items'       => [[
                        'description'    => 'Fashion Product Return',
                        'origin_country' => 'IN',
                        'quantity'       => 1,
                        'price'          => ['amount' => 1, 'currency' => 'INR'],
                        'weight'         => ['value' => 0.5, 'unit' => 'kg'],
                    ]],
                ]],
            ],
            'gst_invoices' => [],
        ];

        error_log('[eShipz] Creating reverse shipment. Payload: ' . json_encode($reversePayload));

        $createResponse = $this->post('/api/v1/create-shipments', $reversePayload);

        error_log('[eShipz] Reverse create response HTTP=' . ($createResponse['http_code'] ?? '?') .
                  ' Body=' . json_encode($createResponse['data'] ?? $createResponse));

        if (!$createResponse['success']) {
            return [
                'success' => false,
                'message' => 'Failed to create reverse shipment: ' .
                             ($createResponse['message'] ?? 'Unknown error'),
            ];
        }

        $outerData       = $createResponse['data'];
        $reverseData     = $outerData['data'] ?? $outerData;
        $reverseEshipzId = $reverseData['order_id']
                        ?? $reverseData['id']
                        ?? $reverseData['shipment_id']
                        ?? null;

        $reverseAwb  = $this->extractAwbFromData($reverseData);
        $reversLabel = $this->extractLabelUrl($reverseData);

        error_log('[eShipz] Reverse shipment created. eShipzId=' . ($reverseEshipzId ?? 'NULL') .
                  ' AWB=' . ($reverseAwb ?? 'NULL'));

        // ── STEP 2: Schedule pickup from customer ─────────────────────────────
        // Use the ORIGINAL eShipz order ID for scheduling pickup
        // (eShipz links the pickup to the original forward shipment)
        $pickupPayload = [
            'vendor_id'     => self::VENDOR_ID,
            'slug'          => self::SLUG,
            'order_id'      => [$reverseEshipzId ?? $eshipzOrderId],
            'pick_datetime' => $pickupDatetime,
            'is_reverse'    => true,
            'with_qc'       => true,  // quality check at customer doorstep
        ];

        error_log('[eShipz] Scheduling return pickup. Payload: ' . json_encode($pickupPayload));

        $pickupResponse = $this->post('/api/v1/pickup', $pickupPayload);

        error_log('[eShipz] Pickup schedule response HTTP=' . ($pickupResponse['http_code'] ?? '?') .
                  ' Body=' . json_encode($pickupResponse['data'] ?? $pickupResponse));

        // Even if pickup scheduling fails, the reverse shipment was created
        // so we return success with a note
        if (!$pickupResponse['success']) {
            return [
                'success'          => true, // reverse shipment created
                'pickup_scheduled' => false,
                'message'          => 'Reverse shipment created (ID: ' . ($reverseEshipzId ?? 'N/A') .
                                     ') but pickup scheduling failed: ' .
                                     ($pickupResponse['message'] ?? 'Unknown error') .
                                     '. Please schedule pickup manually from eShipz dashboard.',
                'reverse_eshipz_id' => $reverseEshipzId,
                'reverse_awb'       => $reverseAwb,
                'label_url'         => $reversLabel,
            ];
        }

        return [
            'success'           => true,
            'pickup_scheduled'  => true,
            'message'           => 'Return shipment created and pickup scheduled for ' . $pickupDatetime,
            'reverse_eshipz_id' => $reverseEshipzId,
            'reverse_awb'       => $reverseAwb,
            'label_url'         => $reversLabel,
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
            'lat'          => '', 'lng' => '', 'what3words' => '', 'id' => '',
        ];
    }

    private function buildParcels(array $items, float $totalWeightKg, float $totalInvoiceValue, array $dimension = []): array {
        // Use admin-provided dimension if all three values are valid
        $boxDimension = (
            !empty($dimension['length']) && (float)$dimension['length'] > 0 &&
            !empty($dimension['width'])  && (float)$dimension['width']  > 0 &&
            !empty($dimension['height']) && (float)$dimension['height'] > 0
        )
            ? [
                'length' => (float)$dimension['length'],
                'width'  => (float)$dimension['width'],
                'height' => (float)$dimension['height'],
                'unit'   => 'cm',
              ]
            : self::GARMENT_DIMENSION;

        error_log('[eShipz] buildParcels dimension: ' . json_encode($boxDimension));

        $itemCount   = max(1, count($items));
        $weightSum   = 0;
        $parcelItems = [];

        foreach ($items as $i => $item) {
            $qty = (int)($item['quantity'] ?? 1);
            if ($i === $itemCount - 1) {
                $itemWeight = round(max(0.001, $totalWeightKg - $weightSum), 3);
            } else {
                $itemWeight  = round($totalWeightKg / $itemCount, 3);
                $weightSum  += $itemWeight;
            }
            $parcelItems[] = [
                'description'    => substr($item['product_name'] ?? 'Fashion Product', 0, 100),
                'origin_country' => 'IN',
                'sku'            => (string)($item['product_id'] ?? ''),
                'hs_code'        => '',
                'variant'        => $item['size_name'] ?? '',
                'quantity'       => $qty,
                'price'          => ['amount' => max(1, round((float)($item['final_price'] ?? 0), 2)), 'currency' => 'INR'],
                'weight'         => ['value' => $itemWeight, 'unit' => 'kg'],
            ];
        }

        return [[
            'description' => 'AltMod Fashion Products',
            'box_type'    => 'custom',
            'quantity'    => 1,
            'weight'      => ['value' => (float)$totalWeightKg, 'unit' => 'kg'],
            'dimension'   => $boxDimension,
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
        if (isset($data['services']) && is_array($data['services'])) {
            foreach ($data['services'] as $s) {
                if (!empty($s['carrier'])) $carriers[] = strtolower($s['carrier']);
                if (!empty($s['slug']))    $carriers[] = strtolower($s['slug']);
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
    // PRIVATE — HTTP
    // =========================================================================

    private function post(string $endpoint, array $payload): array {
        $url  = self::API_BASE . $endpoint;
        $body = json_encode($payload);
        $ch   = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $body,
            CURLOPT_HTTPHEADER     => ['Content-Type: application/json', 'X-API-TOKEN: ' . self::API_TOKEN],
            CURLOPT_TIMEOUT        => 30,
            CURLOPT_SSL_VERIFYPEER => true,
        ]);
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlErr  = curl_error($ch);
        curl_close($ch);
        if ($curlErr) {
            error_log('EShipz POST cURL error: ' . $curlErr);
            return ['success' => false, 'message' => 'Network error: ' . $curlErr, 'data' => [], 'http_code' => 0];
        }
        $decoded = json_decode($response, true);
        if ($httpCode >= 200 && $httpCode < 300) {
            return ['success' => true, 'data' => $decoded ?? [], 'http_code' => $httpCode];
        }
        $errMsg = $decoded['msg'] ?? $decoded['message'] ?? ($decoded['meta']['message'] ?? null) ?? 'eShipz API error (HTTP ' . $httpCode . ')';
        error_log('EShipz POST error HTTP ' . $httpCode . ': ' . $response);
        return ['success' => false, 'message' => $errMsg, 'data' => $decoded ?? [], 'http_code' => $httpCode];
    }

    private function rawGet(string $url): array {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPGET        => true,
            CURLOPT_HTTPHEADER     => ['Content-Type: application/json', 'X-API-TOKEN: ' . self::API_TOKEN],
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
        if (strlen($phone) === 12 && str_starts_with($phone, '91')) $phone = substr($phone, 2);
        return $phone ?: '9999999999';
    }
}