<?php

namespace App\Rules;

use Exception;
use Illuminate\Contracts\Validation\Rule;
use Illuminate\Support\Facades\DB;

class DecryptAndCheckIfExists implements Rule
{
    protected $table;

    protected $column;

    protected $customMessage;

    /**
     * Create a new rule instance.
     *
     * @return void
     */
    public function __construct($table, $column, $customMessage = null)
    {
        $this->table = $table;
        $this->column = $column;
        $this->customMessage = $customMessage;
    }

    /**
     * Determine if the validation rule passes.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @return bool
     */
    public function passes($attribute, $value)
    {

        if (strpos($this->table, '.') !== false) {
            [$connectionName, $tableName] = explode('.', $this->table);
        } else {
            // Use the default connection if no connection name is provided
            $connectionName = config('database.default');
            $tableName = $this->table;
        }

        // If value is an array, decrypt each item and check all exist
        if (is_array($value)) {
            foreach ($value as $item) {
                try {
                    $decrypted = decrypt($item);
                } catch (Exception $e) {
                    return false;
                }

                $exists = DB::connection($connectionName)
                    ->table($tableName)
                    ->where($this->column, $decrypted)
                    ->exists();

                if (! $exists) {
                    return false;
                }
            }

            return true; // All decrypted values exist
        }

        // If single value
        try {
            $decryptedValue = decrypt($value);
        } catch (Exception $e) {
            return false;
        }

        // Check if the decrypted value exists in the specified table and column
        // return DB::table($this->table)->where($this->column, $decryptedValue)->exists();
        return DB::connection($connectionName)
            ->table($tableName)
            ->where($this->column, $decryptedValue)
            ->exists();
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return $this->customMessage ?? 'The selected '.$this->column.' is invalid.';
    }
}
