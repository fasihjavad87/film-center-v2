<?php

namespace App\Livewire\UserAdmin\Comments;

use App\Models\CommentReport;
use App\Models\Comments;
use App\Models\Movies;
use App\Models\Series;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

class CommentManagement extends Component
{
    public $comments;
    public $reports;
    public $replyContent = [];
    public $selectedComment;
    public $filterType = 'all';
    public $searchTitle = '';
    public $hiddenComments;
    public $licenseComments;
    public bool $initialLoaded = false;


    protected $listeners = [
        'refreshComments' => 'loadComments',
        'executeCommentAction' => 'executeAction'
    ];

    public function mount()
    {
        $this->loadComments();
        $this->loadReports();
        $this->loadHiddenComments();
        $this->loadLicenseComments();
    }
    public function rendered()
    {
        if (! $this->initialLoaded) {

            $this->initialLoaded = true; // فقط یک بار اجرا شود

            $this->js(<<<'JS'
            setTimeout(() => {
                window.dispatchEvent(new CustomEvent('toast-notification', {
                    detail: [{
                        title: 'موفق',
                        message: 'همه کامنت‌ها با موفقیت لود شدند.',
                        type: 'success',
                        duration: 5000
                    }]
                }));
            }, 50);
        JS);

        }
    }

    /**
     * loadComments - تب "همه کامنت‌ها"
     * فقط والدهایی که is_visible=true و is_approved=true دارند نمایش داده می‌شوند
     * اگر والد شرایط را داشت، تمام فرزندانش (بدون شرط) نمایش داده می‌شوند
     * اگر والد شرایط را نداشت، هیچ‌کدام از فرزندانش نمایش داده نمی‌شوند
     */
    public function loadComments()
    {
        $this->comments = Comments::getAdminCommentsQuery(
            [
                'is_visible' => false,
                'is_approved' => false,
            ],
            $this->filterType,
            $this->searchTitle
        )
            ->with(Comments::getNestedRelations())
            ->get();
    }


    public function loadHiddenComments()
    {
        $this->hiddenComments = Comments::where('is_visible', true)
            ->whereNull('parent_id')
            ->with(Comments::getNestedRelations())
            ->withCount([
                'likes as likes_count' => fn($q) => $q->where('is_like', true),
                'likes as dislikes_count' => fn($q) => $q->where('is_like', false),
            ])
            ->orderBy('created_at', 'desc')
            ->get();
    }


    public function loadLicenseComments()
    {
        $this->licenseComments = Comments::where('is_approved', true)
            ->whereNull('parent_id')
            ->with(Comments::getNestedRelations())
            ->withCount([
                'likes as likes_count' => fn($q) => $q->where('is_like', true),
                'likes as dislikes_count' => fn($q) => $q->where('is_like', false),
            ])
            ->orderBy('created_at', 'desc')
            ->get();
    }


