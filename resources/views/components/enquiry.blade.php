<section class="footer-enquiry" id="enquiry" data-enquiry>
    <h2>Contact our team</h2>
    @if(session('enquiry_sent'))<p role="status">Thanks! Your message is in our admin inbox.</p>@endif
    @foreach($errors->enquiry->all() as $error)<p role="alert">{{ $error }}</p>@endforeach
    <form method="post" action="{{ route('enquiries.store') }}">
        @csrf
        <input type="hidden" name="website" value="">
        <label>Showroom
            <select name="showroom">
                @foreach(config('showrooms') as $key => $store)
                    <option value="{{ $key }}" @selected(old('enquiry.showroom') === $key)>{{ $store['name'] }}</option>
                @endforeach
            </select>
        </label>
        <div class="enquiry-name">
            <label>First name *<input required name="first" value="{{ old('enquiry.first') }}" autocomplete="given-name" maxlength="60"></label>
            <label>Last name<input name="last" value="{{ old('enquiry.last') }}" autocomplete="family-name" maxlength="60"></label>
        </div>
        <label>Email *<input type="email" name="email" value="{{ old('enquiry.email') }}" autocomplete="email" maxlength="254" required></label>
        <label>Subject<input name="subject" value="{{ old('enquiry.subject') }}" maxlength="100"></label>
        <label>Message *<textarea name="message" rows="2" maxlength="1000" required>{{ old('enquiry.message') }}</textarea></label>
        <button type="submit" class="button button-lime button-small">Send message</button>
        <p>Only administrators can read your message. No email will be sent.</p>
    </form>
</section>
