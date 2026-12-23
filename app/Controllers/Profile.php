<?php

namespace App\Controllers;

use App\Models\UserModel;

/**
 * Profil sendiri (semua role): lihat data akun, ubah nama, ganti password.
 * Route-nya dijaga filter 'auth' (cukup login).
 */
class Profile extends PklController
{
    public function index()
    {
        $user = model(UserModel::class)->find(session('user_id'));
        if (! $user) {
            return redirect()->to('/logout');
        }
        unset($user['password']); // jangan pernah dikirim ke view

        $student    = null;
        $mentorName = null;
        if ($this->isSiswa()) {
            $student = $this->myStudent();
            if ($student && ! empty($student['mentor_id'])) {
                $m          = model(UserModel::class)->find($student['mentor_id']);
                $mentorName = $m['name'] ?? null;
            }
        }

        return view('profile/index', ['user' => $user, 'student' => $student, 'mentorName' => $mentorName]);
    }

    /** Ubah nama tampilan. Email dan peran hanya bisa diubah admin. */
    public function update()
    {
        $rules = ['name' => 'required|min_length[3]|max_length[100]'];
        if (! $this->validate($rules)) {
            return redirect()->to('/profile')->withInput()->with('errors', $this->validator->getErrors());
        }

        $name = trim((string) $this->request->getPost('name'));
        model(UserModel::class)->update(session('user_id'), ['name' => $name]);
        session()->set('name', $name);

        return redirect()->to('/profile')->with('success', 'Profil diperbarui.');
    }

    /** Ganti password: wajib memasukkan password lama. */
    public function password()
    {
        $rules = [
            'current_password' => 'required',
            'new_password'     => 'required|min_length[8]|max_length[72]',
            'confirm_password' => 'required|matches[new_password]',
        ];
        $messages = [
            'current_password' => ['required' => 'Password lama wajib diisi.'],
            'new_password'     => [
                'required'   => 'Password baru wajib diisi.',
                'min_length' => 'Password baru minimal 8 karakter.',
                'max_length' => 'Password baru maksimal 72 karakter.',
            ],
            'confirm_password' => [
                'required' => 'Ulangi password baru.',
                'matches'  => 'Konfirmasi password tidak sama dengan password baru.',
            ],
        ];
        if (! $this->validate($rules, $messages)) {
            return redirect()->to('/profile')->with('errors', $this->validator->getErrors());
        }

        $users   = model(UserModel::class);
        $user    = $users->find(session('user_id'));
        $current = (string) $this->request->getPost('current_password');
        $new     = (string) $this->request->getPost('new_password');

        if (! $user || ! password_verify($current, $user['password'])) {
            return redirect()->to('/profile')->with('error', 'Password lama salah.');
        }
        if (hash_equals($current, $new)) {
            return redirect()->to('/profile')->with('error', 'Password baru harus berbeda dari password lama.');
        }

        $users->update($user['id'], ['password' => password_hash($new, PASSWORD_DEFAULT)]);
        session()->regenerate(); // sesi baru setelah kredensial berubah

        return redirect()->to('/profile')->with('success', 'Password berhasil diganti.');
    }
}
