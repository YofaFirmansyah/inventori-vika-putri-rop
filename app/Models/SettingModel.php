<?php

namespace App\Models;

use CodeIgniter\Model;

class SettingModel extends Model
{
    protected $table            = 'settings';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $protectFields    = true;
    protected $allowedFields    = ['key', 'value'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Ambil value setting berdasarkan key
     */
    public static function getValue(string $key, string $default = ''): string
    {
        $model = new self();
        $row = $model->where('key', $key)->first();
        return $row ? $row->value : $default;
    }

    /**
     * Set / update value setting
     */
    public static function setValue(string $key, string $value): bool
    {
        $model = new self();
        $row = $model->where('key', $key)->first();

        if ($row) {
            return $model->update($row->id, ['value' => $value]);
        }

        return $model->insert(['key' => $key, 'value' => $value]) !== false;
    }
}
