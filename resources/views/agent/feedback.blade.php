@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h2 class="mb-4">Your Feedbacks</h2>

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

{{-- Bootstrap Icons --}}
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function () {
        $('#loadMoreBtn').on('click', function () {
            let button = $(this);
            let nextPage = button.data('next-page');
            let filters = { page: nextPage }; // ✅ fixed here

            button.text('Loading...');

            $.ajax({
                url: "{{ url('agent/feedback') }}",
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
    });
</script>

@endsection