<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use App\Models\Fasilitas;
use App\Models\LegalService;
use App\Models\Pengumuman;
use App\Models\Prodi;
use App\Models\User;
use App\Support\Media;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

abstract class ResourceController extends Controller
{
    protected string $resourceKey;

    protected function definitions(): array
    {
        $commonText = static fn (string $name, string $label, string $rules = 'required|string|max:255'): array => [
            'name' => $name, 'label' => $label, 'type' => 'text', 'rules' => $rules,
        ];
        $textarea = static fn (string $name, string $label, string $rules = 'required|string'): array => [
            'name' => $name, 'label' => $label, 'type' => 'textarea', 'rules' => $rules,
        ];
        $select = static fn (string $name, string $label, array $options): array => [
            'name' => $name,
            'label' => $label,
            'type' => 'select',
            'options' => $options,
            'rules' => 'required|string|in:'.implode(',', array_keys($options)),
        ];

        return [
            'beritas' => [
                'title' => 'Berita', 'model' => Berita::class, 'slug_source' => 'judul', 'author' => true,
                'fields' => [
                    $commonText('judul', 'Judul'),
                    $commonText('kategori', 'Kategori'),
                    $textarea('ringkasan', 'Ringkasan'),
                    $textarea('isi', 'Isi Berita'),
                    $commonText('sumber_url', 'URL Sumber', 'nullable|url|max:2048'),
                    ['name' => 'gambar', 'label' => 'Gambar', 'type' => 'file', 'rules' => 'nullable|image|max:5120'],
                    ['name' => 'published_at', 'label' => 'Tanggal Terbit', 'type' => 'datetime-local', 'rules' => 'nullable|date'],
                ],
            ],
            'pengumumans' => [
                'title' => 'Pengumuman', 'model' => Pengumuman::class, 'slug_source' => 'judul', 'author' => true,
                'fields' => [
                    $commonText('judul', 'Judul'),
                    $textarea('isi', 'Isi Pengumuman'),
                    ['name' => 'tanggal_berlaku', 'label' => 'Tanggal Berlaku', 'type' => 'date', 'rules' => 'nullable|date'],
                    ['name' => 'is_active', 'label' => 'Aktif', 'type' => 'checkbox', 'rules' => 'sometimes|boolean'],
                ],
            ],
            'prodis' => [
                'title' => 'Program Studi', 'model' => Prodi::class,
                'fields' => [
                    $commonText('nama', 'Nama Program Studi'),
                    $commonText('jenjang', 'Jenjang'),
                    $commonText('akreditasi', 'Akreditasi'),
                    $textarea('deskripsi', 'Deskripsi'),
                    $textarea('visi', 'Visi'),
                    $textarea('misi', 'Misi'),
                ],
            ],
            'fasilitas' => [
                'title' => 'Fasilitas', 'model' => Fasilitas::class,
                'fields' => [
                    $commonText('nama', 'Nama Fasilitas'),
                    $commonText('kategori', 'Kategori'),
                    $textarea('deskripsi', 'Deskripsi'),
                    ['name' => 'kapasitas', 'label' => 'Kapasitas', 'type' => 'number', 'rules' => 'nullable|integer|min:0'],
                    ['name' => 'gambar', 'label' => 'Gambar', 'type' => 'file', 'rules' => 'nullable|image|max:5120'],
                ],
            ],
            'legal-services' => [
                'title' => 'Layanan Bantuan Hukum & Artikel Hukum', 'model' => LegalService::class, 'slug_source' => 'judul', 'author' => true,
                'fields' => [
                    $commonText('judul', 'Judul'),
                    $select('tipe', 'Tipe', ['bantuan_hukum' => 'Bantuan Hukum (Layanan)', 'artikel_hukum' => 'Artikel Hukum']),
                    $textarea('ringkasan', 'Ringkasan'),
                    $textarea('isi', 'Isi'),
                    $commonText('jadwal_kontak', 'Jadwal / Kontak Layanan', 'nullable|string|max:255'),
                    ['name' => 'gambar', 'label' => 'Gambar Sampul', 'type' => 'file', 'rules' => 'nullable|image|max:5120'],
                    $textarea('sumber_referensi', 'Sumber Referensi (sitasi dan URL)', 'nullable|string|max:10000'),
                    $select('status', 'Status Publikasi', ['draft' => 'Draft', 'published' => 'Published']),
                ],
            ],
            'users' => [
                'title' => 'Pengguna', 'model' => User::class,
                'fields' => [
                    $commonText('name', 'Nama'),
                    $commonText('email', 'Email', 'required|email|max:255'),
                    ['name' => 'password', 'label' => 'Kata Sandi', 'type' => 'password', 'rules' => 'required|string|min:8'],
                    $select('role', 'Role', ['admin' => 'Admin', 'editor' => 'Editor']),
                ],
            ],
        ];
    }

    protected function config(): array
    {
        return $this->definitions()[$this->resourceKey];
    }

