<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class PhotoCommentTempController extends Controller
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

    public function index()
    {
        return view('admin.komentar.index');
    }

    public function list(Request $request)
    {
        $items = $this->readAll();
        // Sort desc by created_at
        usort($items, function($a, $b){
            return strcmp($b['created_at'] ?? '', $a['created_at'] ?? '');
        });
        return response()->json(['data' => $items]);
    }

    public function approve(string $id)
    {
        $items = $this->readAll();
        foreach ($items as &$item) {
            if (($item['id'] ?? null) === $id) {
                $item['status'] = 'Disetujui';
                break;
            }
        }
        $this->writeAll($items);
        return response()->json(['ok' => true]);
    }

    public function reject(string $id)
    {
        $items = $this->readAll();
        foreach ($items as &$item) {
            if (($item['id'] ?? null) === $id) {
                $item['status'] = 'Tidak Disetujui';
                break;
            }
        }
        $this->writeAll($items);
        return response()->json(['ok' => true]);
    }

    public function destroy(string $id)
    {
        $items = $this->readAll();
        $items = array_values(array_filter($items, function($i) use ($id){
            return ($i['id'] ?? null) !== $id;
        }));
        $this->writeAll($items);
        return response()->json(['ok' => true]);
    }
}
