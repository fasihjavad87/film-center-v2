<?php

namespace App\Livewire\Front;

use App\Models\CommentLike;
use App\Models\CommentReport;
use App\Models\Comments;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Model;
use Livewire\Component;

class CommentSystem extends Component
{

    public $commentable;
    public $comments;
    public $newComment = '';
    public $replyContent = [];
    public $showReply = [];
    public $isSpoiler = false;
    public $isUserAdmin = false;
    public $reportCommentId = null;
    public $reportCommentUserName = '';

//    protected $rules = [
//        'newComment' => 'required|min:3|max:1000',
//    ];

    protected $listeners = [
        'refreshComments' => 'loadComments',
        'add-comment-from-modal' => 'addCommentFromModal',
        'add-reply-from-modal' => 'addReplyFromModal',
        'confirm-report-comment' => 'confirmReportComment'
    ];

    public function addCommentFromModal($content, $isSpoiler)
    {
        $this->addComment($content, $isSpoiler);
    }

    public function addReplyFromModal($parentId, $content , $replyIsSpoiler)
    {
        $this->addReply($parentId, $content, $replyIsSpoiler);
    }

    public function confirmReportComment($commentId)
    {
        // گزارش کامنت با تایید از مودال
        $this->reportComment($commentId);
    }

    public function mount(Model $commentable)
    {
        $this->commentable = $commentable;
        $this->isUserAdmin = auth()->check() && auth()->user()->isAdmin();
        $this->loadComments();
    }

