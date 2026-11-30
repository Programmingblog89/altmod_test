<?php
namespace Models;

class OurStory extends Model {
    protected $table = 'our_story_content';

    // ─────────────────────────────────────────────────────────────────
    // Returns the full structured page data as a nested array
    // ─────────────────────────────────────────────────────────────────
    public function getPageData(): array {
        $rows = $this->db->query(
            "SELECT * FROM {$this->table} ORDER BY section_key ASC, sort_order ASC"
        )->fetchAll();

        $data = [
            'journey_steps'    => [],
            'mission_items'    => [],
            'vision_body'      => '',
            'create_label'     => 'What We Create',
            'create_title'     => '',
            'create_desc'      => '',
            'create_features'  => [],
            'market_cards'     => [],
            'incubation_items' => [],
            'inspires_quote'   => '',
            'milestones'       => [],
            'cta_sup'          => '',
            'cta_title'        => '',
            'cta_btn1_label'   => 'Explore Collections',
            'cta_btn1_url'     => '#',
            'cta_btn2_label'   => 'Become a Designer',
            'cta_btn2_url'     => '#',
            'footer_items'     => [],
            // ── 4 images ──────────────────────────────────────────────
            'img_hero'         => '',   // 1. Top full-width banner
            'img_mv_center'    => '',   // 2. Square image between Mission & Vision
            'img_inspires'     => '',   // 3. Rectangle beside "What Inspires Us"
            'img_cta_side'     => '',   // 4. Portrait image on CTA banner right side
        ];

        foreach ($rows as $row) {
            $sk    = $row['section_key'];
            $field = $row['field_key'];
            $val   = $row['field_value'];

            switch ($sk) {
                case 'journey_step':
                    $idx = (int)$row['sort_order'] - 1;
                    $data['journey_steps'][$idx][$field] = $val;
                    break;
                case 'mission_item':
                    $idx = (int)$row['sort_order'] - 1;
                    $data['mission_items'][$idx]['text'] = $val;
                    break;
                case 'vision':
                    $data['vision_body'] = $val;
                    break;
                case 'create':
                    $data[$field] = $val;
                    break;
                case 'create_feature':
                    $idx = (int)$row['sort_order'] - 1;
                    $data['create_features'][$idx]['label'] = $val;
                    break;
                case 'market_card':
                    $idx = (int)$row['sort_order'] - 1;
                    $data['market_cards'][$idx][$field] = $val;
                    break;
                case 'incubation_item':
                    $idx = (int)$row['sort_order'] - 1;
                    $data['incubation_items'][$idx]['label'] = $val;
                    break;
                case 'inspires':
                    $data['inspires_quote'] = $val;
                    break;
                case 'milestone':
                    $idx = (int)$row['sort_order'] - 1;
                    $data['milestones'][$idx]['label'] = $val;
                    break;
                case 'cta':
                    $data[$field] = $val;
                    break;
                case 'footer_item':
                    $idx = (int)$row['sort_order'] - 1;
                    $data['footer_items'][$idx]['label'] = $val;
                    break;
                // ── 4 image section_keys ───────────────────────────────
                case 'img_hero':
                    $data['img_hero'] = $val;
                    break;
                case 'img_mv_center':
                    $data['img_mv_center'] = $val;
                    break;
                case 'img_inspires':
                    $data['img_inspires'] = $val;
                    break;
                case 'img_cta_side':
                    $data['img_cta_side'] = $val;
                    break;
            }
        }

        return $data;
    }

    // ─────────────────────────────────────────────────────────────────
    // Upsert a single row
    // ─────────────────────────────────────────────────────────────────
    public function upsert(string $sectionKey, string $fieldKey, string $value, int $sortOrder = 0): void {
        $stmt = $this->db->prepare(
            "INSERT INTO {$this->table} (section_key, field_key, field_value, sort_order, updated_date)
             VALUES (?, ?, ?, ?, NOW())
             ON DUPLICATE KEY UPDATE field_value = VALUES(field_value), updated_date = NOW()"
        );
        $stmt->execute([$sectionKey, $fieldKey, $value, $sortOrder]);
    }

    // ─────────────────────────────────────────────────────────────────
    // Bulk save — called from controller
    // $images = ['img_hero' => 'filename.jpg', ...] — only keys with new uploads
    // ─────────────────────────────────────────────────────────────────
    public function saveAll(array $d, array $images): bool {
        try {
            // Journey steps
            foreach ([1,2,3] as $i) {
                $this->upsert('journey_step', 'step_num',    $d['journey_step_num'][$i]   ?? "0{$i}", $i);
                $this->upsert('journey_step', 'title',       $d['journey_step_title'][$i] ?? '',       $i);
                $this->upsert('journey_step', 'description', $d['journey_step_desc'][$i]  ?? '',       $i);
            }

            // Mission items
            foreach ([1,2,3,4] as $i) {
                $this->upsert('mission_item', 'text', $d['mission_item'][$i] ?? '', $i);
            }

            // Vision
            $this->upsert('vision', 'vision_body', $d['vision_body'] ?? '');

            // What We Create
            $this->upsert('create', 'create_label', $d['create_label'] ?? '');
            $this->upsert('create', 'create_title', $d['create_title'] ?? '');
            $this->upsert('create', 'create_desc',  $d['create_desc']  ?? '');
            foreach ([1,2,3,4] as $i) {
                $this->upsert('create_feature', 'label', $d['create_feature'][$i] ?? '', $i);
            }

            // Market cards
            foreach ([1,2,3,4] as $i) {
                $this->upsert('market_card', 'title',       $d['market_card_title'][$i] ?? '', $i);
                $this->upsert('market_card', 'description', $d['market_card_desc'][$i]  ?? '', $i);
            }

            // Incubation items
            foreach ([1,2,3,4,5,6] as $i) {
                $this->upsert('incubation_item', 'label', $d['incubation_item'][$i] ?? '', $i);
            }

            // Inspires quote
            $this->upsert('inspires', 'inspires_quote', $d['inspires_quote'] ?? '');

            // Milestones
            foreach ([1,2,3,4,5] as $i) {
                $this->upsert('milestone', 'label', $d['milestone'][$i] ?? '', $i);
            }

            // CTA
            $this->upsert('cta', 'cta_sup',       $d['cta_sup']        ?? '');
            $this->upsert('cta', 'cta_title',      $d['cta_title']      ?? '');
            $this->upsert('cta', 'cta_btn1_label', $d['cta_btn1_label'] ?? '');
            $this->upsert('cta', 'cta_btn1_url',   $d['cta_btn1_url']   ?? '#');
            $this->upsert('cta', 'cta_btn2_label', $d['cta_btn2_label'] ?? '');
            $this->upsert('cta', 'cta_btn2_url',   $d['cta_btn2_url']   ?? '#');

            // Footer items
            foreach ([1,2,3,4] as $i) {
                $this->upsert('footer_item', 'label', $d['footer_item'][$i] ?? '', $i);
            }

            // ── 4 images — only save if a new file was uploaded ────────
            foreach (['img_hero', 'img_mv_center', 'img_inspires', 'img_cta_side'] as $key) {
                if (!empty($images[$key])) {
                    $this->upsert($key, $key, $images[$key]);
                }
            }

            return true;
        } catch (\Exception $e) {
            return false;
        }
    }
}