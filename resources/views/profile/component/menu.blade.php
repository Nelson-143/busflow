 <nav class="nav nav-borders">
     <a class="nav-link " href="{{ route('profile.edit') }}">{{ __('Profile') }}</a>

     <a class="nav-link active " href="{{ route('profile.settings') }}">{{ __('Settings') }}</a>
     <a class="nav-link " href="{{ route('subscriptions.index') }}">{{ __('Subscription') }}</a>
     @if(auth()->user()?->role === 'company_admin')
         <a class="nav-link " href="{{ route('owner.settings.index') }}">{{ __('Company Settings') }}</a>
     @endif
        <!-- <a class="nav-link text-danger" href="{{ route('liabilities.index') }}"><b>{{ __('Liabilities') }}💰</b></a> -->
 </nav>
