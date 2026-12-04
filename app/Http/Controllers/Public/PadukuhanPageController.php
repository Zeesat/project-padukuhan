<?php

declare(strict_types=1);

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Padukuhan;
use Illuminate\View\View;

class PadukuhanPageController extends Controller
{
    public function profil(): View
    {
        return view('pages.public.profil', ['padukuhan' => Padukuhan::current()]);
    }

    public function struktur(): View
    {
        return view('pages.public.struktur', ['padukuhan' => Padukuhan::current()]);
    }

    public function warga(): View
    {
        return view('pages.public.warga', ['padukuhan' => Padukuhan::current()]);
    }

    public function kontak(): View
    {
        return view('pages.public.kontak', ['padukuhan' => Padukuhan::current()]);
    }
}
