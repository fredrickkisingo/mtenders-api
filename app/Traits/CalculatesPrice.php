<?php

namespace App\Traits;

use App\Mail\HighAmountBidBondRequested;
use App\Models\PerformancebondPricing;
use App\Models\BidbondPricing;
use Illuminate\Support\Facades\Mail;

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
        //if performance bord charge_per_quarter is 0 also handle it accordingly

        $performancebonds = $performancebond_charge > 0 ? $performancebond_charge >= 15000 ? $performancebond_charge : 15000 : 0;

        $pricing = [
            'performancebond_charge' => $performancebonds,
            'cash_cover' => $cash_cover,
            'total' => $performancebonds + $cash_cover
        ];

        return $pricing;
    }

    public function calculateBidBondCharge($amount, $group_id,$user): array
    {
        $role_id = $group_id == 0 ? 2 : $group_id;

        $pricing = BidbondPricing::where('user_group_id', '=', $role_id)
            ->where('lower_bound', '<=', $amount)
            ->where('upper_bound', '>=', $amount)
            ->first();
        \Log::info("pricing");
        \Log::info($pricing);

        $upper_bound = null;
            if(isset($upper_bound)){
                $upper_bound = $pricing->upper_bound;

            }

        if ($pricing) {
            if ($pricing->charge_type == 'fixed') {
                if (isset($upper_bound) && $amount > $upper_bound) {
                    Mail::to('fredrickkisingo@gmail.com')->send(new HighAmountBidBondRequested(
                         $amount,
                          $user
                    ));
                }

                return [
                    'upper_bound' => $upper_bound,
                    'charge'=> (float)$pricing->cost
                ];

            }


            if (isset($upper_bound) && $amount > $upper_bound) {
                Mail::to('fredrickkisingo@gmail.com')->send(new HighAmountBidBondRequested(
                     $amount,
                     $user
                ));
            }


            return [
                'upper_bound' => $upper_bound,
                'charge'=> (float) round($pricing->cost * $amount / 100)
            ];
        }


            Mail::to('fredrickkisingo@gmail.com')->send(new \App\Mail\HighAmountBidBondRequested(
                $amount,
                 $user
            ));

            return [
                'upper_bound' => null,
                'charge'=>  null
            ];
    }

    public function getBidbondPricing($amount, $group_id,$user)
    {
        $role_id = $group_id == 0 ? 2 : $group_id;

        // Get the minimum lower_bound for the user group
        $min_lower_bound = BidbondPricing::where('user_group_id', '=', $role_id)
            ->value('lower_bound');

        $bid_bond_charge = $this->calculateBidBondCharge($amount, $group_id,$user);

        return [
            'bid_bond_charge' => $bid_bond_charge['charge'],
            'total' => $bid_bond_charge['charge'],
            'upper_bound' => $bid_bond_charge['upper_bound'],
            'below_minimum' => $min_lower_bound && $amount < $min_lower_bound,
            'min_lower_bound' => $min_lower_bound
        ];
    }
}
