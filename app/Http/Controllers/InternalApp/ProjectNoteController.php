<?php

namespace App\Http\Controllers\InternalApp;

use App\Models\System\InternalAppInstallation;
use App\Services\InternalAppService;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;

class ProjectNoteController extends Controller
{
    public function __construct()
    {
        InternalAppInstallation::ensureForRst();
        InternalAppService::touchPresence();
    }

    public function index(Request $request)
    {
        $search = trim((string) $request->query('q'));
        $projectFilter = (int) $request->query('project_id', 0);

        $query = DB::table('internal_project_notes as n')
            ->leftJoin('users as u', 'u.id', '=', 'n.user_id')
            ->leftJoin('personal_informations as pi', 'pi.user_id', '=', 'n.user_id')
            ->leftJoin('internal_projects as pj', 'pj.id', '=', 'n.project_id')
            ->whereNull('n.deleted_at')
            ->select('n.*', 'pj.name as project_name', DB::raw("COALESCE(NULLIF(pi.nick_name, ''), TRIM(COALESCE(pi.first_name, '') || ' ' || COALESCE(pi.last_name, '')), u.user_name, 'System') as author_name"));

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('n.title', 'like', '%'.$search.'%')
                    ->orWhere('n.description', 'like', '%'.$search.'%')
                    ->orWhere('n.tags', 'like', '%'.$search.'%');
            });
        }

        if ($projectFilter > 0) {
            $query->where('n.project_id', $projectFilter);
        }

        $notes = $query->orderByDesc('n.id')->get();

        $images = collect();
        if ($notes->isNotEmpty()) {
            $images = DB::table('internal_project_note_images')
                ->whereIn('note_id', $notes->pluck('id')->all())
                ->orderBy('sort_order')->orderBy('id')->get()
                ->groupBy('note_id');
        }

        $projects = DB::table('internal_projects')->orderBy('name')->get(['id', 'name']);

        return view('internal-app.project.notes', compact('notes', 'images', 'projects', 'projectFilter', 'search'));
    }

    public function store(Request $request)
    {
        $v = $this->validateData($request);

        $id = DB::table('internal_project_notes')->insertGetId([
            'user_id' => InternalAppService::userId() ?: null,
            'project_id' => $v['project_id'] ?? null,
            'title' => $v['title'],
            'description' => $v['description'] ?? null,
            'tags' => $this->normalizeTags($v['tags'] ?? null),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->storeImages($request, (int) $id);

        return response()->json(['status' => true, 'message' => 'Catatan berhasil disimpan.', 'id' => $id]);
    }

    public function update(Request $request, $id)
    {
        $note = DB::table('internal_project_notes')->where('id', $id)->whereNull('deleted_at')->first();
        abort_unless($note, 404);

        $v = $this->validateData($request);

        DB::table('internal_project_notes')->where('id', $id)->update([
            'project_id' => $v['project_id'] ?? null,
            'title' => $v['title'],
            'description' => $v['description'] ?? null,
            'tags' => $this->normalizeTags($v['tags'] ?? null),
            'updated_at' => now(),
        ]);

        foreach ((array) $request->input('delete_images', []) as $imageId) {
            $img = DB::table('internal_project_note_images')->where('id', $imageId)->where('note_id', $id)->first();
            if ($img) {
                $this->deleteFile($img->file_path);
                DB::table('internal_project_note_images')->where('id', $img->id)->delete();
            }
        }

        $this->storeImages($request, (int) $id);

        return response()->json(['status' => true, 'message' => 'Catatan diperbarui.']);
    }

    public function destroy($id)
    {
        $note = DB::table('internal_project_notes')->where('id', $id)->whereNull('deleted_at')->first();
        abort_unless($note, 404);

        foreach (DB::table('internal_project_note_images')->where('note_id', $id)->get() as $img) {
            $this->deleteFile($img->file_path);
        }

        DB::table('internal_project_note_images')->where('note_id', $id)->delete();
        DB::table('internal_project_notes')->where('id', $id)->update(['deleted_at' => now(), 'updated_at' => now()]);

        return response()->json(['status' => true, 'message' => 'Catatan dihapus.']);
    }

    protected function validateData(Request $request): array
    {
        return $request->validate([
            'project_id' => 'nullable|integer|exists:internal_projects,id',
            'title' => 'required|string|max:200',
            'description' => 'nullable|string|max:5000',
            'tags' => 'nullable|string|max:500',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp,gif|max:10240',
            'delete_images' => 'nullable|array',
            'delete_images.*' => 'integer',
        ]);
    }

    protected function normalizeTags(?string $tags): ?string
    {
        if (! $tags) {
            return null;
        }

        $parts = array_filter(array_map(fn ($tag) => trim($tag), explode(',', $tags)));

        return $parts ? implode(',', array_unique($parts)) : null;
    }

    protected function storeImages(Request $request, int $noteId): void
    {
        if (! $request->hasFile('images')) {
            return;
        }

        $dir = public_path('storages/internal-app/notes');
        if (! is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }

        $sort = (int) DB::table('internal_project_note_images')->where('note_id', $noteId)->max('sort_order');

        foreach ($request->file('images') as $file) {
            if (! $file || ! $file->isValid()) {
                continue;
            }

            $name = date('YmdHis').'-'.bin2hex(random_bytes(4)).'-'.preg_replace('/[^A-Za-z0-9._-]/', '-', $file->getClientOriginalName());
            $file->move($dir, $name);
            $sort++;

            DB::table('internal_project_note_images')->insert([
                'note_id' => $noteId,
                'file_path' => '/storages/internal-app/notes/'.$name,
                'original_name' => $file->getClientOriginalName(),
                'sort_order' => $sort,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    protected function deleteFile(?string $path): void
    {
        if (! $path || strpos($path, '/storages/internal-app/notes/') !== 0) {
            return;
        }

        $full = public_path(ltrim($path, '/'));
        if (is_file($full)) {
            @unlink($full);
        }
    }
}