    protected function query(): Builder
    {
        $model = $this->config()['model'];

        return $model::query();
    }

    public function index(Request $request): View
    {
        $search = $request->string('q')->trim()->value();
        $primaryField = $this->config()['fields'][0]['name'];
        $records = $this->query()
            ->when($search !== '', function (Builder $builder) use ($primaryField, $search): void {
                $needle = '%'.Str::lower($search).'%';
                $builder->whereRaw("LOWER({$primaryField}) LIKE ?", [$needle]);
            })
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.resources.index', [
            'resourceKey' => $this->resourceKey,
            'config' => $this->config(),
            'records' => $records,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return $this->form(null);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $config = $this->config();
        $modelClass = $config['model'];

        if (isset($config['slug_source'])) {
            $data['slug'] = $this->uniqueSlug((string) $data[$config['slug_source']]);
        }
        if ($config['author'] ?? false) {
            $data['user_id'] = $request->user()->id;
        }

        $record = new $modelClass;
        $record->fill($this->storeUploads($request, $data));
        $record->save();

        return redirect()->route("admin.{$this->resourceKey}.index")->with('status', 'Data berhasil ditambahkan.');
    }

    public function show(string $item): View
    {
        return view('admin.resources.show', [
            'resourceKey' => $this->resourceKey,
            'config' => $this->config(),
            'record' => $this->query()->findOrFail($item),
        ]);
    }

    public function edit(string $item): View
    {
        return $this->form($this->query()->findOrFail($item));
    }

    public function update(Request $request, string $item): RedirectResponse
    {
        $record = $this->query()->findOrFail($item);
        $data = $this->validated($request, $record);
        $config = $this->config();

        if (isset($config['slug_source'])) {
            $data['slug'] = $this->uniqueSlug((string) $data[$config['slug_source']], $record->getKey());
        }
        if ($config['author'] ?? false) {
            unset($data['user_id']);
        }
        if ($this->resourceKey === 'users' && blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        $uploads = $this->storeUploads($request, $data, $record);
        $record->fill($uploads);
        $record->save();

        return redirect()->route("admin.{$this->resourceKey}.index")->with('status', 'Data berhasil diperbarui.');
    }

    public function destroy(Request $request, string $item): RedirectResponse
    {
        $record = $this->query()->findOrFail($item);

        if ($record instanceof User) {
            if ($record->is($request->user())) {
                return back()->withErrors(['delete' => 'Akun yang sedang digunakan tidak dapat dihapus.']);
            }

            if ($record->beritas()->exists() || $record->pengumumans()->exists() || $record->legalServices()->exists()) {
                return back()->withErrors(['delete' => 'Pindahkan atau hapus konten milik akun ini sebelum menghapusnya.']);
            }
        }

        foreach (['gambar'] as $imageField) {
            if ($record->getAttribute($imageField)) {
                Media::delete($record->getAttribute($imageField));
            }
        }
        $record->delete();

        return redirect()->route("admin.{$this->resourceKey}.index")->with('status', 'Data berhasil dihapus.');
    }

    protected function form(?Model $record): View
    {
        return view('admin.resources.form', [
            'resourceKey' => $this->resourceKey,
            'config' => $this->config(),
            'record' => $record,
        ]);
    }

    protected function validated(Request $request, ?Model $record = null): array
    {
        $rules = [];
        foreach ($this->config()['fields'] as $field) {
            $fieldRules = explode('|', $field['rules']);
            if ($field['name'] === 'password' && $record) {
                $fieldRules = ['nullable', 'string', 'min:8'];
            }
            if ($field['name'] === 'email') {
                $fieldRules[] = Rule::unique('users', 'email')->ignore($record?->getKey());
            }
            $rules[$field['name']] = $fieldRules;
        }

        $data = $request->validate($rules);
        if (array_key_exists('is_active', $data) || collect($this->config()['fields'])->contains('name', 'is_active')) {
            $data['is_active'] = $request->boolean('is_active');
        }

        return $data;
    }

    protected function storeUploads(Request $request, array $data, ?Model $record = null): array
    {
        foreach ($this->config()['fields'] as $field) {
            if ($field['type'] !== 'file' || ! $request->hasFile($field['name'])) {
                continue;
            }

            if ($record?->getAttribute($field['name'])) {
                Media::delete($record->getAttribute($field['name']));
            }
            $data[$field['name']] = $request->file($field['name'])->storePublicly($this->resourceKey, Media::disk());
        }

        return $data;
    }

    protected function uniqueSlug(string $source, ?int $ignoreId = null): string
    {
        $base = Str::slug($source) ?: 'konten';
        $slug = $base;
        $suffix = 1;
        $query = $this->query();

        while ((clone $query)->where('slug', $slug)->when($ignoreId, fn ($builder) => $builder->whereKeyNot($ignoreId))->exists()) {
            $slug = "{$base}-{$suffix}";
            $suffix++;
        }

        return $slug;
    }
}
