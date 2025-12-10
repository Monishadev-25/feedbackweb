@extends('layouts.app')

@section('content')
<style>
    .table th, .table td {
        vertical-align: middle;
    }
    .copy-feedback {
        font-size: 12px;
        padding: 4px 8px;
        border-radius: 10px;
        white-space: nowrap;
    }
    .btn-outline-secondary, .btn-outline-primary {
        border-radius: 10px;
    }
    
</style>

<div class="container mt-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Agent List</h2>
        <button class="btn btn-dark px-3" data-bs-toggle="modal" data-bs-target="#addAgentModal">
            <i class="fas fa-user-plus me-2"></i> Add Agent
        </button>
    </div>

    <!-- Card -->
    <div class="cardd p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th class="d-none d-md-table-cell">Token</th>
                        <th class="d-none d-md-table-cell">URL</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($agents as $index => $agent)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $agent->name }}</td>
                        <td class="d-none d-md-table-cell"><code>{{ $agent->urltoken }}</code></td>
                        <td class="text-break d-none d-md-table-cell">{{ url('feedback/' . $agent->urltoken) }}</td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-2">
                                <!-- Copy to clipboard -->
                                <button class="btn btn-sm btn-outline-secondary copy-btn position-relative" data-url="{{ url('feedback/' . $agent->urltoken) }}" title="Copy URL">
                                    <i class="fas fa-copy"></i>
                                    <span class="copy-feedback position-absolute top-0 start-100 translate-middle bg-success text-white shadow" style="display: none;">Copied!</span>
                                </button>
                                <!-- Open in new tab -->
                                <a href="{{ url('feedback/' . $agent->urltoken) }}" target="_blank" class="btn btn-sm btn-outline-primary" title="Open URL">
                                    <i class="fas fa-external-link-alt"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted">No agents found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
            <div class="">
                {{ $agents->links() }}
            </div>
        </div>
    </div>
</div>

<!-- Add Agent Modal -->
<div class="modal fade" id="addAgentModal" tabindex="-1" aria-labelledby="addAgentModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-md">
    <form method="POST" action="{{ url('/storeAgent') }}">
      @csrf
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="addAgentModalLabel">Add New Agent</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body">
          <div class="mb-3">
            <label for="agentName" class="form-label">Agent Name<span style="color:red"> *</span></label>
            <input type="text" class="form-control" id="agentName" name="name">
            @error('name')<span style="color:red">* {{ $message }}</span>@enderror
          </div>
          <div class="mb-3">
            <label for="agentName" class="form-label">Agent email<span style="color:red"> *</span></label>
            <input type="email" class="form-control" id="agentEmail" name="email">
            @error('email')<span style="color:red">* {{ $message }}</span>@enderror
          </div>
          <div class="mb-3">
            <label for="agentName" class="form-label">Password<span style="color:red"> *</span></label>
            <input type="password" class="form-control" id="password" name="password">
            @error('password')<span style="color:red">* {{ $message }}</span>@enderror
          </div>
        </div>

        <div class="modal-footer">
          <button type="submit" class="btn btn-success">Save</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </div>
    </form>
  </div>
</div>
@if($errors->any())
<script>
    document.addEventListener('DOMContentLoaded', function(){
       var modalaction = new bootstrap.Modal(document.getElementById('addAgentModal'));
       modalaction.show();
    })
</script>
@endif

<!-- Clipboard Script -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.querySelectorAll('.copy-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            const url = this.getAttribute('data-url');
            const feedback = this.querySelector('.copy-feedback');

            navigator.clipboard.writeText(url).then(() => {
                feedback.style.display = 'inline';
                setTimeout(() => {
                    feedback.style.display = 'none';
                }, 1500);
            }).catch(err => {
                console.error('Failed to copy: ', err);
            });
        });
    });
</script>
@endsection
