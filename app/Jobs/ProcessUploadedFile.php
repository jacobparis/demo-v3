<?php

namespace App\Jobs;

use App\Models\Contact;
use App\Models\Note;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Storage;

class ProcessUploadedFile implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public readonly string $path,
        public readonly int $userId,
    ) {}

    public function handle(): void
    {
        $size = Storage::size($this->path);
        $contact = Contact::query()->firstOrFail();

        Note::create([
            'body' => "Queue processed uploaded file {$this->path} ({$size} bytes).",
            'contact_id' => $contact->getKey(),
            'user_id' => $this->userId,
        ]);
    }
}
