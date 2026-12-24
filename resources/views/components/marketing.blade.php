@props(['title' => 'Banking built around you', 'openModal' => null])
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Secure personal and business banking from Grandis Offshore Heritage.">
    <title>{{ $title }} | Grandis Offshore Heritage</title>
    <link rel="stylesheet" href="{{ asset('keydek/bank-pro/use.typekit.net/ehc6rvq.css') }}">
    <link rel="stylesheet" href="{{ asset('keydek/bank-pro/css/main0338.css') }}">
    <link rel="stylesheet" href="{{ asset('keydek/marketing.css') }}">
    <style>
        #register-modal .ish-modal-card {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        #register-modal .ish-modal-card::-webkit-scrollbar {
            display: none;
        }
    </style>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <!-- Smartsupp Live Chat script -->
    <script type="text/javascript">
    var _smartsupp = _smartsupp || {};
    _smartsupp.key = '883641ad181b79a19a09141289874c500afec793';
    window.smartsupp||(function(d) {
      var s,c,o=smartsupp=function(){ o._.push(arguments)};o._=[];
      s=d.getElementsByTagName('script')[0];c=d.createElement('script');
      c.type='text/javascript';c.charset='utf-8';c.async=true;
      c.src='https://www.smartsuppchat.com/loader.js?';s.parentNode.insertBefore(c,s);
    })(document);
    </script>
    <noscript>Powered by <a href="https://www.smartsupp.com" target="_blank">Smartsupp</a></noscript>

</head>
<body>
<header class="ish-header">
    <div class="ish-top"><a href="mailto:support@grandisoffshoreheritage.com">support@grandisoffshoreheritage.com</a><span> | </span><a href="tel:+15143125678">+1 (514) 312-5678</a></div>
    <div class="ish-nav">
        <a href="{{ route('home') }}" class="ish-logo"><img src="{{ asset('assets/img/logo-1.png') }}" alt="Grandis Offshore Heritage"></a>
        <button class="ish-menu" type="button" aria-controls="site-nav" aria-expanded="false">Menu</button>
        <nav id="site-nav" aria-label="Primary navigation">
            <a href="{{ route('marketing.bank') }}">Bank</a><a href="{{ route('marketing.save') }}">Save</a><a href="{{ route('marketing.borrow') }}">Borrow</a><a href="{{ route('marketing.invest') }}">Invest</a><a href="{{ route('marketing.business-banking') }}">Business</a><a href="{{ route('marketing.learn-and-plan') }}">Learn &amp; Plan</a><a href="{{ route('marketing.about-us') }}">About</a>
        </nav>
        <div class="ish-actions"><button type="button" data-modal="login">Login</button><button type="button" class="ish-primary" data-modal="register">Open Account</button></div>
    </div>
</header>
<main>{{ $slot }}</main>
<section class="ish-prefooter"><h2>Ready to move your finances forward?</h2><p>Open an account or talk with our support team today.</p><button class="ish-primary" data-modal="register">Open an Account</button> <a class="ish-button" href="{{ route('marketing.customer-support') }}">Contact Us</a></section>
<footer class="ish-footer">
 <div><img src="{{ asset('assets/img/white-logo.png') }}" alt="Grandis Offshore Heritage"><p>Premium financial services for clients around the globe.</p></div>
 <div><h3>Banking</h3><a href="{{ route('marketing.checking-accounts') }}">Checking Accounts</a><a href="{{ route('marketing.credit-cards') }}">Credit Cards</a><a href="{{ route('marketing.certificates') }}">Certificates</a><a href="{{ route('marketing.payments') }}">Payments</a></div>
 <div><h3>Company</h3><a href="{{ route('marketing.about-us') }}">About Us</a><a href="{{ route('marketing.careers') }}">Careers</a><a href="{{ route('marketing.giving-back') }}">Giving Back</a><a href="{{ route('marketing.news') }}">News</a></div>
 <div><h3>Support</h3><a href="{{ route('marketing.customer-support') }}">Customer Support</a><a href="{{ route('marketing.faqs') }}">FAQs</a><a href="{{ route('marketing.privacy-policy') }}">Privacy &amp; Security</a></div>
 <p class="ish-copy">&copy; {{ date('Y') }} Grandis Offshore Heritage. All rights reserved.</p>
</footer>

