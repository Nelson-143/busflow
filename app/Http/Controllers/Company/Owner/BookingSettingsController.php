<?php

namespace App\Http\Controllers\Company\Owner;

use App\Http\Controllers\Controller;
use App\Models\OperatorStorefront;
use App\Models\TicketTemplate;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class BookingSettingsController extends Controller
{
    public function updateChannel(Request $request): RedirectResponse
    {
        $storefront = OperatorStorefront::where('tenant_id', auth()->user()->tenant_id)->firstOrFail();
        $data = $request->validate([
            'slug' => ['required', 'alpha_dash', 'max:80', Rule::unique('operator_storefronts', 'slug')->ignore($storefront->id)],
            'custom_domain' => ['nullable', 'string', 'max:255', Rule::unique('operator_storefronts', 'custom_domain')->ignore($storefront->id)],
            'welcome_message' => ['nullable', 'string', 'max:500'], 'boarding_note' => ['nullable', 'string', 'max:1000'],
            'refund_policy' => ['nullable', 'string', 'max:3000'], 'terms_url' => ['nullable', 'url', 'max:1000'],
            'maximum_advance_booking_days' => ['required', 'integer', 'min:1', 'max:365'],
            'seat_hold_minutes' => ['required', 'integer', 'min:2', 'max:30'],
            'allow_guest_booking' => ['nullable', 'boolean'], 'is_published' => ['nullable', 'boolean'],
        ]);
        $data['slug'] = Str::lower($data['slug']);
        $data['custom_domain'] = filled($data['custom_domain'] ?? null) ? Str::lower(trim($data['custom_domain'])) : null;
        $data['allow_guest_booking'] = $request->boolean('allow_guest_booking');
        $data['is_published'] = $request->boolean('is_published');
        $data['updated_by'] = auth()->id();
        $storefront->update($data);

        return redirect()->route('owner.settings.index', ['section' => 'booking'])->with('success', 'Booking channel settings saved.');
    }

    public function updateTicketTemplate(Request $request): RedirectResponse
    {
        $tenantId = auth()->user()->tenant_id;
        $template = TicketTemplate::firstOrNew(['tenant_id' => $tenantId]);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'sample' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:5120'],
            'page_width' => ['required', 'numeric', 'min:100', 'max:2000'], 'page_height' => ['required', 'numeric', 'min:100', 'max:2000'],
            'fields' => ['nullable', 'array'], 'fields.*.label' => ['nullable', 'string', 'max:80'],
            'fields.*.x' => ['nullable', 'numeric', 'min:0', 'max:100'], 'fields.*.y' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'fields.*.font_size' => ['nullable', 'integer', 'min:6', 'max:40'], 'fields.*.visible' => ['nullable', 'boolean'],
        ]);

        if ($request->hasFile('sample')) {
            if ($template->sample_path) Storage::disk('public')->delete($template->sample_path);
            $file = $request->file('sample');
            $template->sample_path = $file->store('ticket-templates/'.$tenantId, 'public');
            $template->sample_original_name = $file->getClientOriginalName();
            $template->sample_mime = $file->getMimeType();
        }

        $fields = collect(TicketTemplate::FIELDS)->mapWithKeys(function ($defaultLabel, $key) use ($request) {
            $input = $request->input("fields.$key", []);
            return [$key => [
                'label' => filled($input['label'] ?? null) ? $input['label'] : $defaultLabel,
                'x' => (float) ($input['x'] ?? 5), 'y' => (float) ($input['y'] ?? 5),
                'font_size' => (int) ($input['font_size'] ?? 12), 'visible' => (bool) ($input['visible'] ?? false),
            ]];
        })->all();

        $template->fill([
            'name' => $data['name'], 'field_mapping' => $fields,
            'render_settings' => ['page_width' => (float) $data['page_width'], 'page_height' => (float) $data['page_height']],
            'is_active' => true, 'updated_by' => auth()->id(),
        ]);
        $template->tenant_id = $tenantId;
        $template->save();

        return redirect()->route('owner.settings.index', ['section' => 'booking'])->with('success', 'Digital ticket template and field mapping saved.');
    }
}
