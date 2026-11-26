<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegistrationController extends Controller
{
    public function index(Request $request): View
    {
        $registrations = $request->user()->registrations()->latest('id')->get();

        return view('registrations.index', compact('registrations'));
    }

    public function store(Request $request): RedirectResponse
    {
        try {
            $data = $this->validateRegistration($request);
        } catch (ValidationException $exception) {
            throw $exception->redirectTo(route('home').'#register');
        }

        $request->user()->registrations()->create($data);

        return redirect()->route('registrations.index')->with('status', 'Registration created.');
    }

    public function edit(Request $request, string $registration): View
    {
        $registration = $request->user()->registrations()->findOrFail($registration);

        return view('registrations.edit', compact('registration'));
    }

    public function update(Request $request, string $registration): RedirectResponse
    {
        $registration = $request->user()->registrations()->findOrFail($registration);
        $registration->update($this->validateRegistration($request));

        return redirect()->route('registrations.index')->with('status', 'Registration updated.');
    }

    public function destroy(Request $request, string $registration): RedirectResponse
    {
        $registration = $request->user()->registrations()->findOrFail($registration);
        $registration->delete();

        return redirect()->route('registrations.index')->with('status', 'Registration deleted.');
    }

    private function validateRegistration(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'company' => ['nullable', 'string', 'max:255'],
            'ticket' => ['required', 'in:early,regular,vip'],
            'workshops' => ['sometimes', 'array', 'max:3'],
            'workshops.*' => ['required', 'distinct', 'in:html-css,javascript,python'],
            'comments' => ['nullable', 'string', 'max:2000'],
        ], [
            'ticket.in' => 'Choose an available ticket type.',
            'workshops.max' => 'Choose up to three workshops.',
            'workshops.*.in' => 'Choose workshops from the available options.',
            'workshops.*.distinct' => 'Select each workshop only once.',
        ]);

        $data['phone'] = $data['phone'] ?? null;
        $data['company'] = $data['company'] ?? null;
        $data['workshops'] = array_values($data['workshops'] ?? []);
        $data['comments'] = $data['comments'] ?? null;

        return $data;
    }
}
