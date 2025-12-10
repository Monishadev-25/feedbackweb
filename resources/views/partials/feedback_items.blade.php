@forelse($feedbacks as $feedback)
    <div class="col-md-4 mb-4">
        <div class="card h-100 cardd">
            <div class="card-body d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex justify-content-between">
                        <h6 class="card-title">{{ $feedback->agent->name }}</h6>
                        <div class="text-warning mb-2">
                            @for ($i = 1; $i <= 5; $i++)
                                <i class="bi {{ $i <= $feedback->rating ? 'bi-star-fill' : 'bi-star' }}"></i>
                            @endfor
                        </div>
                    </div>
                    <p class="card-text"><i>{{ $feedback->comment ? $feedback->comment : 'No comment provided.' }}</i></p>
                </div>
                <div class="mt-3">
                    <small class="text-muted">{{ $feedback->created_at->format('d M Y') }}</small>
                </div>
            </div>
        </div>
    </div>
@empty
    <p class="text-muted">No feedbacks found.</p>
@endforelse

