<?php

namespace Tests\Feature;

use PHPUnit\Framework\TestCase;

class ReportsIndexTest extends TestCase
{
    public function test_workshop_stock_section_is_open_by_default_on_reports_index(): void
    {
        $viewPath = dirname(__DIR__, 2) . '/resources/views/reports/index.blade.php';
        $contents = file_get_contents($viewPath);

        $this->assertStringContainsString('id="section-{{ $sectionKey }}"', $contents);
        $this->assertStringContainsString("@if(\$sectionKey === 'workshop_stock' || \$loop->first) open @endif", $contents);
        $this->assertStringContainsString("['key' => 'workshop-inventory', 'name' => 'Workshop Inventory'", $contents);
        $this->assertStringContainsString("['key' => 'parts-installation', 'name' => 'Parts Installation'", $contents);
        $this->assertStringContainsString("['key' => 'purchase-orders', 'name' => 'Purchase Orders'", $contents);
    }
}
