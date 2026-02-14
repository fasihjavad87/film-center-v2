<!-- resources/views/livewire/user-admin/comments/partials/comment-with-replies.blade.php -->

<!-- کامنت اصلی -->
@include('livewire.user-admin.comments.partials.comment-row', [
    'comment' => $comment,
    'level' => $level
])

<!-- فرم پاسخ ادمین برای کامنت اصلی -->
@if($comment->canReply())
    @include('livewire.user-admin.comments.partials.admin-reply-form', [
        'comment' => $comment,
        'level' => $level
    ])
@endif

<!-- پاسخ‌های این کامنت -->
@if($comment->relationLoaded('replies') && $comment->replies->isNotEmpty())
    @foreach($comment->replies as $reply)
        <!-- پاسخ سطح اول -->
        @include('livewire.user-admin.comments.partials.comment-row', [
            'comment' => $reply,
            'level' => $level + 1
        ])

        <!-- فرم پاسخ ادمین برای پاسخ سطح اول -->
        @if($reply->canReply())
            @include('livewire.user-admin.comments.partials.admin-reply-form', [
                'comment' => $reply,
                'level' => $level + 1
            ])
        @endif

        <!-- پاسخ‌های سطح دوم -->
        @if($reply->relationLoaded('replies') && $reply->replies->isNotEmpty())
            @foreach($reply->replies as $nestedReply)
                <!-- پاسخ سطح دوم -->
                @include('livewire.user-admin.comments.partials.comment-row', [
                    'comment' => $nestedReply,
                    'level' => $level + 2
                ])

                <!-- فرم پاسخ ادمین برای پاسخ سطح دوم -->
                @if($nestedReply->canReply())
                    @include('livewire.user-admin.comments.partials.admin-reply-form', [
                        'comment' => $nestedReply,
                        'level' => $level + 2
                    ])
                @endif

                <!-- پاسخ‌های سطح سوم -->
                @if($nestedReply->relationLoaded('replies') && $nestedReply->replies->isNotEmpty())
                    @foreach($nestedReply->replies as $deepReply)
                        <!-- پاسخ سطح سوم -->
                        @include('livewire.user-admin.comments.partials.comment-row', [
                            'comment' => $deepReply,
                            'level' => $level + 3
                        ])

                        <!-- فرم پاسخ ادمین برای پاسخ سطح سوم -->
                        @if($deepReply->canReply())
                            @include('livewire.user-admin.comments.partials.admin-reply-form', [
                                'comment' => $deepReply,
                                'level' => $level + 3
                            ])
                        @endif
                    @endforeach
                @endif
            @endforeach
        @endif
    @endforeach
@endif
