@if($showCommentModal && $commentPipelineId)
    <div class="modal-backdrop-custom" wire:click="closeCommentModal" style="z-index:1060;"></div>

    <div style="position:fixed;top:50%;left:50%;transform:translate(-50%,-50%);width:min(640px,95vw);max-height:85vh;background:#fff;border-radius:16px;overflow:hidden;box-shadow:0 20px 60px rgba(0,0,0,.25);z-index:1070;display:flex;flex-direction:column;">

        <div style="background:#b8860b;padding:16px 20px;display:flex;justify-content:space-between;align-items:center;flex-shrink:0;">
            <div>
                <div class="d-flex align-items-center gap-2">
                    <span style="font-size:18px;">💬</span>
                    <span class="fw-bold text-white" style="font-size:15px;">Comments</span>
                </div>
                <div class="text-white small opacity-75 mt-1">{{ $commentPipelineTitle }}</div>
            </div>
            <button wire:click="closeCommentModal" class="btn-close btn-close-white"></button>
        </div>

        <div style="overflow-y:auto;flex:1;padding:20px;">

            <div class="mb-4">
                <h6 class="fw-semibold mb-2" style="font-size:13px;">✏️ Add Comment</h6>
                <form wire:submit.prevent="addPipelineComment">
                    <div class="mb-2">
                        <textarea wire:model="newPipelineComment"
                                  class="form-control @error('newPipelineComment') is-invalid @enderror"
                                  rows="3" placeholder="Write your comment..."></textarea>
                        @error('newPipelineComment')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <button type="submit" class="btn btn-golden btn-sm px-4">
                        <span wire:loading wire:target="addPipelineComment" class="spinner-border spinner-border-sm me-1"></span>
                        Post Comment
                    </button>
                </form>
            </div>

            <hr>

            <div>
                <h6 class="fw-semibold mb-3" style="font-size:13px;">
                    All Comments
                    <span class="badge ms-1" style="background:#b8860b;color:#fff;">{{ count($pipelineComments) }}</span>
                </h6>

                @forelse($pipelineComments as $comment)
                    <div class="mb-3 p-3 rounded-3 border">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div class="d-flex align-items-center gap-2">
                                <div style="width:32px;height:32px;border-radius:50%;background:#111;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                    <i class="fas fa-user text-white" style="font-size:12px;"></i>
                                </div>
                                <div>
                                    <div class="fw-semibold" style="font-size:13px;">{{ $comment['user']['name'] ?? 'Unknown' }}</div>
                                    <div class="text-muted" style="font-size:11px;">{{ \Carbon\Carbon::parse($comment['created_at'])->format('d M Y, H:i') }}</div>
                                </div>
                            </div>
                            @if(auth()->id() == $comment['user_id'] || auth()->user()->role === 'superadmin')
                                <button wire:click="deletePipelineComment({{ $comment['id'] }})"
                                        wire:confirm="Delete this comment?"
                                        class="btn btn-sm btn-outline-danger rounded-pill" style="font-size:11px;padding:2px 8px;">🗑</button>
                            @endif
                        </div>
                        <div style="font-size:13px;line-height:1.5;padding-left:44px;">{{ $comment['content'] }}</div>
                    </div>
                @empty
                    <div class="text-center text-muted py-4">
                        <div style="font-size:2rem;opacity:.3;">💬</div>
                        <div class="small mt-1">No comments yet. Be the first to comment.</div>
                    </div>
                @endforelse
            </div>

        </div>
    </div>
@endif
