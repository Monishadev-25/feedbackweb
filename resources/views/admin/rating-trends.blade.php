<!DOCTYPE html>
<html>
<head>
    <title>Agent Ratings Bar Chart</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <h2>Agent Rating Trends</h2>

    <form method="GET" action="{{ url('/rating-trends') }}">
        <label>Select Agents:</label><br>
        <select name="agent_ids[]" multiple>
            @foreach($agents as $agent)
                <option value="{{ $agent->id }}" {{ in_array($agent->id, $selectedAgentIds) ? 'selected' : '' }}>
                    {{ $agent->name }}
                </option>
            @endforeach
        </select><br><br>

        <label>Date Filter:</label>
        <select name="date_filter" id="date_filter" onchange="toggleCustomDates()">
            <option value="this_month" {{ $dateFilter === 'this_month' ? 'selected' : '' }}>This Month</option>
            <option value="this_week" {{ $dateFilter === 'this_week' ? 'selected' : '' }}>This Week</option>
            <option value="previous_week" {{ $dateFilter === 'previous_week' ? 'selected' : '' }}>Previous Week</option>
            <option value="custom" {{ $dateFilter === 'custom' ? 'selected' : '' }}>Custom Range</option>
        </select><br><br>

        <div id="custom-dates" style="display: {{ $dateFilter === 'custom' ? 'block' : 'none' }};">
            <label>Start Date:</label>
            <input type="date" name="start_date" value="{{ $startDate->format('Y-m-d') }}">
            <label>End Date:</label>
            <input type="date" name="end_date" value="{{ $endDate->format('Y-m-d') }}">
        </div><br>

        <button type="submit">Filter</button>
        <a href="{{ url('/rating-trends') }}" class="btn">Clear</a>
    </form>

    <canvas id="barChart" height="100"></canvas>

    <script>
        function toggleCustomDates() {
            const dateFilter = document.getElementById('date_filter').value;
            document.getElementById('custom-dates').style.display = (dateFilter === 'custom') ? 'block' : 'none';
        }

        const labels = @json($labels);

        const datasets = [
            @foreach($ratings as $label => $entries)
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
</body>
</html>