<div class="ish-modal" id="login-modal" role="dialog" aria-modal="true" aria-labelledby="login-title" hidden><div class="ish-modal-card"><button class="ish-close" type="button" aria-label="Close">&times;</button><h2 id="login-title">Online Banking Login</h2><p>Welcome back. Access your account securely.</p>
 <form method="POST" action="{{ route('login') }}">@csrf
  <input type="hidden" name="_auth_form" value="login">
  @if(session('message'))<div class="ish-alert">{{ session('message') }}</div>@endif
  <label for="login-account">Account Number</label><input id="login-account" name="account_number" inputmode="numeric" value="{{ old('account_number') }}" required autocomplete="username">
  @error('account_number')<span class="ish-error">{{ $message }}</span>@enderror
  <label for="login-password">Password</label><input id="login-password" type="password" name="password" required autocomplete="current-password">
  @error('password')<span class="ish-error">{{ $message }}</span>@enderror
  @error('g-recaptcha-response')<span class="ish-error">{{ $message }}</span>@enderror
  <div class="g-recaptcha" data-sitekey="{{ config('services.recaptcha.key') }}"></div>
  <button class="ish-primary ish-submit" type="submit">Log In</button><a href="{{ route('password.request') }}">Forgot your password?</a>
 </form></div></div>
<div class="ish-modal" id="register-modal" role="dialog" aria-modal="true" aria-labelledby="register-title" hidden><div class="ish-modal-card ish-register"><button class="ish-close" type="button" aria-label="Close">&times;</button><h2 id="register-title">Open an Account</h2><p>Tell us about yourself to get started.</p>
 <form method="POST" action="{{ route('register') }}">@csrf <div class="ish-grid">
 <input type="hidden" name="_auth_form" value="register">
 @php($fields = ['fullname'=>'Full Name','email'=>'Email Address','date_of_birth'=>'Date of Birth','phone'=>'Phone Number','address'=>'Address'])
 @foreach($fields as $name=>$label)<div><label for="reg-{{ $name }}">{{ $label }}</label><input id="reg-{{ $name }}" type="{{ $name === 'email' ? 'email' : ($name === 'date_of_birth' ? 'date' : 'text') }}" name="{{ $name }}" value="{{ old($name) }}" required>@error($name)<span class="ish-error">{{ $message }}</span>@enderror</div>@endforeach
 <div><label for="reg-country">Country</label><x-country-select id="reg-country" name="country" :data-selected="old('country')" required />@error('country')<span class="ish-error">{{ $message }}</span>@enderror</div>
 <div><label for="reg-gender">Gender</label><select id="reg-gender" name="gender" required><option value="Male" @selected(old('gender')==='Male')>Male</option><option value="Female" @selected(old('gender')==='Female')>Female</option></select></div>
 <div><label for="reg-marital">Marital Status</label><select id="reg-marital" name="marital_status" required>@foreach(['Single','Married','Divorced','Widowed','Other'] as $v)<option @selected(old('marital_status')===$v)>{{ $v }}</option>@endforeach</select></div>
 <div><label for="reg-type">Account Type</label><select id="reg-type" name="account_type" required>@foreach(['Savings','Current','Business','Offshore','Personalized'] as $v)<option @selected(old('account_type')===$v)>{{ $v }}</option>@endforeach</select></div>
 <div><label for="reg-password">Password</label><input id="reg-password" type="password" name="password" required autocomplete="new-password">@error('password')<span class="ish-error">{{ $message }}</span>@enderror</div>
 <div><label for="reg-password-confirmation">Confirm Password</label><input id="reg-password-confirmation" type="password" name="password_confirmation" required autocomplete="new-password"></div>
 </div>@error('g-recaptcha-response')<span class="ish-error">{{ $message }}</span>@enderror<div class="g-recaptcha" data-sitekey="{{ config('services.recaptcha.key') }}"></div><button class="ish-primary ish-submit" type="submit">Submit Application</button>
 </form></div></div>
<script>
(()=>{const body=document.body,country=document.getElementById('reg-country'),open=n=>{const m=document.getElementById(n+'-modal');if(!m)return;m.hidden=false;body.classList.add('modal-open');m.querySelector('input,select,button').focus()},close=m=>{m.hidden=true;body.classList.remove('modal-open')};if(country&&country.dataset.selected)country.value=country.dataset.selected;document.querySelectorAll('[data-modal]').forEach(b=>b.addEventListener('click',()=>open(b.dataset.modal)));document.querySelectorAll('.ish-modal').forEach(m=>{m.querySelector('.ish-close').addEventListener('click',()=>close(m));m.addEventListener('click',e=>{if(e.target===m)close(m)})});document.addEventListener('keydown',e=>{if(e.key==='Escape')document.querySelectorAll('.ish-modal:not([hidden])').forEach(close)});const menu=document.querySelector('.ish-menu');menu.addEventListener('click',()=>{const nav=document.getElementById('site-nav'),shown=nav.classList.toggle('shown');menu.setAttribute('aria-expanded',shown)});@if($openModal) open(@js($openModal)); @elseif(in_array(old('_auth_form'), ['login', 'register'], true) && ($errors->any() || session('message'))) open(@js(old('_auth_form'))); @endif})();
</script>
</body></html>
