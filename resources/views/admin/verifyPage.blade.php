@extends('layouts.app')

@section('content')
<div class="container mt-3">
    <h2 class="mb-3">Verify Your Domain</h2>
    <div class="bg-white p-4 rounded-4 shadow-sm" style="border: 1px solid #e5e7eb;">

        <!-- Step 1 -->
        <div id="step1" class="text-center">
            <h5 class="fw-bold mb-3">Enter Page URL</h5>
            <p class="mb-1">Please enter the URL where you would like the script to be displayed.</p>
            <div class="input-group">
                <input type="text" id="domainInput" class="form-control" placeholder="example.com/about-us">
                <button id="continueBtn" class="btn btn-primary">CONTINUE</button>
            </div>
        </div>

        <!-- Step 2 -->
        <div id="step2" style="display: none;">
            <h5 class="mb-1">Script Tag</h5>
            <p class="mb-1"><strong>Copy</strong> and paste this into the <code>&lt;head&gt;</code> or before <code>&lt;/body&gt;</code> on your target page.</p>
            <div class="position-relative mt-3 border border-dashed rounded-3 p-3 bg-light">
                <textarea readonly class="form-control font-monospace bg-white border-0" rows="3" id="scriptTag"></textarea>
                <button class="btn btn-outline-secondary position-absolute top-0 end-0 m-2" id="copyBtn">COPY</button>
            </div>
            <p class="text-muted small mt-3">Don't remove the script after verification.</p>

            <button id="verifyBtn" class="btn btn-success mt-3 w-100">Verify</button>
        </div>

    </div>
</div>

<script>
document.getElementById('continueBtn').addEventListener('click', function () {
    let domain = document.getElementById('domainInput').value.trim();
    if (!domain) {
        alert('Please enter a domain or URL');
        return;
    }
    fetch("{{ route('verify.start') }}", {
        method: 'POST',
        headers: { 
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 
            'Content-Type': 'application/json' 
        },
        body: JSON.stringify({ domain: domain })
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            let scriptTag = `<script src="http://localhost/projectwp/public/embed-feedback-form.js" data-token="${data.token}" defer><\/script>
<div class="custom-feedback-form" data-form-id="abc123"></div>`;


            document.getElementById('scriptTag').value = scriptTag;
            document.getElementById('step1').style.display = 'none'; 
            document.getElementById('step2').style.display = 'block';
        } else {
            alert('Failed to start verification');
        }
    });
});

document.getElementById('copyBtn').addEventListener('click', function(){
    const input = document.getElementById('scriptTag');
    input.select();
    document.execCommand('copy');
    this.innerText = 'COPIED';
    setTimeout(() => { this.innerText = 'COPY' }, 2000);
});

document.getElementById('verifyBtn').addEventListener('click', function () {
    fetch("{{ route('verify.check') }}", {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
    })
    .then(res => res.json())
    .then(data => { alert(data.message); });
});
</script>
@endsection
