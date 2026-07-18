<?php

namespace App\Http\Controllers;

use App\Models\Speaker;
use App\Support\ConferenceMenu;
use Illuminate\View\View;

class ConferencePageController extends Controller
{
    public function home(string $locale): View
    {
        return $this->show($locale, 'welcome');
    }

    public function show(string $locale, string $page): View
    {
        abort_unless(ConferenceMenu::isValidPage($page), 404);

        $view = "pages.{$page}";
        if (! view()->exists($view)) {
            $view = 'pages.placeholder';
        }

        $speakers = $page === 'speakers'
            ? Speaker::query()->published()->get()
            : collect();

        return view($view, [
            'page' => $page,
            'locale' => $locale,
            'speakers' => $speakers,
        ]);
    }
}
