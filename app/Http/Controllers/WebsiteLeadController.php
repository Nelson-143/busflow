<?php

namespace App\Http\Controllers;

use App\Models\WebsiteLead;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class WebsiteLeadController extends Controller
{
    public function store(Request $request): Response
    {
        $request->merge([
            'name' => $this->cleanText($request->input('name'), 255),
            'email' => Str::lower(trim((string) $request->input('email'))),
            'subscribe_email' => Str::lower(trim((string) $request->input('subscribe_email'))),
            'phone' => $this->cleanPhone($request->input('phone')),
            'company' => $this->cleanText($request->input('company'), 255),
            'message' => $this->cleanText($request->input('message'), 2000),
            'source' => $this->cleanSource($request->input('source')),
        ]);

        $validator = Validator::make($request->all(), [
            'name' => ['nullable', 'string', 'max:255'],
            'email' => ['required_without:subscribe_email', 'nullable', 'email:rfc', 'max:255'],
            'subscribe_email' => ['required_without:email', 'nullable', 'email:rfc', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50', 'regex:/^[+0-9().\\-\\s]+$/'],
            'company' => ['nullable', 'string', 'max:255'],
            'message' => ['nullable', 'string', 'max:2000'],
            'source' => ['nullable', 'string', 'max:80', Rule::in(['contact', 'pricing', 'faq', 'newsletter', 'website'])],
        ]);

        if ($validator->fails()) {
            return response($validator->errors()->first(), 422);
        }

        $data = $validator->validated();

        WebsiteLead::create([
            'name' => $data['name'] ?: 'Website visitor',
            'email' => $data['email'] ?: $data['subscribe_email'],
            'phone' => $data['phone'] ?? null,
            'company' => $data['company'] ?? null,
            'source' => $data['source'] ?? 'website',
            'status' => 'new',
            'message' => $data['message'] ?? null,
            'ip_address' => $request->ip(),
            'user_agent' => Str::limit((string) $request->userAgent(), 255, ''),
        ]);

        return response('Thank you. We received your request and will contact you shortly.');
    }

    private function cleanText(mixed $value, int $limit): ?string
    {
        $text = trim(strip_tags((string) $value));
        $text = preg_replace('/[[:cntrl:]]/u', ' ', $text) ?? '';
        $text = preg_replace('/\s+/u', ' ', $text) ?? '';
        $text = trim($text);

        return $text === '' ? null : (string) Str::limit($text, $limit, '');
    }

    private function cleanPhone(mixed $value): ?string
    {
        $phone = trim((string) $value);

        if ($phone === '') {
            return null;
        }

        $phone = preg_replace('/[^+0-9().\-\s]/', '', $phone) ?? '';
        $phone = preg_replace('/\s+/', ' ', $phone) ?? '';
        $phone = trim($phone);

        return $phone === '' ? null : (string) Str::limit($phone, 50, '');
    }

    private function cleanSource(mixed $value): string
    {
        $source = Str::of((string) $value)->lower()->replaceMatches('/[^a-z0-9_\\-]/', '')->toString();

        return in_array($source, ['contact', 'pricing', 'faq', 'newsletter', 'website'], true) ? $source : 'website';
    }
}
