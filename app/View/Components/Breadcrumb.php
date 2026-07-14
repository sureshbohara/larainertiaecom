<?php

namespace App\View\Components;

use Illuminate\View\Component;

class Breadcrumb extends Component
{
    public string $title;
    public string $subTitle;
    public array $breadcrumbItems;

    public function __construct(string $title, string $subTitle, array $breadcrumbItems = [])
    {
        $this->title = $title;
        $this->subTitle = $subTitle;
        $this->breadcrumbItems = $breadcrumbItems;
    }

    public function render()
    {
        return view('components.breadcrumb');
    }
}