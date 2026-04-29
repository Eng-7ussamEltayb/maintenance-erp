<?php

namespace App\Http\Controllers;

use App\Models\EngineerRequest;
use Illuminate\Http\Request;

class ManagerRequestController extends Controller
{
    public function index()
    {
        $requests = EngineerRequest::with(['engineer', 'customer', 'site'])
            ->orderByRaw("FIELD(status, 'pending', 'reviewed', 'closed')")
            ->orderBy('created_at', 'desc')
            ->paginate(50);

        return view('manager.requests', compact('requests'));
    }

    public function update(Request $request, EngineerRequest $engineerRequest)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,reviewed,closed',
            'admin_response' => 'nullable|string|max:2000',
        ]);

        $engineerRequest->update($validated);

        return redirect()->route('manager.requests.index')
            ->with('success', 'تم تحديث حالة الطلب وحفظ الرد بنجاح.');
    }
}
