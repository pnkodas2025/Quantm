<?php

use PHPUnit\Framework\TestCase;
use App\Services\RiskService;

class RiskServiceTest extends TestCase
{
    protected $riskService;

    protected function setUp(): void
    {
        $this->riskService = new RiskService();
    }

    public function testSetRiskParameters()
    {
        $result = $this->riskService->setRiskParameters(10000, 0.02);
        $this->assertTrue($result);
    }

    public function testGetRiskParameters()
    {
        $this->riskService->setRiskParameters(10000, 0.02);
        $parameters = $this->riskService->getRiskParameters();
        $this->assertEquals(10000, $parameters['maxExposure']);
        $this->assertEquals(0.02, $parameters['riskFactor']);
    }

    public function testEnforceRiskLimits()
    {
        $this->riskService->setRiskParameters(10000, 0.02);
        $result = $this->riskService->enforceRiskLimits(5000);
        $this->assertTrue($result);

        $result = $this->riskService->enforceRiskLimits(15000);
        $this->assertFalse($result);
    }

    public function testLogRiskManagementActions()
    {
        $this->expectOutputString('Risk parameters set successfully.');
        $this->riskService->logRiskManagementAction('Risk parameters set successfully.');
    }
}