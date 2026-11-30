<?php

namespace App\Models;
class OfficeBearer_model extends Ci3Model {

    function __construct() {
        parent::__construct();
    }

    /**
     * Get common circulars for admin user
     * @return boolean
     */
    public function add($data) {
        $data['created_at'] = date("Y-m-d H:i:s");
        $data['created_by'] = $this->session->userdata('id');

        if (isset($data['previous_positions']) && is_array($data['previous_positions'])) {
            $data['previous_positions'] = json_encode(array_values($data['previous_positions']));
        }

        // Auto-assign default section heading if empty
        if (empty($data['section_heading']) && !empty($data['designation'])) {
            $data['section_heading'] = $this->getDefaultSectionHeadingForDesignation($data['designation']);
        }

        $this->db->insert('office_bearer', $data);
        return $this->db->insert_id();
    }

    public function getDefaultSectionHeadingForDesignation($designationIdOrName) {
        $name = '';
        if (is_numeric($designationIdOrName)) {
            $row = $this->getDesignationById($designationIdOrName);
            if ($row) $name = $row['name'];
        } else {
            $name = (string)$designationIdOrName;
        }
        $upper = strtoupper(trim($name));
        if (strpos($upper, 'PRESIDENT') !== false && strpos($upper, 'VICE') === false) {
            return 'President / General Secretary / Treasurer';
        }
        if (strpos($upper, 'GENERAL SECRETARY') !== false || strpos($upper, 'GEN SECRETARY') !== false || strpos($upper, 'GEN. SECRETARY') !== false) {
            return 'President / General Secretary / Treasurer';
        }
        if (strpos($upper, 'TREASURER') !== false) {
            return 'President / General Secretary / Treasurer';
        }
        if (strpos($upper, 'SENIOR VICE PRESIDENT') !== false || strpos($upper, 'SR. VICE PRESIDENT') !== false || strpos($upper, 'SR VICE PRESIDENT') !== false || strpos($upper, 'ASSOCIATE GENERAL SECRETARY') !== false) {
            return 'Senior Vice President / Associate General Secretary';
        }
        if (strpos($upper, 'VICE PRESIDENT') !== false) {
            return 'Vice President';
        }
        if (strpos($upper, 'SECRETARIAT') !== false || strpos($upper, 'SECRETARIATE') !== false) {
            return 'Secretariate Members';
        }
        if (strpos($upper, 'SECRETARY') !== false) {
            return 'Secretary';
        }
        return $name;
    }

    /**
     * Ensure core KPSTA designations (including Secretariate Members) exist.
     */
    public function ensureCoreDesignations(): void {
        $res = $this->db->ci4()->query(
            "SELECT id FROM office_bearer_designation WHERE UPPER(name) LIKE '%SECRETARIAT%' OR UPPER(name) LIKE '%SECRETARIATE%' LIMIT 1"
        );
        if (!$res->getRow()) {
            $this->db->ci4()->table('office_bearer_designation')->insert([
                'name' => 'SECRETARIATE MEMBERS',
                'is_single' => 0,
            ]);
        }
    }

    /**
     * Canonical metadata for the 3 separated admin leader sections.
     */
    public function getSectionMeta(string $section): array {
        $key = strtolower(trim($section));
        switch ($key) {
            case 'former':
                return [
                    'key'         => 'former',
                    'title'       => 'Former State Leaders',
                    'badge'       => 'Former State Leadership',
                    'description' => 'Manage past State Presidents, General Secretaries, and Treasurers.',
                    'level'       => 'State',
                    'is_former'   => 1,
                    'base_route'  => 'admin/former_state_leaders',
                    'public_url'  => 'former-leaders',
                    'roles'       => $this->getSectionRoleConfig('former'),
                ];
            case 'district':
                return [
                    'key'         => 'district',
                    'title'       => 'District Leaders',
                    'badge'       => 'District Leadership',
                    'description' => 'Manage District Presidents, Secretaries, and Treasurers across all 14 districts.',
                    'level'       => 'District',
                    'is_former'   => 0,
                    'base_route'  => 'admin/district_leaders',
                    'public_url'  => 'District',
                    'roles'       => $this->getSectionRoleConfig('district'),
                ];
            case 'state':
            default:
                return [
                    'key'         => 'state',
                    'title'       => 'State Leaders',
                    'badge'       => 'Active State Leadership',
                    'description' => 'Manage active State Office Bearers by designation.',
                    'level'       => 'State',
                    'is_former'   => 0,
                    'base_route'  => 'admin/state_leaders',
                    'public_url'  => 'OfficeBearer',
                    'roles'       => $this->getSectionRoleConfig('state'),
                ];
        }
    }

