<?php

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vendors', function (Blueprint $table) {
            $table->text('bank_number')->nullable()->change();
        });

        DB::table('vendors')
            ->select(['id', 'bank_number'])
            ->whereNotNull('bank_number')
            ->where('bank_number', '!=', '')
            ->orderBy('id')
            ->chunkById(500, function ($vendors): void {
                foreach ($vendors as $vendor) {
                    if ($this->isEncrypted($vendor->bank_number)) {
                        continue;
                    }

                    DB::table('vendors')
                        ->where('id', $vendor->id)
                        ->update(['bank_number' => Crypt::encryptString($vendor->bank_number)]);
                }
            });
    }

    public function down(): void
    {
        $valuesToRestore = [];

        DB::table('vendors')
            ->select(['id', 'bank_number'])
            ->whereNotNull('bank_number')
            ->where('bank_number', '!=', '')
            ->orderBy('id')
            ->chunkById(500, function ($vendors) use (&$valuesToRestore): void {
                foreach ($vendors as $vendor) {
                    $value = $this->decryptIfEncrypted($vendor->bank_number);

                    if (strlen($value) > 20) {
                        throw new RuntimeException('Cannot restore vendor bank number longer than 20 characters.');
                    }

                    $valuesToRestore[$vendor->id] = $value;
                }
            });

        foreach ($valuesToRestore as $vendorId => $bankNumber) {
            DB::table('vendors')
                ->where('id', $vendorId)
                ->update(['bank_number' => $bankNumber]);
        }

        Schema::table('vendors', function (Blueprint $table) {
            $table->string('bank_number', 20)->nullable()->change();
        });
    }

    private function isEncrypted(string $value): bool
    {
        try {
            Crypt::decryptString($value);

            return true;
        } catch (DecryptException) {
            return false;
        }
    }

    private function decryptIfEncrypted(string $value): string
    {
        try {
            return Crypt::decryptString($value);
        } catch (DecryptException) {
            return $value;
        }
    }
};
