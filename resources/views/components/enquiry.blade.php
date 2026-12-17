<section class="footer-enquiry" hidden data-enquiry>
    <h2>Message a showroom</h2>
    <form>
        <label>Showroom
            <select name="showroom">
                @foreach(config('showrooms') as $store)
                    <option value="{{ $store['email'] }}">{{ $store['name'] }}</option>
                @endforeach
            </select>
        </label>
        <div class="enquiry-name">
            <label>First name<input name="first" autocomplete="given-name" maxlength="60"></label>
            <label>Last name<input name="last" autocomplete="family-name" maxlength="60"></label>
        </div>
        <label>Email *<input type="email" name="email" autocomplete="email" maxlength="254" required></label>
        <label>Subject<input name="subject" maxlength="100"></label>
        <label>Message *<textarea name="message" rows="2" maxlength="1000" required></textarea></label>
        <button type="submit" class="button button-lime button-small">Draft email <span aria-hidden="true">↗</span></button>
        <p>Review and send in your email app.</p>
    </form>
</section>