    /**
     * Canonical role definitions per section (single source of truth for Web, API, and Mobile).
     */
    public function getSectionRoleConfig(string $section): array {
        $key = strtolower(trim($section));
        if ($key === 'former') {
            return [
                'president' => [
                    'slug'     => 'president',
                    'label'    => 'President',
                    'match'    => ['PRESIDENT'],
                    'default'  => 'PRESIDENT',
                    'heading'  => 'President / General Secretary / Treasurer',
                    'position' => 1,
                ],
                'general-secretary' => [
                    'slug'     => 'general-secretary',
                    'label'    => 'General Secretary',
                    'match'    => ['GENERAL SECRETARY'],
                    'default'  => 'GENERAL SECRETARY',
                    'heading'  => 'President / General Secretary / Treasurer',
                    'position' => 2,
                ],
                'treasurer' => [
                    'slug'     => 'treasurer',
                    'label'    => 'Treasurer',
                    'match'    => ['TREASURER'],
                    'default'  => 'TREASURER',
                    'heading'  => 'President / General Secretary / Treasurer',
                    'position' => 3,
                ],
            ];
        }

        if ($key === 'district') {
            return [
                'president' => [
                    'slug'     => 'president',
                    'label'    => 'President',
                    'match'    => ['PRESIDENT'],
                    'default'  => 'PRESIDENT',
                    'heading'  => '',
                    'position' => 1,
                ],
                'secretary' => [
                    'slug'     => 'secretary',
                    'label'    => 'Secretary',
                    'match'    => ['GENERAL SECRETARY', 'SECRETARY'],
                    'default'  => 'GENERAL SECRETARY',
                    'heading'  => '',
                    'position' => 2,
                ],
                'treasurer' => [
                    'slug'     => 'treasurer',
                    'label'    => 'Treasurer',
                    'match'    => ['TREASURER'],
                    'default'  => 'TREASURER',
                    'heading'  => '',
                    'position' => 3,
                ],
            ];
        }

        return [
            'president' => [
                'slug'     => 'president',
                'label'    => 'President',
                'match'    => ['PRESIDENT'],
                'default'  => 'PRESIDENT',
                'heading'  => 'President / General Secretary / Treasurer',
                'position' => 1,
            ],
            'general-secretary' => [
                'slug'     => 'general-secretary',
                'label'    => 'General Secretary',
                'match'    => ['GENERAL SECRETARY'],
                'default'  => 'GENERAL SECRETARY',
                'heading'  => 'President / General Secretary / Treasurer',
                'position' => 2,
            ],
            'treasurer' => [
                'slug'     => 'treasurer',
                'label'    => 'Treasurer',
                'match'    => ['TREASURER'],
                'default'  => 'TREASURER',
                'heading'  => 'President / General Secretary / Treasurer',
                'position' => 3,
            ],
            'senior-vice-president' => [
                'slug'     => 'senior-vice-president',
                'label'    => 'Senior Vice President',
                'match'    => ['SENIOR VICE PRESIDENT', 'SENIOR VICE PRESIDENT & ASSOCIATE GENERAL SECRETARY'],
                'default'  => 'SENIOR VICE PRESIDENT',
                'heading'  => 'Senior Vice President / Associate General Secretary',
                'position' => 4,
            ],
            'associate-general-secretary' => [
                'slug'     => 'associate-general-secretary',
                'label'    => 'Associate General Secretary',
                'match'    => ['ASSOCIATE GENERAL SECRETARY', 'SENIOR VICE PRESIDENT & ASSOCIATE GENERAL SECRETARY'],
                'default'  => 'ASSOCIATE GENERAL SECRETARY',
                'heading'  => 'Senior Vice President / Associate General Secretary',
                'position' => 5,
            ],
            'vice-president' => [
                'slug'     => 'vice-president',
                'label'    => 'Vice President',
                'match'    => ['VICE PRESIDENT'],
                'default'  => 'VICE PRESIDENT',
                'heading'  => 'Vice President',
                'position' => 6,
            ],
            'secretary' => [
                'slug'     => 'secretary',
                'label'    => 'Secretary',
                'match'    => ['SECRETARY'],
                'default'  => 'SECRETARY',
                'heading'  => 'Secretary',
                'position' => 7,
            ],
            'secretariate-members' => [
                'slug'     => 'secretariate-members',
                'label'    => 'Secretariate Members',
                'match'    => ['SECRETARIATE MEMBERS', 'SECRETARIAT MEMBERS'],
                'default'  => 'SECRETARIATE MEMBERS',
                'heading'  => 'Secretariate Members',
                'position' => 8,
            ],
        ];
    }

