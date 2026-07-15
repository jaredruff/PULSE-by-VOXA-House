<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FreePlanFeatureValue extends Model
{
    protected $table = 'free_plan_feature_values';

    protected $fillable = ['feature_row_id', 'value_type', 'text_value'];

    public function featureRow()
    {
        return $this->belongsTo(PlanFeatureRow::class, 'feature_row_id');
    }
}
