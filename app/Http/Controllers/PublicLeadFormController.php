<?php

namespace App\Http\Controllers;

use App\Models\Deal;
use App\Models\LeadForm;
use App\Models\LeadSubmission;
use App\Models\Person;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class PublicLeadFormController extends Controller
{
    public function show(string $token)
    {
        $form = LeadForm::where('token', $token)->where('active', true)->firstOrFail();

        $captchaToken = Str::random(32);
        $a = random_int(1, 9);
        $b = random_int(1, 9);
        Cache::put($this->captchaKey($captchaToken), $a + $b, now()->addMinutes(10));

        return view('lead_forms.public', [
            'form' => $form,
            'captcha_question' => $form->captcha_enabled ? "{$a} + {$b}" : null,
            'captcha_token' => $captchaToken,
            'action' => route('public.lead-forms.submit', $form->token),
        ]);
    }

    public function submit(Request $request, string $token)
    {
        $form = LeadForm::where('token', $token)->where('active', true)->firstOrFail();

        $rules = [];
        foreach ($form->fields as $field) {
            $rule = $field['required'] ? 'required' : 'nullable';
            $rules[$field['key']] = match ($field['key']) {
                'email' => $rule . '|email',
                default => $rule . '|string|max:1000',
            };
        }

        if ($form->captcha_enabled) {
            $rules['captcha_token'] = 'required|string';
            $rules['captcha_answer'] = 'required|integer';
        }

        $validated = $request->validate($rules);

        if ($form->captcha_enabled) {
            $expected = Cache::pull($this->captchaKey($validated['captcha_token']));
            if (!$expected || (int) $validated['captcha_answer'] !== (int) $expected) {
                return back()->withErrors(['captcha_answer' => 'Captcha invalido.'])->withInput();
            }
        }

        $payload = [];
        foreach ($form->fields as $field) {
            $payload[$field['key']] = $validated[$field['key']] ?? null;
        }

        LeadSubmission::create([
            'lead_form_id' => $form->id,
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'referer' => $request->headers->get('referer'),
            'payload' => $payload,
        ]);

        $owner = User::where('tenant_id', $form->tenant_id)->orderBy('id')->first();
        if ($owner) {
            $person = null;
            if (!empty($payload['email'])) {
                $person = Person::firstOrCreate(
                    ['tenant_id' => $form->tenant_id, 'email' => $payload['email']],
                    [
                        'name' => $payload['name'] ?? $payload['email'],
                        'phone' => $payload['phone'] ?? null,
                    ]
                );
            }

            $title = $payload['name'] ?? $payload['email'] ?? 'Lead via formulario publico';

            $deal = Deal::create([
                'tenant_id' => $form->tenant_id,
                'title' => $title,
                'stage' => 'lead',
                'probability' => 10,
                'value' => 0,
                'owner_id' => $owner->id,
                'person_id' => $person?->id,
                'lead_form_id' => $form->id,
                'source' => 'Formulario publico: ' . $form->name,
            ]);

            app(\App\Services\ActivityLogService::class)->record(
                $deal,
                'created',
                'Lead criado via formulario publico',
                [
                    'source' => $deal->source,
                ],
                $owner->id
            );
        }

        return view('lead_forms.thankyou', [
            'message' => $form->success_message ?: 'Obrigado! A sua mensagem foi enviada.',
        ]);
    }

    public function embed(string $token)
    {
        $form = LeadForm::where('token', $token)->where('active', true)->firstOrFail();

        $src = route('public.lead-forms.show', $form->token);

        $js = "(function(){\n" .
            "  var iframe = document.createElement('iframe');\n" .
            "  iframe.src = '" . addslashes($src) . "';\n" .
            "  iframe.style.width = '100%';\n" .
            "  iframe.style.minHeight = '520px';\n" .
            "  iframe.style.border = '0';\n" .
            "  iframe.setAttribute('loading','lazy');\n" .
            "  var target = document.currentScript.parentNode;\n" .
            "  target.appendChild(iframe);\n" .
            "})();";

        return response($js)->header('Content-Type', 'application/javascript');
    }

    private function captchaKey(string $token): string
    {
        return 'lead_form_captcha:' . $token;
    }
}
