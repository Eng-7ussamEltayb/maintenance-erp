<div class="modal fade" id="updateModal{{ $task->id }}" tabindex="-1" aria-labelledby="updateModalLabel{{ $task->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 24px; border: none; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
            
            <div class="modal-header" style="background: #f8fafc; border-bottom: 1px solid #e2e8f0; padding: 20px;">
                <h5 class="modal-title fw-900 text-dark" id="updateModalLabel{{ $task->id }}">
                    <i class="fa-solid fa-clipboard-check text-danger me-2"></i> الإفادة الفنية للزيارة
                </h5>
                <button type="button" class="btn-close m-0" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <form action="{{ route('engineer.tasks.update', $task->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="modal-body p-4 text-end">
                    <div class="mb-4 bg-light p-3 rounded-4 border border-light">
                        <p class="mb-1 small fw-800 text-muted">المنشأة المستهدفة</p>
                        <p class="mb-0 fw-900 text-dark" style="font-size: 1.1rem;">{{ optional($task->customer)->name ?? 'عميل غير مسجل' }}</p>
                        <hr class="my-2" style="opacity: 0.1;">
                        <p class="mb-0 small fw-700 text-secondary"><i class="fa-solid fa-location-dot me-1"></i> {{ optional($task->site)->site_name ?? 'موقع غير محدد' }}</p>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-900 text-dark mb-2 small">حالة إنجاز الصيانة:</label>
                        <select name="status" class="form-select fw-700 p-3 shadow-sm bg-light" style="border-radius: 12px; border: 1px solid #e2e8f0; cursor: pointer;" required>
                            <option value="progress" {{ $task->status == 'progress' ? 'selected' : '' }}>جاري العمل (لم تكتمل بعد)</option>
                            <option value="done" {{ $task->status == 'done' ? 'selected' : '' }}>مكتملة (تمت الزيارة بنجاح)</option>
                        </select>
                    </div>

                    <div class="mb-2">
                        <label class="form-label fw-900 text-dark mb-2 small">التقرير الفني وملاحظات المهندس:</label>
                        <textarea name="report" rows="4" class="form-control fw-600 p-3 shadow-sm bg-light" style="border-radius: 12px; border: 1px solid #e2e8f0;" placeholder="اكتب تفاصيل الأعطال وما تم إنجازه هنا..." required minlength="5">{{ $task->engineer_report ?? '' }}</textarea>
                    </div>
                </div>
                
                <div class="modal-footer d-flex gap-2" style="border-top: none; padding: 0 20px 20px;">
                    <button type="button" class="btn btn-light fw-800 rounded-4 px-4 py-3 flex-grow-1 border" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn fw-900 rounded-4 px-4 py-3 flex-grow-1 text-white shadow-sm" style="background: linear-gradient(135deg, #b32025 0%, #80161a 100%);">
                        حفظ الإفادة <i class="fa-solid fa-check ms-1"></i>
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>