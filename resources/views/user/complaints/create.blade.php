@extends('layouts.app')
@section('title', 'Submit Complaint – CMS')
@section('page-title', 'Submit New Complaint')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="mb-4">
            <a href="{{ route('user.complaints.index') }}" style="color:#64748b;text-decoration:none;font-size:.875rem;">
                <i class="bi bi-arrow-left me-1"></i> Back to My Complaints
            </a>
        </div>

        <div class="card">
            <div class="card-header">
                <i class="bi bi-chat-square-text-fill me-2 text-primary"></i>
                Submit a New Complaint
            </div>
            <div class="card-body p-4">
                <form action="{{ route('user.complaints.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="row g-3">
                        {{-- Title --}}
                        <div class="col-12">
                            <label class="form-label">Complaint Title <span style="color:#ef4444">*</span></label>
                            <input type="text" name="title" class="form-control" placeholder="Brief description of your issue…" value="{{ old('title') }}" required>
                            <div class="form-text" style="font-size:.75rem;color:#94a3b8;">Keep it concise but descriptive.</div>
                        </div>

                        {{-- Category & Priority --}}
                        <div class="col-md-6">
                            <label class="form-label">Category <span style="color:#ef4444">*</span></label>
                            <select name="category" class="form-select" required>
                                <option value="">Select a category…</option>
                                @foreach(['Product Issue','Service Issue','Billing Issue','Technical Issue','Delivery Issue','Staff Behavior','Other'] as $cat)
                                    <option value="{{ $cat }}" {{ old('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Priority <span style="color:#ef4444">*</span></label>
                            <select name="priority" class="form-select" required>
                                <option value="">Select priority…</option>
                                <option value="low"      {{ old('priority') == 'low'      ? 'selected' : '' }}>🟢 Low – General feedback</option>
                                <option value="medium"   {{ old('priority') == 'medium'   ? 'selected' : '' }}>🔵 Medium – Needs attention</option>
                                <option value="high"     {{ old('priority') == 'high'     ? 'selected' : '' }}>🟡 High – Urgent issue</option>
                                <option value="critical" {{ old('priority') == 'critical' ? 'selected' : '' }}>🔴 Critical – Service disruption</option>
                            </select>
                        </div>

                        {{-- Description --}}
                        <div class="col-12">
                            <label class="form-label">Detailed Description <span style="color:#ef4444">*</span></label>
                            <textarea name="description" class="form-control" rows="6" placeholder="Please describe your complaint in detail. Include dates, order numbers, or any relevant information…" required style="resize:vertical;">{{ old('description') }}</textarea>
                            <div class="form-text" style="font-size:.75rem;color:#94a3b8;">Minimum 20 characters. More detail helps us resolve faster.</div>
                        </div>

                        {{-- Attachments --}}
                        <div class="col-12">
                            <label class="form-label">Attachments <span style="color:#94a3b8;font-weight:400;">(Optional)</span></label>
                            <input type="file" name="attachments[]" class="form-control" multiple accept=".jpg,.jpeg,.png,.pdf,.doc,.docx">
                            <div class="form-text" style="font-size:.75rem;color:#94a3b8;">
                                Supported: JPG, PNG, PDF, DOC. Max 5MB per file. You can select multiple files.
                            </div>
                        </div>

                        {{-- Info Banner --}}
                        <div class="col-12">
                            <div class="d-flex gap-3 p-3 rounded-3" style="background:#eff4ff;border:1px solid #bfdbfe;">
                                <i class="bi bi-info-circle-fill text-primary" style="font-size:1.1rem;flex-shrink:0;margin-top:2px;"></i>
                                <div style="font-size:.83rem;color:#1e40af;">
                                    <strong>What happens next?</strong> Your complaint will be reviewed and assigned to a manager within 24 hours. You'll be able to track status updates in real time from your dashboard.
                                </div>
                            </div>
                        </div>

                        {{-- Submit --}}
                        <div class="col-12 d-flex gap-3 pt-2">
                            <button type="submit" class="btn btn-primary px-5">
                                <i class="bi bi-send-fill me-2"></i>Submit Complaint
                            </button>
                            <a href="{{ route('user.complaints.index') }}" class="btn btn-outline-secondary">Cancel</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