    public function loadComments()
    {
        $this->comments = Comments::with([
            'user',
            'likes',
            'parent',

            'replies.user',
            'replies.likes',
            'replies.parent',

            'replies.replies.user',
            'replies.replies.likes',
            'replies.replies.parent',
        ])->withCount([
                'likes as likes_count' => fn($q) => $q->where('is_like', true),
                'likes as dislikes_count' => fn($q) => $q->where('is_like', false),
            ])
            ->where('commentable_id', $this->commentable->id)
            ->where('commentable_type', get_class($this->commentable))
            ->whereNull('parent_id')
            ->where('is_approved', false)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function addComment($content, $isSpoiler)
    {
//        $this->validate(['content' => 'required|min:3|max:1000']);
        $validated = validator([
            'content' => $content
        ], [
            'content' => 'required|min:3|max:1000'
        ])->validate();

        Comments::create([
            'user_id' => auth()->id(),
            'commentable_id' => $this->commentable->id,
            'commentable_type' => get_class($this->commentable),
            'content' => $content,
            'is_spoiler' => $isSpoiler,
            'is_visible' => false,
            'is_approved' => false
        ]);

        $this->loadComments();
//        session()->flash('message', 'کامنت با موفقیت ثبت شد و پس از تایید نمایش داده می‌شود.');
        $this->dispatch('toast-notification', [
            'title' => 'موفق',
            'message' => 'کامنت با موفقیت ثبت شد.',
            'type' => 'success', // success, error, warning, info
            'duration' => 5000
        ]);
    }

    public function addReply($parentId, $content, $isSpoiler)
    {
//        $this->validate(['content' => 'required|min:3|max:500']);
        $validated = validator([
            'content' => $content
        ], [
            'content' => 'required|min:3|max:1000'
        ])->validate();

        $parentComment = Comments::find($parentId);

        if (!$parentComment->canReply()) {
            session()->flash('error', 'امکان پاسخ بیشتر از 3 سطح وجود ندارد.');
            return;
        }

        Comments::create([
            'user_id' => auth()->id(),
            'commentable_id' => $this->commentable->id,
            'commentable_type' => get_class($this->commentable),
            'parent_id' => $parentId,
            'content' => $content,
            'is_spoiler' => $isSpoiler,
            'is_approved' => false,
            'is_visible' => false
        ]);

        $this->loadComments();
//        session()->flash('message', 'پاسخ شما ثبت شد.');
        $this->dispatch('toast-notification', [
            'title' => 'موفق',
            'message' => 'پاسخ شما ثبت شد.',
            'type' => 'success', // success, error, warning, info
            'duration' => 5000
        ]);
    }

    private function checkCommentOwnership($commentId, $action)
    {
        if (!auth()->check()) {
            $this->dispatch('toast-notification', [
                'title' => 'خطا',
                'message' => 'لطفا ابتدا وارد شوید.',
                'type' => 'error',
                'duration' => 5000
            ]);
            return false;
        }

        $comment = Comments::find($commentId);

        if (!$comment) {
            $this->dispatch('toast-notification', [
                'title' => 'خطا',
                'message' => 'کامنت مورد نظر یافت نشد.',
                'type' => 'error',
                'duration' => 5000
            ]);
            return false;
        }

        // چک کردن اینکه آیا کاربر صاحب کامنت هست
        if (auth()->id() === $comment->user_id) {
            $messages = [
                'like' => 'شما نمی‌توانید به کامنت خودتان لایک بدهید.',
                'dislike' => 'شما نمی‌توانید به کامنت خودتان دیسلایک بدهید.',
                'report' => 'شما نمی‌توانید کامنت خودتان را گزارش کنید.'
            ];

            $this->dispatch('toast-notification', [
                'title' => 'خطا',
                'message' => $messages[$action] ?? 'شما نمی‌توانید این عمل را روی کامنت خود انجام دهید.',
                'type' => 'error',
                'duration' => 5000
            ]);
            return false;
        }

        return $comment;
    }

// سپس متدها رو اینطوری تغییر بدید:
    public function toggleLike($commentId)
    {
        $comment = $this->checkCommentOwnership($commentId, 'like');
        if (!$comment) return;

        $existingLike = CommentLike::where('user_id', auth()->id())
            ->where('comment_id', $commentId)
            ->first();

        if ($existingLike) {
            $existingLike->delete();
        } else {
            CommentLike::create([
                'user_id' => auth()->id(),
                'comment_id' => $commentId,
                'is_like' => true,
            ]);
        }

        $this->loadComments();
    }

    public function toggleDislike($commentId)
    {
        $comment = $this->checkCommentOwnership($commentId, 'dislike');
        if (!$comment) return;

        $existingLike = CommentLike::where('user_id', auth()->id())
            ->where('comment_id', $commentId)
            ->first();

        if ($existingLike) {
            $existingLike->delete();
        } else {
            CommentLike::create([
                'user_id' => auth()->id(),
                'comment_id' => $commentId,
                'is_like' => false,
            ]);
        }

        $this->loadComments();
    }

    public function reportComment($commentId)
    {
        $comment = $this->checkCommentOwnership($commentId, 'report');
        if (!$comment) return;

        // چک: آیا کاربر همین کامنت را قبلاً گزارش کرده است؟
        $alreadyReported = CommentReport::where('user_id', auth()->id())
            ->where('comment_id', $commentId)
            ->exists();

        if ($alreadyReported) {
            $this->dispatch('toast-notification', [
                'title' => 'خطا',
                'message' => 'شما قبلاً این کامنت را گزارش کرده‌اید.',
                'type' => 'error',
                'duration' => 5000
            ]);
            return;
        }

        // ثبت گزارش
        CommentReport::create([
            'user_id' => auth()->id(),
            'comment_id' => $commentId,
            'reason' => 'اسپویل',
        ]);

        $this->dispatch('toast-notification', [
            'title' => 'موفق',
            'message' => 'کامنت با موفقیت گزارش شد.',
            'type' => 'success',
            'duration' => 5000
        ]);
    }

    public function toggleReply($commentId)
    {
        $this->showReply[$commentId] = !($this->showReply[$commentId] ?? false);
    }

    public function render():View
    {
        return view('livewire.front.comment-system');
    }
}
