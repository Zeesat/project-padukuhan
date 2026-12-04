<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Actions\Notification\DispatchCommunityBroadcastAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SendBroadcastRequest;
use App\Http\Requests\Admin\UpdatePadukuhanRequest;
use App\Models\Padukuhan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AdminPadukuhanController extends Controller
{
    public function edit(): View
    {
        return view('pages.admin.padukuhan', ['padukuhan' => Padukuhan::current()]);
    }

    public function update(UpdatePadukuhanRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request): void {
            $padukuhan = Padukuhan::query()->orderBy('id_padukuhan')->first();
            $payload = $request->toPayload();

            if ($padukuhan === null) {
                Padukuhan::query()->create($payload);
            } else {
                $padukuhan->update($payload);
            }
        });

        return to_route('admin.padukuhan.edit')
            ->with('success', 'Profil dan data agregat Padukuhan berhasil diperbarui.');
    }

    public function broadcast(
        SendBroadcastRequest $request,
        DispatchCommunityBroadcastAction $action,
    ): RedirectResponse {
        $action->handle(
            title: trim($request->string('title')->toString()),
            message: trim($request->string('message')->toString()),
            actionUrl: $request->filled('action_url') ? trim($request->string('action_url')->toString()) : '/home',
        );

        return to_route('admin.padukuhan.edit')
            ->with('success', 'Siaran pengumuman warga telah dimasukkan ke antrean pengiriman.');
    }
}
