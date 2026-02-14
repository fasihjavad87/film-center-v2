<?php

namespace App\Http\Traits;

trait CommentRelations
{
    public static function getNestedRelations()
    {
        return [
            // کامنت اصلی
            'user',
            'commentable',

            // سطح 1
            'allReplies.user',
            'allReplies.commentable',
            'allReplies.likes',

            // سطح 2
            'allReplies.allReplies.user',
            'allReplies.allReplies.commentable',
            'allReplies.allReplies.likes',

            // سطح 3
            'allReplies.allReplies.allReplies.user',
            'allReplies.allReplies.allReplies.commentable',
            'allReplies.allReplies.allReplies.likes',
        ];
    }
}
