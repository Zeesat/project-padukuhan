<?php

declare(strict_types=1);

namespace App\Http\Controllers\Public;

use App\Actions\Editorial\DeleteKegiatanAction;
use App\Actions\Editorial\SaveKegiatanAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Editorial\KegiatanFilterRequest;
use App\Http\Requests\Editorial\SaveKegiatanRequest;
use App\Models\Kegiatan;
use App\Queries\Editorial\PublicKegiatanIndexQuery;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class KegiatanController extends Controller
{
    public function index(KegiatanFilterRequest $request, PublicKegiatanIndexQuery $query): View
    {
        return view('kegiatan.index', $query->execute($request->toData()));
    }

    public function show(string $slug): View
    {
        $kegiatan = Kegiatan::findBySlugOrId($slug);

        return view('kegiatan.show', compact('kegiatan'));
    }

    public function create(): View
    {
        Gate::authorize('create', Kegiatan::class);

        return view('kegiatan.create');
    }

    public function store(SaveKegiatanRequest $request, SaveKegiatanAction $action): RedirectResponse
    {
        Gate::authorize('create', Kegiatan::class);
        $action->create($request->toData(), $request->user());

        return to_route('kegiatan.index')->with('success', 'Kegiatan berhasil ditambahkan.');
    }

    public function edit(Kegiatan $kegiatan): View
    {
        Gate::authorize('update', $kegiatan);

        return view('kegiatan.edit', compact('kegiatan'));
    }

    public function update(SaveKegiatanRequest $request, Kegiatan $kegiatan, SaveKegiatanAction $action): RedirectResponse
    {
        Gate::authorize('update', $kegiatan);
        $action->update($kegiatan, $request->toData());

        return to_route('kegiatan.index')->with('success', 'Kegiatan berhasil diperbarui.');
    }

    public function destroy(Kegiatan $kegiatan, DeleteKegiatanAction $action): RedirectResponse
    {
        Gate::authorize('delete', $kegiatan);
        $action->handle($kegiatan);

        return to_route('kegiatan.index')->with('success', 'Kegiatan berhasil dihapus.');
    }
}
