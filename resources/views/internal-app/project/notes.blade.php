@extends('internal-app.layouts.app')
@section('title', 'Catatan')
@section('subtitle', 'Catatan project dengan judul, deskripsi, tag, dan gambar')

@section('body')
<div x-data="{
        add: false,
        edit: false,
        form: { id: null, title: '', description: '', tags: '' },
        currentImages: [],
        deleteImages: [],
        openAdd() {
            this.form = { id: null, title: '', description: '', tags: '' };
            this.currentImages = [];
            this.deleteImages = [];
            this.add = true;
            this.$nextTick(() => setProjectSelect('noteProjectAdd', null, null));
        },
        openEdit(note) {
            this.form = { id: note.id, title: note.title, description: note.description || '', tags: note.tags || '' };
            this.currentImages = note.images || [];
            this.deleteImages = [];
            this.edit = true;
            this.$nextTick(() => setProjectSelect('noteProjectEdit', note.project_id, note.project_name));
        },
        toggleDelete(id) {
            this.deleteImages = this.deleteImages.includes(id)
                ? this.deleteImages.filter((x) => x !== id)
                : [...this.deleteImages, id];
        }
     }" class="space-y-5">

    <div class="flex flex-wrap items-center justify-between gap-3">
        <h2 class="font-bold text-slate-800">Daftar Catatan</h2>
        <div class="flex flex-1 flex-wrap items-center justify-end gap-2">
            <form method="GET" action="{{ route('internal.projects.notes.index') }}" class="flex flex-1 flex-wrap items-center gap-2 sm:max-w-2xl">
                <input name="q" value="{{ $search ?? '' }}" placeholder="Cari judul, deskripsi, tag..." class="min-w-[160px] flex-1 rounded-xl border border-slate-200 px-3 py-2 text-sm">
                <div class="w-44 shrink-0">
                    <select name="project_id" data-placeholder="Semua project" onchange="this.form.submit()" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">
                        <option value="">Semua project</option>
                        @foreach($projects as $pj)
                        <option value="{{ $pj->id }}" @selected((int) $projectFilter === (int) $pj->id)>{{ $pj->name }}</option>
                        @endforeach
                    </select>
                </div>
                <button class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-600"><i class="fa-solid fa-magnifying-glass"></i></button>
            </form>
            <a href="{{ route('internal.projects.index') }}" class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600">Project</a>
            <button @click="openAdd()" class="rounded-xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white"><i class="fa-solid fa-plus mr-1"></i>Catatan Baru</button>
        </div>
    </div>

    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
        @forelse($notes as $n)
        @php
            $tags = $n->tags ? array_values(array_filter(array_map('trim', explode(',', $n->tags)))) : [];
            $noteImages = $images[$n->id] ?? collect();
            $noteData = [
                'id' => $n->id,
                'title' => $n->title,
                'description' => $n->description,
                'tags' => $n->tags,
                'project_id' => $n->project_id,
                'project_name' => $n->project_name,
                'images' => $noteImages->map(fn ($i) => ['id' => $i->id, 'url' => asset(ltrim($i->file_path, '/')), 'name' => $i->original_name])->values(),
            ];
        @endphp
        <div class="ia-card flex flex-col p-5">
            <div class="flex items-start justify-between gap-2">
                <h3 class="text-lg font-bold leading-snug text-slate-800">{{ $n->title }}</h3>
                <div class="flex shrink-0 gap-1">
                    <button @click="openEdit(@js($noteData))" class="rounded-lg border border-slate-200 px-2 py-1 text-[11px] font-semibold text-slate-600"><i class="fa-solid fa-pen"></i></button>
                    <button onclick="deleteNote({{ $n->id }})" class="rounded-lg bg-red-50 px-2 py-1 text-[11px] font-semibold text-red-600"><i class="fa-solid fa-trash"></i></button>
                </div>
            </div>

            @if($tags)
            <div class="mt-2 flex flex-wrap gap-1">
                @foreach($tags as $tag)
                <span class="rounded-full bg-blue-50 px-2 py-0.5 text-[10px] font-semibold text-blue-700">#{{ $tag }}</span>
                @endforeach
            </div>
            @endif

            @if($n->project_name)
            <div class="mt-2">
                <span class="inline-flex items-center gap-1 rounded-full bg-sky-50 px-2.5 py-0.5 text-[10px] font-bold text-sky-600"><i class="fa-solid fa-diagram-project text-[9px]"></i> {{ $n->project_name }}</span>
            </div>
            @endif

            <p class="mt-2 line-clamp-4 min-h-[40px] whitespace-pre-line text-sm text-slate-600">{{ $n->description ?: 'Tanpa deskripsi.' }}</p>

            @if($noteImages->count())
            <div class="mt-3 grid grid-cols-3 gap-2">
                @foreach($noteImages->take(6) as $img)
                <a href="{{ asset(ltrim($img->file_path, '/')) }}" target="_blank" rel="noopener" class="group relative block overflow-hidden rounded-lg border border-slate-100">
                    <img src="{{ asset(ltrim($img->file_path, '/')) }}" alt="{{ $img->original_name }}" class="h-20 w-full object-cover transition group-hover:scale-105">
                </a>
                @endforeach
            </div>
            @if($noteImages->count() > 6)
            <p class="mt-1 text-[11px] text-slate-400">+{{ $noteImages->count() - 6 }} gambar lainnya</p>
            @endif
            @endif

            <div class="mt-3 flex items-center justify-between border-t border-slate-100 pt-2 text-[11px] text-slate-400">
                <span><i class="fa-solid fa-user mr-1"></i>{{ $n->author_name }}</span>
                <span>{{ \Illuminate\Support\Carbon::parse($n->updated_at)->format('d M Y H:i') }}</span>
            </div>
        </div>
        @empty
        <div class="ia-card p-10 text-center text-sm text-slate-400 md:col-span-2 xl:col-span-3">Belum ada catatan. Klik Catatan Baru.</div>
        @endforelse
    </div>

    <div x-show="add" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4">
        <div class="max-h-[90vh] w-full max-w-xl overflow-y-auto rounded-2xl bg-white p-5 shadow-xl" @click.outside="add=false">
            <div class="flex items-center justify-between"><h3 class="font-bold">Catatan Baru</h3><button @click="add=false" class="text-slate-400"><i class="fa-solid fa-xmark"></i></button></div>
            <form class="mt-4 grid gap-3" enctype="multipart/form-data" onsubmit="return submitNote(event)">
                <input name="title" x-model="form.title" placeholder="Judul catatan" class="rounded-xl border border-slate-200 px-3 py-2 text-sm" required>
                <div>
                    <label class="mb-1 block text-[11px] font-semibold uppercase tracking-wide text-slate-400">Project</label>
                    <select id="noteProjectAdd" name="project_id" data-placeholder="Pilih project..." class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">
                        <option value="">Tanpa project</option>
                    </select>
                </div>
                <textarea name="description" x-model="form.description" rows="4" placeholder="Deskripsi catatan..." class="rounded-xl border border-slate-200 px-3 py-2 text-sm"></textarea>
                <input name="tags" x-model="form.tags" placeholder="Tag (pisahkan dengan koma): desain, revisi, urgent" class="rounded-xl border border-slate-200 px-3 py-2 text-sm">
                <div>
                    <label class="mb-1 block text-[11px] font-semibold uppercase tracking-wide text-slate-400">Gambar (bisa lebih dari satu)</label>
                    <input type="file" name="images[]" accept="image/*" multiple class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs">
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" @click="add=false" class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600">Batal</button>
                    <button class="rounded-xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <div x-show="edit" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4">
        <div class="max-h-[90vh] w-full max-w-xl overflow-y-auto rounded-2xl bg-white p-5 shadow-xl" @click.outside="edit=false">
            <div class="flex items-center justify-between"><h3 class="font-bold">Edit Catatan</h3><button @click="edit=false" class="text-slate-400"><i class="fa-solid fa-xmark"></i></button></div>
            <form class="mt-4 grid gap-3" enctype="multipart/form-data" onsubmit="return submitNote(event)">
                <input type="hidden" name="id" x-model="form.id">
                <input name="title" x-model="form.title" placeholder="Judul catatan" class="rounded-xl border border-slate-200 px-3 py-2 text-sm" required>
                <div>
                    <label class="mb-1 block text-[11px] font-semibold uppercase tracking-wide text-slate-400">Project</label>
                    <select id="noteProjectEdit" name="project_id" data-placeholder="Pilih project..." class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">
                        <option value="">Tanpa project</option>
                    </select>
                </div>
                <textarea name="description" x-model="form.description" rows="4" placeholder="Deskripsi catatan..." class="rounded-xl border border-slate-200 px-3 py-2 text-sm"></textarea>
                <input name="tags" x-model="form.tags" placeholder="Tag (pisahkan dengan koma)" class="rounded-xl border border-slate-200 px-3 py-2 text-sm">

                <div x-show="currentImages.length" x-cloak>
                    <p class="mb-1 text-[11px] font-semibold uppercase tracking-wide text-slate-400">Gambar tersimpan (klik untuk hapus)</p>
                    <template x-for="id in deleteImages" :key="'del-' + id">
                        <input type="hidden" name="delete_images[]" :value="id">
                    </template>
                    <div class="grid grid-cols-3 gap-2">
                        <template x-for="img in currentImages" :key="img.id">
                            <button type="button" @click="toggleDelete(img.id)" class="group relative overflow-hidden rounded-lg border" :class="deleteImages.includes(img.id) ? 'border-red-400 ring-2 ring-red-200' : 'border-slate-100'">
                                <img :src="img.url" :alt="img.name" class="h-20 w-full object-cover" :class="deleteImages.includes(img.id) ? 'opacity-40' : ''">
                                <span x-show="deleteImages.includes(img.id)" class="absolute inset-0 flex items-center justify-center text-xs font-bold text-red-600">Hapus</span>
                            </button>
                        </template>
                    </div>
                </div>

                <div>
                    <label class="mb-1 block text-[11px] font-semibold uppercase tracking-wide text-slate-400">Tambah gambar baru</label>
                    <input type="file" name="images[]" accept="image/*" multiple class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs">
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" @click="edit=false" class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600">Batal</button>
                    <button class="rounded-xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function setProjectSelect(selectId, projectId, projectName) {
    const sel = document.getElementById(selectId);
    if (!sel) return;

    if (projectId) {
        let option = sel.querySelector('option[value="' + projectId + '"]');
        if (!option) {
            option = document.createElement('option');
            option.value = projectId;
            option.textContent = projectName || ('Project #' + projectId);
            sel.appendChild(option);
        }
        sel.value = String(projectId);
    } else {
        sel.value = '';
    }

    if (window.jQuery && window.jQuery.fn && window.jQuery.fn.select2) {
        window.jQuery(sel).val(sel.value).trigger('change.select2');
    }
}

async function submitNote(e) {
    e.preventDefault();
    const form = e.target;
    const fd = new FormData(form);
    const id = fd.get('id');
    const url = id
        ? `{{ route('internal.projects.notes.update', ['id' => '__ID__']) }}`.replace('__ID__', id)
        : `{{ route('internal.projects.notes.store') }}`;
    try {
        const d = await postForm(url, fd);
        iaToast(d.message);
        setTimeout(() => iaReload(), 500);
    } catch (err) {
        iaToast(err.message, false);
    }
    return false;
}

async function deleteNote(id) {
    if (!confirm('Hapus catatan ini?')) return;
    try {
        const d = await postJson(`{{ route('internal.projects.notes.destroy', ['id' => '__ID__']) }}`.replace('__ID__', id), {});
        iaToast(d.message);
        setTimeout(() => iaReload(), 500);
    } catch (err) {
        iaToast(err.message, false);
    }
}
</script>
@endsection
