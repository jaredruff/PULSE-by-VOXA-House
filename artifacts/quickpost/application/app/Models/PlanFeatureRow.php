<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlanFeatureRow extends Model
{
    protected $table = 'plan_feature_rows';

    protected $fillable = ['label', 'feature_key', 'sort_order', 'is_active'];

    public function values()
    {
        return $this->hasMany(PlanFeatureValue::class, 'feature_row_id');
    }
}
