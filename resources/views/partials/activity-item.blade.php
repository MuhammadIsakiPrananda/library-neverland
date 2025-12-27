<div class="activity-item" 
     data-activity-id="{{ $borrowing->id }}"
     style="background: var(--bg-secondary); border: 1px solid var(--glass-border); border-radius: 0.875rem; padding: 1rem 1.25rem; display: grid; grid-template-columns: 1fr auto; gap: 1rem; align-items: center; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); cursor: pointer; box-shadow: 0 2px 4px rgba(0, 0, 0, 0.04); overflow: hidden; position: relative;">
    
    {{-- Content --}}
    <div class="activity-content" style="min-width: 0; overflow: hidden;">
        <div class="activity-title" style="font-size: 0.9375rem; font-weight: 600; color: var(--text-primary); margin-bottom: 0.5rem; line-height: 1.4; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
            {{ $borrowing->book->title }}
        </div>
        <div class="activity-meta" style="display: flex; align-items: center; gap: 0.75rem; font-size: 0.8125rem; color: var(--text-muted); flex-wrap: wrap;">
            <span style="display: inline-flex; align-items: center; gap: 0.375rem; padding: 0.25rem 0.625rem; background: rgba(26, 77, 122, 0.08); border-radius: 0.375rem;">
                <i data-lucide="user" style="width: 13px; height: 13px; flex-shrink: 0;"></i>
                <span style="font-weight: 500; max-width: 140px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">{{ $borrowing->member->name }}</span>
            </span>
            <span style="display: inline-flex; align-items: center; gap: 0.375rem; padding: 0.25rem 0.625rem; background: rgba(26, 77, 122, 0.08); border-radius: 0.375rem; white-space: nowrap;">
                <i data-lucide="calendar-days" style="width: 13px; height: 13px; flex-shrink: 0;"></i>
                <span>{{ \Carbon\Carbon::parse($borrowing->borrow_date)->format('d M Y') }}</span>
            </span>
            @if($borrowing->status === 'borrowed' || $borrowing->status === 'overdue')
            <span style="display: inline-flex; align-items: center; gap: 0.375rem; padding: 0.25rem 0.625rem; 
                @if($borrowing->status === 'overdue')
                    background: rgba(239, 68, 68, 0.1); color: #dc2626;
                @else
                    background: rgba(245, 158, 11, 0.1); color: #d97706;
                @endif
                border-radius: 0.375rem; white-space: nowrap; font-weight: 500;">
                <i data-lucide="timer" style="width: 13px; height: 13px; flex-shrink: 0;"></i>
                <span>Due {{ \Carbon\Carbon::parse($borrowing->due_date)->format('d M') }}</span>
            </span>
            @endif
        </div>
    </div>
    
    {{-- Status Badge --}}
    <div class="activity-status" style="display: flex; align-items: center; flex-shrink: 0;">
        @if($borrowing->status === 'borrowed')
            <span class="status-badge" style="display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem; padding: 0.625rem 1rem; border-radius: 0.75rem; font-size: 0.8125rem; font-weight: 700; background: linear-gradient(135deg, rgba(59, 130, 246, 0.15) 0%, rgba(37, 99, 235, 0.15) 100%); color: #2563eb; border: 2px solid rgba(59, 130, 246, 0.3); white-space: nowrap; text-transform: uppercase; letter-spacing: 0.03em; box-shadow: 0 2px 8px rgba(59, 130, 246, 0.2);">
                <i data-lucide="bookmark-check" style="width: 15px; height: 15px;"></i>
                <span>Active</span>
            </span>
        @elseif($borrowing->status === 'returned')
            <span class="status-badge" style="display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem; padding: 0.625rem 1rem; border-radius: 0.75rem; font-size: 0.8125rem; font-weight: 700; background: linear-gradient(135deg, rgba(16, 185, 129, 0.15) 0%, rgba(5, 150, 105, 0.15) 100%); color: #059669; border: 2px solid rgba(16, 185, 129, 0.3); white-space: nowrap; text-transform: uppercase; letter-spacing: 0.03em; box-shadow: 0 2px 8px rgba(16, 185, 129, 0.2);">
                <i data-lucide="check-circle-2" style="width: 15px; height: 15px;"></i>
                <span>Returned</span>
            </span>
        @elseif($borrowing->status === 'overdue')
            <span class="status-badge" style="display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem; padding: 0.625rem 1rem; border-radius: 0.75rem; font-size: 0.8125rem; font-weight: 700; background: linear-gradient(135deg, rgba(239, 68, 68, 0.15) 0%, rgba(220, 38, 38, 0.15) 100%); color: #dc2626; border: 2px solid rgba(239, 68, 68, 0.3); white-space: nowrap; text-transform: uppercase; letter-spacing: 0.03em; box-shadow: 0 2px 8px rgba(239, 68, 68, 0.2);">
                <i data-lucide="alert-triangle" style="width: 15px; height: 15px;"></i>
                <span>Overdue</span>
            </span>
        @endif
    </div>
</div>
