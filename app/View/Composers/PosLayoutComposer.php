<?php

namespace App\View\Composers;

use App\Models\Session;
use Illuminate\View\View;

class PosLayoutComposer
{
    /**
     * Bind data to the view.
     */
    public function compose(View $view): void
    {
        $view->with('openSessions', Session::where('status', 'open')->count());
    }
}
