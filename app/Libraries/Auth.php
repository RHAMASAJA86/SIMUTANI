<?php

namespace App\Libraries;

use App\Models\UserModel;

/** Pengganti class Auth lama: urusan session + login. Akses DB ada di UserModel. */
class Auth
{
    private UserModel $users;

    public function __construct()
    {
        $this->users = new UserModel();
    }

    public function login(string $username, string $password): bool
    {
        $user = $this->users->findByUsername($username);

        if ($user && password_verify($password, $user['password'])) {
            session()->regenerate(); // cegah session fixation
            session()->set('user', [
                'id_user'  => (int) $user['id_user'],
                'nama'     => $user['nama'],
                'username' => $user['username'],
                'role'     => $user['role'],
            ]);

            return true;
        }

        return false;
    }

    public function logout(): void
    {
        session()->destroy();
    }

    public function isLoggedIn(): bool
    {
        return session()->has('user');
    }

    public function user(): array
    {
        return session()->get('user') ?? [];
    }

    public function id(): int
    {
        return (int) ($this->user()['id_user'] ?? 0);
    }

    /** Perbarui data di session supaya navbar langsung berubah tanpa login ulang. */
    public function refresh(array $changes): void
    {
        session()->set('user', array_merge($this->user(), $changes));
    }
}