<?php

namespace Tests\Feature;

use App\Mail\ResetPasswordMail;
use App\Mail\VerificationCodeMail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Mail::fake();
    }

    private function register(array $override = []): TestResponse
    {
        return $this->post('/register', array_merge([
            'name' => 'نورة',
            'email' => 'noura@example.com',
            'phone' => '0512345678',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ], $override));
    }

    private function sentCode(string $purpose = 'verify'): string
    {
        $code = null;
        Mail::assertSent(VerificationCodeMail::class, function ($mail) use (&$code, $purpose) {
            if ($mail->purpose === $purpose) {
                $code = $mail->code;
            }

            return true;
        });

        return $code;
    }

    // email + password, then the code from the email
    private function signIn(string $email, string $password): TestResponse
    {
        $this->post('/login', ['email' => $email, 'password' => $password])->assertRedirect('/login/code');

        return $this->post('/login/code', ['code' => $this->sentCode('login')]);
    }

    public function test_register_sends_a_code_and_asks_for_it(): void
    {
        $this->register()->assertRedirect('/verify-email');

        $this->assertAuthenticated();
        $this->assertMatchesRegularExpression('/^\d{6}$/', $this->sentCode());
        $this->assertFalse(User::first()->hasVerifiedEmail());
    }

    public function test_the_right_code_verifies_the_account(): void
    {
        $this->register();

        $this->post('/verify-email', ['code' => $this->sentCode()])->assertRedirect('/account/orders');

        $this->assertTrue(User::first()->hasVerifiedEmail());
    }

    public function test_a_wrong_code_is_rejected(): void
    {
        $this->register();
        $wrong = $this->sentCode() === '111111' ? '222222' : '111111';

        $this->post('/verify-email', ['code' => $wrong])->assertSessionHasErrors('code');

        $this->assertFalse(User::first()->hasVerifiedEmail());
    }

    public function test_unverified_users_cannot_open_their_account_pages(): void
    {
        $this->register();

        $this->get('/account/orders')->assertRedirect('/verify-email');
    }

    public function test_weak_passwords_and_duplicate_emails_are_rejected(): void
    {
        $this->register(['password' => '1234', 'password_confirmation' => '1234'])->assertSessionHasErrors('password');

        User::factory()->create(['email' => 'taken@example.com']);
        $this->register(['email' => 'taken@example.com'])->assertSessionHasErrors('email');
    }

    public function test_sign_in_needs_the_code_from_the_email(): void
    {
        $user = User::factory()->create(['email' => 'c@example.com', 'password' => 'secret123']);

        $this->post('/login', ['email' => 'c@example.com', 'password' => 'secret123'])->assertRedirect('/login/code');
        $this->assertGuest();

        $this->post('/login/code', ['code' => '000000'])->assertSessionHasErrors('code');
        $this->assertGuest();

        $this->post('/login/code', ['code' => $this->sentCode('login')])->assertRedirect('/account/orders');
        $this->assertAuthenticatedAs($user);
    }

    public function test_the_login_code_stops_working_after_five_wrong_tries(): void
    {
        User::factory()->create(['email' => 'c@example.com', 'password' => 'secret123']);
        $this->post('/login', ['email' => 'c@example.com', 'password' => 'secret123']);
        $code = $this->sentCode('login');
        $wrong = $code === '111111' ? '222222' : '111111';

        foreach (range(1, 5) as $i) {
            $this->post('/login/code', ['code' => $wrong]);
        }

        $this->post('/login/code', ['code' => $code])->assertSessionHasErrors('code');
        $this->assertGuest();
    }

    public function test_the_code_page_needs_a_password_first(): void
    {
        $this->get('/login/code')->assertRedirect('/login');
    }

    public function test_wrong_password_fails_and_gets_locked_after_five_tries(): void
    {
        User::factory()->create(['email' => 'c@example.com', 'password' => 'secret123']);

        foreach (range(1, 5) as $i) {
            $this->post('/login', ['email' => 'c@example.com', 'password' => 'nope'])->assertSessionHasErrors('email');
        }

        $this->post('/login', ['email' => 'c@example.com', 'password' => 'secret123'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_password_can_be_reset_by_email(): void
    {
        $user = User::factory()->create(['email' => 'c@example.com']);

        $this->post('/forgot-password', ['email' => 'c@example.com'])->assertSessionHas('status');

        $url = null;
        Mail::assertSent(ResetPasswordMail::class, function ($mail) use (&$url) {
            $url = $mail->url;

            return true;
        });

        parse_str(parse_url($url, PHP_URL_QUERY), $query);
        $token = basename(parse_url($url, PHP_URL_PATH));

        $this->post('/reset-password', [
            'token' => $token,
            'email' => $query['email'],
            'password' => 'newpass123',
            'password_confirmation' => 'newpass123',
        ])->assertRedirect('/login');

        $this->signIn('c@example.com', 'newpass123');
        $this->assertAuthenticatedAs($user);
    }

    public function test_unknown_email_gets_the_same_answer(): void
    {
        $this->post('/forgot-password', ['email' => 'nobody@example.com'])->assertSessionHas('status');

        Mail::assertNothingSent();
    }
}
