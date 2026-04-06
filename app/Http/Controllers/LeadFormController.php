<?php

namespace App\Http\Controllers;

use App\Models\LeadForm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class LeadFormController extends Controller
{
    public function index()
    {
        $forms = LeadForm::where('tenant_id', Auth::user()->tenant_id)
            ->withCount('submissions')
            ->orderByDesc('id')
            ->get();

        return inertia('LeadForms/Index', [
            'forms' => $forms,
        ]);
    }

    public function create()
    {
        return inertia('LeadForms/Create');
    }

    public function store(Request $request)
    {
        $data = $this->validateForm($request);
        $data['tenant_id'] = Auth::user()->tenant_id;
        $data['token'] = Str::random(32);

        $form = LeadForm::create($data);

        return redirect()->route('lead-forms.show', $form);
    }

    public function show(LeadForm $lead_form)
    {
        if ($lead_form->tenant_id !== Auth::user()->tenant_id) {
            abort(403);
        }

        $lead_form->load(['submissions' => function ($q) {
            $q->orderByDesc('id');
        }]);

        return inertia('LeadForms/Show', [
            'form' => $lead_form,
        ]);
    }

    public function edit(LeadForm $lead_form)
    {
        if ($lead_form->tenant_id !== Auth::user()->tenant_id) {
            abort(403);
        }

        return inertia('LeadForms/Edit', [
            'form' => $lead_form,
        ]);
    }

    public function update(Request $request, LeadForm $lead_form)
    {
        if ($lead_form->tenant_id !== Auth::user()->tenant_id) {
            abort(403);
        }

        $data = $this->validateForm($request);

        $lead_form->update($data);

        return redirect()->route('lead-forms.show', $lead_form);
    }

    public function destroy(LeadForm $lead_form)
    {
        if ($lead_form->tenant_id !== Auth::user()->tenant_id) {
            abort(403);
        }

        $lead_form->delete();

        return redirect()->route('lead-forms.index');
    }

    private function validateForm(Request $request): array
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'active' => 'boolean',
            'captcha_enabled' => 'boolean',
            'success_message' => 'nullable|string|max:1000',
            'fields' => 'required|array|min:1',
            'fields.*.key' => 'required|string',
            'fields.*.label' => 'required|string',
            'fields.*.type' => 'required|string',
            'fields.*.required' => 'required|boolean',
        ]);

        $validated['active'] = (bool) ($validated['active'] ?? true);
        $validated['captcha_enabled'] = true;

        return $validated;
    }
}
