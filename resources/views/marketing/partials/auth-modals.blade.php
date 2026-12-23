<style>
    #header-register {
        -ms-overflow-style: none;
        scrollbar-width: none;
    }

    #header-register::-webkit-scrollbar {
        display: none;
    }

    #header-register .login-form {
        padding-bottom: 3rem;
    }

    #header-register .login-form__field select {
        display: block;
        width: 100%;
        height: 2.5rem;
        padding: 0 1.125rem;
        font-size: 1.0625rem;
        color: #303133;
        border: 2px solid #f3f3f3;
        background-color: #f3f3f3;
        border-radius: .3125rem;
        outline: 0;
        transition: .3s ease;
    }

    #header-register .login-form__field select:focus {
        border-color: #f69220;
    }

    @media (min-width: 1051px) {
        #header-register .login-form__field select {
            height: 3.25rem;
        }
    }
</style>
<div id="header-login" class="l-header__login reveal js-header-login" data-reveal data-animation-in="fade-in" data-animation-out="fade-out" data-append-to="header" data-additional-overlay-classes="l-header__login-overlay">
    <button class="close-button" data-close type="button"><span class="u-visuallyhidden">Close login modal</span><span><img src="{{ asset('keydek/bank-pro/images/assets/ico-x.svg') }}" width="24" height="24" alt=""></span></button>
    <div class="login-form"><h3><img src="{{ asset('keydek/bank-pro/images/assets/ico-lock.svg') }}" width="24" height="24" alt=""> Log In</h3>
        <form action="{{ route('login') }}" method="POST">@csrf <input type="hidden" name="_auth_form" value="login">
            @if(session('message') && old('_auth_form') === 'login')<p class="auth-errors">{{ session('message') }}</p>@endif
            <div class="login-form__field js-form-field"><label for="login-account-number">Account Number</label><input id="login-account-number" name="account_number" type="text" class="input-text" value="{{ old('_auth_form') === 'login' ? old('account_number') : '' }}" autocomplete="username" required>@if(old('_auth_form') === 'login')@error('account_number')<span class="auth-errors">{{ $message }}</span>@enderror @endif</div>
            <div class="login-form__field js-form-field"><label for="login-password">Password</label><input id="login-password" name="password" type="password" class="input-text" autocomplete="current-password" required>@if(old('_auth_form') === 'login')@error('password')<span class="auth-errors">{{ $message }}</span>@enderror @endif</div>
            @if(old('_auth_form') === 'login')@error('e')<p class="auth-errors">{{ $message }}</p>@enderror @endif
            @if(old('_auth_form') === 'login')@error('g-recaptcha-response')<p class="auth-errors">{{ $message }}</p>@enderror @endif
            <div class="g-recaptcha" data-sitekey="{{ config('services.recaptcha.key') }}"></div><div class="login-form__submit"><button class="button--primary js-login-submit" type="submit">Login</button></div>
        </form><div class="login-form__help"><a href="{{ route('password.request') }}" class="login-form__help-link login-form__help-link--large">Forgot Password?</a></div>
    </div>
