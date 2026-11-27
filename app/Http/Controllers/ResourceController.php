<?php

namespace App\Http\Controllers;

use App\Models\Resource;

class ResourceController extends Controller
{
    public function index()
    {
        $type = request('type');
        $search = request('q');

        $resources = Resource::public()
            ->when($type && in_array($type, ['document', 'video', 'link'], true), fn ($q) => $q->where('type', $type))
            ->when($search, function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('title', 'like', "%{$search}%")
                        ->orWhere('subject', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('pages.resources-page.index', compact('resources'));
    }

    public function download(int $id)
    {
        $res = Resource::public()->findOrFail($id);
        $res->increment('download_count');

        if ($res->file_path) {
            return redirect(asset('storage/' . $res->file_path));
        }

        if ($res->external_url) {
            return redirect()->away($res->external_url);
        }

        return redirect()->route('resources.index');
    }
}