    /**
     * Map allowed designations for a specific section: [designation_id => display_label].
     */
    public function getDesignationsForSection(string $section): array {
        $this->ensureCoreDesignations();
        $all = $this->getAllDesignation();
        $nameToId = [];
        foreach ($all as $id => $name) {
            $nameToId[strtoupper(trim((string)$name))] = (int)$id;
        }

        $roles = $this->getSectionRoleConfig($section);
        $result = [];
        foreach ($roles as $role) {
            $resolvedId = null;
            if (isset($nameToId[$role['default']])) {
                $resolvedId = $nameToId[$role['default']];
            } else {
                foreach ($role['match'] as $mName) {
                    if (isset($nameToId[$mName])) {
                        $resolvedId = $nameToId[$mName];
                        break;
                    }
                }
            }
            if ($resolvedId !== null) {
                $result[$resolvedId] = $role['label'];
            }
        }
        return $result;
    }

    /**
     * Resolve a role slug (e.g. 'president', 'secretary') to matching designation IDs.
     */
    public function resolveRoleDesignationIds(string $section, string $roleSlug): array {
        $this->ensureCoreDesignations();
        $roles = $this->getSectionRoleConfig($section);
        $slug = strtolower(trim($roleSlug));
        if ($slug === '' || !isset($roles[$slug])) {
            return [];
        }

        $all = $this->getAllDesignation();
        $matchNames = $roles[$slug]['match'];
        $ids = [];
        foreach ($all as $id => $name) {
            $upper = strtoupper(trim((string)$name));
            if (in_array($upper, $matchNames, true)) {
                $ids[] = (int)$id;
            }
        }
        return $ids;
    }

    /**
     * Apply a role slug filter cleanly onto query params for a section.
     */
    public function applySectionRoleParam(array &$param, string $section, string $roleSlug): void {
        $slug = strtolower(trim($roleSlug));
        $roles = $this->getSectionRoleConfig($section);
        if ($slug === '' || !isset($roles[$slug])) {
            return;
        }
        $ids = $this->resolveRoleDesignationIds($section, $slug);
        if ($section === 'former') {
            $param['former_role_names'] = $roles[$slug]['match'];
            $param['former_role_desig_ids'] = $ids;
        } else if (!empty($ids)) {
            $param['designation'] = $ids;
        } else {
            $param['designation'] = [-1];
        }
    }

    /**
     * Compute badge counts for 'all' and each role in a section.
     */
    public function getSectionRoleCounts(string $section, ?string $district = null): array {
        $meta = $this->getSectionMeta($section);
        $baseParam = [
            'level'     => $meta['level'],
            'is_former' => $meta['is_former'],
        ];
        if ($section === 'district' && $district !== null && $district !== '') {
            $baseParam['exact_district'] = $district;
        }

        $counts = [
            'all' => (int)$this->getAllCount($baseParam),
        ];

        foreach ($meta['roles'] as $slug => $role) {
            $roleParam = $baseParam;
            $this->applySectionRoleParam($roleParam, $section, $slug);
            $counts[$slug] = (int)$this->getAllCount($roleParam);
        }

        return $counts;
    }

    public function updatePosition($data) {
        $this->db->where(array("position" => $data['position']));
        $query = $this->db->get('office_bearer');
        if ($query->num_rows() > 0) {
            $this->db->query('UPDATE office_bearer SET position = position + 1 where position >= ' . $data['position'] . ' AND designation = ' . $data['designation']);
        }
    }

