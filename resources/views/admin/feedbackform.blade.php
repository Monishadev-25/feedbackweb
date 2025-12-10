<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Leave Feedback</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f7f7f7;
            padding: 40px 15px;
        }

        .container-box {
            background-color: #fff;
            padding: 40px 30px;
            border-radius: 12px;
            max-width: 600px;
            margin: auto;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .star {
            font-size: 32px;
            color: #ccc;
            cursor: pointer;
            transition: color 0.3s ease;
        }

        .star.selected {
            color: #f0ad4e;
        }

        .ratings-label {
            display: flex;
            justify-content: space-between;
            font-size: 14px;
            padding: 0 15px;
            color: #6c757d;
        }

        .submit-btn {
            background-color: #000;
            color: #fff;
            border: none;
        }

        .submit-btn:hover {
           background-color: black;
           color:#fff;
        }

        .success {
            color: green;
            font-weight: 500;
        }

        img.logo {
            width: 100px;
        }
        .form-control:focus {
            border-color:rgb(0, 0, 0) !important; /* WhatsApp green */
            box-shadow: 0 0 0 0.2rem rgba(255, 255, 255, 0.25);
        }
        .error{
            font-size:12px;
            color:red;
        }
    </style>
</head>
<body>
    <div class="container-box">
        <div class="text-center mb-3">
            @if($setting && $setting->logo_path && file_exists(public_path($setting->logo_path)))
                <img src="{{ asset($setting->logo_path) }}" class="logo" alt="Company Logo">
            @else
                <img src="{{ asset('images/default-logo.png') }}" class="logo" alt="Default Logo">
            @endif
        </div>

        <h4 class="text-center mb-3">Leave Feedback for {{ $agent->name }}</h4>

        @if(session('success'))
            <div class="text-center success mb-3"><h3>{{ session('success') }}</h3></div>
        @endif

        <form method="POST" action="{{ url('/submitFeedback') }}">
            @csrf
            <div class="mb-5">
                <input type="hidden" name="rating" id="rating">

                <p class="text-center m-0">Please rate our support<span style="color:red"> *</span></p>
                <div class="d-flex justify-content-center gap-2 fs-4 text-secondary" id="rating-stars">
                    @for ($i = 1; $i <= 5; $i++)
                        <span class="star" data-value="{{ $i }}">&#9733;</span>
                    @endfor
                </div>
                @error('rating')
                    <div class="error text-center">{{ $message }}</div>
                @enderror
                <div class="ratings-label mt-2">
                    <span>1-Bad</span>
                    <span>2-Poor</span>
                    <span>3-Average</span>
                    <span>4-Good</span>
                    <span>5-Excellent</span>
                </div>
            </div>

            <input type="hidden" name="user_id" value="{{ $agent->id }}">

            <div class="mb-4">
                <label for="customer_detail" class="form-label">Your Name / Phone / Domain<span style="color:red"> *</span></label>
                <input type="text" name="customer_detail" id="customer_detail"
                    class="form-control" placeholder="e.g. John / 9876543210 / example.com" value="{{ old('customer_detail') }}">
                    @error('customer_detail')
                        <div class="error">{{ $message }}</div>
                    @enderror
            </div>

            <div class="mb-3">
                <label for="comment" class="form-label">Comment</label>
                <textarea name="comment" id="comment" rows="4" class="form-control" placeholder="Leave your comment...">{{ old('comment') }}</textarea>
            </div>

            <div class="d-grid">
                <button type="submit" class="btn submit-btn">Submit Feedback</button>
            </div>
        </form>
    </div>

    <script>
        const stars = document.querySelectorAll('.star');
        const ratingInput = document.getElementById('rating');

        stars.forEach((star) => {
            star.addEventListener('click', () => {
                const selectedValue = parseInt(star.getAttribute('data-value'));
                ratingInput.value = selectedValue;

                stars.forEach((s) => {
                    const value = parseInt(s.getAttribute('data-value'));
                    s.classList.toggle('selected', value <= selectedValue);
                });
            });
        });
    </script>
</body>
</html>
