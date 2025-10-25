<?php

namespace App\Http\Controllers;

use App\Models\Photo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class PhotoCommentTempJsonController extends Controller
{
    protected function jsonPath(): string
    {
        return storage_path('app/komentar_temp.json');
    }

    protected function readAll(): array
    {
        $path = $this->jsonPath();
        if (!File::exists($path)) {
            File::ensureDirectoryExists(dirname($path));
            File::put($path, json_encode([]));
            return [];
        }
        $raw = File::get($path);
        $data = json_decode($raw, true);
        return is_array($data) ? $data : [];
    }

    protected function writeAll(array $items): void
    {
        $path = $this->jsonPath();
        File::put($path, json_encode(array_values($items), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }

    public function store(Photo $photo, Request $request)
    {
        $request->validate([
            'body' => ['required','string','min:3','max:2000'],
        ]);

        $items = $this->readAll();
        $now = now();
        
        // Get user info from authenticated user
        $user = auth()->user();
        
        $items[] = [
            'id'         => (string) Str::uuid(),
            'photo_id'   => $photo->id,
            'user_id'    => $user->id,
            'name'       => $user->name,
            'email'      => $user->email,
            'body'       => (string) $request->string('body'),
            'created_at' => $now->toIso8601String(),
            'status'     => 'Menunggu',
        ];
        $this->writeAll($items);

        return response()->json([
            'success' => true,
            'message' => 'Komentar berhasil dikirim dan menunggu persetujuan admin.',
            'comment' => [
                'name' => $user->name,
                'body' => $request->body,
                'created_at' => $now->diffForHumans(),
            ]
        ]);
    }
}