</div>
<div id="header-register" class="l-header__login reveal js-header-login" data-reveal data-animation-in="fade-in" data-animation-out="fade-out" data-append-to="header" data-additional-overlay-classes="l-header__login-overlay">
    <button class="close-button" data-close type="button"><span class="u-visuallyhidden">Close registration modal</span><span><img src="{{ asset('keydek/bank-pro/images/assets/ico-x.svg') }}" width="24" height="24" alt=""></span></button>
    <div class="login-form"><h3><img src="{{ asset('keydek/bank-pro/images/assets/ico-lock.svg') }}" width="24" height="24" alt=""> Open Account</h3>
        <form action="{{ route('register') }}" method="POST">@csrf <input type="hidden" name="_auth_form" value="register">
            @if(session('message') && old('_auth_form') === 'register')<p class="auth-errors">{{ session('message') }}</p>@endif
            @foreach(['fullname'=>'Full Name','email'=>'Email Address','date_of_birth'=>'Date of Birth','phone'=>'Phone Number','address'=>'Address'] as $name => $label)<div class="login-form__field js-form-field"><label for="register-{{ $name }}">{{ $label }}</label><input id="register-{{ $name }}" name="{{ $name }}" type="{{ $name === 'email' ? 'email' : ($name === 'date_of_birth' ? 'date' : 'text') }}" class="input-text" value="{{ old('_auth_form') === 'register' ? old($name) : '' }}" required>@if(old('_auth_form') === 'register')@error($name)<span class="auth-errors">{{ $message }}</span>@enderror @endif</div>@endforeach
            <div class="login-form__field js-form-field"><label for="register-country">Country</label><x-country-select id="register-country" name="country" :data-selected="old('_auth_form') === 'register' ? old('country') : ''" required />@if(old('_auth_form') === 'register')@error('country')<span class="auth-errors">{{ $message }}</span>@enderror @endif</div>
            @foreach(['gender'=>['Gender','Male','Female','Other'],'marital_status'=>['Marital Status','Single','Married','Divorced','Widowed'],'account_type'=>['Account Type','Savings','Current','Business','Offshore','Personalized']] as $name => $options)<div class="login-form__field js-form-field"><label for="register-{{ $name }}">{{ $options[0] }}</label><select id="register-{{ $name }}" name="{{ $name }}" required><option value="">Select</option>@foreach(array_slice($options, 1) as $option)<option value="{{ $option }}" @selected(old('_auth_form') === 'register' && old($name) === $option)>{{ $option }}</option>@endforeach</select>@if(old('_auth_form') === 'register')@error($name)<span class="auth-errors">{{ $message }}</span>@enderror @endif</div>@endforeach
            <div class="login-form__field js-form-field"><label for="register-password">Password</label><input id="register-password" name="password" type="password" class="input-text" autocomplete="new-password" required>@if(old('_auth_form') === 'register')@error('password')<span class="auth-errors">{{ $message }}</span>@enderror @endif</div>
            <div class="login-form__field js-form-field"><label for="register-password-confirmation">Confirm Password</label><input id="register-password-confirmation" name="password_confirmation" type="password" class="input-text" autocomplete="new-password" required></div>
            @if(old('_auth_form') === 'register')@error('g-recaptcha-response')<p class="auth-errors">{{ $message }}</p>@enderror @endif
            <div class="g-recaptcha" data-sitekey="{{ config('services.recaptcha.key') }}"></div><div class="login-form__submit"><button class="button--primary js-login-submit" type="submit">Open Account</button></div>
        </form>
    </div>
</div>
@if(($openAuthModal ?? null) || (session('message') && in_array(old('_auth_form'), ['login','register'], true)) || ($errors->any() && in_array(old('_auth_form'), ['login','register'], true)))
<script>
document.addEventListener('DOMContentLoaded', function () {
    var id = @json($openAuthModal ?? old('_auth_form'));
    var attempts = 0;
    var openWhenReady = window.setInterval(function () {
        var modal = document.getElementById('header-' + id);
        var trigger = document.querySelector('[data-open="header-' + id + '"]');

        if (modal && trigger && modal.getAttribute('data-reveal')) {
            window.clearInterval(openWhenReady);
            if (window.jQuery) {
                window.jQuery(modal).foundation('open');
            } else {
                trigger.click();
            }
        } else if (++attempts >= 20) {
            window.clearInterval(openWhenReady);
        }
    }, 100);
});
</script>
@endif
<script>
document.addEventListener('DOMContentLoaded', function () {
    const country = document.getElementById('register-country');
    if (country && country.dataset.selected) {
        country.value = country.dataset.selected;
    }

    const routes = {
        about: @json(route('marketing.about-us')),
        careers: @json(route('marketing.careers')),
        contact: @json(route('marketing.customer-support')),
        giving: @json(route('marketing.giving-back')),
        home: @json(route('home')),
        news: @json(route('marketing.news')),
        payments: @json(route('marketing.payments')),
        privacy: @json(route('marketing.privacy-policy')),
    };
    const destinations = {
        'about grandis offshore heritage': routes.about,
        'careers': routes.careers,
        'email us': routes.contact,
        'giving back': routes.giving,
        'grandis offshore heritage security™': routes.privacy,
        'latest news': routes.news,
        'loan payments': routes.payments,
        'location': routes.contact,
        'member services': routes.contact,
        'news & events': routes.news,
        'referral service': routes.contact,
        'sitemap': routes.home,
    };

    document.querySelectorAll('.l-footer a[href="#"], .frequently-searched a[href="#"]').forEach(function (link) {
        const text = link.textContent.replace(/\s+/g, ' ').trim().toLowerCase();
        link.href = destinations[text] || (link.closest('.footer-site-links__right') ? routes.privacy : routes.contact);
    });
});
</script>
