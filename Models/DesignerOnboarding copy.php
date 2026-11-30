<?php
namespace Models;

class DesignerOnboarding extends Model {
    protected $table = 'designer_onboarding';

    // =========================================================================
    // Create / Get
    // =========================================================================

    public function getByDesigner($designerId) {
        $sql  = "SELECT * FROM {$this->table} WHERE designer_id = ? LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$designerId]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    public function initOnboarding($designerId) {
        // Only create if not exists
        $existing = $this->getByDesigner($designerId);
        if ($existing) return $existing['id'];

        $sql  = "INSERT INTO {$this->table} (designer_id, onboarding_status, onboarding_step) VALUES (?, 'in_progress', 1)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$designerId]);
        return $this->db->lastInsertId();
    }

    // =========================================================================
    // Step Updates
    // =========================================================================

    public function saveBusinessDetails($designerId, $data) {
        $existing = $this->getByDesigner($designerId);

        $fields = [
            'brand_name'                    => $data['brand_name'] ?? null,
            'gst_number'                    => $data['gst_number'] ?? null,
            'business_registration_number'  => $data['business_registration_number'] ?? null,
            'business_type'                 => $data['business_type'] ?? 'sole_proprietor',
            'pan_number'                    => $data['pan_number'] ?? null,
            'manufacturing_type'            => $data['manufacturing_type'] ?? 'made_to_order',
            'production_capacity'           => !empty($data['production_capacity']) ? (int)$data['production_capacity'] : null,
        ];

        if ($existing) {
            $fields['onboarding_step'] = max($existing['onboarding_step'], 2);
            return $this->dynamicUpdate($designerId, $fields);
        } else {
            $fields['designer_id']       = $designerId;
            $fields['onboarding_status'] = 'in_progress';
            $fields['onboarding_step']   = 2;
            return $this->dynamicInsert($fields);
        }
    }

    public function saveBankDetails($designerId, $data) {
        $fields = [
            'bank_account_holder' => $data['bank_account_holder'] ?? null,
            'bank_account_number' => $data['bank_account_number'] ?? null,
            'bank_name'           => $data['bank_name'] ?? null,
            'bank_ifsc'           => strtoupper(trim($data['bank_ifsc'] ?? '')),
            'bank_branch'         => $data['bank_branch'] ?? null,
        ];

        $existing = $this->getByDesigner($designerId);
        $fields['onboarding_step'] = max($existing['onboarding_step'] ?? 1, 3);
        return $this->dynamicUpdate($designerId, $fields);
    }

    public function saveShippingDetails($designerId, $data) {
        $returnSame = !empty($data['return_same_as_pickup']) ? 1 : 0;

        $fields = [
            'pickup_address'       => $data['pickup_address'] ?? null,
            'pickup_city'          => $data['pickup_city'] ?? null,
            'pickup_state'         => $data['pickup_state'] ?? null,
            'pickup_zip'           => $data['pickup_zip'] ?? null,
            'pickup_country'       => $data['pickup_country'] ?? 'India',
            'return_same_as_pickup'=> $returnSame,
            'return_address'       => $returnSame ? null : ($data['return_address'] ?? null),
            'return_city'          => $returnSame ? null : ($data['return_city'] ?? null),
            'return_state'         => $returnSame ? null : ($data['return_state'] ?? null),
            'return_zip'           => $returnSame ? null : ($data['return_zip'] ?? null),
        ];

        $existing = $this->getByDesigner($designerId);
        $fields['onboarding_step'] = max($existing['onboarding_step'] ?? 1, 4);
        return $this->dynamicUpdate($designerId, $fields);
    }

    public function signAgreement($designerId, $ip) {
        $existing = $this->getByDesigner($designerId);

        $fields = [
            'agreement_signed'      => 1,
            'agreement_signed_at'   => date('Y-m-d H:i:s'),
            'agreement_ip'          => $ip,
            'payout_schedule'       => 'biweekly',
            'commission_percentage' => 25.00,
            'onboarding_status'     => 'completed',
            'onboarding_step'       => 4,
            'onboarding_completed_at' => date('Y-m-d H:i:s'),
        ];

        return $this->dynamicUpdate($designerId, $fields);
    }

    // =========================================================================
    // Helpers
    // =========================================================================

    private function dynamicUpdate($designerId, $fields) {
        $setClauses = [];
        $params     = [];

        foreach ($fields as $col => $val) {
            $setClauses[] = "`{$col}` = ?";
            $params[]     = $val;
        }

        $setClauses[] = '`updated_at` = NOW()';
        $params[]     = $designerId;

        $sql  = "UPDATE {$this->table} SET " . implode(', ', $setClauses) . " WHERE designer_id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    private function dynamicInsert($fields) {
        $cols   = implode(', ', array_map(fn($c) => "`{$c}`", array_keys($fields)));
        $places = implode(', ', array_fill(0, count($fields), '?'));
        $sql    = "INSERT INTO {$this->table} ({$cols}) VALUES ({$places})";
        $stmt   = $this->db->prepare($sql);
        $stmt->execute(array_values($fields));
        return $this->db->lastInsertId();
    }

    public function isCompleted($designerId) {
        $onboarding = $this->getByDesigner($designerId);
        return $onboarding && $onboarding['onboarding_status'] === 'completed';
    }

    // =========================================================================
    // Admin stats
    // =========================================================================

    public function getOnboardingStats() {
        $sql  = "SELECT 
                    COUNT(CASE WHEN onboarding_status = 'pending'     THEN 1 END) AS pending,
                    COUNT(CASE WHEN onboarding_status = 'in_progress' THEN 1 END) AS in_progress,
                    COUNT(CASE WHEN onboarding_status = 'completed'   THEN 1 END) AS completed,
                    COUNT(*) AS total
                 FROM {$this->table}";
        $stmt = $this->db->query($sql);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }
}