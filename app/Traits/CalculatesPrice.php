<?php

namespace App\Traits;

use App\Models\PerformancebondPricing;
use App\Models\BidbondPricing;

trait CalculatesPrice
{
    public function calculatePerformancebondCharge($amount, $group_id,$period)
    {
        $role_id = $group_id == 0 ? 2 : $group_id;
        
        $pricing = PerformancebondPricing::where('lower_bound', '<=', $amount)
            ->where('upper_bound', '>=', $amount)
            ->where('timeline','=',$period)
            ->first();

        if ($pricing) {
            if ($pricing->charge_type == 'fixed') {
                return (float) $pricing->cost;
            }
            
            return (float) round($pricing->cost * $amount / 100); 
        }

        return null;
    }

    public function getPerformancebondPricing($amount, $role_id, $period)
    {
     

        $performancebond_charge_per_quarter = $this->calculatePerformancebondCharge($amount, $role_id, $period);
        $cash_cover = ceil($amount * 0.1);

        if($period <= 90) {
            $quarters = 1;
        }
        else if($period > 90 && $period <= 180) {
            $quarters = 2;
        }
        else if($period > 180 && $period <= 270) {
            $quarters = 3;
        }
        else {
            $quarters = 4;
        }

        $performancebond_charge = $performancebond_charge_per_quarter * $quarters;
        $performancebonds = $performancebond_charge > 0 ? $performancebond_charge >= 15000 ? $performancebond_charge : 15000 : null;

        $pricing = [
            'performancebond_charge' => $performancebonds,
            'cash_cover' => $cash_cover,
            'total' => $performancebonds + $cash_cover
        ];

        return $pricing;
    }

    public function calculateBidBondCharge($amount, $group_id,$timeline)
    {
        $role_id = $group_id == 0 ? 2 : $group_id;
        
        $pricing = BidbondPricing::where('user_group_id', '=', $role_id)
            ->where('lower_bound', '<=', $amount)
            ->where('upper_bound', '>=', $amount)
            ->where('timeline', '=', $timeline)
            ->first();

        if ($pricing) {
            if ($pricing->charge_type == 'fixed') {
                return (float) $pricing->cost;
            }
            
            return (float) round($pricing->cost * $amount / 100); 
        }

        return null;
    }

    public function getBidbondPricing($amount, $group_id,$timeline)
    {

        $bid_bond_charge = $this->calculateBidBondCharge($amount, $group_id,$timeline);

        return [
            'bid_bond_charge' => $bid_bond_charge,
            'total' => $bid_bond_charge
        ];
    }
}