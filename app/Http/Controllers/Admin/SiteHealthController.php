<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\SiteHealthService;
use Illuminate\Http\Request;

class SiteHealthController extends Controller
{
    protected $siteHealthService;

    public function __construct(SiteHealthService $siteHealthService){
        $this->siteHealthService = $siteHealthService;
    }

    public function index(){
        $serverInfo = $this->siteHealthService->getServerInfo();
        $directories = $this->siteHealthService->getDirectorySizes();
        $siteHealthStatus = $this->siteHealthService->getSiteHealthStatus();
        $diskChartData = $this->siteHealthService->getDiskSpaceChartData();
        return view('admin.site_health', compact('serverInfo', 'directories', 'siteHealthStatus', 'diskChartData'));
    }
}