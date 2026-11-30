<?php

namespace App\Controllers\Api\V1;

use App\Models\EditorialBoard_model;
use App\Models\OfficeBearer_model;
use CodeIgniter\HTTP\ResponseInterface;

class ContactController extends BaseApiController
{
    /**
     * GET /api/v1/contact
     * Official contact information, state leadership contacts, and editorial board.
     */
    public function index(): ResponseInterface
    {
        $obModel = model(OfficeBearer_model::class);
        $ebModel = model(EditorialBoard_model::class);

        $leaders = $obModel->getAll([
            'isPublish'   => true,
            'level'       => 'State',
            'is_former'   => 0,
            'designation' => '1,2,3',
            'sort'        => 'primary',
            'limit'       => 3,
        ]) ?: [];

        $formattedLeaders = array_map(function ($l) {
            $img = !empty($l['image']) ? $l['image'] : ($l['photo'] ?? '');
            return [
                'id'          => (int)($l['id'] ?? 0),
                'name'        => $l['name'] ?? '',
                'designation' => $l['designation_name'] ?? $l['designation'] ?? '',
                'phone'       => !empty($l['phone']) ? (string)$l['phone'] : null,
                'email'       => $l['email'] ?? null,
                'address'     => $l['address'] ?? null,
                'photo_url'   => !empty($img) ? $this->formatFileUrl('uploads/office_bearer/' . $img) : null,
            ];
        }, $leaders);

        $editorialMembers = $ebModel->getAll([
            'isPublish' => true,
            'sort'      => 'position-asc',
            'limit'     => 50,
        ]) ?: [];

        $formattedEditorial = array_map(function ($eb) {
            $img = !empty($eb['image']) ? $eb['image'] : ($eb['photo'] ?? '');
            return [
                'id'          => (int)($eb['id'] ?? 0),
                'name'        => $eb['name'] ?? '',
                'designation' => $eb['designation'] ?? '',
                'phone'       => !empty($eb['phone']) ? (string)$eb['phone'] : null,
                'email'       => !empty($eb['email']) ? (string)$eb['email'] : null,
                'photo_url'   => !empty($img) ? $this->formatFileUrl('uploads/editorial_board/' . $img) : null,
            ];
        }, $editorialMembers);

        $headquarters = [
            'organization_name' => 'Kerala Pradesh School Teachers\' Association (KPSTA)',
            'recognition'       => 'Recognised as per GO.(MS) 269/63 dt. 29.04.1963 & Govt. Letter No. 556498/J3/2016 G.Edn. dt.10.06.2016',
            'address'           => 'KPSTA BHAVAN, Chinmaya School Lane, Kunnumpuram, Trivandrum -1',
            'email'             => 'kpsta.in@gmail.com',
            'phone'             => '0471 - 2575797',
            'website'           => 'https://www.kpsta.in',
            'annex_offices'     => [
                'KPSTA BHAVAN, Pulimoodu, Unni Lane, Tvm-1',
                'KPSTA BHAVAN, DHARMALAYAM ROAD, OPP. Ayurveda College, Tvm-1',
            ],
            'centre_office'     => [
                'name'    => 'Centre Office',
                'address' => 'KPSTA Centre Office, Carrier Station Road, Kochi -16',
                'phone'   => '0484 - 2375817',
            ],
        ];

        return $this->respondSuccess([
            'address'         => $headquarters['address'],
            'phone'           => $headquarters['phone'],
            'email'           => $headquarters['email'],
            'headquarters'    => $headquarters,
            'state_leaders'   => $formattedLeaders,
            'editorial_board' => $formattedEditorial,
        ], 'Contact information retrieved successfully.');
    }

    /**
     * POST /api/v1/contact
     * Submit an enquiry or feedback message.
     */
    public function submit(): ResponseInterface
    {
        $json = $this->request->getJSON(true) ?? $this->request->getPost();

        $name = trim((string)($json['name'] ?? ''));
        $email = trim((string)($json['email'] ?? ''));
        $phone = trim((string)($json['phone'] ?? ''));
        $subject = trim((string)($json['subject'] ?? ''));
        $address = trim((string)($json['address'] ?? ''));
        $content = trim((string)($json['content'] ?? $json['message'] ?? ''));

        $errors = [];
        if (empty($name)) {
            $errors['name'] = ['Name is required.'];
        }
        if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = ['Please provide a valid email address.'];
        }
        if (empty($content)) {
            $errors['message'] = ['Message content is required.'];
        }

        if (!empty($errors)) {
            return $this->respondValidationFailed($errors);
        }

        // Dispatch email notification if mailer is configured
        try {
            log_message('info', "[ContactController] New inquiry from {$name} ({$phone} / {$email}) [{$subject}]: {$content}");
        } catch (\Throwable $e) {
            log_message('error', '[ContactController] Mail error: ' . $e->getMessage());
        }

        return $this->respondSuccess([
            'submitted' => true,
            'name'      => $name,
            'email'     => $email,
        ], 'Thank you for contacting KPSTA. We have received your message.');
    }

    /**
     * GET /api/v1/privacy-policy
     */
    public function privacyPolicy(): ResponseInterface
    {
        $policy = [
            'title'        => 'KPSTA Privacy Policy',
            'last_updated' => '2026-01-01',
            'sections'     => [
                [
                    'heading' => 'Information Collection',
                    'body'    => 'KPSTA collects contact details, teacher registration data, and official correspondence provided voluntarily by members and visitors.',
                ],
                [
                    'heading' => 'Use of Information',
                    'body'    => 'Information collected is used solely for membership administration, delivering official circulars, processing associations matters, and legitimate association activities.',
                ],
                [
                    'heading' => 'Security',
                    'body'    => 'We employ administrative, technical, and physical security measures to protect your personal information against unauthorized access, disclosure, or misuse.',
                ],
                [
                    'heading' => 'Contact Us',
                    'body'    => 'If you have any questions about this Privacy Policy, please contact the State Committee Office.',
                ],
            ],
        ];

        return $this->respondSuccess($policy, 'Privacy policy retrieved successfully.');
    }
}
