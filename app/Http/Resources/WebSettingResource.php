<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class WebSettingResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'system_name' => $this->system_name,
            'favicon'        => $this->favicon ? url('storage/'.$this->favicon) : null,
            'logo'        => $this->logo ? url('storage/'.$this->logo) : null,
            'image1'        => $this->image1 ? url('storage/'.$this->image1) : null,
            'image2'        => $this->image2 ? url('storage/'.$this->image2) : null,
            'image3'        => $this->image3 ? url('storage/'.$this->image3) : null,
            'phone'       => $this->phone,
            'email'       => $this->email,
            'address'     => $this->address,
            'facebook'    => $this->facebook,
            'instagram'   => $this->instagram,
            'youtube'     => $this->youtube,
            'tiktok'      => $this->tiktok,
            'footer_copyright'      => $this->footer_copyright,
            'work_hours'      => $this->work_hours,
            'opening_hr'      => $this->opening_hr,

            'flash_sales_title'      => $this->flash_sales_title,
            'flash_sales_start_date'      => $this->flash_sales_start_date,
            'flash_sales_end_date'      => $this->flash_sales_end_date,
            'is_flash'      => $this->is_flash,

            'process_item'      => $this->process_item,

            'info1'      => $this->info1,
            'info2'      => $this->info2,
            'info3'      => $this->info3,
            'info4'      => $this->info4,

            'meta_author'      => $this->meta_author,
            'meta_title'      => $this->meta_title,
            'meta_keywords'      => $this->meta_keywords,
            'meta_description'      => $this->meta_description,
        ];
    }
}
 