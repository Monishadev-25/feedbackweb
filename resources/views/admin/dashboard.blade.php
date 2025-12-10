@extends('layouts.app')

@section('content')
<style>
    .choices__list--multiple .choices__item {
        background-color: #6c757d!important;
        border: 1px solid #6c757d!important;
    }
    .choices[data-type*=select-multiple] .choices__button, .choices[data-type*=text] .choices__button {
        border-left: 1px solid #ffffff!important;
    }
</style>
{{-- dashboard --}}
<div class="container my-4">
    {{-- Ratings Summary Section --}}
    <div class="row cardd py-4">
        <div class="col-md-3 mb-4 d-flex align-items-center justify-content-center">
            <div class="text-center">
                <h5>Overall Rating</h5>
                <span class="d-flex align-items-baseline justify-content-center">
                    <h1 class="mb-0 me-1">{{ number_format($averageRating, 1) }}</h1>
                    <small class="text-muted">/5</small>
                </span>
                @for ($i = 1; $i <= 5; $i++)
                    @if ($i <= floor($averageRating))
                        <i class="fas fa-star text-warning"></i>
                    @elseif ($i - $averageRating < 1)
                        <i class="fas fa-star-half-alt text-warning"></i>
                    @else
                        <i class="far fa-star text-warning"></i>
                    @endif
                @endfor
                <p class="text-muted">Based on {{ $totalReviews }} reviews</p>
            </div>
        </div>
        <div class="col-md-9 px-5">
            @php
                $labelsMap = [5 => 'Excellent', 4 => 'Good', 3 => 'Average', 2 => 'Poor', 1 => 'Bad'];
                $colors = [5 => 'bg-success', 4 => 'bg-success', 3 => 'bg-warning', 2 => 'bg-warning', 1 => 'bg-danger'];
            @endphp
            @foreach ($labelsMap as $star => $label)
                <div class="d-flex justify-content-between"><span>{{ $label }}</span><span>{{ $ratings[$star]['count'] }} {{ in_array($ratings[$star]['count'], [0, 1]) ? 'review' : 'reviews' }}</span></div>
                <div class="progress mb-3" style="height: 20px;">
                    <div class="progress-bar {{ $colors[$star] }}" style="width: {{ $ratings[$star]['percentage'] }}%;">
                        {{ $ratings[$star]['percentage'] }}%
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Graph Filter Section --}}
    <div class="row cardd p-4 mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4>Agent Rating Trends</h4>
            <button class="btn btn-outline-primary" type="button" data-bs-toggle="offcanvas" data-bs-target="#filterDrawer" aria-controls="filterDrawer">
                <i class="bi bi-funnel"></i> Filter
            </button>
        </div>
        <canvas id="barChart" height="400"></canvas>
    </div>
</div>


{{-- Off canvas for filter --}}
<div class="offcanvas offcanvas-end" tabindex="-1" id="filterDrawer" aria-labelledby="filterDrawerLabel">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="filterDrawerLabel">Filter Options</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <form method="GET" action="{{ url('/dashboard') }}">
            <div class="mb-3">
                <label>Select Agents:</label>
                <select id="agent-select" name="agent_ids[]" multiple>
                    @foreach($agents as $agent)
                        <option value="{{ $agent->id }}" {{ in_array($agent->id, $selectedAgentIds) ? 'selected' : '' }}>
                        {{ $agent->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label>Date Filter:</label>
                <select name="date_filter" id="date_filter" class="form-control" onchange="toggleCustomDates()">
                    <option value="this_month" {{ $dateFilter === 'this_month' ? 'selected' : '' }}>This Month</option>
                    <option value="this_week" {{ $dateFilter === 'this_week' ? 'selected' : '' }}>This Week</option>
                    <option value="previous_week" {{ $dateFilter === 'previous_week' ? 'selected' : '' }}>Previous Week</option>
                    <option value="custom" {{ $dateFilter === 'custom' ? 'selected' : '' }}>Custom Range</option>
                </select>
            </div>
            <div class="mb-3" id="custom-dates" style="display: {{ $dateFilter === 'custom' ? 'block' : 'none' }};">
                <label>Start Date:</label>
                <input type="date" name="start_date" value="{{ $startDate->format('Y-m-d') }}" class="form-control">
                <label>End Date:</label>
                <input type="date" name="end_date" value="{{ $endDate->format('Y-m-d') }}" class="form-control">
            </div>
            <div class="mt-3 d-flex justify-content-between">
                <button type="submit" class="btn btn-primary">Apply Filter</button>
                <a href="{{ url('/dashboard') }}" class="btn btn-secondary">Clear</a>
            </div>
        </form>
    </div>
</div>

{{-- Bootstrap Icons --}}
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
{{-- offcanvas open --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
{{-- pie-chart --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    function toggleCustomDates() {
        const dateFilter = document.getElementById('date_filter').value;
        document.getElementById('custom-dates').style.display = (dateFilter === 'custom') ? 'block' : 'none';
    }

    const labels = @json($labels);

    const datasets = [
        @foreach($ratingsTrend as $label => $entries)
            {
                label: "{{ $label }}",
                data: labels.map(date => {
                    const ratingsMap = @json($entries->pluck('avg_rating', 'date'));
                    return ratingsMap[date] ? parseFloat(ratingsMap[date]) : null;
                }),
                backgroundColor: "hsla({{ $loop->index * 50 }}, 70%, 60%, 0.6)"
            },
        @endforeach
    ];

    const ctx = document.getElementById('barChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: datasets
        },
        options: {
                responsive: true,
                scales: {
                    y: {
                        min: 1,
                        max: 5,
                        title: {
                            display: true,
                            text: 'Average Rating'
                        }
                    },
                    x: {
                        title: {
                            display: true,
                            text: 'Date'
                        }
                    }
                }
            }

    });
</script>

{{-- Select option style --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css" />
<script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>
<script>
  document.addEventListener('DOMContentLoaded', () => {
    new Choices('#agent-select', {
      removeItemButton: true,      // show an “×” on each tag
      maxItemCount: 5,             // show only 5 tags; the rest collapse
      renderSelectedChoices: 'always',
      shouldSort: false,
      itemSelectText: '',          // hide “Press to select” helper
      placeholderValue: 'Select Agents…',
      noResultsText: 'No agents found',
      loadingText: 'Loading…',
      addItems: false              // disallow new items, only pre-defined
    });
  });
</script>

@endsection
