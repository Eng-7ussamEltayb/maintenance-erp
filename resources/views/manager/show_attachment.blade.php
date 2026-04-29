@extends('layouts.app')

@section('content')
<div class="lucide-container" style="width: 90%; margin: 0 auto; padding-top: 20px;">
    
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <div>
            <h1 style="font-size: 28px; color: #1e293b; margin-bottom: 5px; font-weight: 900; font-family: 'Cairo', sans-serif;">استعراض المرفق</h1>
            <p style="color: #64748b; font-weight: bold; font-family: 'Cairo', sans-serif;">{{ $attachment->notes ?: basename($attachment->file_path) }}</p>
        </div>
        
        @if($attachment->attachment_type == 'visit')
            <a href="{{ route('attachments.visits') }}" style="background: white; border: 2px solid #e2e8f0; color: #1e293b; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-weight: bold; display: flex; align-items: center; gap: 8px; font-family: 'Cairo', sans-serif;">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
                العودة لمرفقات الزيارات
            </a>
        @else
            <a href="{{ route('attachments.index') }}" style="background: white; border: 2px solid #e2e8f0; color: #1e293b; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-weight: bold; display: flex; align-items: center; gap: 8px; font-family: 'Cairo', sans-serif;">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
                العودة للأرشيف العام
            </a>
        @endif

    </div>

    <div style="background: white; border-radius: 12px; border: 1px solid #e2e8f0; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); overflow: hidden; height: 75vh;">
        @if(Str::endsWith(strtolower($attachment->file_path), '.pdf'))
            <iframe src="{{ asset('storage/' . $attachment->file_path) }}" width="100%" height="100%" style="border: none;"></iframe>
        @else
            <div style="width: 100%; height: 100%; display: flex; justify-content: center; align-items: center; background: #f8fafc;">
                <img src="{{ asset('storage/' . $attachment->file_path) }}" alt="مرفق" style="max-width: 100%; max-height: 100%; object-fit: contain;">
            </div>
        @endif
    </div>
</div>
@endsection