    public function loadReports()
    {
        $this->reports = CommentReport::with([
            'user',
            'comment.user',
            'comment.commentable',
            'comment.replies.user', // اضافه کردن relations تودرتو برای گزارش‌ها
            'comment.replies.commentable',
        ])
            ->where('is_resolved', false)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    // استفاده از updated hook برای تغییرات real-time
    public function updated($property)
    {
        if (in_array($property, ['filterType', 'searchTitle'])) {
            $this->loadComments();
        }
    }

    public function updatedFilterType()
    {
        $this->searchTitle = '';
        $this->loadComments();
    }

    public function updatedSearchTitle()
    {
        $this->loadComments();
    }

    // متد جدید برای به‌روزرسانی cascade کامنت‌های فرزند
    private function updateChildComments($parentId, $field, $value)
    {
        if ($field === 'is_spoiler') {
            return;
        }

        $children = Comments::where('parent_id', $parentId)->get();

        foreach ($children as $child) {
            $child->update([$field => $value]);
            $this->updateChildComments($child->id, $field, $value);
        }
    }

    public function toggleApproval($commentId)
    {
        $comment = Comments::find($commentId);
        if (!$comment) {
//            session()->flash('error', 'کامنت پیدا نشد.');
            $this->dispatch('toast-notification', [
                'title' => 'خطا',
                'message' => 'کامنت پیدا نشد.',
                'type' => 'error', // success, error, warning, info
                'duration' => 5000
            ]);
            return;
        }

        $newStatus = !$comment->is_approved;

        // به‌روزرسانی کامنت والد
        $comment->update(['is_approved' => $newStatus]);

        // به‌روزرسانی cascade کامنت‌های فرزند
        $this->updateChildComments($commentId, 'is_approved', $newStatus);

        $this->loadComments();
        $this->loadLicenseComments();


//        session()->flash('message', 'وضعیت تایید کامنت و پاسخ‌های آن تغییر کرد.');
        $this->dispatch('toast-notification', [
            'title' => 'موفق',
            'message' => 'وضعیت تایید کامنت و پاسخ‌های آن تغییر کرد.',
            'type' => 'success', // success, error, warning, info
            'duration' => 5000
        ]);
    }

    public function toggleVisibility($commentId)
    {
        $comment = Comments::find($commentId);
        if (!$comment) {
//            session()->flash('error', 'کامنت پیدا نشد.');
            $this->dispatch('toast-notification', [
                'title' => 'خطا',
                'message' => 'کامنت پیدا نشد.',
                'type' => 'error', // success, error, warning, info
                'duration' => 5000
            ]);
            return;
        }

        $newStatus = !$comment->is_visible;

        // به‌روزرسانی کامنت والد
        $comment->update(['is_visible' => $newStatus]);

        // به‌روزرسانی cascade کامنت‌های فرزند
        $this->updateChildComments($commentId, 'is_visible', $newStatus);

        $this->loadComments();
        $this->loadHiddenComments();

//        session()->flash('message', 'وضعیت نمایش کامنت و پاسخ‌های آن تغییر کرد.');
        $this->dispatch('toast-notification', [
            'title' => 'موفق',
            'message' => 'وضعیت نمایش کامنت و پاسخ‌های آن تغییر کرد.',
            'type' => 'success', // success, error, warning, info
            'duration' => 5000
        ]);
    }

    public function toggleSpoiler($commentId)
    {
        $comment = Comments::find($commentId);
        if (!$comment) {
//            session()->flash('error', 'کامنت پیدا نشد.');
            $this->dispatch('toast-notification', [
                'title' => 'خطا',
                'message' => 'کامنت پیدا نشد.',
                'type' => 'error', // success, error, warning, info
                'duration' => 5000
            ]);
            return;
        }

        $newStatus = !$comment->is_spoiler;

        // فقط کامنت فعلی رو به‌روزرسانی کن - فرزندان رو تغییر نده
        $comment->update(['is_spoiler' => $newStatus]);

        $this->loadComments();
        $this->loadReports();

//        session()->flash('message', 'وضعیت اسپویل کامنت تغییر کرد.');
        $this->dispatch('toast-notification', [
            'title' => 'موفق',
            'message' => 'وضعیت اسپویل کامنت تغییر کرد.',
            'type' => 'success', // success, error, warning, info
            'duration' => 5000
        ]);
    }

    // متد جدید برای حذف cascade کامنت‌های فرزند
    private function deleteChildComments($parentId)
    {
        $children = Comments::where('parent_id', $parentId)->get();

        foreach ($children as $child) {
            $this->deleteChildComments($child->id);
            $child->delete();
        }
    }

    public function deleteComment($commentId)
    {
        $comment = Comments::find($commentId);
        if (!$comment) {
//            session()->flash('error', 'کامنت پیدا نشد.');
            $this->dispatch('toast-notification', [
                'title' => 'خطا',
                'message' => 'کامنت پیدا نشد.',
                'type' => 'error', // success, error, warning, info
                'duration' => 5000
            ]);
            return;
        }

        // حذف cascade کامنت‌های فرزند
        $this->deleteChildComments($commentId);

        // حذف کامنت والد
        $comment->delete();

        $this->loadComments();
        $this->loadReports();
        $this->loadHiddenComments();
        $this->loadLicenseComments();

//        session()->flash('message', 'کامنت و تمام پاسخ‌های آن با موفقیت حذف شد.');
        $this->dispatch('toast-notification', [
            'title' => 'موفق',
            'message' => 'کامنت و تمام پاسخ‌های آن با موفقیت حذف شد.',
            'type' => 'success', // success, error, warning, info
            'duration' => 5000
        ]);
    }

    public function adminReply($commentId, $content)
    {
        if (trim($content) === '') {
//            session()->flash('error', 'متن پاسخ خالی است.');
            $this->dispatch('toast-notification', [
                'title' => 'خطا',
                'message' => 'متن پاسخ خالی است.',
                'type' => 'error', // success, error, warning, info
                'duration' => 5000
            ]);
            return;
        }

        $parentComment = Comments::find($commentId);
        if (!$parentComment) {
//            session()->flash('error', 'کامنت والد پیدا نشد.');
            $this->dispatch('toast-notification', [
                'title' => 'خطا',
                'message' => 'کامنت والد پیدا نشد.',
                'type' => 'error', // success, error, warning, info
                'duration' => 5000
            ]);
            return;
        }

        Comments::create([
            'user_id' => auth()->id(),
            'commentable_id' => $parentComment->commentable_id,
            'commentable_type' => $parentComment->commentable_type,
            'parent_id' => $commentId,
            'content' => $content,
            'is_approved' => $parentComment->is_approved,
            'is_visible' => $parentComment->is_visible,
            'is_spoiler' => false,
        ]);

        // بدون Livewire refresh! فقط بروزرسانی دیتا پشت صحنه
        $this->loadComments();
        $this->loadLicenseComments();
        $this->loadHiddenComments();
//        $this->comments = $this->comments;
        $this->dispatch('reply-sent');
//        session()->flash('message', 'پاسخ ادمین ثبت شد.');
        $this->dispatch('toast-notification', [
            'title' => 'موفق',
            'message' => 'پاسخ ادمین ثبت شد.',
            'type' => 'success', // success, error, warning, info
            'duration' => 5000
        ]);
    }

    public function resolveReport($reportId)
    {
        $report = CommentReport::find($reportId);
        if ($report) {
            $report->update(['is_resolved' => true]);
            $this->loadReports();
//            session()->flash('message', 'گزارش به عنوان حل شده علامت‌گذاری شد.');
            $this->dispatch('toast-notification', [
                'title' => 'موفق',
                'message' => 'گزارش به عنوان حل شده علامت‌گذاری شد.',
                'type' => 'success', // success, error, warning, info
                'duration' => 5000
            ]);
        }
    }

    public function getCommentableTypesProperty()
    {
        return [
            'all' => 'همه انواع',
            Movies::class => 'فیلم‌ها',
            Series::class => 'سریال‌ها',
        ];
    }

    public function getShowSearchFieldProperty()
    {
        return $this->filterType !== 'all';
    }

    public function executeAction($type, $commentId)
    {
        $comment = Comments::find($commentId);
        if (!$comment) {
//            session()->flash('error', 'کامنت پیدا نشد.');
            $this->dispatch('toast-notification', [
                'title' => 'خطا',
                'message' => 'کامنت پیدا نشد.',
                'type' => 'error', // success, error, warning, info
                'duration' => 5000
            ]);
            return;
        }

        switch ($type) {
            case 'delete':
                $this->deleteComment($commentId);
                break;

            case 'approval':
                $this->toggleApproval($commentId);
                break;

            case 'visibility':
                $this->toggleVisibility($commentId);
                break;

            case 'spoiler':
                $this->toggleSpoiler($commentId);
                break;
        }
    }

    #[Layout('panel-admin.master')]
    public function render(): View
    {
        return view('livewire.user-admin.comments.comment-management');
    }
}
