@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Feedback List</h2>
        <button class="btn btn-outline-primary" data-bs-toggle="offcanvas" data-bs-target="#filterSidebar">
            <i class="bi bi-funnel"></i> Filter
        </button>
    </div>

    {{-- Feedback Cards --}}
    <div class="row" id="feedback-container">
        @include('partials.feedback_items', ['feedbacks' => $feedbacks])
    </div>

    @if ($feedbacks->hasMorePages())
        <div class="text-center mt-3">
            <button id="loadMoreBtn" class="btn btn-outline-primary" 
                data-next-page="{{ $feedbacks->currentPage() + 1 }}">
                Load More
            </button>
        </div>
    @endif
</div>

{{-- Filter Sidebar Offcanvas --}}
<div class="offcanvas offcanvas-end" tabindex="-1" id="filterSidebar" aria-labelledby="filterSidebarLabel">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="filterSidebarLabel">Filter Feedback</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <form method="GET" action="{{ url('feedbackList') }}" id="filterForm">
            <div class="mb-3">
                <label class="form-label">Agent</label>
                <select name="user_id" class="form-select">
                    <option value="">All Agents</option>
                    @foreach($agents as $agent)
                        <option value="{{ $agent->id }}" {{ request('user_id') == $agent->id ? 'selected' : '' }}>
                            {{ $agent->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Star Rating</label>
                <select name="rating" class="form-select">
                    <option value="">All Ratings</option>
                    @for ($i = 5; $i >= 1; $i--)
                        <option value="{{ $i }}" {{ request('rating') == $i ? 'selected' : '' }}>
                            {{ $i }} Star{{ $i > 1 ? 's' : '' }}
                        </option>
                    @endfor
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Date Range</label>
                <select name="date_range" id="date_range" class="form-select">
                    <option value="">All Dates</option>
                    <option value="today" {{ request('date_range') == 'today' ? 'selected' : '' }}>Today</option>
                    <option value="yesterday" {{ request('date_range') == 'yesterday' ? 'selected' : '' }}>Yesterday</option>
                    <option value="last_week" {{ request('date_range') == 'last_week' ? 'selected' : '' }}>Last Week</option>
                    <option value="last_month" {{ request('date_range') == 'last_month' ? 'selected' : '' }}>Last Month</option>
                    <option value="custom" {{ request('date_range') == 'custom' ? 'selected' : '' }}>Custom</option>
                </select>
            </div>

            <div id="customDates" style="display: none;">
                <div class="mb-3">
                    <label class="form-label">From</label>
                    <input type="date" name="from_date" class="form-control" value="{{ request('from_date') }}">
                </div>
                <div class="mb-3">
                    <label class="form-label">To</label>
                    <input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}">
                </div>
            </div>

            <div class="mt-3 d-flex justify-content-between">
                <button type="submit" class="btn btn-primary" data-bs-dismiss="offcanvas">Apply Filters</button>
                <a href="{{ url('/feedbackList') }}" class="btn btn-secondary">Clear</a>
            </div>

        </form>
    </div>
</div>

{{-- Bootstrap Icons --}}
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
{{-- Bootstrap 5 Offcanvas JS --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const dateSelect = document.getElementById('date_range');
        const customDates = document.getElementById('customDates');

        function toggleCustomDates() {
            customDates.style.display = dateSelect.value === 'custom' ? 'block' : 'none';
        }

        dateSelect.addEventListener('change', toggleCustomDates);
        toggleCustomDates(); // initialize
    });
</script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function () {
        function getFilterParams() {
            let formData = $('#filterForm').serializeArray();
            let params = {};
            formData.forEach(item => params[item.name] = item.value);
            return params;
        }

        $('#loadMoreBtn').on('click', function () {
            let button = $(this);
            let nextPage = button.data('next-page');
            let filters = getFilterParams();
            filters.page = nextPage;

            button.text('Loading...');

            $.ajax({
                url: "{{ url('feedbackList') }}",
                type: "GET",
                data: filters,
                success: function (response) {
                    $('#feedback-container').append(response);
                    button.data('next-page', nextPage + 1);

                    if (!response.includes('card')) {
                        button.remove();
                    } else {
                        button.text('Load More');
                    }
                }
            });
        });

        // Apply filter (optional: on submit or auto)
        $('#filterForm').on('submit', function (e) {
            e.preventDefault();
            let filters = getFilterParams();
            $.ajax({
                url: "{{ url('feedbackList') }}",
                type: "GET",
                data: filters,
                success: function (response) {
                    $('#feedback-container').html(response);
                    $('#loadMoreBtn').data('next-page', 2).show();
                }
            });
        });
    });
</script>


@endsection
