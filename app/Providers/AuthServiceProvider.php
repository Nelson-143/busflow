<?php

namespace app\Providers;

// use Illuminate\Support\Facades\Gate;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Notifications\Messages\MailMessage;
use app\Models\Product;
use app\Policies\ProductPolicy;
class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    /*protected $policies = [
        Subscription::class => SubscriptionPolicy::class,
    ];*/
    protected $policies = [
        Product::class => ProductPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        VerifyEmail::toMailUsing(function (object $notifiable, string $url) {
            return (new MailMessage)
                ->subject('Verify your '.config('brand.name').' email')
                ->greeting('Welcome to '.config('brand.name'))
                ->line('Confirm your email address to securely access your transport operations workspace.')
                ->action('Verify Email Address', $url)
                ->line('If you did not create this account, no action is required.');
        });

        ResetPassword::toMailUsing(function (object $notifiable, string $token) {
            $url = url(route('password.reset', [
                'token' => $token,
                'email' => $notifiable->getEmailForPasswordReset(),
            ], false));

            return (new MailMessage)
                ->subject('Reset your '.config('brand.name').' password')
                ->greeting('Hello '.$notifiable->name)
                ->line('We received a request to reset the password for your '.config('brand.name').' account.')
                ->action('Reset Password', $url)
                ->line('This link expires in '.config('auth.passwords.users.expire').' minutes.')
                ->line('If you did not request a password reset, no action is required.');
        });
    }
}
