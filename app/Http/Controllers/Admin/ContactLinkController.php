<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ContactChannel;
use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateContactLinksRequest;
use App\Models\ContactLink;
use App\Support\Site;
use App\Support\SiteCache;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ContactLinkController extends Controller
{
    public function edit(): View
    {
        $storedWhatsapp = Site::storedWhatsappNumber();

        return view('admin.contact.edit', [
            'whatsapp' => $storedWhatsapp ?? '',
            'fallbackWhatsapp' => $storedWhatsapp === null ? Site::whatsappNumber() : null,
            'telegramGroups' => ContactLink::groups(ContactChannel::Telegram),
            'whatsappGroups' => ContactLink::groups(ContactChannel::WhatsappGroup),
        ]);
    }

    public function update(UpdateContactLinksRequest $request): RedirectResponse
    {
        $data = $request->validated();

        DB::transaction(function () use ($data): void {
            ContactLink::query()->delete();

            $whatsappUrl = Site::normalizeWhatsappUrl($data['whatsapp'] ?? null);

            if ($whatsappUrl !== null) {
                ContactLink::query()->create([
                    'channel' => ContactChannel::Whatsapp,
                    'title' => 'واتساب',
                    'url' => $whatsappUrl,
                    'sort_order' => 1,
                ]);
            }

            $this->storeGroups(ContactChannel::Telegram, $data['telegram'] ?? []);
            $this->storeGroups(ContactChannel::WhatsappGroup, $data['whatsapp_groups'] ?? []);
        });

        SiteCache::flush();

        return redirect()
            ->route('admin.contact.edit')
            ->with('success', 'تم حفظ روابط التواصل.');
    }

    /**
     * @param  list<array{title: string, url: string}>  $groups
     */
    private function storeGroups(ContactChannel $channel, array $groups): void
    {
        foreach (array_values($groups) as $index => $group) {
            ContactLink::query()->create([
                'channel' => $channel,
                'title' => $group['title'],
                'url' => $group['url'],
                'sort_order' => $index + 1,
            ]);
        }
    }
}
