<?php

namespace App\Http\Controllers;

use App\Enums\ContactChannel;
use App\Models\ContactLink;
use App\Support\Site;
use Illuminate\View\View;

class PageController extends Controller
{
    public function about(): View
    {
        return view('pages.about');
    }

    public function contact(): View
    {
        return view('pages.contact', [
            'whatsappUrl' => Site::contactWhatsappUrl(),
            'telegramGroups' => ContactLink::groups(ContactChannel::Telegram),
            'whatsappGroups' => ContactLink::groups(ContactChannel::WhatsappGroup),
        ]);
    }
}
