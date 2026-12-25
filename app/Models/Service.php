<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'name',
        'category',
        'price',
        'is_active',
        'description',
        'served_by',
    ];

    /** Who does a counter service when admin has not chosen: lab words -> laboratory, else nurse. */
    public static function guessServedBy(?string $name): string
    {
        $n = strtolower((string) $name);
        $lab = ['test', 'sugar', 'rbs', 'fbs', 'glucose', 'hcg', 'pregnan', 'urine', 'stool', 'blood group',
            'malaria', 'widal', 'hiv', 'vdrl', 'hemoglobin', 'haemoglobin', 'hgb', 'esr', 'culture', 'smear',
            'lab', 'cbc', 'h. pylori', 'pylori', 'hbsag', 'crp', 'ua '];
        foreach ($lab as $w) {
            if (str_contains($n, $w)) {
                return 'laboratory';
            }
        }

        return 'nurse';
    }

    /** 'nurse' or 'laboratory' */
    public function servedByRole(): string
    {
        return in_array($this->served_by, ['nurse', 'laboratory'], true)
            ? $this->served_by
            : self::guessServedBy($this->name);
    }

    public function invoiceItems()
    {
        return $this->hasMany(InvoiceItem::class);
    }
}
