@php
    $name = old('name', $registration->name ?? auth()->user()->name);
    $email = old('email', $registration->email ?? auth()->user()->email);
    $phone = old('phone', $registration->phone ?? '');
    $company = old('company', $registration->company ?? '');
    $ticket = old('ticket', $registration->ticket ?? '');
    $comments = old('comments', $registration->comments ?? '');
    $workshops = session()->hasOldInput() ? (array) old('workshops', []) : ($registration->workshops ?? []);
@endphp

<div class="form-group">
    <label for="name">Full Name</label>
    <input type="text" id="name" name="name" value="{{ is_string($name) ? $name : '' }}" maxlength="255" autocomplete="name" required>
    @error('name')
        <p class="form-error" role="alert">{{ $message }}</p>
    @enderror
</div>

<div class="form-group">
    <label for="email">Email Address</label>
    <input type="email" id="email" name="email" value="{{ is_string($email) ? $email : '' }}" maxlength="255" autocomplete="email" required>
    @error('email')
        <p class="form-error" role="alert">{{ $message }}</p>
    @enderror
</div>

<div class="form-group">
    <label for="phone">Phone Number</label>
    <input type="tel" id="phone" name="phone" value="{{ is_string($phone) ? $phone : '' }}" maxlength="30" autocomplete="tel">
    @error('phone')
        <p class="form-error" role="alert">{{ $message }}</p>
    @enderror
</div>

<div class="form-group">
    <label for="company">Company/Organization</label>
    <input type="text" id="company" name="company" value="{{ is_string($company) ? $company : '' }}" maxlength="255" autocomplete="organization">
    @error('company')
        <p class="form-error" role="alert">{{ $message }}</p>
    @enderror
</div>

<div class="form-group">
    <label for="ticket">Ticket Type</label>
    <select id="ticket" name="ticket" required>
        <option value="">Select a ticket type</option>
        <option value="early" @selected($ticket === 'early')>Early Bird ($299)</option>
        <option value="regular" @selected($ticket === 'regular')>Regular ($399)</option>
        <option value="vip" @selected($ticket === 'vip')>VIP ($599)</option>
    </select>
    @error('ticket')
        <p class="form-error" role="alert">{{ $message }}</p>
    @enderror
</div>

<fieldset class="form-group workshop-options">
    <legend>Workshops (select all that interest you)</legend>
    <div class="checkbox-group">
        <input type="checkbox" id="workshop1" name="workshops[]" value="html-css" @checked(in_array('html-css', $workshops, true))>
        <label for="workshop1">Intro to HTML &amp; CSS</label>
    </div>

    <div class="checkbox-group">
        <input type="checkbox" id="workshop2" name="workshops[]" value="javascript" @checked(in_array('javascript', $workshops, true))>
        <label for="workshop2">JavaScript Fundamentals</label>
    </div>

    <div class="checkbox-group">
        <input type="checkbox" id="workshop3" name="workshops[]" value="python" @checked(in_array('python', $workshops, true))>
        <label for="workshop3">Python for Beginners</label>
    </div>
    @error('workshops')
        <p class="form-error" role="alert">{{ $message }}</p>
    @enderror
    @error('workshops.*')
        <p class="form-error" role="alert">{{ $message }}</p>
    @enderror
</fieldset>

<div class="form-group">
    <label for="comments">Additional Comments</label>
    <textarea id="comments" name="comments" rows="4" maxlength="2000">{{ is_string($comments) ? $comments : '' }}</textarea>
    @error('comments')
        <p class="form-error" role="alert">{{ $message }}</p>
    @enderror
</div>
