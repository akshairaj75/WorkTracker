@extends('layouts.mainlayout')

@section('extra-css')
    <link rel="stylesheet" href="{{ asset('css/index.css') }}">
@endsection


@section('content')
    <div class="welcome-header">
        <h2>Welcome <span class="username-highlight">{{ $user->username }}</span></h2>
    </div>


    @if (@session('success'))
        <div class="alert-success">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                <polyline points="22 4 12 14.01 9 11.01"></polyline>
            </svg>
            <span>Creation success</span>
        </div>
    @endif


    <div class="task-manage">
        @if ($user->is_admin)
            <div class="admin-dashboard">
                <h3 class="dashboard-title">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2">
                        <rect x="3" y="3" width="7" height="7"></rect>
                        <rect x="14" y="3" width="7" height="7"></rect>
                        <rect x="14" y="14" width="7" height="7"></rect>
                        <rect x="3" y="14" width="7" height="7"></rect>
                    </svg>
                    Admin Dashboard
                </h3>

                <div class="admin-actions">
                    <div class="action-group">
                        <a href="{{ route('work.create') }}" class="btn btn-primary">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <line x1="12" y1="5" x2="12" y2="19"></line>
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                            </svg>
                            Create New
                        </a>
                        <a href="{{ route('work.adminManage') }}" class="btn btn-secondary">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <circle cx="12" cy="12" r="3"></circle>
                                <path
                                    d="M12 1v6m0 6v6m8.66-15l-3 5.196M8.34 15.804L5.34 21M23 12h-6m-6 0H1m20.66 8l-3-5.196M8.34 8.196L5.34 3">
                                </path>
                            </svg>
                            Admin Panel
                        </a>
                    </div>

                    <div class="action-group">
                        <div class="export-buttons">
                            <a href="{{ route('work.exportPdf') }}" class="btn btn-export">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                    <polyline points="14 2 14 8 20 8"></polyline>
                                </svg>
                                Export PDF
                            </a>
                            <a href="{{ route('work.exportExcel') }}" class="btn btn-export">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                    <polyline points="14 2 14 8 20 8"></polyline>
                                    <line x1="16" y1="13" x2="8" y2="13"></line>
                                    <line x1="16" y1="17" x2="8" y2="17"></line>
                                </svg>
                                Export Excel
                            </a>
                        </div>
                        <form class="import-form" action="{{ route('workstatus.import') }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            <label for="file-upload" class="file-label">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                    <polyline points="17 8 12 3 7 8"></polyline>
                                    <line x1="12" y1="3" x2="12" y2="15"></line>
                                </svg>
                                <span id="file-name">Choose file</span>
                            </label>
                            <input type="file" name="excel_file" accept=".xlsx, .xls" id="file-upload" required>
                            <button type="submit" class="btn btn-import">Import Excel</button>
                        </form>
                    </div>
                </div>
            </div>
        @else
            <div class="admin-dashboard user-dashboard">
                <h3 class="dashboard-title">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2">
                        <rect x="3" y="3" width="7" height="7"></rect>
                        <rect x="14" y="3" width="7" height="7"></rect>
                        <rect x="14" y="14" width="7" height="7"></rect>
                        <rect x="3" y="14" width="7" height="7"></rect>
                    </svg>
                    Dashboard
                </h3>
            </div>
        @endif

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Date</th>
                        <th>Type</th>
                        <th>Assigned User</th>
                        <th>Description</th>
                        <th>Status</th>
                        <th>Attachments</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @if (count($datas) > 0)
                        @foreach ($datas as $index => $data)
                            <tr class="table-row">
                                <td><span class="id-badge">{{ $index + 1 }}</span></td>
                                <td>{{ $data->date }}</td>
                                <td><span class="type-badge">{{ $data->workType }}</span></td>
                                <td><strong>{{ $data->user->username }}</strong></td>
                                <td class="description-cell">{{ $data->description }}</td>
                                <td><span class="status-badge status-{{ $data->result }}">{{ $data->result }}</span></td>
                                <td class="attachments-cell">
                                    <div class="attachments-scroll">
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
                                                        <img src="{{ $path }}" alt="image"
                                                            title="{{ $file->fileName }}">
                                                    @elseif($ext === 'pdf')
                                                        <i class="fa-regular fa-file-pdf"></i>
                                                    @else
                                                        <i class="fa-regular fa-file"></i>
                                                    @endif
                                                </a>
                                            </div>
                                        @endforeach
                                    </div>
                                </td>
                                <td>
                                    @if ($user->is_admin)
                                        <a href="{{ route('work.edit', $data->id) }}" class="action-btn btn-update">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2">
                                                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                            </svg>
                                            Update
                                        </a>
                                    @else
                                        <a href="{{ route('work.edit', $data->id) }}" class="action-btn btn-view">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2">
                                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                                <circle cx="12" cy="12" r="3"></circle>
                                            </svg>
                                            View
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr class="empty-state">
                            <td colspan="8">
                                <div class="empty-icon">
                                    <svg width="64" height="64" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="1.5">
                                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2">
                                        </rect>
                                        <line x1="9" y1="9" x2="15" y2="9"></line>
                                        <line x1="9" y1="15" x2="15" y2="15"></line>
                                    </svg>
                                </div>
                                <h3>No records to show</h3>
                                <p>Start by creating your first task</p>
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>


        @if (!$user->is_admin)
            <div class="updation-forms">

                <h1 class="section-title">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2">
                        <path
                            d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z">
                        </path>
                    </svg>
                    Updates Area
                </h1>

                <div class="activity-progress-container">
                    <h3 class="subsection-title">Todays Activity Progress</h3>
                    <form action="{{ route('work.progressArea') }}" class="activity-form-container" method="POST">
                        @csrf
                        <div class="activity-form">
                            <div class="form-items">
                                <label for="act_date">Date</label>
                                @if ($activityData != null)
                                    <input type="date" name="date" value="{{ $activityData->date }}" required>
                                @else
                                    <input type="date" name="date" value="{{$dateToday}}">
                                @endif
                            </div>

                            <div class="form-items">
                                <label for="from-time">From</label>
                                @if ($activityData != null)
                                    <input type="time" name="fromTime" value="{{ $activityData->fromTime }}" required>
                                @else
                                    <input type="time" name="fromTime" value="" required>
                                @endif
                            </div>

                            <div class="form-items">
                                <label for="to-time">To</label>
                               @if ($activityData != null)
                                    <input type="time" name="toTime" value="{{ $activityData->toTime }}">
                                @else
                                    <input type="time" name="toTime" value="">
                                @endif
                            </div>
                        </div>

                        <div class="activity-interactions">
                            <div class="activity-text-area">
                                <label for="activity-text-area">Progress Description</label>
                                <textarea name="description" id="activity-text-area" rows="7"
                                    placeholder="Write your activity updates here..."></textarea>
                                <button type="submit" class="btn btn-submit">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2">
                                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
                                        <polyline points="17 21 17 13 7 13 7 21"></polyline>
                                        <polyline points="7 3 7 8 15 8"></polyline>
                                    </svg>
                                    Save Progress
                                </button>
                            </div>

                            <div class="progress-details">
                                <h5 class="recent-updates">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2">
                                        <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline>
                                    </svg>
                                    Recent Updates
                                </h5>

                                @forelse($progressData ?? [] as $data)
                                    <div class="update-item">
                                        {{-- <strong class="update-time">{{ $data->updatedAt }}</strong> --}}
                                        <strong class="update-time">{{ \Carbon\Carbon::parse($data->updatedAt)->format('M d, Y h:i A')  }}</strong>
                                        <p class="update-text">{{ $data->description }}</p>
                                    </div>
                                @empty
                                    <p class="no-updates">No progress updates yet...</p>
                                @endforelse
                            </div>
                        </div>
                    </form>
                </div>


                <form action="{{ route('work.updateAreaForm') }}" method="POST" class="task-update-form">
                    @csrf
                    <h3 class="subsection-title">Task Progress Updates</h3>

                    <div class="user-text-area">

                        <div class="search-box">
                            <label for="taskDropdown">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2">
                                    <circle cx="11" cy="11" r="8"></circle>
                                    <path d="m21 21-4.35-4.35"></path>
                                </svg>
                                Select Task
                            </label>
                            <select name="taskId" id="taskDropdown"></select>
                        </div>

                        <div class="progressbar" id="progressWrapper">

                            <div class="progress-grid">
                                <div class="progress-textarea-wrapper">
                                    <label for="textArea">Update Status</label>
                                    <textarea name="updatesArea" id="textArea" rows="7" placeholder="Write task updates here..."></textarea>
                                </div>

                                <div class="task-details" id="taskDetails">
                                    <h5>
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2">
                                            <circle cx="12" cy="12" r="10"></circle>
                                            <line x1="12" y1="16" x2="12" y2="12"></line>
                                            <line x1="12" y1="8" x2="12.01" y2="8"></line>
                                        </svg>
                                        Task Details
                                    </h5>
                                    <div class="detail-item">
                                        <strong>Description:</strong>
                                        <span id="detailDescription"></span>
                                    </div>
                                    <div class="detail-item">
                                        <strong>Date:</strong>
                                        <span id="detailDate"></span>
                                    </div>
                                    <div class="detail-item">
                                        <strong>Type:</strong>
                                        <span id="detailType"></span>
                                    </div>
                                    <div class="detail-item">
                                        <strong>Status:</strong>
                                        <span id="detailStatus"></span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <button id="saveText" type="submit" class="btn btn-submit">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
                                <polyline points="17 21 17 13 7 13 7 21"></polyline>
                                <polyline points="7 3 7 8 15 8"></polyline>
                            </svg>
                            Save Updates
                        </button>
                    </div>
                </form>
            </div>
        @endif

        <script>
            // Add stagger animation to table rows on load
            document.addEventListener('DOMContentLoaded', function() {
                const rows = document.querySelectorAll('.table-row');
                rows.forEach((row, index) => {
                    row.style.animationDelay = `${index * 0.03}s`;
                });

                // File upload name display
                const fileInput = document.getElementById('file-upload');
                const fileName = document.getElementById('file-name');
                if (fileInput && fileName) {
                    fileInput.addEventListener('change', function() {
                        if (this.files && this.files[0]) {
                            fileName.textContent = this.files[0].name;
                        } else {
                            fileName.textContent = 'Choose file';
                        }
                    });
                }
            });

            $(document).ready(function() {

                //DROPDOWN
                $('#taskDropdown').select2({
                    placeholder: 'Search for a task...',
                    allowClear: true,
                    width: '100%',
                    ajax: {
                        url: "{{ route('work.search') }}",
                        dataType: 'json',

                        data: function(params) {
                            return {
                                query: params.term
                            };
                        },
                        processResults: function(data) {
                            return {
                                results: data.map(task => ({
                                    id: task.id,
                                    text: task.description,
                                }))
                            };
                        },
                        cache: true
                    }
                });


                //DROPDOWN LIST
                $('#taskDropdown').val(null).trigger('change');

                $('#taskDropdown').on('select2:open', function() {
                    if (!$('#taskDropdown').val()) {
                        $('#taskDropdown').val(null).trigger('change');
                    }
                });

                $('#taskDropdown').on('select2:select', function(e) {
                    let data = e.params.data;
                    $('#textArea').val('Loading...');
                    $('#taskDetails').hide();

                    //ON SELECTION; FETCH DATA
                    $.ajax({
                        url: "/work/get-task-details/" + data.id,
                        type: "GET",
                        success: function(response) {
                            $('#textArea').val(response.updatesArea ?? '');
                            $('#detailDescription').text(response.description ?? '');
                            $('#detailDate').text(response.date ?? '');
                            $('#detailType').text(response.workType ?? '');
                            $('#detailStatus').text(response.result ?? '');
                            $('#progressWrapper').fadeIn(300);
                            $('#taskDetails').fadeIn(300);
                        },
                        error: function() {
                            $('#taskDetails').hide();
                            $('#progressWrapper').fadeOut(300);
                        }
                    });
                });


                //ON CLEAR
                $('#taskDropdown').on('select2:clear', function() {
                    $('#textArea').val('');
                    $('#taskDetails').fadeOut(200);
                    $('#progressWrapper').fadeOut(300);
                });

                //PROGRESS AREA
                $.ajax({
                    url: "/work/get-progress/",
                    type: "GET",
                    success: function(response) {
                        if (response && response.description) {

                            $('#activity-text-area').text(response.description);
                        }
                    }
                })
            });
        </script>

    @endsection
