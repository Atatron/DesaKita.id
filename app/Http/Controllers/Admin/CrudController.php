<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/** CRUD generik berbasis config/cms.php. */
class CrudController extends Controller
{
    private function cfg(Request $request, string $resource): array
    {
        $cfg = config("cms.resources.$resource");
        abort_unless($cfg, 404);
        abort_unless(in_array($request->user()->role, $cfg['roles'], true), 403, 'Peran Anda tidak boleh mengelola data ini.');
        return $cfg + ['key' => $resource];
    }

    private function query(array $cfg)
    {
        $q = $cfg['model']::query();
        foreach ($cfg['scope'] ?? [] as $k => $v) $q->where($k, $v);
        return $q;
    }

    public function index(Request $request, string $resource)
    {
        $cfg = $this->cfg($request, $resource);
        $q = $this->query($cfg);
        if ($cfg['order'] ?? null) $q->orderBy(...$cfg['order']); else $q->latest('id');
        $first = array_key_first($cfg['columns']);
        if ($s = $request->query('q')) $q->where($first, 'like', "%$s%");

        return view('admin.crud.index', ['cfg' => $cfg, 'rows' => $q->paginate(15)->withQueryString()]);
    }

    public function create(Request $request, string $resource)
    {
        return view('admin.crud.form', ['cfg' => $this->cfg($request, $resource), 'row' => null]);
    }

    public function store(Request $request, string $resource)
    {
        $cfg = $this->cfg($request, $resource);
        $data = $this->payload($request, $cfg, null);
        $cfg['model']::create($data + ($cfg['defaults'] ?? []));
        return redirect()->route('admin.crud.index', $resource)->with('ok', 'Data berhasil ditambahkan.');
    }

    public function edit(Request $request, string $resource, int $id)
    {
        $cfg = $this->cfg($request, $resource);
        return view('admin.crud.form', ['cfg' => $cfg, 'row' => $this->query($cfg)->findOrFail($id)]);
    }

    public function update(Request $request, string $resource, int $id)
    {
        $cfg = $this->cfg($request, $resource);
        $row = $this->query($cfg)->findOrFail($id);
        $row->update($this->payload($request, $cfg, $row));
        return redirect()->route('admin.crud.index', $resource)->with('ok', 'Data berhasil diperbarui.');
    }

    public function destroy(Request $request, string $resource, int $id)
    {
        $cfg = $this->cfg($request, $resource);
        $row = $this->query($cfg)->findOrFail($id);
        abort_if($resource !== 'warga' && $row instanceof \App\Models\User && $row->id === $request->user()->id, 403);
        $row->delete();
        return back()->with('ok', 'Data dihapus.');
    }

    private function payload(Request $request, array $cfg, $row): array
    {
        $rules = [];
        foreach ($cfg['fields'] as $name => $f) {
            $type = $f[0];
            $r = [empty($f['required']) || $type === 'checkbox' ? 'nullable' : 'required'];
            $r = array_merge($r, explode('|', (string) match ($type) {
                'number' => 'numeric', 'date' => 'date', 'datetime' => 'date', 'image' => 'image|max:4096',
                'checkbox' => 'boolean', 'select' => 'in:'.implode(',', array_keys($f['options'])), default => 'string|max:'.($type === 'textarea' ? 20000 : 255),
            }));
            if (! empty($f['rule'])) $r[] = $f['rule'];
            if (! empty($f['unique'])) {
                [$table, $col] = explode(',', $f['unique']);
                $r[] = Rule::unique($table, $col)->ignore($row?->id);
            }
            if ($type === 'password' && ! $row && $cfg['key'] === 'admins') $r[0] = 'required';
            if ($type === 'password') $r[] = 'min:8';
            $rules[$name] = $r;
        }
        $data = $request->validate($rules);

        $out = [];
        foreach ($cfg['fields'] as $name => $f) {
            $type = $f[0];
            if ($type === 'checkbox') { $out[$name] = $request->boolean($name); continue; }
            if ($type === 'image') {
                if ($request->hasFile($name)) {
                    if ($row?->$name) Storage::disk(config('filesystems.media_disk'))->delete($row->$name);
                    $out[$name] = $request->file($name)->store('uploads', config('filesystems.media_disk'));
                }
                continue;
            }
            if ($type === 'password') {
                if (! empty($data[$name])) $out[$name] = Hash::make($data[$name]);
                elseif (! $row) $out[$name] = Hash::make(Str::random(12));
                continue;
            }
            $out[$name] = $data[$name] ?? null;
        }

        if ($cfg['key'] === 'news') {
            $out['published_at'] = $out['published_at'] ?? now();
            $out['slug'] = $row?->slug ?? Str::slug($out['title']).'-'.Str::lower(Str::random(4));
        }
        if ($cfg['key'] === 'warga' && ! $row) $out['must_change_password'] = true;
        if ($cfg['key'] === 'warga' && $row && ! empty($data['password'])) $out['must_change_password'] = true;
        return $out;
    }
}
