<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;
use App\Services\WorkstatusService;

class WorkstatusController extends Controller
{

    protected $service;

    public function __construct(WorkstatusService $service)
    {
        $this->service = $service;
    }

    // INDEX PAGE
    public function index()
    {
        $user = $this->service->getCurrentUser();
        $index = $this->service->getIndexData();
        
        if ($user->is_admin) {
            // dd($index['datas']);

            return view('workstatus.index', [
                'datas' => $index['datas'],
                'user' => $user,
                'dateToday' => $index['dateToday']
            ]);
        }

        $progress = $this->service->getUserProgressData();
        
        return view('workstatus.index', array_merge($index, [
            'user' => $user,
            'progressData' => $progress['progressData'],
            'activityData' => $progress['activityData']
        ]));
    }


    //USER BASED ACTIVITY PROGRESS
    public function progressArea(Request $request)
    {
        $validated = $request->validate([
            'date' => 'required',
            'fromTime' => 'required',
            'toTime' => 'required',
            'description' => 'required',
        ]);

        $response = $this->service->saveProgress($validated);

        return $response->successful()
            ? redirect()->route('work.index')->with('success', 'Progress updated successfully')
            : back()->withErrors(['error' => 'Failed to save data']);
    }

    public function getProgressArea()
    {
        return response()->json($this->service->getLatestProgress());
    }


    //TASK RELATED UPDATES; SEACH AND SELECTIONSCarbon::now()->format('Y-m-d');

    public function searchTasks(Request $request)
    {
        $response = $this->service->searchTasks($request->input('query'));

        return $response->successful()
            ? response()->json($response->json())
            : response()->json([], 500);
    }


    public function getTaskDetails($id)
    {
        $task = $this->service->getTaskDetails($id);

        return $task
            ? response()->json($task)
            : response()->json(['error' => 'Task not found'], 404);
    }


    public function updateAreaForm(Request $request)
    {
        $validated = $request->validate([
            'taskId' => 'required',
            'updatesArea' => 'nullable|string',
        ]);

        $this->service->updateTaskArea(
            $validated['taskId'],
            $validated['updatesArea']
        );

        return redirect()->route('work.index')
            ->with('success', 'Work update saved successfully!');
    }

    //CREATE STORE
    public function create()
    {
        $users = $this->service->getAllUsers();

        return view('workstatus.create', compact('users'));
    }

    //STORE
    public function store(Request $request)
    {
        $validated = $request->validate([
            'work_type' => 'required',
            'description' => 'required',
            'result' => 'required',
            'days' => 'required',
            'date' => 'required',
            'type_of_duration' => 'required',
            'user_id' => 'nullable',

            'attachments' => 'nullable|array',
            'attachments.*' => 'nullable|file|max:2048',

            'subtasks' => 'nullable|array',
        ]);

        $response = $this->service->createTask(
            $request->all(),
            $request->file('attachments')
        );

        if (!$response->successful()) {
            return back()->withErrors([
                'error' => 'Failed to create work status'
            ]);
        }

        return redirect()->route('work.index')
            ->with('success', 'Work status created successfully!');
    }




    // EDIT UPDATE  
    public function edit($id)
    {
        $editData = $this->service->getEditData($id);

        $is_editable = $editData['user']->is_admin ? '' : 'readonly';

        return view('workstatus.edit', [
            'activityStatuses' => $editData['activityStatuses'],
            'taskUsers' => $editData['users'],
            'user' => $editData['user'],
            'data' => $editData['task'],
            'is_editable' => $is_editable
        ]);
    }

