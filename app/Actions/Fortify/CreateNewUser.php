<?php

namespace App\Actions\Fortify;

use App\Concerns\PasswordValidationRules;
use App\Concerns\ProfileValidationRules;
use App\Models\User;
use App\Models\UserAgreement;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules, ProfileValidationRules;

    /**
     * Validate and create a newly registered user.
     *
     * @param  array<string, string>  $input
     */
    public function create(array $input): User
    {
        Validator::make($input, [
            ...$this->profileRules(),
            'password' => $this->passwordRules(),
            'accepted_terms' => ['required', 'accepted'],
        ], [
            'accepted_terms.required' => 'Anda wajib menyetujui Syarat Layanan, Syarat & Ketentuan, dan Kebijakan Privasi sebelum mendaftar.',
            'accepted_terms.accepted' => 'Anda wajib menyetujui Syarat Layanan, Syarat & Ketentuan, dan Kebijakan Privasi sebelum mendaftar.',
        ])->validate();

        return DB::transaction(function () use ($input): User {
            $user = User::create([
                'name' => $input['name'],
                'email' => $input['email'],
                'password' => $input['password'],
            ]);

            $this->recordAgreements($user);

            $user->sendEmailVerificationNotification();

            return $user;
        });
    }

    /**
     * Catat persetujuan dokumen legal yang berlaku saat registrasi.
     */
    private function recordAgreements(User $user): void
    {
        $acceptedAt = now();

        foreach (array_keys(UserAgreement::DOCUMENT_TYPES) as $documentType) {
            UserAgreement::create([
                'user_id' => $user->id,
                'document_type' => $documentType,
                'version' => (string) config('legal.version'),
                'accepted_at' => $acceptedAt,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);
        }
    }
}
