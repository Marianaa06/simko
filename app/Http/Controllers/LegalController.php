<?php

namespace App\Http\Controllers;

use Illuminate\Support\Carbon;
use Illuminate\View\View;

class LegalController extends Controller
{
    public function termsOfService(): View
    {
        return $this->render('Syarat Layanan', 'legal.terms-of-service');
    }

    public function termsAndConditions(): View
    {
        return $this->render('Syarat & Ketentuan', 'legal.terms-and-conditions');
    }

    public function privacyPolicy(): View
    {
        return $this->render('Kebijakan Privasi', 'legal.privacy-policy');
    }

    /**
     * @param  view-string  $view
     */
    private function render(string $title, string $view): View
    {
        return view($view, [
            'title' => $title,
            'version' => (string) config('legal.version'),
            'effectiveDateLabel' => Carbon::parse(config('legal.effective_date'))
                ->translatedFormat('d F Y'),
            'contactEmail' => (string) config('legal.contact_email'),
        ]);
    }
}
