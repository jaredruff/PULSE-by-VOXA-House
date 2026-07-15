<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlanFeatureValue extends Model
{
    protected $table = 'plan_feature_values';

    protected $fillable = ['plan_id', 'feature_row_id', 'value_type', 'text_value'];

    public function featureRow()
    {
        return $this->belongsTo(PlanFeatureRow::class, 'feature_row_id');
    }

    public function plan()
    {
        return $this->belongsTo(Plan::class, 'plan_id');
    }
}