    public function getAllDesignation($param = array()) {
        $this->db->select('id, name');

        if (isset($param['limit']) && $param['limit'] == 3) {
            $this->db->where('id IN ( 1, 2, 3 )');
        }
        $this->db->order_by('id');
        $query = $this->db->get('office_bearer_designation');
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $data[$row->id] = $row->name;
            }
            return $data;
        }
        return array();
    }

    public function getAllSectionHeadings() {
        // Predefined headings in strict hierarchy order
        $defaults = array(
            'President / General Secretary / Treasurer' => 'President / General Secretary / Treasurer',
            'Senior Vice President / Associate General Secretary' => 'Senior Vice President / Associate General Secretary',
            'Senior Vice President & Associate General Secretary' => 'Senior Vice President / Associate General Secretary',
            'Vice President' => 'Vice President',
            'Secretary' => 'Secretary',
            'Secretariate Members' => 'Secretariate Members',
        );

        $this->db->select('DISTINCT(section_heading) as heading');
        $this->db->where('section_heading IS NOT NULL');
        $this->db->where('section_heading !=', '');
        $this->db->order_by('section_heading', 'ASC');
        $query = $this->db->get('office_bearer');
        $data = array();
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $data[$row->heading] = $row->heading;
            }
        }
        // Merge: defaults first, then any DB-only headings appended
        return array_merge($defaults, $data);
    }

    public function getOrAddDesignation($designation) {
        if (is_numeric($designation)) {
            $this->db->where('id', $designation);
            $query = $this->db->get('office_bearer_designation');
            if ($query->num_rows() > 0) {
                return $designation;
            }
        }
        
        $this->db->where('name', $designation);
        $query = $this->db->get('office_bearer_designation');
        if ($query->num_rows() > 0) {
            $row = $query->row();
            return $row->id;
        }

        $this->db->insert('office_bearer_designation', ['name' => $designation]);
        return $this->db->insert_id();
    }

    public function getDesignationById($id) {
        $this->db->select('id, name');
        $this->db->where('id', $id);
        $query = $this->db->get('office_bearer_designation');

        if ($query->num_rows() > 0) {
            return $query->row(0, 'array');
        }
        return false;
    }

    /**
     * Designations are shared across every office bearer, so the name has to
     * stay unique - two rows with the same name would split one section into
     * two on the public listing.
     */
    public function designationExists($name, $excludeId = false) {
        $this->db->where('name', $name);
        if ($excludeId) {
            $this->db->where('id !=', $excludeId);
        }
        $query = $this->db->get('office_bearer_designation');
        return $query->num_rows() > 0;
    }

    public function addDesignation($name) {
        $this->db->insert('office_bearer_designation', array('name' => $name));
        return $this->db->insert_id();
    }

    public function updateDesignation($id, $name) {
        $this->db->where('id', $id);
        return (bool) $this->db->update('office_bearer_designation', array('name' => $name));
    }

    public function getAll($param) {
        $param['limit'] = isset($param['limit']) ? $param['limit'] : 15;
        $param['offset'] = isset($param['offset']) ? $param['offset'] : 0;

        $this->db->select('o.id, o.name, o.phone, o.email, o.is_publish, o.image, c.name as designation, o.designation as designationId, o.section_heading, o.year, o.is_former, o.level, o.position, o.previous_positions');
        $this->db->from('office_bearer o');
        $this->db->join('office_bearer_designation c', 'o.designation = c.id', 'left');

        if (isset($param['level']) && $param['level'] !== '') {
            $this->db->where("o.level", $param['level']);
        }

        if (isset($param['exact_district']) && $param['exact_district'] !== '') {
            $this->db->where("o.section_heading", $param['exact_district']);
        }

        if (isset($param['district']) && $param['district'] !== '') {
            $this->db->group_start();
            $this->db->where("o.section_heading", $param['district']);
            $this->db->or_like("o.section_heading", $param['district']);
            $this->db->group_end();
        }

        if (isset($param['is_publish']) && $param['is_publish'] !== '') {
            $this->db->where("o.is_publish", $param['is_publish']);
        }

        // Public pages ask for published rows only, via isPublish.
        if (isset($param['isPublish']) && $param['isPublish']) {
            $this->db->where("o.is_publish", 1);
        }

        $this->applyActiveTerm($param);

        if (isset($param['is_former']) && $param['is_former'] !== '') {
            if ($param['is_former'] == 1) {
                // "Former Leaders": include rows explicitly marked former
                // OR rows that carry previous positions (active leaders who
                // held earlier roles should still appear here).
                $this->db->group_start();
                $this->db->where("o.is_former", 1);
                $this->db->or_where("(o.previous_positions IS NOT NULL AND o.previous_positions != '' AND o.previous_positions != '[]')", NULL, FALSE);
                $this->db->group_end();
            } else {
                $this->db->where("o.is_former", $param['is_former']);
            }
        }

        if (!empty($param['former_role_names'])) {
            $this->db->group_start();
            if (!empty($param['former_role_desig_ids'])) {
                $this->db->group_start();
                $this->db->where("o.is_former", 1);
                $this->db->where_in("o.designation", $param['former_role_desig_ids']);
                $this->db->group_end();
            }
            foreach ($param['former_role_names'] as $rName) {
                $upperName = strtoupper(trim((string)$rName));
                $escapedCompact = $this->db->escape('%"DESIGNATION":"' . $upperName . '"%');
                $escapedSpaced = $this->db->escape('%"DESIGNATION": "' . $upperName . '"%');
                $this->db->or_where("UPPER(COALESCE(o.previous_positions, '')) LIKE " . $escapedCompact, NULL, FALSE);
                $this->db->or_where("UPPER(COALESCE(o.previous_positions, '')) LIKE " . $escapedSpaced, NULL, FALSE);
            }
            $this->db->group_end();
        }

        if (isset($param['search']) && !empty($param['search'])) {
            $this->db->group_start();
            $this->db->like("o.name", $param['search']);
            $this->db->or_like("o.email", $param['search']);
            $this->db->or_like("o.phone", $param['search']);
            $this->db->or_like("o.section_heading", $param['search']);
            $this->db->or_like("c.name", $param['search']);
            $this->db->group_end();
        }

        if (isset($param['designation']) && !empty($param['designation'])) {
            $desigArr = is_array($param['designation']) ? $param['designation'] : explode(',', $param['designation']);
            $desigArr = array_filter($desigArr);
            if (!empty($desigArr)) {
                $this->db->where_in("o.designation", $desigArr);
            }
        }

        // Sorting options
        $sort = isset($param['sort']) ? $param['sort'] : 'position-asc';
        switch($sort) {
            case 'name-asc':
                $this->db->order_by('o.name', 'ASC');
                break;
            case 'name-desc':
                $this->db->order_by('o.name', 'DESC');
                break;
            case 'designation-asc':
                $this->db->order_by('c.name', 'ASC');
                break;
            case 'designation-desc':
                $this->db->order_by('c.name', 'DESC');
                break;
            case 'level-asc':
                $this->db->order_by('o.level', 'ASC');
                break;
            case 'level-desc':
                $this->db->order_by('o.level', 'DESC');
                break;
            case 'section-asc':
                $this->db->order_by('o.section_heading', 'ASC');
                break;
            case 'section-desc':
                $this->db->order_by('o.section_heading', 'DESC');
                break;
            case 'position-desc':
                $this->db->order_by('o.position', 'DESC');
                $this->db->order_by('o.id', 'DESC');
                break;
            // Primary office bearers read in designation order (President,
            // General Secretary, Treasurer) rather than by position.
            case 'primary':
                $this->db->order_by('o.designation', 'ASC');
                $this->db->order_by('o.position', 'ASC');
                break;
            case 'position-asc':
            default:
                if (isset($param['is_former']) && (int)$param['is_former'] === 1) {
                    // Former Leaders: ordered strictly by assigned year-based order position,
                    // NOT grouped/sequenced by President -> Secretary -> Treasurer.
                    $this->db->order_by('o.position', 'ASC');
                    $this->db->order_by('o.id', 'ASC');
                    break;
                }

                // Strict Category Designation Hierarchy:
                // 1. President / General secretary / Treasurer
                // 2. Senior Vice President / Associate General Secretary
                // 3. Vice President
                // 4. Secretary
                // 5. Secretariate Members
                // 6. Others
                $categoryCase = "
                CASE 
                    WHEN UPPER(COALESCE(o.section_heading, '')) LIKE '%PRESIDENT%TREASURER%' OR UPPER(c.name) IN ('PRESIDENT', 'GENERAL SECRETARY', 'TREASURER') THEN 1
                    WHEN UPPER(COALESCE(o.section_heading, '')) LIKE '%SENIOR VICE%' OR UPPER(COALESCE(o.section_heading, '')) LIKE '%ASSOCIATE GENERAL%' OR UPPER(c.name) LIKE '%SENIOR VICE%' OR UPPER(c.name) LIKE '%ASSOCIATE GENERAL%' THEN 2
                    WHEN UPPER(COALESCE(o.section_heading, '')) LIKE '%VICE PRESIDENT%' OR UPPER(c.name) LIKE '%VICE PRESIDENT%' THEN 3
                    WHEN (UPPER(COALESCE(o.section_heading, '')) LIKE '%SECRETARY%' AND UPPER(COALESCE(o.section_heading, '')) NOT LIKE '%GENERAL%') OR (UPPER(c.name) LIKE '%SECRETARY%' AND UPPER(c.name) NOT LIKE '%GENERAL%' AND UPPER(c.name) NOT LIKE '%ASSOCIATE%') THEN 4
                    WHEN UPPER(COALESCE(o.section_heading, '')) LIKE '%SECRETARIAT%' OR UPPER(COALESCE(o.section_heading, '')) LIKE '%SECRETARIATE%' OR UPPER(c.name) LIKE '%SECRETARIAT%' OR UPPER(c.name) LIKE '%SECRETARIATE%' THEN 5
                    ELSE 6
                END";

                $subRankCase = "
                CASE 
                    WHEN UPPER(c.name) LIKE '%PRESIDENT%' AND UPPER(c.name) NOT LIKE '%VICE%' THEN 1
                    WHEN UPPER(c.name) LIKE '%GENERAL SECRETARY%' OR UPPER(c.name) LIKE '%GEN%SECRETARY%' THEN 2
                    WHEN UPPER(c.name) LIKE '%TREASURER%' THEN 3
                    WHEN UPPER(c.name) LIKE '%SENIOR VICE PRESIDENT%' OR UPPER(c.name) LIKE '%SR%VICE%PRESIDENT%' THEN 4
                    WHEN UPPER(c.name) LIKE '%ASSOCIATE GENERAL SECRETARY%' THEN 5
                    WHEN UPPER(c.name) LIKE '%VICE PRESIDENT%' THEN 6
                    WHEN UPPER(c.name) LIKE '%SECRETARY%' AND UPPER(c.name) NOT LIKE '%GENERAL%' AND UPPER(c.name) NOT LIKE '%ASSOCIATE%' THEN 7
                    WHEN UPPER(c.name) LIKE '%SECRETARIAT%' OR UPPER(c.name) LIKE '%SECRETARIATE%' THEN 8
                    ELSE 9
                END";

                $this->db->order_by($categoryCase, 'ASC', false);
                $this->db->order_by($subRankCase, 'ASC', false);
                $this->db->order_by('o.position', 'ASC');
                $this->db->order_by('o.id', 'ASC');
                break;
        }

        $this->db->limit($param['limit'], $param['offset']);
        $query = $this->db->get();
        if ($query->num_rows() > 0) {
            return $query->result_array();
        }
        return array();
    }

    public function getAllCount($param) {
        $this->db->select('count(o.id) as count');
        $this->db->from('office_bearer o');
        $this->db->join('office_bearer_designation c', 'o.designation = c.id', 'left');

        if (isset($param['level']) && $param['level'] !== '') {
            $this->db->where("o.level", $param['level']);
        }

        if (isset($param['exact_district']) && $param['exact_district'] !== '') {
            $this->db->where("o.section_heading", $param['exact_district']);
        }

        if (isset($param['district']) && $param['district'] !== '') {
            $this->db->group_start();
            $this->db->where("o.section_heading", $param['district']);
            $this->db->or_like("o.section_heading", $param['district']);
            $this->db->group_end();
        }

        if (isset($param['is_publish']) && $param['is_publish'] !== '') {
            $this->db->where("o.is_publish", $param['is_publish']);
        }

        if (isset($param['isPublish']) && $param['isPublish']) {
            $this->db->where("o.is_publish", 1);
        }

        $this->applyActiveTerm($param);

        if (isset($param['is_former']) && $param['is_former'] !== '') {
            if ($param['is_former'] == 1) {
                $this->db->group_start();
                $this->db->where("o.is_former", 1);
                $this->db->or_where("(o.previous_positions IS NOT NULL AND o.previous_positions != '' AND o.previous_positions != '[]')", NULL, FALSE);
                $this->db->group_end();
            } else {
                $this->db->where("o.is_former", $param['is_former']);
            }
        }

        if (!empty($param['former_role_names'])) {
            $this->db->group_start();
            if (!empty($param['former_role_desig_ids'])) {
                $this->db->group_start();
                $this->db->where("o.is_former", 1);
                $this->db->where_in("o.designation", $param['former_role_desig_ids']);
                $this->db->group_end();
            }
            foreach ($param['former_role_names'] as $rName) {
                $upperName = strtoupper(trim((string)$rName));
                $escapedCompact = $this->db->escape('%"DESIGNATION":"' . $upperName . '"%');
                $escapedSpaced = $this->db->escape('%"DESIGNATION": "' . $upperName . '"%');
                $this->db->or_where("UPPER(COALESCE(o.previous_positions, '')) LIKE " . $escapedCompact, NULL, FALSE);
                $this->db->or_where("UPPER(COALESCE(o.previous_positions, '')) LIKE " . $escapedSpaced, NULL, FALSE);
            }
            $this->db->group_end();
        }

        if (isset($param['search']) && !empty($param['search'])) {
            $this->db->group_start();
            $this->db->like("o.name", $param['search']);
            $this->db->or_like("o.email", $param['search']);
            $this->db->or_like("o.phone", $param['search']);
            $this->db->or_like("o.section_heading", $param['search']);
            $this->db->or_like("c.name", $param['search']);
            $this->db->group_end();
        }

        if (isset($param['designation']) && !empty($param['designation'])) {
            $desigArr = is_array($param['designation']) ? $param['designation'] : explode(',', $param['designation']);
            $desigArr = array_filter($desigArr);
            if (!empty($desigArr)) {
                $this->db->where_in("o.designation", $desigArr);
            }
        }

        $query = $this->db->get();
        $result = $query->row(0, 'array');

        return isset($result['count']) ? $result['count'] : 0;
    }

    /**
     * Restrict a query to the term the Settings screen currently considers
     * active. Rows captured before the year field existed carry no year, so
     * they stay visible instead of blanking the public listings.
     */
    private function applyActiveTerm($param) {
        if (empty($param['active_term'])) {
            return;
        }

        $term = $param['active_term'];
        $parts = explode('-', $term);
        $startYear = (int)$parts[0];
        $endYear = isset($parts[1]) ? (int)$parts[1] : $startYear;

        $this->db->group_start();
        $this->db->where("o.year", $term);
        $this->db->or_where("o.year IS NULL", NULL, FALSE);
        $this->db->or_where("o.year", '');
        $this->db->or_where("(o.year LIKE '%-%' AND CAST(SUBSTRING_INDEX(o.year, '-', 1) AS UNSIGNED) <= {$endYear} AND CAST(SUBSTRING_INDEX(o.year, '-', -1) AS UNSIGNED) >= {$startYear})", NULL, FALSE);
        $this->db->group_end();
    }

    public function getById($id) {
        $this->db->select('id, name, phone, email, is_publish, image, designation, position, section_heading, year, is_former, level, previous_positions');
        $this->db->where(array("id" => $id));
        $query = $this->db->get('office_bearer');

        if ($query->num_rows() > 0) {
            return $query->row(0, 'array');
        }
        return false;
    }

    public function update($id, $formValues) {
        unset($formValues['id']);

        if (isset($formValues['previous_positions']) && is_array($formValues['previous_positions'])) {
            $formValues['previous_positions'] = json_encode(array_values($formValues['previous_positions']));
        }

        if (empty($formValues['is_former']) && isset($formValues['position']) && (int)$formValues['position'] <> 100) {
            $this->updatePosition($formValues);
        }

        $this->db->where(array("id" => $id));
        if ($this->db->update('office_bearer', $formValues)) {
            return true;
        }
        return false;
    }

    public function findPersonByNameAndPhone($name, $phone, $excludeId = false) {
        $name = trim((string)$name);
        $phone = trim((string)$phone);
        if ($name === '' || $phone === '') {
            return false;
        }

        $cleanPhone = preg_replace('/[^0-9]/', '', $phone);

        $this->db->select('o.id, o.name, o.phone, o.email, o.image, o.designation, c.name as designation_name, o.year, o.level, o.section_heading, o.is_former, o.previous_positions');
        $this->db->from('office_bearer o');
        $this->db->join('office_bearer_designation c', 'o.designation = c.id', 'left');
        $this->db->where('LOWER(TRIM(o.name))', mb_strtolower($name));
        $this->db->group_start();
        $this->db->where('o.phone', $phone);
        if (!empty($cleanPhone)) {
            $this->db->or_where("REPLACE(REPLACE(o.phone, ' ', ''), '-', '') =", $cleanPhone);
        }
        $this->db->group_end();
        if ($excludeId) {
            $this->db->where('o.id !=', $excludeId);
        }
        $query = $this->db->get();
        if ($query->num_rows() > 0) {
            return $query->row_array();
        }
        return false;
    }

    public function mergePositions($personId, $newPositions = array(), $extra = array()) {
        $person = $this->getById($personId);
        if (!$person) {
            return false;
        }

        $existingList = array();
        if (!empty($person['previous_positions'])) {
            $decoded = json_decode($person['previous_positions'], true);
            if (is_array($decoded)) {
                $existingList = $decoded;
            }
        }

        $makeFingerprint = function($item) {
            $desig = mb_strtolower(trim(isset($item['designation']) ? (string)$item['designation'] : ''));
            $year = mb_strtolower(trim(isset($item['year']) ? (string)$item['year'] : ''));
            $level = mb_strtolower(trim(isset($item['level']) ? (string)$item['level'] : 'State'));
            $sec = mb_strtolower(trim(isset($item['section_heading']) ? (string)$item['section_heading'] : ''));
            return "{$desig}|{$year}|{$level}|{$sec}";
        };

        $seen = array();
        $primaryDesig = '';
        $desigRow = $this->getDesignationById($person['designation']);
        if ($desigRow) {
            $primaryDesig = $desigRow['name'];
        }
        $seen[$makeFingerprint(array(
            'designation' => $primaryDesig,
            'year' => $person['year'],
            'level' => $person['level'],
            'section_heading' => $person['section_heading']
        ))] = true;

        foreach ($existingList as $k => $item) {
            $fp = $makeFingerprint($item);
            $seen[$fp] = $k;
        }

        foreach ($newPositions as $pos) {
            if (empty($pos['designation']) && empty($pos['year'])) {
                continue;
            }
            $fp = $makeFingerprint($pos);
            if (isset($seen[$fp])) {
                $k = $seen[$fp];
                if (isset($pos['is_enabled'])) {
                    $existingList[$k]['is_enabled'] = (int)$pos['is_enabled'];
                }
                if (isset($pos['position']) && is_numeric($pos['position'])) {
                    $existingList[$k]['position'] = (int)$pos['position'];
                }
            } else {
                $seen[$fp] = count($existingList);
                $existingList[] = array(
                    'designation' => trim((string)$pos['designation']),
                    'year' => trim((string)(isset($pos['year']) ? $pos['year'] : '')),
                    'level' => trim((string)(isset($pos['level']) ? $pos['level'] : 'State')),
                    'section_heading' => trim((string)(isset($pos['section_heading']) ? $pos['section_heading'] : '')),
                    'position' => isset($pos['position']) && is_numeric($pos['position']) ? (int)$pos['position'] : 25,
                    'is_enabled' => isset($pos['is_enabled']) ? (int)$pos['is_enabled'] : 1
                );
            }
        }

        $updateData = array(
            'previous_positions' => json_encode(array_values($existingList))
        );

        if (!empty($extra['image']) && empty($person['image'])) {
            $updateData['image'] = $extra['image'];
        }
        if (!empty($extra['email']) && empty($person['email'])) {
            $updateData['email'] = $extra['email'];
        }
        if (isset($extra['is_former']) && $extra['is_former'] == 1) {
            $updateData['is_former'] = 1;
        }

        $this->db->where('id', $personId);
        return $this->db->update('office_bearer', $updateData);
    }

    public function publish($id, $publish) {
        $this->db->where(array("id" => $id));
        if ($this->db->update('office_bearer', array('is_publish' => $publish))) {
            return true;
        }
        return false;
    }

    public function delete($id) {
        $this->db->where(array("id" => $id));
        if ($this->db->delete('office_bearer')) {
            return true;
        }
        return false;
    }

    public function isSingleDesignation($designation, $isFormer = 0, $level = 'State', $districtName = null, $excludeId = null) {
        if (!empty($isFormer)) {
            return false;
        }
        $this->db->where(array("is_single" => 1));
        $this->db->where(array("id" => $designation));
        $query = $this->db->get('office_bearer_designation');
        if ($query->num_rows()) {
            $this->db->where("designation", $designation);
            $this->db->where("is_former", 0);
            $this->db->where("level", $level);
            if ($level === 'District' && !empty($districtName)) {
                $this->db->where("section_heading", $districtName);
            }
            if (!empty($excludeId)) {
                $this->db->where("id !=", (int)$excludeId);
            }
            $query = $this->db->get('office_bearer');
            if ($query->num_rows()) {
                return TRUE;
            }
        }
        return false;
    }

}
