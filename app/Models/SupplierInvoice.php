<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SupplierInvoice extends Model
{
    use HasFactory, HasUuid;

    protected $table = 'supplier_invoice';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'invoice_no',
        'supplier_id',
        'invoice_date',
        'due_date',
        'terms',
        'total_amount',
        'tax_amount',
        'discount_amount',
        'status',
        'remarks',
        'login_id',
        'last_update',
    ];

    protected function casts(): array
    {
        return [
            'invoice_date' => 'date',
            'due_date' => 'date',
            'total_amount' => 'decimal:2',
            'tax_amount' => 'decimal:2',
            'discount_amount' => 'decimal:2',
        ];
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id', 'id');
    }

    public function items()
    {
        return $this->hasMany(SupplierInvoiceDetail::class, 'supplier_invoice_id', 'id');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'login_id', 'id');
    }

    protected static function booted(): void
    {
        static::deleting(function (SupplierInvoice $invoice) {
            $invoice->items()->delete();
        });
    }
}