    public function updateEdit(Request $request, $id)
    {
        $user = $this->service->getCurrentUser();
        $existingTask = $this->service->getTaskDetails($id);

        if (!$user->is_admin && $existingTask->user->id !== $user->id) {
            abort(403);
        }

        if ($user->is_admin) {

            $validated = $request->validate([
                'work_type' => 'required',
                'description' => 'required',
                'result' => 'required',
                'days' => 'required',
                'date' => 'required',
                'user_id' => 'nullable',
                'start_time' => 'nullable',
                'end_time' => 'nullable',
                'end_date' => 'nullable',
                'attachments' => 'nullable|array',
                'attachments.*' => 'nullable|file|max:2048',
            ]);

            $payload = [
                'description' => $validated['description'],
                'workType' => strtoupper($validated['work_type']),
                'result' => strtoupper($validated['result']),
                'days' => $validated['days'],
                'date' => $validated['date'],
                'userId' => $validated['user_id'] ?? null,
                'startTime' => $validated['start_time'] ?? null,
                'endTime' => $validated['end_time'] ?? null,
                'endDate' => $validated['end_date'] ?? null,
                'subtasks' => $this->prepareSubtasksForUpdate($request)
            ];
        } else {

            $validated = $request->validate([
                'result' => 'required',
                'start_time' => 'nullable',
                'end_time' => 'nullable',
                'end_date' => 'nullable',
                'updatesArea' => 'nullable',
                'attachments' => 'nullable|array',
                'attachments.*' => 'nullable|file|max:2048',
            ]);

            $payload = [
                'updatesArea' => $validated['updatesArea'] ?? null,
                'result' => strtoupper($validated['result']),
                'startTime' => $validated['start_time'] ?? null,
                'endTime' => $validated['end_time'] ?? null,
                'endDate' => $validated['end_date'] ?? null,
                'subtasks' => $this->prepareSubtasksForUpdate($request)
            ];
        }

        $response = $this->service->updateTask(
            $id,
            $payload,
            $request->file('attachments')
        );

        if (!$response->successful()) {
            return back()->withErrors([
                'error' => 'Failed to update work status'
            ]);
        }

        return redirect()->route('work.index')
            ->with('success', 'Work status updated successfully');
    }

    private function prepareSubtasksForUpdate(Request $request)
    {
        $subtasksPayload = [];

        if ($request->has('subtasks') && is_array($request->subtasks)) {

            foreach ($request->subtasks as $subtaskData) {

                if (empty($subtaskData['id'])) {
                    continue;
                }

                $nestedPayload = [];

                if (!empty($subtaskData['nested'])) {
                    foreach ($subtaskData['nested'] as $nestedData) {
                        if (empty($nestedData['id']))
                            continue;

                        $nestedPayload[] = [
                            'id' => $nestedData['id'],
                            'subWorkResult' => $nestedData['sub_work_result'] ?? null,
                            'subWorkDescription' => $nestedData['sub_work_description'] ?? null,
                            'subWorkType' => $nestedData['sub_work_type'] ?? null,
                            'subWorkDate' => $nestedData['sub_work_date'] ?? null,
                        ];
                    }
                }

                $subtasksPayload[] = [
                    'id' => $subtaskData['id'],
                    'subWorkResult' => $subtaskData['sub_work_result'] ?? null,
                    'subWorkDescription' => $subtaskData['sub_work_description'] ?? null,
                    'nested' => $nestedPayload
                ];
            }
        }

        return $subtasksPayload;
    }



    //ADMIN CONTROLLS
    public function adminManage(Request $request)
    {
        $filters = [
            'userId' => $request->input('userId'),
            'workType' => $request->input('workType'),
            'result' => $request->input('result'),
        ];

        $data = $this->service->getAdminPanelData($filters);

        return view('auth.adminPanel', $data);
    }

    //EXPORT AND IMPORT
    public function exportPdf()
    {
        $response = $this->service->downloadPdf();

        if ($response->failed())
            abort(500);

        return response()->stream(function () use ($response) {
            $body = $response->getBody();
            while (!$body->eof()) {
                echo $body->read(1024);
                flush();
            }
        }, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="report.pdf"',
        ]);
    }


    //Export excel
    public function exportExcel()
    {
        $response = $this->service->downloadExcel();

        if ($response->failed())
            abort(500);

        return new StreamedResponse(function () use ($response) {
            $body = $response->getBody();
            while (!$body->eof()) {
                echo $body->read(1024);
                flush();
            }
        }, 200, [
            'Content-Type' =>
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' =>
            'attachment; filename="work-report.xlsx"',
        ]);
    }



    public function importExcel(Request $request)
    {
        $request->validate([
            'excel_file' => 'required|file|mimes:xlsx,xls,csv|max:10240',
        ]);

        try {
            $this->service->importExcel($request->file('excel_file'));

            return back()->with('success', 'Excel imported successfully.');
        } catch (\Exception $e) {
            return back()->withErrors([
                'error' => 'Failed to import Excel: ' . $e->getMessage()
            ]);
        }
    }
}
