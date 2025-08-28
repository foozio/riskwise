<?php

namespace App\Services;

class RiskScoringService
{
    /**
     * Calculate risk score based on likelihood and impact.
     *
     * @param int $likelihood
     * @param int $impact
     * @return int
     */
    public function calculateRiskScore(int $likelihood, int $impact): int
    {
        return $likelihood * $impact;
    }
    
    /**
     * Get risk level based on score.
     *
     * @param int $score
     * @return string
     */
    public function getRiskLevel(int $score): string
    {
        if ($score >= 16) {
            return 'critical';
        } elseif ($score >= 9) {
            return 'high';
        } elseif ($score >= 4) {
            return 'medium';
        } else {
            return 'low';
        }
    }
    
    /**
     * Get risk level label.
     *
     * @param string $level
     * @return string
     */
    public function getRiskLevelLabel(string $level): string
    {
        $labels = [
            'critical' => 'Critical',
            'high' => 'High',
            'medium' => 'Medium',
            'low' => 'Low',
        ];
        
        return $labels[$level] ?? ucfirst($level);
    }
    
    /**
     * Get likelihood label.
     *
     * @param int $likelihood
     * @return string
     */
    public function getLikelihoodLabel(int $likelihood): string
    {
        $labels = [
            1 => 'Very Low',
            2 => 'Low',
            3 => 'Medium',
            4 => 'High',
            5 => 'Very High',
        ];
        
        return $labels[$likelihood] ?? 'Unknown';
    }
    
    /**
     * Get impact label.
     *
     * @param int $impact
     * @return string
     */
    public function getImpactLabel(int $impact): string
    {
        $labels = [
            1 => 'Very Low',
            2 => 'Low',
            3 => 'Medium',
            4 => 'High',
            5 => 'Very High',
        ];
        
        return $labels[$impact] ?? 'Unknown';
    }
}