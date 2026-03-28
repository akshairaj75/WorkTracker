@extends('layouts.mainlayout')


@section('extra-css')
    <link rel="stylesheet" href="{{ asset('css/adminPanel.css') }}">
@endsection


@section('content')

    <div class="page-header">
        <H1>Admin Panel</H1>
        <p class="subtitle">Monitor and manage work statuses</p>
    </div>


    <div class="work-status">
        <div class="work-status-title">
            <div class="title-section">
                <h3>Work Statuses</h3>
                <span class="timestamp">{{ $now }}</span>
            </div>
            <div class="form">
                <form class="filter-icons">
                    <div class="filter-group">
                        <label for="user_id">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg>
                        </label>
                        <select name="userId" id="user_id" onchange="this.form.submit()">
                            <option value="">All users</option>
                            @foreach ($users as $u)
                                <option value="{{ $u->id }}" {{ request('userId') == $u->id ? 'selected' : '' }}>
                                    {{ $u->username }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="filter-group">
                        <label for="workType">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                                <line x1="9" y1="9" x2="15" y2="9"></line>
                                <line x1="9" y1="15" x2="15" y2="15"></line>
                            </svg>
                        </label>
                        <select name="workType" id="work_type" onchange="this.form.submit()">
                            <option value="">All tasks</option>
                            <option value="TASK" {{ request('workType') == 'TASK' ? 'selected' : '' }}>Task</option>
                            <option value="TESTING" {{ request('workType') == 'TESTING' ? 'selected' : '' }}>Testing</option>
                            <option value="LEARNING" {{ request('workType') == 'LEARNING' ? 'selected' : '' }}>Learning
                            </option>
                            <option value="ERROR" {{ request('workType') == 'ERROR' ? 'selected' : '' }}>Error</option>
                        </select>
                    </div>

                    <div class="filter-group">
                        <label for="result">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10"></circle>
                                <path d="M12 6v6l4 2"></path>
                            </svg>
                        </label>
                        <select name="result" id="result" onchange="this.form.submit()">
                            <option value="">All status</option>
                            <option value="PENDING" {{ request('result') == 'PENDING' ? 'selected' : '' }}>Pending</option>
                            <option value="SOLVED" {{ request('result') == 'SOLVED' ? 'selected' : '' }}>Solved</option>
                            <option value="STUCK" {{ request('result') == 'STUCK' ? 'selected' : '' }}>Stuck</option>
                        </select>
                    </div>
                </form>

            </div>
        </div>
        <div class="data-table">
            <table>
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>User</th>
                        <th>Work Type</th>
                        <th>Description</th>
                        <th>Date</th>
                        <th>Result</th>
                        <th>Duration</th>
                        <th>Time taken</th>
                    </tr>
                </thead>
                <tbody>
                    @if ($datas && count($datas) > 0)
                        @foreach ($datas as $data)
                            <tr class="table-row"  onclick="openModal(
                                '{{ $data->id }}',    
                                '{{ $data->user->username }}',
                                '{{ $data->workType }}',
                                '{{ $data->description }}',
                                '{{ $data->date }}',
                                '{{ $data->endDate }}',
                                '{{ $data->startTime }}',
                                '{{ $data->endTime }}',
                                '{{ $data->days }}',
                                '{{ $data->timeTaken }}',
                                '{{ $data->result }}',
                                '{{ $data->updatesArea }}',
                                '{{ $data->color }}')"
                                data-color="{{ $data->color }}">
                                <td><span class="badge">{{ $data->id ?? 'N/A' }}</span></td>
                                <td><strong>{{ $data->user->username ?? 'N/A' }}</strong></td>
                                <td><span class="type-badge">{{ $data->workType }}</span></td>
                                <td class="description-cell">{{ $data->description }}</td>
                                <td>{{ $data->date }}</td>
                                <td style="color:{{$data->color}}"><span class="status-badge status-{{ $data->result }}">{{ $data->result }}</span></td>
                                <td>{{ $data->days }}</td>
                                <td>{{ $data->timeTaken }}</td>
                            </tr>
                        @endforeach
                    @else
                        <tr class="empty-state">
                            <td colspan="8">
                                <div class="empty-icon">
                                    <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                        <path d="M9 11l3 3L22 4"></path>
                                        <path d="M21 12v7a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2h11"></path>
                                    </svg>
                                </div>
                                <h3>No records to show</h3>
                                <p>Try adjusting your filters</p>
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
        <div class="modal" id="rowModal">
            <div class="modal-overlay" onclick="closeModal()"></div>
            <div class="modal-box">
                <div class="ribbon" id="m_ribbon"></div>

                <button class="close-btn" onclick="closeModal()" aria-label="Close modal">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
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

                    <h3>Updates</h3>

                    <div class="card-grid">

                        <div class="card-item">
                            <span>Start Time</span>
                            <p id="m_start_time"></p>
                        </div>
                        <div class="card-item">
                            <span>End Time</span>
                            <p id="m_end_time"></p>
                        </div>

                        <div class="card-item">
                            <span>End Date</span>
                            <p id="m_end_date"></p>
                        </div>
                        <div class="card-item">
                            <span>Duration</span>
                            <p id="m_days"></p>
                        </div>
                        <div class="card-item">
                            <span>Time Taken</span>
                            <p id="m_taken"></p>
                        </div>
                        <div class="card-item">
                            <span>Result</span>
                            <p id="m_result"></p>
                        </div>
                        <div class="card-item wide">
                            <span>Recent Status</span>
                            <p id="m_updations"></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <script>
        // Add stagger animation to table rows on load
        document.addEventListener('DOMContentLoaded', function() {
            const rows = document.querySelectorAll('.table-row');
            rows.forEach((row, index) => {
                row.style.animationDelay = `${index * 0.03}s`;
            });
        });

        function openModal(
            id, user, work, desc, date, end_date, start_time,
            end_time, days, time_taken, result, updations, color
        ) {
            document.getElementById('m_id').textContent = id;
            document.getElementById('m_user').textContent = user;
            document.getElementById('m_work').textContent = work;
            document.getElementById('m_desc').textContent = desc;
            document.getElementById('m_date').textContent = date;
            document.getElementById('m_end_date').textContent = end_date;
            document.getElementById('m_start_time').textContent = start_time;
            document.getElementById('m_end_time').textContent = end_time;
            document.getElementById('m_days').textContent = days;
            document.getElementById('m_taken').textContent = time_taken;
            document.getElementById('m_result').textContent = result;
            document.getElementById('m_updations').textContent = updations;

            let ribbon = document.getElementById('m_ribbon');
            ribbon.textContent = result.toUpperCase();
            ribbon.style.background = color;

            const modal = document.getElementById('rowModal');
            modal.style.display = "flex";
            
            // Trigger animation
            setTimeout(() => {
                modal.classList.add('active');
            }, 10);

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

        // Close on escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeModal();
            }
        });

        window.onclick = function(e) {
            if (e.target.classList.contains('modal-overlay')) {
                closeModal();
            }
        };
    </script>




@endsection