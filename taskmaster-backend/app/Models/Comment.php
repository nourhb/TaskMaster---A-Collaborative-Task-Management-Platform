<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Comment extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'content',
        'user_id',
        'task_id',
        'project_id',
        'parent_id',
        'is_edited',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_edited' => 'boolean',
    ];

    /**
     * Get the user who wrote the comment.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the task that owns the comment.
     */
    public function task()
    {
        return $this->belongsTo(Task::class);
    }

    /**
     * Get the project that owns the comment.
     */
    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    /**
     * Get the parent comment (for nested comments).
     */
    public function parent()
    {
        return $this->belongsTo(Comment::class, 'parent_id');
    }

    /**
     * Get the child comments (for nested comments).
     */
    public function children()
    {
        return $this->hasMany(Comment::class, 'parent_id');
    }

    /**
     * Get the comment's reactions.
     */
    public function reactions()
    {
        return $this->hasMany(Reaction::class);
    }

    /**
     * Check if the comment has any replies.
     */
    public function hasReplies()
    {
        return $this->children()->count() > 0;
    }

    /**
     * Get the comment's formatted content with mentions.
     */
    public function getFormattedContentAttribute()
    {
        // Convert @mentions to links
        $content = preg_replace('/@(\w+)/', '<a href="#" class="mention">@$1</a>', $this->content);
        
        // Convert URLs to links
        $content = preg_replace('/\b(https?:\/\/[^\s]+)/', '<a href="$1" target="_blank">$1</a>', $content);
        
        // Convert line breaks to <br> tags
        $content = nl2br($content);
        
        return $content;
    }

    /**
     * Scope a query to only include top-level comments (no parent).
     */
    public function scopeTopLevel($query)
    {
        return $query->whereNull('parent_id');
    }

    /**
     * Scope a query to only include comments for a specific task.
     */
    public function scopeForTask($query, $taskId)
    {
        return $query->where('task_id', $taskId);
    }

    /**
     * Scope a query to only include comments for a specific project.
     */
    public function scopeForProject($query, $projectId)
    {
        return $query->where('project_id', $projectId);
    }
} 