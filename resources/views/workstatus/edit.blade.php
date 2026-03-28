@extends('layouts.mainlayout')

@section('extra-css')
    <link rel="stylesheet" href="{{ asset('css/edit.css') }}">
@endsection

@section('content')
    <div class="edit-container">
        <div class="page-header">
            <h1>Task Editor</h1>
            <p class="subtitle">Update task status and details</p>
        </div>

        <div class="dataform">
            @if (!$user->is_admin)
                <div class="data-table">
                    <div class="work-status-title">
                        <h3>
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <path d="M9 11l3 3L22 4"></path>
                                <path d="M21 12v7a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2h11"></path>
                            </svg>
                            Work Statuses: {{ $user->username }}
                        </h3>
                    </div>
                    <div class="table-wrapper">
                        <table>
                            <thead>
                                <tr>
                                    <th>Task ID</th>
                                    <th>Work Type</th>
                                    <th>Description</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th>Assigned Days</th>
                                    <th>Time Taken</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if (!empty($activityStatuses) && $activityStatuses->count() > 0)
                                    @foreach ($activityStatuses as $activity)
                                        <tr style="color: {{ $activity->color }}" class="table-row"
                                            onclick="openModal(
                                            '{{ $activity->id }}',
                                            '{{ $activity->user->username }}',
                                            '{{ $activity->workType }}',
                                            '{{ $activity->description }}',
                                            '{{ $activity->date }}',
                                            '{{ $activity->result }}',
                                            '{{ $activity->color }}')">

                                            <td><span class="id-badge">{{ $activity->id }}</span></td>
                                            <td><span class="type-badge">{{ $activity->workType }}</span></td>
                                            <td class="description-cell">{{ $activity->description }}</td>
                                            <td>{{ $activity->date }}</td>
                                            <td><span
                                                    class="status-badge status-{{ $activity->result }}">{{ $activity->result }}</span>
                                            </td>
                                            <td>{{ $activity->days }}</td>
                                            <td>{{ $activity->timeTaken }}</td>
                                        </tr>
                                    @endforeach

                                    <div class="modal" id="rowModal">
                                        <div class="modal-overlay" onclick="closeModal()"></div>
                                        <div class="modal-box">
                                            <div class="ribbon" id="m_ribbon"></div>
                                            <button class="close-btn" onclick="closeModal()" aria-label="Close">
                                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="2">
                                                    <line x1="18" y1="6" x2="6" y2="18">
                                                    </line>
                                                    <line x1="6" y1="6" x2="18" y2="18">
                                                    </line>
                                                </svg>
                                            </button>
                                            <div class="detail-card">
                                                <h3>Task Details</h3>
                                                <div class="card-grid">
                                                    <div class="card-item">
                                                        <span>Id</span>
                                                        <p id="m_id"></p>
                                                    </div>
                                                    <div class="card-item">
                                                        <span>User</span>
                                                        <p id="m_user"></p>
                                                    </div>
                                                    <div class="card-item">
                                                        <span>Work Type</span>
                                                        <p id="m_work"></p>
                                                    </div>
                                                    <div class="card-item">
                                                        <span>Date</span>
                                                        <p id="m_date"></p>
                                                    </div>
                                                    <div class="card-item wide">
                                                        <span>Description</span>
                                                        <p id="m_desc"></p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <tr class="empty-state">
                                        <td colspan="7">
                                            <div class="empty-icon">
                                                <svg width="64" height="64" viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="1.5">
                                                    <path d="M9 11l3 3L22 4"></path>
                                                    <path d="M21 12v7a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2h11"></path>
                                                </svg>
                                            </div>
                                            <h3>No pending records to show</h3>
                                            <p>All tasks are up to date</p>
                                        </td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

            <form action="{{ route('work.updateEdit', $data->id) }}" enctype="multipart/form-data" method="post"
                id="editStatusForm">
                @method('put')
                @csrf

                {{-- ensure admin-required values post even if readonly --}}
                @php
                    $parts = is_string($data->days) ? explode(' ', trim($data->days), 2) : [];
                    $type_of_duration = $parts[1] ?? 'DAYS';
                    $days_only = $parts[0] ?? $data->days;
                @endphp
                <input type="hidden" name="days" value="{{ $days_only }}">
                <input type="hidden" name="type_of_duration" value="{{ $type_of_duration }}">

                <div class="updates-title">
                    <h2>
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                        </svg>
                        Status Update <span class="task-id">{{ $data->id }}</span>
                    </h2>
                </div>

                <div class="form-container">
                    <div class="form-section-container">
                        <div class="form-section">
                            <div class="form-items">
                                <label for="user_id">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2">
                                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2">
                                        </rect>
                                    </svg>
                                    User
                                </label>
                                @if ($user->is_admin)
                                    <select name="user_id" id="user_id">
                                        @foreach ($taskUsers as $u)
                                            <option value="{{ $u->id }}" @selected($u->id == $data->user->id)>{{ $u->username }}</option>
                                        @endforeach
                                    </select>
                                @else
                                    <input type="text" name="user_id" id="user_id" value="{{ $data->user->username }}"
                                        {{ $is_editable }}>
                                @endif
                            </div>

                            <div class="form-items">
                                <label for="work_type">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2">
                                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2">
                                        </rect>
                                    </svg>
                                    Work Type
                                </label>
                                @if ($user->is_admin)
                                    <select name="work_type" id="work_type">
                                        <option value="TASK" @selected($data->workType == 'TASK')>Task</option>
                                        <option value="TESTING" @selected($data->workType == 'TESTING')>Testing</option>
                                        <option value="ERROR" @selected($data->workType == 'ERROR')>Error</option>
                                        <option value="LEARNING" @selected($data->workType == 'LEARNING')>Learning</option>
                                    </select>
                                @else
                                    <input type="text" name="work_type" id="work_type" value="{{ $data->workType }}"
                                        {{ $is_editable }}>
                                @endif
                            </div>

                            <div class="form-items">
                                <label for="description">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2">
                                        <line x1="8" y1="6" x2="21" y2="6"></line>
                                        <line x1="8" y1="12" x2="21" y2="12"></line>
                                        <line x1="8" y1="18" x2="21" y2="18"></line>
                                        <line x1="3" y1="6" x2="3.01" y2="6"></line>
                                        <line x1="3" y1="12" x2="3.01" y2="12"></line>
                                        <line x1="3" y1="18" x2="3.01" y2="18"></line>
                                    </svg>
                                    Description
                                </label>
                                <input type="text" name="description" id="description"
                                    value="{{ $data->description }}" {{ $is_editable }}>
                            </div>

                            <div class="form-items">
                                <label for="date">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2">
                                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2">
                                        </rect>
                                        <line x1="16" y1="2" x2="16" y2="6"></line>
                                        <line x1="8" y1="2" x2="8" y2="6"></line>
                                        <line x1="3" y1="10" x2="21" y2="10"></line>
                                    </svg>
                                    Date
                                </label>
                                <input type="date" name="date" id="date" value="{{ $data->date }}"
                                    {{ $is_editable }}>
                            </div>

                            <div class="form-items">
                                <label for="days">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <polyline points="12 6 12 12 16 14"></polyline>
                                    </svg>
                                    Duration
                                </label>
                                <input type="text" name="days" value="{{ $data->days }}" readonly>
                            </div>
                        </div>

                        <div class="form-section">
                            <div class="form-items">
                                <label for="start_time">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <polyline points="12 6 12 12 16 14"></polyline>
                                    </svg>
                                    Start Time
                                </label>
                                <input type="time" name="start_time" id="start_time" value="{{ $data->startTime }}">
                            </div>

                            <div class="form-items">
                                <label for="end_time">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <polyline points="12 6 12 12 16 14"></polyline>
                                    </svg>
                                    End Time
                                </label>
                                <input type="time" id="end_time" name="end_time" value="{{ $data->endTime }}">
                            </div>

                            <div class="form-items">
                                <label for="result">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2">
                                        <polyline points="9 11 12 14 22 4"></polyline>
                                        <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path>
                                    </svg>
                                    Overall Status
                                </label>
                                <select name="result" id="result">
                                    <option value="STUCK" @selected($data->result == 'STUCK')>Stuck</option>
                                    <option value="SOLVED" @selected($data->result == 'SOLVED')>Solved</option>
                                    <option value="PENDING" @selected($data->result == 'PENDING')>Pending</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="file-section">
                        <h4>
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <path
                                    d="M21.44 11.05l-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.48">
                                </path>
                            </svg>
                            Attachments
                        </h4>
                        <div class="form-items">
                            <label for="attachments">Add Files (optional)</label>
                            <div class="file-input-wrapper">
                                <input type="file" name="attachments[]" id="attachments" multiple>
                                <label for="attachments" class="file-input-label">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2">
                                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                        <polyline points="17 8 12 3 7 8"></polyline>
                                        <line x1="12" y1="3" x2="12" y2="15"></line>
                                    </svg>
                                    <span id="file-label">Choose files</span>
                                </label>
                            </div>
                        </div>

                        <h5>Current Files</h5>
                        <div class="files_container">
                            @if ($data->attachments && count($data->attachments) > 0)
                                @foreach ($data->attachments as $file)
                                    @php
                                        $baseUrl = config('services.spring.file_url');
                                        $path = $baseUrl . '/' . $file->fileUrl;
                                        $ext = strtolower(pathinfo($file->fileName, PATHINFO_EXTENSION));
                                        $isImage = in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                                    @endphp


                                    <div class="attachment-item">
                                        <a href="{{ $path }}" target="_blank">
                                            @if ($isImage)
                                                <img src="{{ $path }}" alt="image">
                                            @elseif($ext === 'pdf')
                                                <i class="fa-regular fa-file-pdf"></i>
                                            @else
                                                <i class="fa-regular fa-file"></i>
                                            @endif
                                        </a>
                                    </div>
                                @endforeach
                            @else
                                <p class="no-files">No files attached</p>
                            @endif
                        </div>
                    </div>

                    <div class="task_section">
                        <h3>
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"></path>
                                <rect x="8" y="2" width="8" height="4" rx="1" ry="1"></rect>
                            </svg>
                            Subtasks
                        </h3>
                        <div id="subtaskContainer">
                            @foreach ($data->subtasks as $sIndex => $subtask)
                                <div class="subtask-box">
                                    <div class="subtask-header" onclick="toggleDropdown(this)">
                                        <span>
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2">
                                                <polyline points="9 11 12 14 22 4"></polyline>
                                                <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path>
                                            </svg>
                                            Subtask {{ $sIndex + 1 }} - {{ $subtask->subWorkType }}
                                        </span>
                                        <span class="arrow">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2">
                                                <polyline points="6 9 12 15 18 9"></polyline>
                                            </svg>
                                        </span>
                                    </div>
                                    <div class="subtask-body">
                                        <input type="hidden" name="subtasks[{{ $sIndex }}][id]"
                                            value="{{ $subtask->id }}">
                                        <div class="form-items">
                                            <label>Work Type</label>
                                            <select name="subtasks[{{ $sIndex }}][sub_work_type]"
                                                {{ $is_editable }}>
                                                <option value="TASK" @selected($subtask->subWorkType == 'TASK')>Task</option>
                                                <option value="TESTING" @selected($subtask->subWorkType == 'TESTING')>Testing</option>
                                                <option value="ERROR" @selected($subtask->subWorkType == 'ERROR')>Error</option>
                                                <option value="LEARNING" @selected($subtask->subWorkType == 'LEARNING')>Learning</option>
                                            </select>
                                        </div>

                                        <div class="form-items">
                                            <label>Description</label>
                                            <textarea name="subtasks[{{ $sIndex }}][sub_work_description]" {{ $is_editable }}>{{ $subtask->subWorkDescription }}</textarea>
                                        </div>
                                        <div class="form-items">
                                            <label>Date</label>
                                            <input type="date" value="{{ $subtask->subWorkDate }}"
                                                name="subtasks[{{ $sIndex }}][sub_work_date]" {{ $is_editable }}>
                                        </div>
                                        <div class="form-items">
                                            <label>Result</label>
                                            <select name="subtasks[{{ $sIndex }}][sub_work_result]">
                                                <option value="STUCK" @selected($subtask->subWorkResult == 'STUCK')>Stuck</option>
                                                <option value="SOLVED" @selected($subtask->subWorkResult == 'SOLVED')>Solved</option>
                                                <option value="PENDING" @selected($subtask->subWorkResult == 'PENDING')>Pending</option>
                                            </select>
                                        </div>

                                        @if ($subtask->nested && count($subtask->nested) > 0)
                                            <div class="nested-list">
                                                @foreach ($subtask->nested as $nIndex => $nested)
                                                    <div class="nested-box">
                                                        <div class="nested-header" onclick="toggleDropdown(this)">
                                                            <span>
                                                                <svg width="14" height="14" viewBox="0 0 24 24"
                                                                    fill="none" stroke="currentColor"
                                                                    stroke-width="2">
                                                                    <circle cx="12" cy="12" r="10"></circle>
                                                                    <line x1="12" y1="8" x2="12"
                                                                        y2="16"></line>
                                                                    <line x1="8" y1="12" x2="16"
                                                                        y2="12"></line>
                                                                </svg>
                                                                Additional {{ $nIndex + 1 }} -
                                                                {{ $nested->subWorkType }}
                                                            </span>
                                                            <span class="arrow">
                                                                <svg width="14" height="14" viewBox="0 0 24 24"
                                                                    fill="none" stroke="currentColor"
                                                                    stroke-width="2">
                                                                    <polyline points="6 9 12 15 18 9"></polyline>
                                                                </svg>
                                                            </span>
                                                        </div>
                                                        <div class="nested-body">
                                                            <input type="hidden"
                                                                name="subtasks[{{ $sIndex }}][nested][{{ $nIndex }}][id]"
                                                                value="{{ $nested->id }}">
                                                            <div class="form-items">
                                                                <label>Nested Type</label>
                                                                <select
                                                                    name="subtasks[{{ $sIndex }}][nested][{{ $nIndex }}][sub_work_type]"
                                                                    {{ $is_editable }}>
                                                                    <option value="TASK" @selected($nested->subWorkType == 'TASK')>
                                                                        Task</option>
                                                                    <option value="TESTING" @selected($nested->subWorkType == 'TESTING')>
                                                                        Testing</option>
                                                                    <option value="ERROR" @selected($nested->subWorkType == 'ERROR')>
                                                                        Error</option>
                                                                    <option value="LEARNING" @selected($nested->subWorkType == 'LEARNING')>
                                                                        Learning</option>
                                                                </select>
                                                            </div>
                                                            <div class="form-items">
                                                                <label>Nested Description</label>
                                                                <textarea name="subtasks[{{ $sIndex }}][nested][{{ $nIndex }}][sub_work_description]"
                                                                    {{ $is_editable }}>{{ $nested->subWorkDescription }}</textarea>
                                                            </div>
                                                            <div class="form-items">
                                                                <label>Date</label>
                                                                <input type="date"
                                                                    value="{{ $nested->subWorkDate }}"
                                                                    name="subtasks[{{ $sIndex }}][nested][{{ $nIndex }}][sub_work_date]"
                                                                    {{ $is_editable }}>
                                                            </div>
                                                            <div class="form-items">
                                                                <label>Result</label>
                                                                <select
                                                                    name="subtasks[{{ $sIndex }}][nested][{{ $nIndex }}][sub_work_result]">
                                                                    <option value="STUCK" @selected($nested->subWorkResult == 'STUCK')>
                                                                        Stuck</option>
                                                                    <option value="SOLVED" @selected($nested->subWorkResult == 'SOLVED')>
                                                                        Solved</option>
                                                                    <option value="PENDING" @selected($nested->subWorkResult == 'PENDING')>
                                                                        Pending</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif

                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="form-actions">
                    <button type="submit" id="saveBtn" class="btn-save">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
                            <polyline points="17 21 17 13 7 13 7 21"></polyline>
                            <polyline points="7 3 7 8 15 8"></polyline>
                        </svg>
                        Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Add stagger animation to table rows
        document.addEventListener('DOMContentLoaded', function() {
            const rows = document.querySelectorAll('.table-row');
            rows.forEach((row, index) => {
                row.style.animationDelay = `${index * 0.03}s`;
            });

            // File input label update
            const fileInput = document.getElementById('attachments');
            const fileLabel = document.getElementById('file-label');
            if (fileInput && fileLabel) {
                fileInput.addEventListener('change', function() {
                    const fileCount = this.files.length;
                    if (fileCount > 0) {
                        fileLabel.textContent = fileCount === 1 ? this.files[0].name :
                            `${fileCount} files selected`;
                    } else {
                        fileLabel.textContent = 'Choose files';
                    }
                });
            }
        });

        function openModal(id, user, work, desc, date, result, color) {
            document.getElementById('m_id').textContent = id;
            document.getElementById('m_user').textContent = user;
            document.getElementById('m_work').textContent = work;
            document.getElementById('m_desc').textContent = desc;
            document.getElementById('m_date').textContent = date;

            const ribbon = document.getElementById('m_ribbon');
            ribbon.textContent = result.toUpperCase();
            if (ribbon) ribbon.style.background = color || '#666';

            const modal = document.getElementById('rowModal');
            modal.style.display = "flex";
            setTimeout(() => modal.classList.add('active'), 10);
            document.body.style.overflow = "hidden";
        }

        function closeModal() {
            const modal = document.getElementById('rowModal');
            modal.classList.remove('active');
            setTimeout(() => {
                modal.style.display = "none";
                document.body.style.overflow = "auto";
            }, 300);
        }

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') closeModal();
        });

        window.onclick = function(e) {
            if (e.target.classList.contains('modal-overlay')) {
                closeModal();
            }
        };

        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('editStatusForm');
            const saveBtn = document.getElementById('saveBtn');
            if (!form) return;

            const editableSelects = Array.from(form.querySelectorAll(
                'select[name^="subtasks"], select[name="result"], select[name="work_type"]'));

            editableSelects.forEach(sel => {
                sel.addEventListener('change', function() {
                    const box = sel.closest('.subtask-box') || sel.closest('.nested-box');
                    if (box) box.classList.add('changed');
                    saveBtn.disabled = false;
                });
            });

            form.addEventListener('submit', function(e) {
                if (saveBtn.disabled) {
                    e.preventDefault();
                    return;
                }
                if (!confirm('Save updated statuses?')) {
                    e.preventDefault();
                }
            });
        });

        function toggleDropdown(header) {
            const body = header.nextElementSibling;
            if (!body) return;

            const isOpen = body.style.display === "block";

            if (isOpen) {
                body.style.display = "none";
            } else {
                body.style.display = "block";
            }

            header.classList.toggle('active', !isOpen);
        }
    </script>
@endsection
