<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpKernel\Exception\HttpException;

class AdminAccountDeletionService
{
    public function forceDelete(User $admin, User $actor, string $emailConfirmation): void
    {
        if (! $admin->trashed() || ! $admin->isAdmin() || $admin->isSuperadmin() || $admin->is($actor)) {
            throw new HttpException(422, 'Akun tidak memenuhi syarat untuk dihapus permanen.');
        }

        if ($admin->email !== $emailConfirmation) {
            throw new HttpException(422, 'Konfirmasi email akun tidak sesuai.');
        }

        DB::transaction(function () use ($admin): void {
            DB::table('sessions')->where('user_id', $admin->id)->delete();
            DB::table('password_reset_tokens')->where('email', $admin->email)->delete();

            foreach (['public', 'local'] as $diskName) {
                $disk = Storage::disk($diskName);
                $directory = 'users/'.$admin->id;
                if ($disk->exists($directory)) {
                    $disk->deleteDirectory($directory);
                }
            }

            $admin->forceDelete();
        });
    }
}
