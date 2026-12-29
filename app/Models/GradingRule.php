<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GradingRule extends Model
{
    protected $fillable = ['grade', 'min_percentage', 'max_percentage', 'grade_point', 'description'];

    public static function gradeFor(float $percentage): string
    {
        $rule = static::where('min_percentage', '<=', $percentage)
            ->where('max_percentage', '>=', $percentage)
            ->first();
        return $rule ? $rule->grade : ($percentage >= 35 ? 'C' : 'F');
    }
}
