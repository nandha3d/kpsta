<?php

namespace App\Controllers\Api\V1;

use App\Models\AdayapakaSabham_model;
use App\Models\ServiceCorner_model;
use CodeIgniter\HTTP\ResponseInterface;

class ServiceController extends BaseApiController
{
    /**
     * GET /api/v1/service-corner
     */
    public function index(): ResponseInterface
    {
        $serviceModel = model(ServiceCorner_model::class);
        $rawServices = $serviceModel->getAll(['status' => 1]) ?: [];

        $items = array_map(function ($s) {
            return [
                'id'          => (int)($s['id'] ?? 0),
                'title'       => $s['title'] ?? '',
                'description' => $s['description'] ?? '',
                'icon'        => $s['icon'] ?? null,
                'status'      => (int)($s['status'] ?? 1),
                'created_at'  => $this->formatIsoDate($s['created_at'] ?? null),
            ];
        }, $rawServices);

        return $this->respondSuccess($items, 'Service corner items retrieved successfully.');
    }

    /**
     * GET /api/v1/service-corner/{id}
     */
    public function show(int $id): ResponseInterface
    {
        $serviceModel = model(ServiceCorner_model::class);
        $service = $serviceModel->getAll(['id' => $id]);

        if (!$service || empty($service['status'])) {
            return $this->respondNotFound('Service corner item not found.');
        }

        $rules = $serviceModel->getRulesByServiceId($id) ?: [];

        $formattedRules = array_map(function ($r) {
            $formLink = trim((string)($r['form_link'] ?? $r['file'] ?? ''));
            $fileUrl = null;
            if ($formLink !== '') {
                if (stripos($formLink, 'http://') === 0 || stripos($formLink, 'https://') === 0) {
                    $fileUrl = $formLink;
                } else {
                    $fileUrl = $this->formatFileUrl($formLink);
                }
            }
            $ruleContent = $r['content'] ?? $r['description'] ?? '';

            return [
                'id'          => (int)($r['id'] ?? 0),
                'rule_number' => $r['rule_number'] ?? '',
                'title'       => $r['title'] ?? '',
                'content'     => $ruleContent,
                'description' => $ruleContent,
                'file_url'    => $fileUrl,
            ];
        }, $rules);

        $serviceSummary = [
            'id'          => (int)$service['id'],
            'title'       => $service['title'] ?? '',
            'description' => $service['description'] ?? '',
            'icon'        => $service['icon'] ?? null,
        ];

        $formatted = [
            'id'          => (int)$service['id'],
            'title'       => $service['title'] ?? '',
            'description' => $service['description'] ?? '',
            'icon'        => $service['icon'] ?? null,
            'service'     => $serviceSummary,
            'rules'       => $formattedRules,
        ];

        return $this->respondSuccess($formatted, 'Service details and rules retrieved.');
    }

    /**
     * GET /api/v1/adayapaka-sabham
     */
    public function adayapakaSabham(): ResponseInterface
    {
        $model = model(AdayapakaSabham_model::class);
        $rawList = $model->getAll([
            'isPublish' => true,
            'limit'     => 200,
            'offset'    => 0,
        ]) ?: [];

        $items = array_map(function ($row) {
            $uploadType = $row['upload_type'] ?? 'file';
            $rawPath = trim((string)($row['path'] ?? ''));
            $fileUrl = null;
            if ($rawPath !== '') {
                $fileUrl = ($uploadType === 'url' || stripos($rawPath, 'http://') === 0 || stripos($rawPath, 'https://') === 0)
                    ? $rawPath
                    : $this->formatFileUrl('uploads/adayapaka_sabham/file/' . $rawPath);
            }
            $dateRaw = trim((string)($row['date'] ?? ''));
            $dateVal = ($dateRaw !== '' && $dateRaw !== '0000-00-00')
                ? $dateRaw
                : ($row['created_at'] ?? null);

            return [
                'id'           => (int)($row['id'] ?? 0),
                'title'        => $row['description'] ?? '',
                'date'         => $this->formatIsoDate($dateVal),
                'created_date' => !empty($dateVal) ? date('M Y', strtotime((string)$dateVal)) : null,
                'upload_type'  => $uploadType,
                'image_url'    => !empty($row['image']) ? $this->formatFileUrl('uploads/adayapaka_sabham/image/' . $row['image']) : null,
                'file_url'     => $fileUrl,
            ];
        }, $rawList);

        return $this->respondSuccess($items, 'Adayapaka Sabham items retrieved successfully.');
    }
}
