<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Field teks yang dienkripsi dengan encrypter aplikasi (APP_KEY).
     *
     * @var array<string, array<int, string>>
     */
    private const TEXT_FIELDS = [
        'audit_logs' => ['ip_address', 'user_agent'],
        'user_agreements' => ['ip_address', 'user_agent'],
        'login_totp_challenges' => ['ip_address', 'user_agent'],
        'transaction_proofs' => ['file_name', 'file_path'],
    ];

    /**
     * Field JSON yang dienkripsi. Format penyimpanan hasil enkripsi harus
     * berupa teks, bukan kolom JSON.
     *
     * @var array<string, array<int, string>>
     */
    private const JSON_FIELDS = [
        'audit_logs' => ['old_values', 'new_values'],
    ];

    public function up(): void
    {
        // Kolom JSON MySQL memvalidasi nilai saat UPDATE, sehingga tipe harus
        // diperlebar terlebih dahulu sebelum data lama dienkripsi.
        $this->widenColumns();
        $this->encryptExistingValues();
    }

    private function widenColumns(): void
    {
        Schema::table('audit_logs', function (Blueprint $table) {
            $table->text('old_values')->nullable()->change();
            $table->text('new_values')->nullable()->change();
            $table->text('ip_address')->nullable()->change();
        });

        Schema::table('user_agreements', function (Blueprint $table) {
            $table->text('ip_address')->nullable()->change();
        });

        Schema::table('login_totp_challenges', function (Blueprint $table) {
            $table->text('ip_address')->nullable()->change();
        });

        if (Schema::hasColumns('transaction_proofs', ['file_name', 'file_path'])) {
            Schema::table('transaction_proofs', function (Blueprint $table) {
                $table->text('file_name')->change();
                $table->text('file_path')->change();
            });
        }
    }

    public function down(): void
    {
        $this->decryptExistingValues();

        Schema::table('audit_logs', function (Blueprint $table) {
            $table->json('old_values')->nullable()->change();
            $table->json('new_values')->nullable()->change();
            $table->string('ip_address', 45)->nullable()->change();
        });

        Schema::table('user_agreements', function (Blueprint $table) {
            $table->string('ip_address', 45)->nullable()->change();
        });

        Schema::table('login_totp_challenges', function (Blueprint $table) {
            $table->string('ip_address', 45)->nullable()->change();
        });

        if (Schema::hasColumns('transaction_proofs', ['file_name', 'file_path'])) {
            Schema::table('transaction_proofs', function (Blueprint $table) {
                $table->string('file_name')->change();
                $table->string('file_path')->change();
            });
        }
    }

    private function encryptExistingValues(): void
    {
        foreach (self::JSON_FIELDS as $table => $columns) {
            $this->transform($table, $columns, fn (string $value) => Crypt::encrypt($value, false));
        }

        foreach (self::TEXT_FIELDS as $table => $columns) {
            $this->transform($table, $columns, fn (string $value) => Crypt::encrypt($value, false));
        }
    }

    private function decryptExistingValues(): void
    {
        foreach ([...self::JSON_FIELDS, ...self::TEXT_FIELDS] as $table => $columns) {
            $this->transform(
                $table,
                $columns,
                fn (string $value) => Crypt::decrypt($value, false),
                onlyEncrypted: true
            );
        }
    }

    /**
     * @param  array<int, string>  $columns
     * @param  callable(string): string  $transformer
     */
    private function transform(string $table, array $columns, callable $transformer, bool $onlyEncrypted = false): void
    {
        if (! Schema::hasTable($table)) {
            return;
        }

        $columns = array_values(array_filter(
            $columns,
            fn (string $column) => Schema::hasColumn($table, $column)
        ));

        if ($columns === []) {
            return;
        }

        DB::table($table)
            ->select(array_merge(['id'], $columns))
            ->orderBy('id')
            ->chunkById(100, function ($rows) use ($table, $columns, $transformer, $onlyEncrypted) {
                foreach ($rows as $row) {
                    $updates = [];

                    foreach ($columns as $column) {
                        $value = $row->{$column};

                        if ($value === null || $value === '') {
                            continue;
                        }

                        if ($onlyEncrypted && ! $this->isEncrypted((string) $value)) {
                            continue;
                        }

                        if (! $onlyEncrypted && $this->isEncrypted((string) $value)) {
                            continue;
                        }

                        $updates[$column] = $transformer((string) $value);
                    }

                    if ($updates !== []) {
                        DB::table($table)->where('id', $row->id)->update($updates);
                    }
                }
            });
    }

    private function isEncrypted(string $value): bool
    {
        try {
            Crypt::decrypt($value, false);

            return true;
        } catch (Throwable) {
            return false;
        }
    }
};
