<?php

namespace App\Services;

use App\Models\Attachment;
use App\Models\Project;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;

class AttachmentService
{
    public function storeMany(iterable $files, Project $project, Model $attachable, string $category, int $userId): void
    {
        foreach ($files as $file) {
            if (! $file instanceof UploadedFile) {
                continue;
            }

            $path = $file->store("projects/{$project->id}/{$category}", 'public');

            Attachment::create([
                'project_id' => $project->id,
                'attachable_id' => $attachable->getKey(),
                'attachable_type' => $attachable::class,
                'category' => $category,
                'original_name' => $file->getClientOriginalName(),
                'file_path' => $path,
                'mime_type' => $file->getClientMimeType(),
                'file_size' => $file->getSize(),
                'uploaded_by' => $userId,
            ]);
        }
    }
}
