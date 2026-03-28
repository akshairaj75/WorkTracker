<?php

namespace App\Services;

use Carbon\Carbon;


class WorkstatusService
{

    protected $api;

    public function __construct(SpringApiService $api)
    {
        $this->api = $api;
    }

    public function getCurrentUser()
    {
        return json_decode($this->api->get('/me')->body());
    }

    public function getAllUsers()
    {
        return json_decode($this->api->get('/admin/users')->body());
    }

    public function getIndexData()
    {
        $response = $this->api->get('/workstatus/data');
        return [
            'datas' => json_decode($response),
            'dateToday' => $response->header('todayDate')
        ];
    }

    public function getUserProgressData()
    {
        return [
            'progressData' => json_decode($this->api->get('/workstatus/activity/progress')->body()),
            'activityData' => json_decode($this->api->get('/workstatus/progress/latest-activity')->body())
        ];
    }

    /*----------------
        PROGRESS AREA 
    ------------------*/

    public function saveProgress(array $data)
    {
        return $this->api->post('/workstatus/activity/progress', $data);
    }

    public function getLatestProgress()
    {
        return json_decode($this->api->get('/workstatus/progress/latest-activity')->body());
    }

    /*--------------------------
        TASK METHODS
    ----------------------------*/

    public function searchTasks($query)
    {
        return $this->api->get('/workstatus/task/progress/search?query=' . urlencode($query));
    }

    public function getTaskDetails($id)
    {
        return json_decode($this->api->get('/workstatus/' . $id)->body());
    }

    public function updateTaskArea($taskId, $updatesArea)
    {
        return $this->api->multipart(
            "/workstatus/{$taskId}",
            ['updatesArea' => $updatesArea],
            null,
            'put'
        );
    }

    /* =========================
        CREATE TASK
    ==========================*/

    public function createTask(array $data, $files = null)
    {
        $payload = $this->buildPayload($data);
        return $this->api->multipart('/admin/create', $payload, $files);
    }

    /* =========================
        UPDATE TASK
    ==========================*/

    public function getEditData($id)
    {
        $user = $this->getCurrentUser();
        $users = [];

        if ($user && $user->is_admin) {
            $users = json_decode($this->api->get('/admin/users')->body());
        }
        $task = json_decode($this->api->get('/workstatus/' . $id)->body());
        $activityStatuses = collect(
            json_decode(
                $this->api->get('/workstatus/pending-stuck')->body()
            )
        );

        return [
            'user' => $user,
            'task' => $task,
            'users' => $users,
            'activityStatuses' => $activityStatuses
        ];
    }

    public function updateTask($id, array $payload, $files = null)
    {
        return $this->api->multipart("/workstatus/{$id}", $payload, $files, 'put');
    }

    /* =========================
        ADMIN METHODS
    ==========================*/

    public function getAdminPanelData($filters)
    {
        $params = array_filter([
            'userId'   => $filters['userId'] ?? null,
            'workType' => isset($filters['workType']) ? strtoupper($filters['workType']) : null,
            'result'   => isset($filters['result']) ? strtoupper($filters['result']) : null,
        ]);

        return [
            'users' => json_decode($this->api->get('/admin/users')->body()),
            'datas' => json_decode(
                $this->api->get('/admin/workstatus?' . http_build_query($params))->body()
            ),
            'now' => Carbon::now()
        ];
    }

    /* =========================
        EXPORT / IMPORT
    ==========================*/

    public function downloadPdf()
    {
        return $this->api->get('/admin/report/download');
    }

    public function downloadExcel()
    {
        return $this->api->get('/admin/report/download/excel');
    }

    public function importExcel($file)
    {
        return $this->api->uploadExcel('/admin/report/import-excel', $file);
    }

    /* =========================
        PRIVATE HELPERS
    ==========================*/

    private function buildPayload(array $data)
    {
        $subtasks = $data['subtasks'] ?? [];
        $apiSubtasks = [];

        foreach ($subtasks as $subtask) {

            $top = [
                'subWorkType' => strtoupper($subtask['sub_work_type'] ?? ''),
                'subWorkResult' => strtoupper($subtask['sub_work_result'] ?? ''),
                'subWorkDescription' => $subtask['sub_work_description'] ?? null,
                'subWorkDate' => $subtask['sub_work_date'] ?? null,
                'nested' => [],
            ];

            if (!empty($subtask['nested'])) {
                foreach ($subtask['nested'] as $nested) {
                    $top['nested'][] = [
                        'subWorkType' => strtoupper($nested['sub_work_type'] ?? ''),
                        'subWorkResult' => strtoupper($nested['sub_work_result'] ?? ''),
                        'subWorkDescription' => $nested['sub_work_description'] ?? null,
                        'subWorkDate' => $nested['sub_work_date'] ?? null,
                    ];
                }
            }

            $apiSubtasks[] = $top;
        }

        return [
            'description' => $data['description'] ?? null,
            'workType' => strtoupper($data['work_type'] ?? ''),
            'result' => strtoupper($data['result'] ?? ''),
            'days' => $data['days'] ?? null,
            'typeOfDuration' => strtoupper($data['type_of_duration'] ?? ''),
            'date' => $data['date'] ?? null,
            'userId' => $data['user_id'] ?? null,
            'subtasks' => $apiSubtasks,
            'attachments' => []
        ];
    }
}
