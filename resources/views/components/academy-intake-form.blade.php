@props(['type'])
@php
    $isRegistration = $type === 'registration';
    $bag = $errors->getBag($isRegistration ? 'academyRegistration' : 'academyEnquiry');
    $fields = ['name' => 'Full name', 'email' => 'Email address'];
    if ($isRegistration) {
        $fields = ['name' => 'Full name', 'creator_username' => 'Registered creator username', 'email' => 'Email address', 'whatsapp' => 'WhatsApp number (optional)'];
    }
@endphp
@if (session('academy_'.$type.'_sent'))
    <div class="academy-registration" role="status">
        <h3>Thank you — we’ve received your {{ $isRegistration ? 'registration' : 'enquiry' }}.</h3>
        <p>{{ $isRegistration ? 'Your registration is pending verification. Our team will check your creator account and contact you about access. Team confirmation is required before training access is granted.' : 'Our team will review your message and reply to the email address you provided.' }}</p>
    </div>
@else
    <form method="POST" action="{{ route($isRegistration ? 'academy.register' : 'academy.contact') }}" class="academy-registration" aria-label="{{ $isRegistration ? 'Independent creator registration' : 'Business enquiry' }}">
        @csrf
        <div class="hidden" aria-hidden="true"><label>Leave this empty<input name="website" type="text" tabindex="-1" autocomplete="off"></label></div>
        @foreach ($fields as $field => $label)
            @php
                $inputType = match ($field) { 'email' => 'email', 'whatsapp' => 'tel', default => 'text' };
                $maximumLength = match ($field) { 'creator_username' => 100, 'whatsapp' => 40, default => 255 };
            @endphp
            <div>
                <label for="academy-{{ $type }}-{{ $field }}">{{ $label }}{{ $field === 'whatsapp' ? '' : ' *' }}</label>
                <input id="academy-{{ $type }}-{{ $field }}" name="{{ $type }}[{{ $field }}]" type="{{ $inputType }}" value="{{ old($type.'.'.$field) }}" @required($field !== 'whatsapp') maxlength="{{ $maximumLength }}" class="pd-input-light" @if ($field === 'name') autocomplete="name" @elseif ($field === 'email') autocomplete="email" @elseif ($field === 'whatsapp') autocomplete="tel" @endif aria-describedby="academy-{{ $type }}-{{ $field }}-error">
                <div id="academy-{{ $type }}-{{ $field }}-error"><x-input-error :messages="$bag->get($type.'.'.$field)" /></div>
            </div>
        @endforeach
        @unless ($isRegistration)
            <div>
                <label for="academy-enquiry-message">Message *</label>
                <textarea id="academy-enquiry-message" name="enquiry[message]" required rows="5" maxlength="5000" class="pd-input-light w-full">{{ old('enquiry.message') }}</textarea>
                <x-input-error :messages="$bag->get('enquiry.message')" />
            </div>
        @endunless
        <p id="academy-{{ $type }}-privacy">Privacy notice: we use these details to {{ $isRegistration ? 'check your referral registration and contact you about Academy access' : 'respond to your business enquiry' }}. Please do not send passwords, identity documents or other sensitive information here.</p>
        <label class="academy-consent" for="academy-{{ $type }}-consent"><input id="academy-{{ $type }}-consent" type="checkbox" name="{{ $type }}[privacy_accepted]" value="1" required @checked(old($type.'.privacy_accepted')) aria-describedby="academy-{{ $type }}-privacy"> I agree to my details being used for this purpose. *</label>
        <x-input-error :messages="$bag->get($type.'.privacy_accepted')" />
        <x-input-error :messages="$bag->get('website')" />
        <button class="pd-cta-primary" type="submit">{{ $isRegistration ? 'Submit for Verification →' : 'Send Enquiry →' }}</button>
    </form>
@endif
