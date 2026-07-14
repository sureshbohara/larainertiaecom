<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'system_name',
        'email',
        'extra_email',
        'phone',
        'extra_phone',
        'address',
        'opening_hr',
        'work_hours',
        'footer_copyright',

        'facebook',
        'twitter',
        'linkedin',
        'instagram',
        'youtube',
        'tiktok',
        'yelp',

        'favicon',
        'logo',
        'loader',
        'footer_gateway_img',
        'bg_image',
        'breadcrumb',
        'image1',
        'image2',
        'image3',

        'meta_author',
        'meta_title',
        'meta_keywords',
        'meta_description',

        'info1', 'info2', 'info3', 'info4',

        'title1', 'title2', 'title3', 'title4',
        'title5', 'title6', 'title7', 'title8',

        'sub_title1', 'sub_title2', 'sub_title3', 'sub_title4',
        'sub_title5', 'sub_title6', 'sub_title7', 'sub_title8',

        'is_section1', 'is_section2', 'is_section3', 'is_section4',
        'is_section5', 'is_section6', 'is_section7', 'is_section8',

        'mail_transport',
        'mail_host',
        'mail_port',
        'mail_username',
        'mail_password',
        'mail_encryption',
        'mail_from',
        'mail_from_name',
        'smtp_check',

        'recaptcha_site_key',
        'recaptcha_secret_key',
        'is_recaptcha',
        'google_analytic_id',
        'facebook_analytic_id',
        'facebook_client_id',
        'facebook_client_secret',
        'facebook_redirect',
        'is_facebook',
        'google_client_id',
        'google_client_secret',
        'google_redirect',
        'is_google',

        'custom_css',
        'custom_js_header',
        'custom_js_body',
        'custom_js_footer',
        'custom_html_header',
        'custom_html_body',
        'custom_html_footer',
        'process_title',
        'process_sub_title',
        'process_item',
        'flash_sales_title',
        'flash_sales_start_date',
        'flash_sales_end_date',
        'is_flash',
    ];

    protected $casts = [
        'is_section1'            => 'boolean',
        'is_section2'            => 'boolean',
        'is_section3'            => 'boolean',
        'is_section4'            => 'boolean',
        'is_section5'            => 'boolean',
        'is_section6'            => 'boolean',
        'is_section7'            => 'boolean',
        'is_section8'            => 'boolean',
        'flash_sales_start_date' => 'date',
        'flash_sales_end_date'   => 'date',
        'is_flash'               => 'boolean',
        'smtp_check'             => 'boolean',
        'is_recaptcha'           => 'boolean',
        'is_facebook'            => 'boolean',
        'is_google'              => 'boolean',
        'process_item'           => 'array',
    ];

}