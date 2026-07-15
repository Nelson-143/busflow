<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WebsiteLead;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class WebsiteLeadController extends Controller
{
    private const STATUSES = [
        'new' => 'New',
        'contacted' => 'Contacted',
        'qualified' => 'Qualified',
        'closed_deal' => 'Closed Deal',
        'lost' => 'Lost',
    ];

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $status = $request->query('status');

        $leads = WebsiteLead::query()
            ->when($status && array_key_exists($status, self::STATUSES), fn ($query) => $query->where('status', $status))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('company', 'like', "%{$search}%")
                        ->orWhere('message', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(30)
            ->withQueryString();

        return view('admin.website-leads.index', [
            'title' => 'Website Leads',
            'leads' => $leads,
            'statuses' => self::STATUSES,
            'search' => $search,
            'status' => $status,
        ]);
    }

    public function create(): View
    {
        return view('admin.website-leads.create', [
            'title' => 'Add Lead',
            'statuses' => self::STATUSES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['created_by'] = backpack_user()?->id;
        $data['closed_at'] = $data['status'] === 'closed_deal' ? now() : null;
        $data['contacted_at'] = in_array($data['status'], ['contacted', 'qualified', 'closed_deal'], true) ? now() : null;

        $lead = WebsiteLead::create($data);

        return redirect(backpack_url('website-leads/'.$lead->id))->with('success', 'Lead added.');
    }

    public function show(WebsiteLead $lead): View
    {
        return view('admin.website-leads.show', [
            'title' => 'Lead Details',
            'lead' => $lead,
            'statuses' => self::STATUSES,
        ]);
    }

    public function update(Request $request, WebsiteLead $lead): RedirectResponse
    {
        $data = $this->validated($request);
        $data['closed_at'] = $data['status'] === 'closed_deal' ? ($lead->closed_at ?: now()) : null;
        $data['contacted_at'] = in_array($data['status'], ['contacted', 'qualified', 'closed_deal'], true) ? ($lead->contacted_at ?: now()) : null;

        $lead->update($data);

        return back()->with('success', 'Lead updated.');
    }

    public function status(Request $request, WebsiteLead $lead): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(self::STATUSES))],
            'admin_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $lead->forceFill([
            'status' => $data['status'],
            'admin_notes' => $data['admin_notes'] ?? $lead->admin_notes,
            'contacted_at' => in_array($data['status'], ['contacted', 'qualified', 'closed_deal'], true) ? ($lead->contacted_at ?: now()) : $lead->contacted_at,
            'closed_at' => $data['status'] === 'closed_deal' ? ($lead->closed_at ?: now()) : ($data['status'] === 'lost' ? null : $lead->closed_at),
        ])->save();

        return back()->with('success', 'Lead status updated.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'email:rfc', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'company' => ['nullable', 'string', 'max:255'],
            'source' => ['required', 'string', 'max:80'],
            'status' => ['required', Rule::in(array_keys(self::STATUSES))],
            'message' => ['nullable', 'string', 'max:2000'],
            'admin_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        foreach (['name', 'phone', 'company', 'source', 'message', 'admin_notes'] as $field) {
            if (isset($data[$field])) {
                $data[$field] = (string) Str::of($data[$field])->stripTags()->trim();
            }
        }

        $data['email'] = Str::lower($data['email']);

        return $data;
    }
}
