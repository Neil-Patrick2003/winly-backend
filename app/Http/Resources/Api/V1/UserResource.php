<?php

namespace App\Http\Resources\Api\V1;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin User
 */
class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'full_name' => $this->full_name,
            'username' => $this->username,
            'email' => $this->email,
            'avatar_url' => $this->avatar_url,
            'bio' => $this->bio,
            'cover_gradient' => $this->cover_gradient,
            // Null until one is uploaded; the gradient is what shows until then.
            'cover_url' => $this->cover_url,
            // The streak still standing rather than the stored column, so this
            // and the profile endpoint never disagree about the same user.
            'streak_days' => $this->currentStreak(),
            'longest_streak' => $this->longest_streak,
            'followers_count' => $this->followers_count,
            'following_count' => $this->following_count,
            // Counted where the caller asked for it; see ProfileResource for
            // why this is not the same figure as `wins_count`.
            'posts_count' => $this->whenHas('posts_count', fn (mixed $value): int => (int) $value),
            'wins_count' => $this->wins_count,
            'is_private' => $this->is_private,
            // A display preference: dates in full rather than "14m ago".
            'show_exact_times' => $this->show_exact_times,
            'is_admin' => $this->is_admin,
            'has_active_story' => $this->whenHas(
                'has_active_story',
                fn (mixed $value): bool => (bool) $value,
            ),
            /*
             * Whether there is anything new about your own story — one just
             * posted, or somebody having watched since you last looked.
             *
             * Yours alone: this is only ever loaded for the signed-in user,
             * and nobody else has business asking it about you.
             */
            'has_new_story_activity' => $this->whenHas(
                'has_new_story_activity',
                fn (mixed $value): bool => (bool) $value,
            ),
            'last_active_at' => $this->last_active_at?->toIso8601String(),
            'email_verified_at' => $this->email_verified_at?->toIso8601String(),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
